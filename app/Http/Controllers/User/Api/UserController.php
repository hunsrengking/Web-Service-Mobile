<?php

namespace App\Http\Controllers\User\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function getAllUser()
    {
        $users = User::where('is_delete', 0)
            ->get()
            ->makeHidden(['password', 'password_decrypt', 'remember_token']);

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }
    public function getUserByID($id)
    {
    $user = User::where('is_delete', 0)
        ->find($id);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $user->makeHidden(['password', 'password_decrypt', 'remember_token'])
    ], 200);
    }
    public function createUser(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'username' => 'required|string|max:255|unique:users',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone' => ['nullable', 'regex:/^(\+855|0)[1-9][0-9]{7,8}$/'],
                'email' => 'required|string|email|max:255|unique:users',
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $userData = [
                'username' => $request->username,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'password_decrypt' => $request->password, // Encrypt instead of plain text
                'last_time_password_update' => now(),
                'email_verified_at' => now(),
                'is_delete' => false,
                'is_locked' => false,
                'failed_login' => 0,
            ];

            $user = User::create($userData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user->makeHidden(['password', 'password_decrypt', 'remember_token'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
    public function userUpdate(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $user = User::where('is_delete', 0)->find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'username' => 'sometimes|required|string|max:255|unique:users,username,'.$id,
                'first_name' => 'sometimes|required|string|max:255',
                'last_name' => 'sometimes|required|string|max:255',
                'phone' => ['sometimes', 'nullable', 'regex:/^(\+855|0)[1-9][0-9]{7,8}$/'],
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,'.$id,
                'password' => ['sometimes', 'required', 'confirmed', Rules\Password::defaults()],
                'is_locked' => 'sometimes|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $updateData = $request->only([
                'username', 'first_name', 'last_name',
                'phone', 'email', 'is_locked'
            ]);

            if ($request->has('password')) {
                $updateData['password'] = Hash::make($request->password);
                $updateData['password_decrypt'] = $request->password;
                $updateData['last_time_password_update'] = now();
                $updateData['email_verified_at'] = now();
            }

            $user->update($updateData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user->makeHidden(['password', 'password_decrypt', 'remember_token'])
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User update failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
    public function userDelete(string $id)
    {
        $user = User::where('is_delete', 0)->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $user->update(['is_delete' => true]);

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ], 200);
    }
}