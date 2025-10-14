<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'reportType' => 'required|string',
            'department' => 'nullable|string',
            'course' => 'nullable|string',
        ]);

        // Stub response mimicking a generation task
        return response()->json([
            'message' => 'Report generated (stub)',
            'params' => $payload,
            'documentUrl' => url('/storage/reports/sample.pdf'),
        ]);
    }
}
