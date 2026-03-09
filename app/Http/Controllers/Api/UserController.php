<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);

        // Update name if provided
        if ($request->filled('name')) {
            $user->name = $validated['name'];
        }

        // Update email if provided
        if ($request->filled('email')) {
            $user->email = $validated['email'];
        }

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    // Optional: delete account (if you want to allow it)
    public function destroy()
    {
        $user = Auth::user();
        $user->delete(); // soft delete if you have SoftDeletes on User model

        return response()->json(['message' => 'Account deleted successfully']);
    }
}