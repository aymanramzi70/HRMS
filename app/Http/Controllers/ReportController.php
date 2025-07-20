<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave; // استيراد نموذج الإجازة
use App\Models\LeaveType; // استيراد نموذج نوع الإجازة
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MonthlyAttendanceExport;
use App\Models\Department;
use Barryvdh\DomPDF\Facade\Pdf; // استيراد Facade الخاص بـ DomPDF
use Illuminate\Validation\Rule; // <--- تأكد أن هذا السطر موجود هنا

class ReportController extends Controller
{
    /**
     * Show the main reports index or a specific report form.
     */
    public function index()
    {
        Gate::authorize('view reports');
        $employees = Employee::all(); // لجلب الموظفين للفلاتر
        $leaveTypes = LeaveType::all(); // لجلب أنواع الإجازات للفلاتر
        return view('reports.index', compact('employees', 'leaveTypes'));
    }

    /**
     * Generate and display the monthly attendance report.
     */
    public function monthlyAttendance(Request $request)
    {
        Gate::authorize('view monthly attendance report');

        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $month = $request->month;
        $year = $request->year;
        $employeeId = $request->employee_id;

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

        $employeesQuery = Employee::query();
        if ($employeeId) {
            $employeesQuery->where('id', $employeeId);
        }
        $employees = $employeesQuery->get();

        $reportData = [];
        foreach ($employees as $employee) {
            $attendanceRecords = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->date)->format('Y-m-d');
                });

            $daysInMonth = $startDate->daysInMonth;
            $monthlyAttendance = [];
            $presentDays = 0;
            $absentDays = 0;
            $onLeaveDays = 0;
            $holidayDays = 0;

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $currentDate = Carbon::createFromDate($year, $month, $i);
                $record = $attendanceRecords->get($currentDate->format('Y-m-d'));

                if ($record) {
                    $monthlyAttendance[$i] = [
                        'status' => $record->status,
                        'check_in' => $record->check_in_time,
                        'check_out' => $record->check_out_time,
                    ];
                    switch ($record->status) {
                        case 'present':
                            $presentDays++;
                            break;
                        case 'absent':
                            $absentDays++;
                            break;
                        case 'on_leave':
                            $onLeaveDays++;
                            break;
                        case 'holiday':
                            $holidayDays++;
                            break;
                    }
                } else {
                    $dateObj = Carbon::createFromDate($year, $month, $i);
                    if ($dateObj->isWeekend()) {
                        $monthlyAttendance[$i] = ['status' => 'weekend', 'check_in' => null, 'check_out' => null];
                    } else {
                        $monthlyAttendance[$i] = ['status' => 'absent', 'check_in' => null, 'check_out' => null];
                        $absentDays++;
                    }
                }
            }

            $reportData[] = [
                'employee' => $employee,
                'monthly_attendance' => $monthlyAttendance,
                'summary' => [
                    'present' => $presentDays,
                    'absent' => $absentDays,
                    'on_leave' => $onLeaveDays,
                    'holiday' => $holidayDays,
                    'total_working_days' => $startDate->diffInWeekdays($endDate)
                ]
            ];
        }

        return view('reports.monthly_attendance', compact('reportData', 'month', 'year', 'employees', 'employeeId'));
    }

    /**
     * Export the monthly attendance report to Excel.
     */
    public function exportMonthlyAttendance(Request $request)
    {
        Gate::authorize('view monthly attendance report');

        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $month = $request->month;
        $year = $request->year;
        $employeeId = $request->employee_id;

        // يجب إعادة حساب reportData هنا لأنها لا تُمرر مباشرة
        $reportData = $this->getMonthlyAttendanceReportData($month, $year, $employeeId);

        $fileName = __('messages.Monthly Attendance Report') . '_' . __('messages.month_names.' . $month) . '_' . $year . '.xlsx';
        return Excel::download(new MonthlyAttendanceExport($reportData, $month, $year), $fileName);
    }

    /**
     * Export the monthly attendance report to PDF.
     */
    public function exportMonthlyAttendancePdf(Request $request)
    {
        Gate::authorize('view monthly attendance report');

        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $month = $request->month;
        $year = $request->year;
        $employeeId = $request->employee_id;

        // يجب إعادة حساب reportData هنا
        $reportData = $this->getMonthlyAttendanceReportData($month, $year, $employeeId);

        $fileName = __('messages.Monthly Attendance Report') . '_' . __('messages.month_names.' . $month) . '_' . $year . '.pdf';

        // تحميل الواجهة وعرضها كـ PDF
        $pdf = Pdf::loadView('reports.pdf.monthly_attendance_pdf', compact('reportData', 'month', 'year'));

        return $pdf->download($fileName);
    }

    /**
     * Helper function to get monthly attendance report data.
     */
    private function getMonthlyAttendanceReportData(int $month, int $year, ?int $employeeId = null): array
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

        $employeesQuery = Employee::query();
        if ($employeeId) {
            $employeesQuery->where('id', $employeeId);
        }
        $employees = $employeesQuery->get();

        $reportData = [];
        foreach ($employees as $employee) {
            $attendanceRecords = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->date)->format('Y-m-d');
                });

            $daysInMonth = $startDate->daysInMonth;
            $monthlyAttendance = [];
            $presentDays = 0;
            $absentDays = 0;
            $onLeaveDays = 0;
            $holidayDays = 0;

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $currentDate = Carbon::createFromDate($year, $month, $i);
                $record = $attendanceRecords->get($currentDate->format('Y-m-d'));

                if ($record) {
                    $monthlyAttendance[$i] = [
                        'status' => $record->status,
                        'check_in' => $record->check_in_time,
                        'check_out' => $record->check_out_time,
                    ];
                    switch ($record->status) {
                        case 'present':
                            $presentDays++;
                            break;
                        case 'absent':
                            $absentDays++;
                            break;
                        case 'on_leave':
                            $onLeaveDays++;
                            break;
                        case 'holiday':
                            $holidayDays++;
                            break;
                    }
                } else {
                    $dateObj = Carbon::createFromDate($year, $month, $i);
                    if ($dateObj->isWeekend()) {
                        $monthlyAttendance[$i] = ['status' => 'weekend', 'check_in' => null, 'check_out' => null];
                    } else {
                        $monthlyAttendance[$i] = ['status' => 'absent', 'check_in' => null, 'check_out' => null];
                        $absentDays++;
                    }
                }
            }

            $reportData[] = [
                'employee' => $employee,
                'monthly_attendance' => $monthlyAttendance,
                'summary' => [
                    'present' => $presentDays,
                    'absent' => $absentDays,
                    'on_leave' => $onLeaveDays,
                    'holiday' => $holidayDays,
                    'total_working_days' => $startDate->diffInWeekdays($endDate)
                ]
            ];
        }
        return $reportData;
    }

    /**
     * Generate and display the leave summary report.
     */
    public function leaveSummary(Request $request)
    {
        Gate::authorize('view leave summary report');

        $request->validate([
            'employee_id' => 'nullable|exists:employees,id',
            'leave_type_id' => 'nullable|exists:leave_types,id',
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'cancelled', 'all'])],
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Leave::with(['employee', 'leaveType']);

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->leave_type_id) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $leaves = $query->latest()->paginate(10)->withQueryString();
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();

        return view('reports.leave_summary', compact('leaves', 'employees', 'leaveTypes'));
    }

    /**
     * Export the leave summary report to Excel.
     */
    public function exportLeaveSummary(Request $request)
    {
        Gate::authorize('view leave summary report');

        // إعادة استخدام نفس منطق جلب البيانات
        $query = Leave::with(['employee', 'leaveType']);
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->leave_type_id) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }
        $leaves = $query->latest()->get(); // جلب جميع البيانات للتصدير

        $fileName = __('messages.Leave Summary Report') . '_' . Carbon::now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\LeaveSummaryExport($leaves), $fileName);
    }

    /**
     * Export the leave summary report to PDF.
     */
    public function exportLeaveSummaryPdf(Request $request)
    {
        Gate::authorize('view leave summary report');

        // إعادة استخدام نفس منطق جلب البيانات
        $query = Leave::with(['employee', 'leaveType']);
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->leave_type_id) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }
        $leaves = $query->latest()->get(); // جلب جميع البيانات للتصدير

        $fileName = __('messages.Leave Summary Report') . '_' . Carbon::now()->format('Y-m-d') . '.pdf';
        $pdf = Pdf::loadView('reports.pdf.leave_summary_pdf', compact('leaves'));

        return $pdf->download($fileName);
    }

    /**
     * Generate and display the daily attendance report by department.
     */
    public function dailyAttendanceByDepartment(Request $request)
    {
        Gate::authorize('view daily attendance report'); // صلاحية جديدة لهذا التقرير

        $request->validate([
            'date' => 'required|date',
        ]);

        $selectedDate = Carbon::parse($request->date)->startOfDay();

        // جلب جميع الأقسام
        $departments = Department::with(['employees' => function ($query) use ($selectedDate) {
            // تحميل سجلات الحضور الخاصة باليوم المحدد لكل موظف
            $query->with(['attendances' => function ($attQuery) use ($selectedDate) {
                $attQuery->whereDate('date', $selectedDate);
            }]);
            // تحميل سجلات الإجازات الخاصة باليوم المحدد لكل موظف (للتأكد ما إذا كان في إجازة)
            $query->with(['leaves' => function ($leaveQuery) use ($selectedDate) {
                $leaveQuery->where('status', 'approved')
                    ->whereDate('start_date', '<=', $selectedDate)
                    ->whereDate('end_date', '>=', $selectedDate);
            }]);
        }])
            ->get();

        $reportData = [];
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalOnLeave = 0;
        $totalHoliday = 0; // إذا كان هذا اليوم عطلة رسمية (يتطلب جدول عطلات لاحقاً)

        foreach ($departments as $department) {
            $departmentEmployees = [];
            foreach ($department->employees as $employee) {
                $attendanceRecord = $employee->attendances->first(); // جلب سجل حضور هذا اليوم
                $leaveRecord = $employee->leaves->first(); // جلب سجل إجازة لهذا اليوم

                $status = 'absent'; // الافتراضي هو غائب
                $checkIn = null;
                $checkOut = null;

                if ($attendanceRecord) {
                    $status = $attendanceRecord->status;
                    $checkIn = $attendanceRecord->check_in_time;
                    $checkOut = $attendanceRecord->check_out_time;
                } elseif ($leaveRecord) {
                    $status = 'on_leave'; // إذا كان في إجازة معتمدة وليس له سجل حضور
                }
                // يمكن هنا إضافة منطق للتحقق من العطلات الرسمية

                $departmentEmployees[] = [
                    'employee' => $employee,
                    'status' => $status,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                ];

                switch ($status) {
                    case 'present':
                        $totalPresent++;
                        break;
                    case 'absent':
                        $totalAbsent++;
                        break;
                    case 'on_leave':
                        $totalOnLeave++;
                        break;
                    case 'holiday':
                        $totalHoliday++;
                        break;
                }
            }
            if ($departmentEmployees) { // لا تُضف القسم إذا لم يكن فيه موظفون أو لا أحد منهم له سجل لهذا اليوم
                $reportData[] = [
                    'department' => $department,
                    'employees' => $departmentEmployees,
                ];
            }
        }

        // ملخص عام لليوم
        $overallSummary = [
            'total_present' => $totalPresent,
            'total_absent' => $totalAbsent,
            'total_on_leave' => $totalOnLeave,
            'total_holiday' => $totalHoliday,
            'report_date' => $selectedDate->format('Y-m-d'),
        ];

        return view('reports.daily_attendance_by_department', compact('reportData', 'overallSummary', 'selectedDate'));
    }

    /**
     * Export the daily attendance report by department to Excel.
     */
    public function exportDailyAttendanceByDepartment(Request $request)
    {
        Gate::authorize('view daily attendance report');

        $request->validate([
            'date' => 'required|date',
        ]);

        $selectedDate = Carbon::parse($request->date)->startOfDay();

        // إعادة استخدام منطق جلب البيانات
        $departments = Department::with(['employees' => function ($query) use ($selectedDate) {
            $query->with(['attendances' => function ($attQuery) use ($selectedDate) {
                $attQuery->whereDate('date', $selectedDate);
            }]);
            $query->with(['leaves' => function ($leaveQuery) use ($selectedDate) {
                $leaveQuery->where('status', 'approved')
                    ->whereDate('start_date', '<=', $selectedDate)
                    ->whereDate('end_date', '>=', $selectedDate);
            }]);
        }])
            ->get();

        $reportData = [];
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalOnLeave = 0;
        $totalHoliday = 0;

        foreach ($departments as $department) {
            $departmentEmployees = [];
            foreach ($department->employees as $employee) {
                $attendanceRecord = $employee->attendances->first();
                $leaveRecord = $employee->leaves->first();

                $status = 'absent';
                $checkIn = null;
                $checkOut = null;

                if ($attendanceRecord) {
                    $status = $attendanceRecord->status;
                    $checkIn = $attendanceRecord->check_in_time;
                    $checkOut = $attendanceRecord->check_out_time;
                } elseif ($leaveRecord) {
                    $status = 'on_leave';
                }

                $departmentEmployees[] = [
                    'employee' => $employee,
                    'status' => $status,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                ];
            }
            if ($departmentEmployees) {
                $reportData[] = [
                    'department' => $department,
                    'employees' => $departmentEmployees,
                ];
            }
        }
        $overallSummary = [
            'total_present' => $totalPresent,
            'total_absent' => $totalAbsent,
            'total_on_leave' => $totalOnLeave,
            'total_holiday' => $totalHoliday,
            'report_date' => $selectedDate->format('Y-m-d'),
        ];


        $fileName = __('messages.Daily Attendance Report') . '_' . $selectedDate->format('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\DailyAttendanceByDepartmentExport($reportData, $overallSummary, $selectedDate), $fileName);
    }

    /**
     * Export the daily attendance report by department to PDF.
     */
    public function exportDailyAttendanceByDepartmentPdf(Request $request)
    {
        Gate::authorize('view daily attendance report');

        $request->validate([
            'date' => 'required|date',
        ]);

        $selectedDate = Carbon::parse($request->date)->startOfDay();

        // إعادة استخدام منطق جلب البيانات
        $departments = Department::with(['employees' => function ($query) use ($selectedDate) {
            $query->with(['attendances' => function ($attQuery) use ($selectedDate) {
                $attQuery->whereDate('date', $selectedDate);
            }]);
            $query->with(['leaves' => function ($leaveQuery) use ($selectedDate) {
                $leaveQuery->where('status', 'approved')
                    ->whereDate('start_date', '<=', $selectedDate)
                    ->whereDate('end_date', '>=', $selectedDate);
            }]);
        }])
            ->get();

        $reportData = [];
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalOnLeave = 0;
        $totalHoliday = 0;

        foreach ($departments as $department) {
            $departmentEmployees = [];
            foreach ($department->employees as $employee) {
                $attendanceRecord = $employee->attendances->first();
                $leaveRecord = $employee->leaves->first();

                $status = 'absent';
                $checkIn = null;
                $checkOut = null;

                if ($attendanceRecord) {
                    $status = $attendanceRecord->status;
                    $checkIn = $attendanceRecord->check_in_time;
                    $checkOut = $attendanceRecord->check_out_time;
                } elseif ($leaveRecord) {
                    $status = 'on_leave';
                }

                $departmentEmployees[] = [
                    'employee' => $employee,
                    'status' => $status,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                ];
            }
            if ($departmentEmployees) {
                $reportData[] = [
                    'department' => $department,
                    'employees' => $departmentEmployees,
                ];
            }
        }
        $overallSummary = [
            'total_present' => $totalPresent,
            'total_absent' => $totalAbsent,
            'total_on_leave' => $totalOnLeave,
            'total_holiday' => $totalHoliday,
            'report_date' => $selectedDate->format('Y-m-d'),
        ];

        $fileName = __('messages.Daily Attendance Report') . '_' . $selectedDate->format('Y-m-d') . '.pdf';
        $pdf = Pdf::loadView('reports.pdf.daily_attendance_by_department_pdf', compact('reportData', 'overallSummary', 'selectedDate'));

        return $pdf->download($fileName);
    }
}

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Gate;
// use App\Models\Employee;
// use App\Models\Attendance;
// use Carbon\Carbon;
// use Maatwebsite\Excel\Facades\Excel; // استيراد Facade الخاص بـ Maatwebsite/Excel
// use App\Exports\MonthlyAttendanceExport; // استيراد فئة التصدير التي أنشأناها

