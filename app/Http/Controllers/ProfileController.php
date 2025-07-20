<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Validation\Rule; // تأكد من استيراد هذه

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    // public function edit(Request $request): View
    // {
    //     return view('profile.edit', [
    //         'user' => $request->user(),
    //     ]);
    // }
    public function edit(Request $request): View
    {
        // جلب بيانات الموظف المرتبطة بالمستخدم الحالي
        $employee = $request->user()->employee;

        return view('profile.edit', [
            'user' => $request->user(),
            'employee' => $employee, // تمرير بيانات الموظف إلى الواجهة
        ]);
    }

    /**
     * Update the user's profile information.
     */
    // public function update(ProfileUpdateRequest $request): RedirectResponse
    // {
    //     $request->user()->fill($request->validated());

    //     if ($request->user()->isDirty('email')) {
    //         $request->user()->email_verified_at = null;
    //     }

    //     $request->user()->save();

    //     return Redirect::route('profile.edit')->with('status', 'profile-updated');
    // }
    // public function update(ProfileUpdateRequest $request): RedirectResponse
    // {
    //     // تحديث بيانات المستخدم (الاسم والبريد الإلكتروني)
    //     $request->user()->fill($request->validated());

    //     if ($request->user()->isDirty('email')) {
    //         $request->user()->email_verified_at = null;
    //     }

    //     $request->user()->save();

    //     // تحديث بيانات الموظف المرتبطة (جديد)
    //     $employee = $request->user()->employee;

    //     if ($employee) { // تأكد من وجود موظف مرتبط
    //         $employeeValidatedData = $request->validate([
    //             'phone_number' => 'nullable|string|max:20',
    //             'address' => 'nullable|string|max:500',
    //             // لا نسمح بتعديل الاسم أو البريد الإلكتروني هنا لتجنب التعارض، يتم تعديلها من بيانات المستخدم أعلاه
    //             // يمكن إضافة حقول أخرى هنا إذا أردت السماح للموظف بتعديلها بنفسه
    //         ]);

    //         // التحقق من أن البريد الإلكتروني للموظف لا يتعارض مع بريد إلكتروني لموظف آخر
    //         // هذا ضروري إذا كان حقل email في جدول employees يجب أن يكون فريداً
    //         $request->validate([
    //             'email' => [
    //                 'required',
    //                 'string',
    //                 'email',
    //                 'max:255',
    //                 Rule::unique('employees')->ignore($employee->id),
    //             ],
    //         ]);
    //         $employeeValidatedData['email'] = $request->email; // تحديث بريد الموظف أيضاً

    //         $employee->update($employeeValidatedData);
    //     }

    //     return Redirect::route('profile.edit')->with('status', 'profile-updated');
    // }

    public function update(ProfileUpdateRequest $request): RedirectResponse // تعود لاستخدام ProfileUpdateRequest
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the employee's profile information (phone_number, address, employee_email).
     */
    public function updateEmployeeProfile(Request $request): RedirectResponse // دالة جديدة لتحديث بيانات الموظف
    {
        $user = $request->user();
        $employee = $user->employee;

        if (!$employee) {
            return Redirect::route('profile.edit')->with('error', __('messages.No employee profile linked.'));
        }

        $employeeValidatedData = $request->validate([
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'employee_email' => [
                'required', // أصبح مطلوباً في النموذج
                'string',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($employee->id),
            ],
        ]);

        $employee->fill([
            'phone_number' => $employeeValidatedData['phone_number'],
            'address' => $employeeValidatedData['address'],
            'email' => $employeeValidatedData['employee_email'],
        ])->save();

        return Redirect::route('profile.edit')->with('status', 'employee-profile-updated'); // رسالة حالة مختلفة
    }

    /**
     * Delete the user's account.
     */
    //     public function destroy(Request $request): RedirectResponse
    //     {
    //         $request->validateWithBag('userDeletion', [
    //             'password' => ['required', 'current_password'],
    //         ]);

    //         $user = $request->user();

    //         Auth::logout();

    //         $user->delete();

    //         $request->session()->invalidate();
    //         $request->session()->regenerateToken();

    //         return Redirect::to('/');
    //     }
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // حذف الموظف المرتبط أيضاً (جديد)
        if ($user->employee) {
            $user->employee->delete();
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
