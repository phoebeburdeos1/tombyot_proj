<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function profile(): JsonResponse
    {
        $a = auth('admin')->user();
        return response()->json([
            'id' => $a->id ?? 1,
            'firstname' => $a->firstname ?? 'Raven',
            'lastname' => $a->lastname ?? 'Greg',
            'email' => $a->email ?? 'raven@urios.edu.ph',
            'phone' => $a->phone ?? '09659956798',
            'created_at' => $a->created_at ?? '2019-07-12',
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $payload = $request->only(['firstname','lastname','email','phone']);
        return response()->json(['message' => 'Profile updated (stub)', 'data' => $payload]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        return response()->json(['message' => 'Password updated (stub). Updating password will sign you out of active sessions.']);
    }
}