// class ReportController extends Controller
// {
//     /**
//      * Show the main reports index or a specific report form.
//      */
//     public function index()
//     {
//         Gate::authorize('view reports');
//         $employees = Employee::all();
//         return view('reports.index', compact('employees'));
//     }

//     /**
//      * Generate and display the monthly attendance report.
//      */
//     public function monthlyAttendance(Request $request)
//     {
//         Gate::authorize('view monthly attendance report');

//         $request->validate([
//             'month' => 'required|integer|min:1|max:12',
//             'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
//             'employee_id' => 'nullable|exists:employees,id',
//         ]);

//         $month = $request->month;
//         $year = $request->year;
//         $employeeId = $request->employee_id;

//         $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
//         $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

//         $employeesQuery = Employee::query();
//         if ($employeeId) {
//             $employeesQuery->where('id', $employeeId);
//         }
//         $employees = $employeesQuery->get();

//         $reportData = [];
//         foreach ($employees as $employee) {
//             $attendanceRecords = Attendance::where('employee_id', $employee->id)
//                 ->whereBetween('date', [$startDate, $endDate])
//                 ->get()
//                 ->keyBy(function ($item) {
//                     return Carbon::parse($item->date)->format('Y-m-d');
//                 });

//             $daysInMonth = $startDate->daysInMonth;
//             $monthlyAttendance = [];
//             $presentDays = 0;
//             $absentDays = 0;
//             $onLeaveDays = 0;
//             $holidayDays = 0;

