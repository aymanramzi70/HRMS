<?php
namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
class AttendanceController extends Controller
{
    public function __construct()
    {
    }
    /**
     * Display a listing of the resource (attendance records).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $attendancesQuery = Attendance::with('employee')->latest('date');
        if ($user->hasRole('employee')) {
            $employee = $user->employee;
            if ($employee) {
                $attendancesQuery->where('employee_id', $employee->id);
            } else {
                $attendancesQuery->whereRaw('1 = 0');
            }
        }
        if ($request->has('employee_id') && !empty($request->employee_id)) {
            if ($user->hasAnyRole(['admin', 'manager'])) {
                $attendancesQuery->where('employee_id', $request->employee_id);
            }
        }
        if ($request->has('date') && !empty($request->date)) {
            $attendancesQuery->whereDate('date', $request->date);
        }
        $attendances = $attendancesQuery->paginate(15)->withQueryString();
        $employees = Employee::all();
        return view('attendance.index', compact('attendances', 'employees'));
    }
    /**
     * Show the form for creating a new attendance record (manual entry).
     */
    public function create()
    {
        $employees = Employee::all();
        return view('attendance.create', compact('employees'));
    }
    /**
     * Store a newly created attendance record.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'status' => ['required', Rule::in(['present', 'absent', 'on_leave', 'holiday'])],
        ]);
        $existingAttendance = Attendance::where('employee_id', $validatedData['employee_id'])
            ->whereDate('date', $validatedData['date'])
            ->first();
        if ($existingAttendance) {
            return redirect()->back()->withInput()->withErrors(['date' => __('messages.Attendance record already exists for this employee on this date.')]);
        }
        Attendance::create($validatedData);
        return redirect()->route('attendance.index')->with('success', __('messages.Attendance record added successfully.'));
    }
    /**
     * Show the form for editing the specified attendance record.
     */
    public function edit(Attendance $attendance)
    {
        $employees = Employee::all();
        return view('attendance.edit', compact('attendance', 'employees'));
    }
    /**
     * Update the specified attendance record.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'status' => ['required', Rule::in(['present', 'absent', 'on_leave', 'holiday'])],
        ]);
        $existingAttendance = Attendance::where('employee_id', $validatedData['employee_id'])
            ->whereDate('date', $validatedData['date'])
            ->where('id', '!=', $attendance->id)
            ->first();
        if ($existingAttendance) {
            return redirect()->back()->withInput()->withErrors(['date' => __('messages.Attendance record already exists for this employee on this date.')]);
        }
        $attendance->update($validatedData);
        return redirect()->route('attendance.index')->with('success', __('messages.Attendance record updated successfully.'));
    }
    /**
     * Remove the specified attendance record.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success', __('messages.Attendance record deleted successfully.'));
    }
    /**
     * Record employee check-in.
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);
        $employeeId = $request->employee_id;
        $today = Carbon::today()->toDateString();
        $currentTime = Carbon::now()->format('H:i');
        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employeeId, 'date' => $today],
            ['check_in_time' => $currentTime, 'status' => 'present']
        );
        if (!$attendance->wasRecentlyCreated && $attendance->check_in_time) {
            return redirect()->back()->with('error', __('messages.Employee already checked in today.'));
        }
        if (!$attendance->check_in_time) {
            $attendance->check_in_time = $currentTime;
            $attendance->status = 'present';
            $attendance->save();
        }
        return redirect()->back()->with('success', __('messages.Check-in successful!'));
    }
    /**
     * Record employee check-out.
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);
        $employeeId = $request->employee_id;
        $today = Carbon::today()->toDateString();
        $currentTime = Carbon::now()->format('H:i');
        $attendance = Attendance::where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();
        if (!$attendance) {
            return redirect()->back()->with('error', __('messages.No check-in record found for today.'));
        }
        if ($attendance->check_out_time) {
            return redirect()->back()->with('error', __('messages.Employee already checked out today.'));
        }
        $attendance->check_out_time = $currentTime;
        $attendance->save();
        return redirect()->back()->with('success', __('messages.Check-out successful!'));
    }
}
