<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\LeaveType;
use App\Models\Department;
use App\Models\Designation;
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        Permission::firstOrCreate(['name' => 'manage users and roles']);
        Permission::firstOrCreate(['name' => 'manage assets']);
        Permission::firstOrCreate(['name' => 'view employees']);
        Permission::firstOrCreate(['name' => 'create employee']);
        Permission::firstOrCreate(['name' => 'edit employee']);
        Permission::firstOrCreate(['name' => 'delete employee']);
        Permission::firstOrCreate(['name' => 'view attendance']);
        Permission::firstOrCreate(['name' => 'manage attendance']);
        Permission::firstOrCreate(['name' => 'view leaves']);
        Permission::firstOrCreate(['name' => 'create leave request']);
        Permission::firstOrCreate(['name' => 'manage all leave requests']);
        Permission::firstOrCreate(['name' => 'approve leave request']);
        Permission::firstOrCreate(['name' => 'view documents']);
        Permission::firstOrCreate(['name' => 'upload document']);
        Permission::firstOrCreate(['name' => 'edit document']);
        Permission::firstOrCreate(['name' => 'delete document']);
        Permission::firstOrCreate(['name' => 'manage departments']);
        Permission::firstOrCreate(['name' => 'manage designations']);
        Permission::firstOrCreate(['name' => 'view reports']);
        Permission::firstOrCreate(['name' => 'view monthly attendance report']);
        Permission::firstOrCreate(['name' => 'view leave summary report']);
        Permission::firstOrCreate(['name' => 'view daily attendance report']);
        Permission::firstOrCreate(['name' => 'view activity log']);
        Permission::firstOrCreate(['name' => 'manage leave balances']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->syncPermissions([
            'view employees',
            'create employee',
            'edit employee',
            'delete employee',
            'view attendance',
            'manage attendance',
            'view leaves',
            'create leave request',
            'manage all leave requests',
            'approve leave request',
            'view documents',
            'upload document',
            'edit document',
            'delete document',
            'view reports',
            'view monthly attendance report',
            'view leave summary report',
            'manage assets',
        ]);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        $employeeRole->syncPermissions([
            'view attendance',
            'view leaves',
            'create leave request',
            'view documents',
            'upload document',
        ]);
        $user = User::first();
        if ($user && !$user->hasRole('admin')) {
            $user->assignRole('admin');
            $this->command->info('Assigned admin role to the first user.');
        } else if ($user) {
            $this->command->info('First user already has admin role.');
        } else {
            $this->command->warn('No user found to assign admin role.');
        }
        LeaveType::firstOrCreate(['name_ar' => 'إجازة سنوية', 'name_en' => 'Annual Leave', 'default_days' => 21]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة مرضية', 'name_en' => 'Sick Leave', 'default_days' => 15]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة طارئة', 'name_en' => 'Emergency Leave', 'default_days' => 3]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة بدون أجر', 'name_en' => 'Leave Without Pay', 'default_days' => 0]);
        LeaveType::firstOrCreate(['name_ar' => 'إجازة وضع', 'name_en' => 'Maternity Leave', 'default_days' => 70]);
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