//             for ($i = 1; $i <= $daysInMonth; $i++) {
//                 $currentDate = Carbon::createFromDate($year, $month, $i);
//                 $record = $attendanceRecords->get($currentDate->format('Y-m-d'));

//                 if ($record) {
//                     $monthlyAttendance[$i] = [
//                         'status' => $record->status,
//                         'check_in' => $record->check_in_time,
//                         'check_out' => $record->check_out_time,
//                     ];
//                     switch ($record->status) {
//                         case 'present':
//                             $presentDays++;
//                             break;
//                         case 'absent':
//                             $absentDays++;
//                             break;
//                         case 'on_leave':
//                             $onLeaveDays++;
//                             break;
//                         case 'holiday':
//                             $holidayDays++;
//                             break;
//                     }
//                 } else {
//                     $dateObj = Carbon::createFromDate($year, $month, $i);
//                     if ($dateObj->isWeekend()) {
//                         $monthlyAttendance[$i] = ['status' => 'weekend', 'check_in' => null, 'check_out' => null];
//                     } else {
//                         $monthlyAttendance[$i] = ['status' => 'absent', 'check_in' => null, 'check_out' => null];
//                         $absentDays++;
//                     }
//                 }
//             }

//             $reportData[] = [
//                 'employee' => $employee,
//                 'monthly_attendance' => $monthlyAttendance,
//                 'summary' => [
//                     'present' => $presentDays,
//                     'absent' => $absentDays,
//                     'on_leave' => $onLeaveDays,
//                     'holiday' => $holidayDays,
//                     // حساب دقيق لأيام العمل في الشهر (باستثناء عطلات نهاية الأسبوع)
//                     'total_working_days' => $startDate->diffInWeekdays($endDate)
//                 ]
//             ];
//         }

