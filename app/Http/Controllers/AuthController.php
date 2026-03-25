<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}
