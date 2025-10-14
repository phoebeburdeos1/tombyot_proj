<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                [
                    'id' => 1,
                    'label' => '2023-2024',
                    'start_date' => '2023-08-15',
                    'end_date' => '2024-05-30',
                    'status' => 'Completed',
                ],
                [
                    'id' => 2,
                    'label' => '2024-2025',
                    'start_date' => '2024-08-15',
                    'end_date' => '2025-05-30',
                    'status' => 'Active',
                ],
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'label' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|string',
        ]);
        return response()->json(['message' => 'Academic year created (stub)', 'data' => $payload], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $payload = $request->only(['label','start_date','end_date','status']);
        return response()->json(['message' => 'Academic year updated (stub)', 'id' => $id, 'data' => $payload]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Academic year archived (stub)', 'id' => $id]);
    }
}