//         return view('reports.monthly_attendance', compact('reportData', 'month', 'year', 'employees', 'employeeId'));
//     }

//     /**
//      * Export the monthly attendance report to Excel.
//      */
//     public function exportMonthlyAttendance(Request $request)
//     {
//         Gate::authorize('view monthly attendance report'); // نفس صلاحية عرض التقرير

//         $request->validate([
//             'month' => 'required|integer|min:1|max:12',
//             'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5),
//             'employee_id' => 'nullable|exists:employees,id',
//         ]);

//         $month = $request->month;
//         $year = $request->year;
//         $employeeId = $request->employee_id;

//         $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
//         $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

//         $employeesQuery = Employee::query();
//         if ($employeeId) {
//             $employeesQuery->where('id', $employeeId);
//         }
//         $employees = $employeesQuery->get();

//         $reportData = [];
//         foreach ($employees as $employee) {
//             $attendanceRecords = Attendance::where('employee_id', $employee->id)
//                 ->whereBetween('date', [$startDate, $endDate])
//                 ->get()
//                 ->keyBy(function ($item) {
//                     return Carbon::parse($item->date)->format('Y-m-d');
//                 });

//             $daysInMonth = $startDate->daysInMonth;
//             $monthlyAttendance = [];
//             $presentDays = 0;
//             $absentDays = 0;
//             $onLeaveDays = 0;
//             $holidayDays = 0;

