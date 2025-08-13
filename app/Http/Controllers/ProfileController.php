<?php
namespace App\Http\Controllers;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $employee = $request->user()->employee;
        return view('profile.edit', [
            'user' => $request->user(),
            'employee' => $employee,
        ]);
    }
    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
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
    public function updateEmployeeProfile(Request $request): RedirectResponse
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
                'required',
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
        return Redirect::route('profile.edit')->with('status', 'employee-profile-updated');
    }
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);
        $user = $request->user();
        Auth::logout();
        if ($user->employee) {
            $user->employee->delete();
        }
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }
}
