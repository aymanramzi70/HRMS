<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Document;
use Carbon\Carbon;


class DashboardController extends Controller
{
    // public function index()
    // {
    //     $user = Auth::user();
    //     $employee = $user->employee; // قد لا يكون لكل مستخدم ملف موظف مرتبط


    //     $data = []; // مصفوفة لتخزين البيانات التي سيتم تمريرها إلى الواجهة
    //     $data['employee'] = $employee; // <--- أضف هذا السطر هنا

    //     if ($user->hasRole('admin')) {
    //         // بيانات للوحة تحكم المسؤول
    //         $data['total_employees'] = Employee::count();
    //         $data['employees_on_leave'] = Leave::where('status', 'approved')
    //             ->where('start_date', '<=', Carbon::today())
    //             ->where('end_date', '>=', Carbon::today())
    //             ->count();
    //         $data['pending_leave_requests'] = Leave::where('status', 'pending')->count();
    //         $data['today_present'] = Attendance::where('date', Carbon::today())->where('status', 'present')->count();
    //         $data['today_absent'] = Attendance::where('date', Carbon::today())->where('status', 'absent')->count();
    //     } elseif ($user->hasRole('manager')) {
    //         // بيانات لوحة تحكم المدير
    //         // يمكن هنا إضافة منطق لعرض بيانات الموظفين تحت إدارة هذا المدير
    //         // حالياً، سنعرض له بعض الإحصائيات العامة للموظفين
    //         $data['total_employees'] = Employee::count(); // أو عدد الموظفين في أقسامه
    //         $data['pending_leave_requests'] = Leave::where('status', 'pending')->count();
    //         $data['upcoming_leaves'] = Leave::where('status', 'approved')
    //             ->where('start_date', '>', Carbon::today())
    //             ->count();
    //         // يمكن للمدير رؤية سجلات حضور موظفيه اليوم
    //         $data['today_attendance_summary'] = Attendance::where('date', Carbon::today())
    //             ->selectRaw('status, count(*) as count')
    //             ->groupBy('status')
    //             ->pluck('count', 'status');
    //     } elseif ($user->hasRole('employee') && $employee) {
    //         // بيانات لوحة تحكم الموظف العادي
    //         $data['my_pending_leaves'] = $employee->leaves()->where('status', 'pending')->count();
    //         $data['my_approved_leaves'] = $employee->leaves()->where('status', 'approved')->count();
    //         $data['my_total_leave_days_this_year'] = $employee->leaves()
    //             ->whereYear('start_date', Carbon::now()->year)
    //             ->where('status', 'approved')
    //             ->sum('total_days');
    //         $data['my_last_check_in'] = Attendance::where('employee_id', $employee->id)
    //             ->where('date', Carbon::today())
    //             ->first();
    //         // هنا يمكنك إضافة منطق لحساب رصيد الإجازات المتبقي إذا كان لدينا جدول leave_balances
    //     }

    //     return view('dashboard', $data);
    // }
       public function index()
    {
        $user = Auth::user();
        $data = []; // مصفوفة لتخزين البيانات التي ستمرر للواجهة

        if ($user->hasRole('admin')) {
            // بيانات لوحة تحكم المسؤول
            $data['total_employees'] = Employee::count();
            $data['active_employees'] = Employee::where('status', 'active')->count();
            $data['pending_leaves'] = Leave::where('status', 'pending')->count();
            $data['total_documents'] = Document::count();

            // إحصائيات الحضور لهذا الشهر
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $data['attendance_today'] = Attendance::whereDate('date', Carbon::today())->count();
            $data['employees_present_today'] = Attendance::whereDate('date', Carbon::today())->whereNotNull('check_in_time')->count();
            $data['employees_absent_today'] = $data['total_employees'] - $data['employees_present_today'];

            // أحدث طلبات الإجازات المعلقة (للمسؤول)
            $data['latest_pending_leaves'] = Leave::with('employee')
                                                ->where('status', 'pending')
                                                ->latest()
                                                ->take(5)
                                                ->get();

        } elseif ($user->hasRole('manager')) {
            // بيانات لوحة تحكم المدير
            // المدير قد يرى بيانات قسمه أو الموظفين الذين يديرهم
            // حالياً، سيفترض أنه يرى بيانات عامة، يمكن تخصيصها لاحقاً
            $data['total_employees'] = Employee::count(); // يمكن تغييرها لـ employees in his department
            $data['active_employees'] = Employee::where('status', 'active')->count();
            $data['pending_leaves'] = Leave::where('status', 'pending')->count();
            $data['total_documents'] = Document::count();

            // أحدث طلبات الإجازات المعلقة (للمدير)
            $data['latest_pending_leaves'] = Leave::with('employee')
                                                ->where('status', 'pending')
                                                ->latest()
                                                ->take(5)
                                                ->get();

        } elseif ($user->hasRole('employee')) {
            // بيانات لوحة تحكم الموظف
            $employee = $user->employee;
            if ($employee) {
                $data['my_pending_leaves'] = Leave::where('employee_id', $employee->id)
                                                ->where('status', 'pending')
                                                ->count();
                $data['my_approved_leaves'] = Leave::where('employee_id', $employee->id)
                                                ->where('status', 'approved')
                                                ->count();
                $data['my_rejected_leaves'] = Leave::where('employee_id', $employee->id)
                                                ->where('status', 'rejected')
                                                ->count();

                // حالة الحضور اليوم
                $todayAttendance = Attendance::where('employee_id', $employee->id)
                                            ->whereDate('date', Carbon::today())
                                            ->first();
                $data['today_attendance_status'] = 'N/A';
                $data['check_in_time'] = null;
                $data['check_out_time'] = null;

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

                // أحدث مستنداته الخاصة
                $data['latest_my_documents'] = Document::where('employee_id', $employee->id)
                                                        ->latest()
                                                        ->take(5)
                                                        ->get();

            } else {
                // في حال عدم وجود ملف موظف مرتبط (للتأمين)
                $data['my_pending_leaves'] = 0;
                $data['my_approved_leaves'] = 0;
                $data['my_rejected_leaves'] = 0;
                $data['today_attendance_status'] = __('messages.No Employee Profile');
                $data['check_in_time'] = null;
                $data['check_out_time'] = null;
                $data['latest_my_documents'] = collect();
            }
        }

        return view('dashboard', $data);
    }
}
