<?php
namespace App\Http\Controllers;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        Gate::authorize('manage users and roles');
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
            'role' => 'required|exists:roles,name',
        ]);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        $user->syncRoles([$request->role]);
        return redirect()->route('users.index')
            ->with('success', __('messages.User updated successfully.'));
    }
    /**
     * Remove the specified user from storage.
     * (يمكن إضافة هذه الدالة لاحقاً بحذر شديد)
     */
}
