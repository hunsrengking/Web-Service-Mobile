<?php

namespace App\Http\Controllers\Auth\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLoginForm()
    {
        return view('auth.index');
    }

    /**
     * Show the form for login a new resource.
     */
public function login(Request $request)
{
    try {
        // Validate input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by username
        $user = User::where('username', $credentials['username'])->first();

        // Check if user exists
        if (!$user) {
            return back()->withErrors([
                'username' => 'Invalid credentials',
            ])->withInput($request->only('username'));
        }

        // Check if account is deleted
        if ($user->is_delete == 1) {
            return back()->withErrors([
                'username' => 'invalid credentials.',
            ])->withInput($request->only('username'));
        }

        // Check if account is locked
        if ($user->is_locked == 1) {
            $lockedTime = $user->locked_at ? $user->locked_at->format('Y-m-d H:i:s') : 'recently';
            return back()->withErrors([
                'username' => 'Your account is locked. Please contact the administrator.',
            ])->withInput($request->only('username'));
        }

        // Attempt authentication
        if (!Auth::attempt($credentials)) {
            // Increment failed login attempts
            $user->increment('failed_login');

            // Lock account if failed attempts reach 3
            if ($user->failed_login >= 3) {
                $user->update([
                    'is_locked' => 1,
                    'locked_at' => now(),
                ]);

                return back()->withErrors([
                    'username' => 'Your account has been locked due to multiple failed attempts.',
                ])->withInput($request->only('username'));
            }

            return back()->withErrors([
                'username' => 'Invalid credentials. Remaining attempts: ' . (3 - $user->failed_login),
            ])->withInput($request->only('username'));
        }

        // Reset failed login counter on successful login
        $user->update([
            'failed_login' => 0,
            'last_login_at' => now(),
            'last_time_password_update' => now(),
        ]);

        // Regenerate session
        $request->session()->regenerate();

        return redirect()->intended('/home');

    } catch (\Exception $e) {
        // Log the error for debugging
        \Log::error('Login error: ' . $e->getMessage());

        return back()->withErrors([
            'username' => 'An unexpected error occurred. Please try again later.',
        ])->withInput($request->only('username'));
    }
}
    /**
     * Store a newly logout resource in storage.
     */
public function logout(Request $request)
{
    Auth::logout();

    // Invalidate the session
    $request->session()->invalidate();

    // Regenerate the CSRF token
    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}
