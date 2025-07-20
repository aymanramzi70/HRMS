<?php

namespace App\Http\Controllers;

use App\Models\User; // استيراد نموذج المستخدم
use Spatie\Permission\Models\Role; // استيراد نموذج الدور من Spatie
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // لاستخدام الصلاحيات
use Illuminate\Validation\Rule; // لاستخدام قواعد التحقق
use Illuminate\Support\Facades\Auth; // تأكد من استيراد Auth

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        // التأكد أن المستخدم لديه صلاحية إدارة المستخدمين والأدوار
        Gate::authorize('manage users and roles');

        // جلب جميع المستخدمين مع تحميل أدوارهم (eager load)
        $users = User::with('roles')->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        Gate::authorize('manage users and roles');

        if ($user->id === Auth::user()->id && $user->hasRole('admin')) {
            return redirect()->route('users.index')->with('error', __('messages.You cannot edit your own admin role.'));
        }

        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }


    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('manage users and roles');

        if ($user->id === Auth::user()->id && $user->hasRole('admin')) {
            return redirect()->route('users.index')->with('error', __('messages.You cannot edit your own admin role.'));
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|exists:roles,name', // <--- تم التعديل هنا: يجب أن يكون دوراً واحداً وموجوداً
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // تحديث دور المستخدم (دور واحد فقط)
        $user->syncRoles([$request->role]); // <--- تم التعديل هنا: نمرر مصفوفة تحتوي على دور واحد

        return redirect()->route('users.index')
            ->with('success', __('messages.User updated successfully.'));
    }
    /**
     * Remove the specified user from storage.
     * (يمكن إضافة هذه الدالة لاحقاً بحذر شديد)
     */
    // public function destroy(User $user)
    // {
    //     Gate::authorize('manage users and roles');
    //     // يجب إضافة منطق للتحقق من عدم حذف المستخدم الحالي أو المستخدمين المسؤولين
    //     $user->delete();
    //     return redirect()->route('users.index')->with('success', __('messages.User deleted successfully.'));
    // }
}
