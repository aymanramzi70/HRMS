<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DepartmentController; // استيراد متحكم الأقسام
use App\Http\Controllers\DesignationController; // استيراد متحكم المسميات الوظيفية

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

// المسار الرئيسي (الصفحة الترحيبية)
Route::get('/', function () {
    return view('welcome');
});

// مسار لوحة التحكم، يتطلب مصادقة وتحقق من البريد الإلكتروني
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// مجموعة المسارات التي تتطلب مصادقة المستخدم
Route::middleware('auth')->group(function () {
    // مسارات الملف الشخصي للمستخدم
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // مسارات إدارة الموظفين مع تطبيق الصلاحيات
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index')->middleware('permission:view employees');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create')->middleware('permission:create employee');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store')->middleware('permission:create employee');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show')->middleware('permission:view employees');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit')->middleware('permission:edit employee');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update')->middleware('permission:edit employee');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy')->middleware('permission:delete employee');

    // مسارات إدارة الحضور والانصراف مع الصلاحيات
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('permission:view attendance');
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create')->middleware('permission:manage attendance');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:manage attendance');
    Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit')->middleware('permission:manage attendance');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update')->middleware('permission:manage attendance');
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->middleware('permission:manage attendance');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check_in')->middleware('permission:manage attendance');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check_out')->middleware('permission:manage attendance');

    // مسارات إدارة الإجازات مع الصلاحيات
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index')->middleware('permission:view leaves');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create')->middleware('permission:create leave request');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store')->middleware('permission:create leave request');
    Route::get('/leaves/{leave}', [LeaveController::class, 'show'])->name('leaves.show')->middleware('permission:view leaves');
    Route::get('/leaves/{leave}/edit', [LeaveController::class, 'edit'])->name('leaves.edit')->middleware('permission:manage all leave requests');
    Route::put('/leaves/{leave}', [LeaveController::class, 'update'])->name('leaves.update')->middleware('permission:manage all leave requests');
    Route::delete('/leaves/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy')->middleware('permission:manage all leave requests');
    Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve')->middleware('permission:approve leave request');
    Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject')->middleware('permission:approve leave request');

    // مسارات إدارة المستندات مع الصلاحيات
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index')->middleware('permission:view documents');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create')->middleware('permission:upload document');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store')->middleware('permission:upload document');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show')->middleware('permission:view documents');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit')->middleware('permission:edit document');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update')->middleware('permission:edit document');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy')->middleware('permission:delete document');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download')->middleware('permission:view documents');

    // مسارات إدارة الأقسام مع الصلاحيات (جديد)
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index')->middleware('permission:manage departments');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create')->middleware('permission:manage departments');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store')->middleware('permission:manage departments');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit')->middleware('permission:manage departments');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update')->middleware('permission:manage departments');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy')->middleware('permission:manage departments');
    // لا يوجد دالة show منفصلة للأقسام حالياً

    // مسارات إدارة المسميات الوظيفية مع الصلاحيات (جديد)
    Route::get('/designations', [DesignationController::class, 'index'])->name('designations.index')->middleware('permission:manage designations');
    Route::get('/designations/create', [DesignationController::class, 'create'])->name('designations.create')->middleware('permission:manage designations');
    Route::post('/designations', [DesignationController::class, 'store'])->name('designations.store')->middleware('permission:manage designations');
    Route::get('/designations/{designation}/edit', [DesignationController::class, 'edit'])->name('designations.edit')->middleware('permission:manage designations');
    Route::put('/designations/{designation}', [DesignationController::class, 'update'])->name('designations.update')->middleware('permission:manage designations');
    Route::delete('/designations/{designation}', [DesignationController::class, 'destroy'])->name('designations.destroy')->middleware('permission:manage designations');
    // لا يوجد دالة show منفصلة للمسميات الوظيفية حالياً
});

// مسار تبديل اللغة (خارج مجموعة المصادقة لأنه متاح للجميع)
Route::get('lang/{locale}', [LocalizationController::class, 'setLang'])->name('lang.switch');

// مسارات المصادقة الافتراضية لـ Breeze
require __DIR__ . '/auth.php';











// use App\Http\Controllers\ProfileController;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\EmployeeController;
// use App\Http\Controllers\LocalizationController; // تأكد من استيراد المتحكم
// use App\Http\Controllers\AttendanceController; // استيراد متحكم الحضور
// use App\Http\Controllers\LeaveController; // استيراد متحكم الإجازات
// use App\Http\Controllers\DashboardController; // استيراد متحكم لوحة التحكم
// use App\Http\Controllers\DocumentController; // استيراد متحكم المستندات
// use App\Http\Controllers\DepartmentController; // استيراد متحكم الأقسام
// use App\Http\Controllers\DesignationController; // استيراد متحكم المسميات الوظيفية




// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// */

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// // Route::get('/dashboard', function () {
// //     return view('dashboard');
// // })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//     // مسارات إدارة الموظفين مع تطبيق الصلاحيات
//     // سنستخدم middleware() بعد resource() لتحديد الصلاحيات لكل عملية
//     Route::resource('employees', EmployeeController::class)->middleware([
//         'permission:view employees|create employee|edit employee|delete employee' // هذا يعني أن أي شخص يصل إلى أي من هذه المسارات يجب أن يكون لديه أي من هذه الصلاحيات
//     ]);

