<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
function login(Request $request)
{
    // 1. Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    // 2. Check credentials
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json([
            "success" => false,
            "message" => "Invalid credentials"
        ], 401);
    }

    // 3. Get user
    $user = Auth::user();

    // 4. Create token
    $token = $user->createToken("MyApp")->plainTextToken;

    // 5. Response
    return response()->json([
        "success" => true,
        "token" => $token,
        "user" => $user,
        "message" => "Login successful"
    ]);
}

function logout(Request $request)
{
    $request->user()->tokens()->delete();

    return response()->json([
        "success" => true,
        "message" => "Logged out successfully"
    ]);
}

function signup(Request $request)
{
    // 1. Validation
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    // 2. Safe user creation
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // 3. Token generation
    $token = $user->createToken("MyApp")->plainTextToken;

    // 4. Response
    return response()->json([
        "success" => true,
        "token" => $token,
        "user" => $user,
        "message" => "User Registered Successfully!"
    ]);
}
}
