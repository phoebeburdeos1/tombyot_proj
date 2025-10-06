<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Admin-only registration
        $validated = $request->validate([
            'user_id'   => 'required|string|max:255|unique:admin,user_id',
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:admin,email',
            'password'  => 'required|string|min:6',
        ]);

        $data = [
            'user_id'   => $validated['user_id'],
            'firstname' => $validated['firstname'],
            'lastname'  => $validated['lastname'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
        ];

        Admin::create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Admin registered successfully.']);
        }
        return redirect()->back()->with('success', 'Admin registered successfully.');
    }
}
