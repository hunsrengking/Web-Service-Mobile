<?php

namespace App\Http\Controllers\User\Web;

use App\Http\Controllers\Controller;
use App\Mail\NewUserCredentials;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;


class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_delete', 0)->paginate(10);
        return view('users.index', compact('users'));
    }
    public function formcreate()
    {
        $availableRoles = Role::all();
        return view('users.createuser', compact('availableRoles'));
    }
    public function createUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['nullable', 'regex:/^(\+855|0)[1-9][0-9]{7,8}$/'],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'username' => $request->username,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => $request->password,
            'password_decrypt' => $request->password,
            'last_time_password_update' => now(),
            'email_verified_at' => now(),
            'is_delete' => false,
            'is_locked' => false,
            'failed_login' => 0,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }
    public function viewUser($id)
    {
        $user = User::findOrFail($id);
        return view('users.viewuser', compact('user'));
    }
    public function formedite($id)
    {
        $availableRoles = Role::all();
        $user = User::findOrFail($id);
        return view('users.editeuser', compact('user'));
    }
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }
    public function deleteUser($id)
    {
        // Prevent deletion of admin user (ID 1)
        if ($id == 1) {
            return redirect()->route('users.index')
                            ->with('error', 'Cannot delete admin user.');
        }
        $user = User::findOrFail($id);
        $user->update(['is_delete' => 1]);

        return redirect()->route('users.index')
                        ->with('success', 'User deleted successfully.');
    }
    public function changePassword(Request $request, User $user)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'password_decrypt' => $request->new_password,
            'last_time_password_update' => now(),
        ]);

        return redirect()->route('users.view', $user->id)->with('success', 'Password changed successfully.');
    }

}