//             for ($i = 1; $i <= $daysInMonth; $i++) {
//                 $currentDate = Carbon::createFromDate($year, $month, $i);
//                 $record = $attendanceRecords->get($currentDate->format('Y-m-d'));

//                 if ($record) {
//                     $monthlyAttendance[$i] = [
//                         'status' => $record->status,
//                         'check_in' => $record->check_in_time,
//                         'check_out' => $record->check_out_time,
//                     ];
//                     switch ($record->status) {
//                         case 'present':
//                             $presentDays++;
//                             break;
//                         case 'absent':
//                             $absentDays++;
//                             break;
//                         case 'on_leave':
//                             $onLeaveDays++;
//                             break;
//                         case 'holiday':
//                             $holidayDays++;
//                             break;
//                     }
//                 } else {
//                     $dateObj = Carbon::createFromDate($year, $month, $i);
//                     if ($dateObj->isWeekend()) {
//                         $monthlyAttendance[$i] = ['status' => 'weekend', 'check_in' => null, 'check_out' => null];
//                     } else {
//                         $monthlyAttendance[$i] = ['status' => 'absent', 'check_in' => null, 'check_out' => null];
//                         $absentDays++;
//                     }
//                 }
//             }

//             $reportData[] = [
//                 'employee' => $employee,
//                 'monthly_attendance' => $monthlyAttendance,
//                 'summary' => [
//                     'present' => $presentDays,
//                     'absent' => $absentDays,
//                     'on_leave' => $onLeaveDays,
//                     'holiday' => $holidayDays,
//                     'total_working_days' => $startDate->diffInWeekdays($endDate)
//                 ]
//             ];
//         }

