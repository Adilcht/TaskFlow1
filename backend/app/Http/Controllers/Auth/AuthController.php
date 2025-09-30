<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 🟢 Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->addRole('user');
        return response()->json([
            'message' => 'User registered successfully!',
            'user' => $user
        ], 201);
    }

    // 🟢 Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // load roles connecterusers table with roles table 
         $user->load('roles');

        // create token aafter login
        $token = $user->createToken('auth_token')->plainTextToken;

    

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $token,
        ]);
    }

    // 🟢 Logout
    public function logout(Request $request)
    {
        // إذا كاين عندك tokens مع Sanctum أو Passport تقدر تمسحهم هنا
        return response()->json([
            'message' => 'Logout successful'
        ]);
    }
}
