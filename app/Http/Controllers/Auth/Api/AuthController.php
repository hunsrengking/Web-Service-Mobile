<?php

namespace App\Http\Controllers\Auth\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
/**
     * Handle an API login request
     */
    public function login(Request $request)
    {
        try {
            // Validate input
            $validator = Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Find user by username
            $user = User::where('username', $request->username)->first();

            // Check if user exists
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Check if account is deleted
            if ($user->is_delete == 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This account has been deleted'
                ], 403);
            }

            // Check if account is locked
            if ($user->is_locked == 1) {
                $lockedTime = $user->locked_at ? $user->locked_at->format('Y-m-d H:i:s') : 'recently';
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is locked. Please contact the administrator.'
                ], 403);
            }

            // Attempt authentication
            if (!Auth::attempt($request->only('username', 'password'))) {
                // Increment failed login attempts
                $user->increment('failed_login');

                // Lock account if failed attempts reach 3
                if ($user->failed_login >= 3) {
                    $user->update([
                        'is_locked' => 1,
                        'locked_at' => now(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Your account has been locked due to multiple failed attempts.'
                    ], 403);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials. Remaining attempts: ' . (3 - $user->failed_login)
                ], 401);
            }

            // Reset failed login counter on successful login
            $user->update([
                'failed_login' => 0,
                'last_login_at' => now(),
                'last_time_password_update' => now(),
            ]);

            // Create API token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('API Login error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again later.'
            ], 500);
        }
    }

    /**
     * Handle an API logout request
     */
    public function logout(Request $request)
    {
        try {
            // Revoke current user token
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Successfully logged out'
            ]);

        } catch (\Exception $e) {
            // Log the error if something goes wrong
            \Log::error('API Logout error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during logout'
            ], 500);
        }
    }

    /**
     * Get authenticated user details
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}