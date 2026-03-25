<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
{
    if (Auth::attempt($request->only('email', 'password'))) {

        $user = Auth::user();

        $redirect = $user->role === 'admin'
            ? '/admin/dashboard'
            : '/dashboard';

        return response()->json([
            'status' => true,
            'redirect' => $redirect
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Invalid credentials'
    ]);
}
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json(['status' => true]);
}
public function showLogin()
{
    return view('auth.login');
}

public function showRegister()
{
    return view('auth.register');
}


public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'employee', 
        'status' => 'active'
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Registration successful'
    ]);
}
}