//         // استخدام Maatwebsite\Excel لتصدير التقرير
//         $fileName = __('messages.Monthly Attendance Report') . '_' . __('messages.month_names.' . $month) . '_' . $year . '.xlsx';
//         return Excel::download(new MonthlyAttendanceExport($reportData, $month, $year), $fileName);
//     }
// }
// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Gate;
// use App\Models\Employee;
// use App\Models\Attendance;
// use Carbon\Carbon; // لاستخدام التواريخ

// class ReportController extends Controller
// {
//     /**
//      * Show the main reports index or a specific report form.
//      */
//     public function index()
//     {
//         Gate::authorize('view reports'); // صلاحية عامة لعرض التقارير
//         $employees = Employee::all(); // لجلب الموظفين للفلاتر
//         return view('reports.index', compact('employees'));
//     }

//     /**
//      * Generate and display the monthly attendance report.
//      */
//     public function monthlyAttendance(Request $request)
//     {
//         Gate::authorize('view monthly attendance report'); // صلاحية خاصة لهذا التقرير

//         $request->validate([
//             'month' => 'required|integer|min:1|max:12',
//             'year' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 5), // يمكن تعديل الحد الأقصى
//             'employee_id' => 'nullable|exists:employees,id',
//         ]);

//         $month = $request->month;
//         $year = $request->year;
//         $employeeId = $request->employee_id;

