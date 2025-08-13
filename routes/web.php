<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\LeaveBalanceController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index')->middleware('permission:manage settings'); // <--- أضف الـ middleware هنا
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update')->middleware('permission:manage settings'); // <--- أضف الـ middleware هنا
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // لتحديث معلومات المستخدم الأساسية
    Route::patch('/profile/employee', [ProfileController::class, 'updateEmployeeProfile'])->name('profile.employee.update'); // مسار جديد لتحديث معلومات الموظف
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index')->middleware('permission:view employees');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create')->middleware('permission:create employee');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store')->middleware('permission:create employee');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show')->middleware('permission:view employees');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit')->middleware('permission:edit employee');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update')->middleware('permission:edit employee');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy')->middleware('permission:delete employee');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('permission:view attendance');
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create')->middleware('permission:manage attendance');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:manage attendance');
    Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit')->middleware('permission:manage attendance');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update')->middleware('permission:manage attendance');
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->middleware('permission:manage attendance');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check_in')->middleware('permission:manage attendance');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check_out')->middleware('permission:manage attendance');
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index')->middleware('permission:view leaves');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create')->middleware('permission:create leave request');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store')->middleware('permission:create leave request');
    Route::get('/leaves/{leave}', [LeaveController::class, 'show'])->name('leaves.show')->middleware('permission:view leaves');
    Route::get('/leaves/{leave}/edit', [LeaveController::class, 'edit'])->name('leaves.edit')->middleware('permission:manage all leave requests');
    Route::put('/leaves/{leave}', [LeaveController::class, 'update'])->name('leaves.update')->middleware('permission:manage all leave requests');
    Route::delete('/leaves/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy')->middleware('permission:manage all leave requests');
    Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve')->middleware('permission:approve leave request');
    Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject')->middleware('permission:approve leave request');
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index')->middleware('permission:view documents');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create')->middleware('permission:upload document');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store')->middleware('permission:upload document');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show')->middleware('permission:view documents');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit')->middleware('permission:edit document');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update')->middleware('permission:edit document');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy')->middleware('permission:delete document');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download')->middleware('permission:view documents');
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index')->middleware('permission:manage departments');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create')->middleware('permission:manage departments');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store')->middleware('permission:manage departments');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit')->middleware('permission:manage departments');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update')->middleware('permission:manage departments');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy')->middleware('permission:manage departments');
    Route::get('/designations', [DesignationController::class, 'index'])->name('designations.index')->middleware('permission:manage designations');
    Route::get('/designations/create', [DesignationController::class, 'create'])->name('designations.create')->middleware('permission:manage designations');
    Route::post('/designations', [DesignationController::class, 'store'])->name('designations.store')->middleware('permission:manage designations');
    Route::get('/designations/{designation}/edit', [DesignationController::class, 'edit'])->name('designations.edit')->middleware('permission:manage designations');
    Route::put('/designations/{designation}', [DesignationController::class, 'update'])->name('designations.update')->middleware('permission:manage designations');
    Route::delete('/designations/{designation}', [DesignationController::class, 'destroy'])->name('designations.destroy')->middleware('permission:manage designations');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:view reports');
    Route::get('/reports/monthly-attendance', [ReportController::class, 'monthlyAttendance'])->name('reports.monthly_attendance')->middleware('permission:view monthly attendance report');
    Route::get('/reports/monthly-attendance/export', [ReportController::class, 'exportMonthlyAttendance'])->name('reports.monthly_attendance.export')->middleware('permission:view monthly attendance report');
    Route::get('/reports/monthly-attendance/export/pdf', [ReportController::class, 'exportMonthlyAttendancePdf'])->name('reports.monthly_attendance.export.pdf')->middleware('permission:view monthly attendance report'); // مسار جديد لتصدير PDF
    Route::get('/reports/leave-summary', [ReportController::class, 'leaveSummary'])->name('reports.leave_summary')->middleware('permission:view leave summary report'); // مسار جديد لتقرير ملخص الإجازات
    Route::get('/reports/leave-summary/export', [ReportController::class, 'exportLeaveSummary'])->name('reports.leave_summary.export')->middleware('permission:view leave summary report'); // تصدير Excel لملخص الإجازات
    Route::get('/reports/leave-summary/export/pdf', [ReportController::class, 'exportLeaveSummaryPdf'])->name('reports.leave_summary.export.pdf')->middleware('permission:view leave summary report'); // تصدير PDF لملخص الإجازات
    Route::get('/reports/daily-attendance-by-department', [ReportController::class, 'dailyAttendanceByDepartment'])->name('reports.daily_attendance_by_department')->middleware('permission:view daily attendance report');
    Route::get('/reports/daily-attendance-by-department/export', [ReportController::class, 'exportDailyAttendanceByDepartment'])->name('reports.daily_attendance_by_department.export')->middleware('permission:view daily attendance report');
    Route::get('/reports/daily-attendance-by-department/export/pdf', [ReportController::class, 'exportDailyAttendanceByDepartmentPdf'])->name('reports.daily_attendance_by_department.export.pdf')->middleware('permission:view daily attendance report');
    Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('permission:manage users and roles');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('permission:manage users and roles');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('permission:manage users and roles');
    Route::resource('assets', AssetController::class);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index')
        ->middleware('permission:view activity log');
    Route::get('/activity-logs/{activity}', [ActivityLogController::class, 'show'])
        ->name('activity-logs.show')
        ->middleware('permission:view activity log');
    Route::resource('leave_balances', LeaveBalanceController::class)->middleware('permission:manage leave balances');

    Route::get('/leave_balances', [LeaveBalanceController::class, 'index'])->name('leave_balances.index')->middleware('permission:manage leave balances');
});
Route::get('lang/{locale}', [LocalizationController::class, 'setLang'])->name('lang.switch');
require __DIR__ . '/auth.php';
