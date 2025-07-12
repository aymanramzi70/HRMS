<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee; // لاستخدام نموذج الموظف
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon; // لاستخدام مكتبة التواريخ والأوقات
use Illuminate\Support\Facades\Auth; // تأكد من استيراد Auth


class AttendanceController extends Controller
{
    public function __construct()
    {
        // هذه الصلاحيات ستُضاف للمسارات في routes/web.php
        // يمكن لـ 'view attendance' رؤية سجلات الحضور
        // يمكن لـ 'manage attendance' إضافة/تعديل/حذف سجلات الحضور
    }

    /**
     * Display a listing of the resource (attendance records).
     */
    // public function index(Request $request)
    // {
    //     $query = Attendance::with('employee')->latest('date'); // eager load employee relationship

    //     // إضافة فلاتر للبحث (مثلاً حسب اسم الموظف أو التاريخ)
    //     if ($request->has('employee_id') && !empty($request->employee_id)) {
    //         $query->where('employee_id', $request->employee_id);
    //     }

    //     if ($request->has('date') && !empty($request->date)) {
    //         $query->whereDate('date', $request->date);
    //     }

    //     // جلب سجلات الحضور مع ترقيم الصفحات
    //     $attendances = $query->paginate(15)->withQueryString();
    //     $employees = Employee::all(); // لجلب قائمة الموظفين للفلاتر

    //     return view('attendance.index', compact('attendances', 'employees'));
    // }

    public function index(Request $request)
    {
        $user = Auth::user();
        $attendancesQuery = Attendance::with('employee')->latest('date'); // ابدأ بـ query builder و eager load employee

        // تطبيق التصفية بناءً على دور المستخدم
        if ($user->hasRole('employee')) {
            // إذا كان المستخدم موظفاً، اعرض سجلات حضوره فقط
            $employee = $user->employee;
            if ($employee) {
                $attendancesQuery->where('employee_id', $employee->id);
            } else {
                // إذا لم يكن هناك ملف موظف مرتبط، لا تعرض أي سجلات حضور
                $attendancesQuery->whereRaw('1 = 0'); // شرط خاطئ دائماً لعدم عرض أي شيء
            }
        }
        // لا حاجة لـ else if ($user->hasRole('admin')) أو manager
        // لأن الاستعلام الافتراضي (بدون where) سيجلب كل شيء لهؤلاء الأدوار

        // إضافة فلاتر البحث (مثلاً حسب اسم الموظف أو التاريخ)
        if ($request->has('employee_id') && !empty($request->employee_id)) {
            // تأكد أن هذا الفلتر ينطبق فقط على المدراء والمسؤولين
            if ($user->hasAnyRole(['admin', 'manager'])) {
                $attendancesQuery->where('employee_id', $request->employee_id);
            }
        }

        if ($request->has('date') && !empty($request->date)) {
            $attendancesQuery->whereDate('date', $request->date);
        }

        // جلب سجلات الحضور مع ترقيم الصفحات
        $attendances = $attendancesQuery->paginate(15)->withQueryString();
        $employees = Employee::all(); // لجلب قائمة الموظفين للفلاتر (فقط للمدراء/المسؤولين)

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

        // التحقق من عدم وجود سجل حضور لنفس الموظف في نفس اليوم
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

        // التحقق من عدم وجود سجل آخر لنفس الموظف في نفس اليوم باستثناء السجل الحالي
        $existingAttendance = Attendance::where('employee_id', $validatedData['employee_id'])
            ->whereDate('date', $validatedData['date'])
            ->where('id', '!=', $attendance->id) // استثناء السجل الحالي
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

    // ************************************************************
    // دوال تسجيل الدخول/الخروج للموظفين
    // هذه يمكن استخدامها لاحقاً لربطها بواجهة كشك أو جهاز بصمة
    // ************************************************************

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

        // إذا كان السجل موجودًا ولكن بدون وقت دخول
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
