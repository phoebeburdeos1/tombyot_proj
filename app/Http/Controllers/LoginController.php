<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'user_id' => 'required|string',
            'password' => 'required|string',
        ]);

        // Authenticate only via the admin guard
        if (Auth::guard('admin')->attempt(['user_id' => $credentials['user_id'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('admin.dashboard')]);
            }
            return redirect()->route('admin.dashboard');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invalid credentials.',
                'errors' => ['user_id' => ['Invalid credentials.']]
            ], 422);
        }
        return back()->withErrors([
            'user_id' => 'Invalid credentials.',
        ])->onlyInput('user_id');
    }

    public function logout(Request $request)
    {
        // Logout only from the admin guard (the only guard in use)
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('login')]);
        }
        return redirect()->route('login');
    }
}
