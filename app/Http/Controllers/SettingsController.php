<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'system_name' => 'Fenkable University Management System',
            'timezone' => 'Asia/Shanghai',
            'date_format' => 'MM/DD/YY',
            'default_language' => 'English',
            'contact_phone' => '+63 964 988 7606',
            'contact_email' => 'admin@funiversity.edu',
            'system_description' => 'Comprehensive academic management platform for students, faculty, and administration.',
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        // Stub: accept payload and echo back; real impl would persist to DB
        $payload = $request->only([
            'system_name','timezone','date_format','default_language',
            'contact_phone','contact_email','system_description'
        ]);
        return response()->json(['message' => 'Settings updated (stub)', 'data' => $payload]);
    }
}
