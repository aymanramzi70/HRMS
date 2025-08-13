<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Attendance;
use App\Models\Document;
use App\Models\LeaveBalance;
use Carbon\Carbon;
class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $employee = optional($user->employee);
        $data = [
            'total_employees' => 0,
            'active_employees' => 0,
            'pending_leaves' => 0,
            'total_documents' => 0,
            'attendance_today' => 0,
            'employees_present_today' => 0,
            'employees_absent_today' => 0,
            'latest_pending_leaves' => collect(),
            'my_pending_leaves' => 0,
            'my_approved_leaves' => 0,
            'my_rejected_leaves' => 0,
            'my_leave_balances' => collect(),
            'today_attendance_status' => __('messages.N/A'),
            'check_in_time' => null,
            'check_out_time' => null,
            'latest_my_documents' => collect(),
        ];
        if ($user->hasRole('admin')) {
            $data['total_employees'] = Employee::count();
            $data['active_employees'] = Employee::where('status', 'active')->count();
            $data['pending_leaves'] = Leave::where('status', 'pending')->count();
            $data['total_documents'] = Document::count();
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $employeesPresentToday = Attendance::whereDate('date', Carbon::today())->whereNotNull('check_in_time')->count();
            $data['employees_present_today'] = $employeesPresentToday;
            $data['employees_absent_today'] = $data['total_employees'] - $employeesPresentToday;
            $data['attendance_today'] = Attendance::whereDate('date', Carbon::today())->count();
            $data['latest_pending_leaves'] = Leave::with('employee')
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();
        } elseif ($user->hasRole('manager')) {
            $data['total_employees'] = Employee::count();
            $data['active_employees'] = Employee::where('status', 'active')->count();
            $data['pending_leaves'] = Leave::where('status', 'pending')->count();
            $data['total_documents'] = Document::count();
            $data['latest_pending_leaves'] = Leave::with('employee')
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();
        } elseif ($user->hasRole('employee') && $employee->exists) {
            $data['my_pending_leaves'] = Leave::where('employee_id', $employee->id)
                ->where('status', 'pending')
                ->count();
            $data['my_approved_leaves'] = Leave::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->count();
            $data['my_rejected_leaves'] = Leave::where('employee_id', $employee->id)
                ->where('status', 'rejected')
                ->count();
            $currentYear = Carbon::now()->year;
            $leaveBalances = $employee->leaveBalances()
                ->where('year', $currentYear)
                ->get();
            $data['my_leave_balances'] = $leaveBalances->map(function ($balance) {
                return [
                    'type_name_en' => optional($balance->leaveType)->name_en,
                    'type_name_ar' => optional($balance->leaveType)->name_ar,
                    'total' => $balance->total_days,
                    'used' => $balance->used_days,
                    'available' => $balance->total_days - $balance->used_days,
                ];
            });
            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', Carbon::today())
                ->first();
            if ($todayAttendance) {
                if ($todayAttendance->check_out_time) {
                    $data['today_attendance_status'] = __('messages.Checked Out');
                } elseif ($todayAttendance->check_in_time) {
                    $data['today_attendance_status'] = __('messages.Checked In');
                }
                $data['check_in_time'] = $todayAttendance->check_in_time ? Carbon::parse($todayAttendance->check_in_time)->format('H:i') : null;
                $data['check_out_time'] = $todayAttendance->check_out_time ? Carbon::parse($todayAttendance->check_out_time)->format('H:i') : null;
            } else {
                $data['today_attendance_status'] = __('messages.Absent');
            }
            $data['latest_my_documents'] = Document::where('employee_id', $employee->id)
                ->latest()
                ->take(5)
                ->get();
        }
        $data['employee'] = $employee;
        return view('dashboard', $data);
    }
}
