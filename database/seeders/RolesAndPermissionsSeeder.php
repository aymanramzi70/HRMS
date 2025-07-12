<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // لا تنسَ استيراد نموذج المستخدم
use App\Models\LeaveType; // استيراد نموذج LeaveType
use App\Models\Department; // استيراد نموذج Department
use App\Models\Designation; // استيراد نموذج Designation



class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إعادة تعيين cache الصلاحيات والأدوار
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. إنشاء الصلاحيات (Permissions)
        // صلاحيات إدارة الموظفين
        Permission::firstOrCreate(['name' => 'view employees']);
        Permission::firstOrCreate(['name' => 'create employee']);
        Permission::firstOrCreate(['name' => 'edit employee']);
        Permission::firstOrCreate(['name' => 'delete employee']);

        // صلاحيات إدارة الحضور والانصراف (جديد)
        Permission::firstOrCreate(['name' => 'view attendance']);
        Permission::firstOrCreate(['name' => 'manage attendance']); // لإنشاء/تعديل/حذف سجلات الحضور

        // يمكن إضافة المزيد من الصلاحيات لاحقاً لوحدات أخرى (مثل: view attendance, manage leave)
        // صلاحيات إدارة الإجازات (جديد)
        Permission::firstOrCreate(['name' => 'view leaves']);
        Permission::firstOrCreate(['name' => 'create leave request']); // لتقديم طلب إجازة
        Permission::firstOrCreate(['name' => 'manage all leave requests']); // للمدراء/HR: عرض كل الطلبات، تعديل، حذف
        Permission::firstOrCreate(['name' => 'approve leave request']); // للمدراء/HR: الموافقة/الرفض على طلبات الإجازات

        // صلاحيات إدارة المستندات (جديد)
        Permission::firstOrCreate(['name' => 'view documents']); // لرؤية المستندات
        Permission::firstOrCreate(['name' => 'upload document']); // لرفع مستندات جديدة
        Permission::firstOrCreate(['name' => 'edit document']); // لتعديل معلومات المستند
        Permission::firstOrCreate(['name' => 'delete document']); // لحذف المستند
        // صلاحيات إدارة الأقسام (جديد)
        Permission::firstOrCreate(['name' => 'manage departments']); // إدارة الأقسام
        Permission::firstOrCreate(['name' => 'manage designations']); // إدارة المسميات الوظيفية


        // 2. إنشاء الأدوار وتعيين الصلاحيات لها
        // دور المسؤول: لديه جميع الصلاحيات
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all()); // يمنح جميع الصلاحيات الموجودة حالياً

        // دور المدير: يمكنه عرض وإنشاء وتعديل الموظفين (ولكن ليس حذفهم)
        // $managerRole = Role::firstOrCreate(['name' => 'manager']);
        // $managerRole->givePermissionTo(['view employees', 'create employee', 'edit employee', 'view attendance', 'manage attendance']); // تم تحديثه

        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        // مسح الصلاحيات القديمة ثم تعيين الجديدة لضمان التحديث
        $managerRole->syncPermissions([
            'view employees',
            'create employee',
            'edit employee',
            'delete employee', // المدير يمكنه إدارة كل الموظفين
            'view attendance',
            'manage attendance',
            'view leaves',
            'create leave request',
            'manage all leave requests',
            'approve leave request',
            'view documents',
            'upload document',
            'edit document',
            'delete document' // المدير يمكنه إدارة المستندات
        ]);

        // دور الموظف: يمكنه فقط عرض الموظفين (أو لا شيء، حسب متطلباتك)
        // $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        // $employeeRole->givePermissionTo(['view employees', 'view attendance']); // تم تحديثه ليرى سجلات الحضور الخاصة به أو العامة        // لاحقاً، يمكنه عرض بياناته الشخصية، تقديم طلبات إجازة، إلخ.

        $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        // مسح الصلاحيات القديمة ثم تعيين الجديدة لضمان التحديث
        $employeeRole->syncPermissions([
            // 'view employees',
            'view attendance',
            'view leaves',
            'create leave request', // صلاحيات الإجازات للموظف
            'view documents', // يمكن للموظف رؤية مستنداته الخاصة
            'upload document' // يمكن للموظف رفع مستندات تخصه
        ]);

        // 3. تعيين دور 'admin' للمستخدم الأول (غالباً المستخدم الذي قمت بإنشائه)
        $user = User::first(); // جلب أول مستخدم في قاعدة البيانات
        if ($user && !$user->hasRole('admin')) {
            $user->assignRole('admin');
            $this->command->info('Assigned admin role to the first user.');
        } else if ($user) {
            $this->command->info('First user already has admin role.');
        } else {
            $this->command->warn('No user found to assign admin role.');
        }
        // 4. إضافة أنواع الإجازات الأولية (جديد)
        LeaveType::firstOrCreate(['name_ar' => 'إجازة سنوية', 'name_en' => 'Annual Leave', 'default_days' => 21]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة مرضية', 'name_en' => 'Sick Leave', 'default_days' => 15]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة طارئة', 'name_en' => 'Emergency Leave', 'default_days' => 3]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة بدون أجر', 'name_en' => 'Leave Without Pay', 'default_days' => 0]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة وضع', 'name_en' => 'Maternity Leave', 'default_days' => 70]);

        // 5. إضافة أقسام ومسميات وظيفية أولية (جديد)
        Department::firstOrCreate(['name_ar' => 'الموارد البشرية', 'name_en' => 'Human Resources']);
        Department::firstOrCreate(['name_ar' => 'تكنولوجيا المعلومات', 'name_en' => 'Information Technology']);
        Department::firstOrCreate(['name_ar' => 'التسويق', 'name_en' => 'Marketing']);
        Department::firstOrCreate(['name_ar' => 'المبيعات', 'name_en' => 'Sales']);
        Department::firstOrCreate(['name_ar' => 'المالية', 'name_en' => 'Finance']);

        Designation::firstOrCreate(['name_ar' => 'مدير', 'name_en' => 'Manager']);
        Designation::firstOrCreate(['name_ar' => 'مطور برمجيات', 'name_en' => 'Software Developer']);
        Designation::firstOrCreate(['name_ar' => 'محاسب', 'name_en' => 'Accountant']);
        Designation::firstOrCreate(['name_ar' => 'ممثل مبيعات', 'name_en' => 'Sales Representative']);
        Designation::firstOrCreate(['name_ar' => 'أخصائي موارد بشرية', 'name_en' => 'HR Specialist']);
    }
}

// namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class RolesAndPermissionsSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         //
//     }
// }