//         $startDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
//         $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();

//         $employeesQuery = Employee::query();
//         if ($employeeId) {
//             $employeesQuery->where('id', $employeeId);
//         }
//         $employees = $employeesQuery->get();

//         $reportData = [];
//         foreach ($employees as $employee) {
//             $attendanceRecords = Attendance::where('employee_id', $employee->id)
//                 ->whereBetween('date', [$startDate, $endDate])
//                 ->get()
//                 ->keyBy(function ($item) {
//                     return Carbon::parse($item->date)->format('Y-m-d');
//                 });

//             $daysInMonth = $startDate->daysInMonth;
//             $monthlyAttendance = [];
//             $presentDays = 0;
//             $absentDays = 0;
//             $onLeaveDays = 0;
//             $holidayDays = 0;

//             for ($i = 1; $i <= $daysInMonth; $i++) {
//                 $currentDate = Carbon::createFromDate($year, $month, $i)->format('Y-m-d');
//                 $record = $attendanceRecords->get($currentDate);

//                 if ($record) {
//                     $monthlyAttendance[$i] = [
//                         'status' => $record->status,
//                         'check_in' => $record->check_in_time,
//                         'check_out' => $record->check_out_time,
//                     ];
//                     switch ($record->status) {
//                         case 'present':
//                             $presentDays++;
//                             break;
//                         case 'absent':
//                             $absentDays++;
//                             break;
//                         case 'on_leave':
//                             $onLeaveDays++;
//                             break;
//                         case 'holiday':
//                             $holidayDays++;
//                             break;
//                     }
//                 } else {
//                     // إذا لم يكن هناك سجل، افترض أنه غائب، ما لم يكن يوم عطلة نهاية أسبوع
//                     $dateObj = Carbon::createFromDate($year, $month, $i);
//                     if ($dateObj->isWeekend()) { // يمكن تخصيص أيام العطلات لاحقاً
//                         $monthlyAttendance[$i] = ['status' => 'weekend'];
//                     } else {
//                         $monthlyAttendance[$i] = ['status' => 'absent']; // افتراضي
//                         $absentDays++;
//                     }
//                 }
//             }

//             $reportData[] = [
//                 'employee' => $employee,
//                 'monthly_attendance' => $monthlyAttendance,
//                 'summary' => [
//                     'present' => $presentDays,
//                     'absent' => $absentDays,
//                     'on_leave' => $onLeaveDays,
//                     'holiday' => $holidayDays,
//                     'total_working_days' => $daysInMonth - ($startDate->diffInWeekdays($endDate) - $daysInMonth) // تقريبي
//                 ]
//             ];
//         }

//         return view('reports.monthly_attendance', compact('reportData', 'month', 'year', 'employees', 'employeeId'));
//     }

//     // يمكن إضافة دوال لتقارير أخرى هنا لاحقاً
// }