//     // لحماية دوال معينة بصلاحيات محددة داخل مجموعة الموارد:
//     // الطريقة الأكثر دقة:
//     Route::resource('employees', EmployeeController::class)->except(['show', 'create', 'store', 'edit', 'update', 'destroy'])->middleware('permission:view employees');
//     Route::resource('employees', EmployeeController::class)->only(['show'])->middleware('permission:view employees');
//     Route::resource('employees', EmployeeController::class)->only(['create', 'store'])->middleware('permission:create employee');
//     Route::resource('employees', EmployeeController::class)->only(['edit', 'update'])->middleware('permission:edit employee');
//     Route::resource('employees', EmployeeController::class)->only(['destroy'])->middleware('permission:delete employee');

//     // الطريقة الأسهل والأكثر شيوعًا لمسارات الـ resource
//     // ولكنها تتطلب تحديد الصلاحيات بشكل صريح لكل ميثود
//     // دعنا نبسطها باستخدام 'can' في الـ Blade و middleware شامل للمتحكم

//     // الحل الأفضل والأكثر بساطة في Laravel 11/12 لمسارات الـ Resource:
//     // استخدم middleware واحدًا شاملاً على مستوى المتحكم، ثم قم بتحديد صلاحيات
//     // أكثر دقة داخل المتحكم نفسه باستخدام Authorization Gates/Policies
//     // أو استخدم طريقة Spatie للحماية لكل ميثود في المتحكم،
//     // لكن بما أن الـ constructor لم يعد يعمل، سنستخدم طريقة أخرى.

//     // الطريقة الصحيحة لربط صلاحيات Spatie مع الـ Resource Controller في Laravel 11/12
//     // هنا سنقوم بتطبيق الـ middleware على مستوى كل مسار Resource بشكل منفصل
//     Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index')->middleware('permission:view employees');
//     Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create')->middleware('permission:create employee');
//     Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store')->middleware('permission:create employee');
//     Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show')->middleware('permission:view employees');
//     Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit')->middleware('permission:edit employee');
//     Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update')->middleware('permission:edit employee');
//     Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy')->middleware('permission:delete employee');

//     // مسارات إدارة الحضور والانصراف مع الصلاحيات
//     Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('permission:view attendance');
//     Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create')->middleware('permission:manage attendance');
//     Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:manage attendance');
//     // لا يوجد دالة show منفصلة لسجلات الحضور حالياً
//     Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit')->middleware('permission:manage attendance');
//     Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update')->middleware('permission:manage attendance');
//     Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->middleware('permission:manage attendance');

//     // مسارات Check In/Out (يمكن استخدامها في واجهة كشك لاحقاً)
//     Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check_in')->middleware('permission:manage attendance'); // يمكن تخصيص هذه الصلاحية لاحقاً
//     Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check_out')->middleware('permission:manage attendance'); // يمكن تخصيص هذه الصلاحية لاحقاً

//     // مسارات إدارة الإجازات مع الصلاحيات (جديد)
//     Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index')->middleware('permission:view leaves');
//     Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create')->middleware('permission:create leave request');
//     Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store')->middleware('permission:create leave request');
//     Route::get('/leaves/{leave}', [LeaveController::class, 'show'])->name('leaves.show')->middleware('permission:view leaves'); // للموظف لرؤية طلبه
//     Route::get('/leaves/{leave}/edit', [LeaveController::class, 'edit'])->name('leaves.edit')->middleware('permission:manage all leave requests'); // للتعديل من قبل المدير/HR
//     Route::put('/leaves/{leave}', [LeaveController::class, 'update'])->name('leaves.update')->middleware('permission:manage all leave requests');
//     Route::delete('/leaves/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy')->middleware('permission:manage all leave requests');

//     // مسارات خاصة بحالة الإجازة (للموافقة/الرفض)
//     Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve')->middleware('permission:approve leave request');
//     Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject')->middleware('permission:approve leave request');

//     // مسارات إدارة المستندات مع الصلاحيات (جديد)
//     Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index')->middleware('permission:view documents');
//     Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create')->middleware('permission:upload document');
//     Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store')->middleware('permission:upload document');
//     Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show')->middleware('permission:view documents');
//     Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit')->middleware('permission:edit document');
//     Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update')->middleware('permission:edit document');
//     Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy')->middleware('permission:delete document');
//     Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download')->middleware('permission:view documents'); // صلاحية التحميل عادة ما تكون جزءًا من صلاحية الرؤية

//     // مسارات إدارة الأقسام مع الصلاحيات (جديد)
// });

// Route::get('lang/{locale}', [LocalizationController::class, 'setLang'])->name('lang.switch');

// require __DIR__ . '/auth.php';

// use App\Http\Controllers\ProfileController;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\EmployeeController; // لا تنسَ استيراد المتحكم
// use App\Http\Controllers\LocalizationController; // استيراد المتحكم


// Route::get('lang/{locale}', [LocalizationController::class, 'setLang'])->name('lang.switch');

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//     Route::resource('employees', EmployeeController::class);
// });

// require __DIR__ . '/auth.php';
