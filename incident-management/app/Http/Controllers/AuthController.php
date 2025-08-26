<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


public function register(Request $request)
{
    $validated = $request->validate([
        'user_type' => 'required|string|max:255',
        'first_name' => 'required|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'address' => 'nullable|string',
        'country' => 'nullable|string',
        'state' => 'nullable|string',
        'city' => 'nullable|string',
        'pincode' => 'nullable|string',
        'mobile_code' => 'nullable|string|max:10',
        'mobile_number' => 'nullable|string|max:10',
        'fax' => 'nullable|string|max:50',
        'phone' => 'nullable|string|max:15',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'user_type' => $validated['user_type'],
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'] ?? null,
        'email' => $validated['email'],
        'address' => $validated['address'] ?? null,
        'country' => $validated['country'] ?? null,
        'state' => $validated['state'] ?? null,
        'city' => $validated['city'] ?? null,
        'pincode' => $validated['pincode'] ?? null,
        'mobile_code' => $validated['mobile_code'] ?? null,
        'mobile_number' => $validated['mobile_number'] ?? null,
        'fax' => $validated['fax'] ?? null,
        'phone' => $validated['phone'] ?? null,
        'password' => Hash::make($validated['password']),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ]);
}



     // Login User
   public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('MyAppToken')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'user' => $user,
        ]);
    }

   // Current logged-in user
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

}
