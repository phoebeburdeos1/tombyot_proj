<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Student;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $status = $request->query('status');
        $course = $request->query('course');

        $query = Student::query();
        if ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('student_id', 'like', "%$q%")
                   ->orWhere('full_name', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%");
            });
        }
        if ($status) $query->where('status', $status);
        if ($course) $query->where('course_code', $course);

        $items = $query->orderBy('id', 'desc')->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'student_id' => $s->student_id,
                'full_name' => $s->full_name,
                'email' => $s->email,
                'course' => $s->course_code,
                'status' => $s->status,
            ];
        });

        return response()->json(['data' => $items, 'meta' => ['total' => $items->count()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'full_name' => 'required|string',
            'sex' => 'required|string',
            'birthdate' => 'nullable|date',
            'email' => 'required|email|unique:students,email',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'course' => 'required|string',
            'department' => 'nullable|string',
            'academic_year' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $student = new Student();
        $student->student_id = (string) (23000 + (Student::max('id') + 1));
        $student->full_name = $payload['full_name'];
        $student->sex = $payload['sex'];
        $student->birthdate = $payload['birthdate'] ?? null;
        $student->email = $payload['email'];
        $student->contact_number = $payload['contact_number'] ?? null;
        $student->address = $payload['address'] ?? null;
        $student->course_code = $payload['course'];
        $student->department_code = $payload['department'] ?? null;
        $student->academic_year = $payload['academic_year'] ?? null;
        $student->status = $payload['status'] ?? 'Active';
        $student->save();

        return response()->json(['message' => 'Student created', 'data' => $student], 201);
    }

    public function show(int $id): JsonResponse
    {
        $row = Student::find($id);
        if (!$row) return response()->json(['message' => 'Not found'], 404);
        return response()->json($row);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $payload = $request->validate([
            'full_name' => 'sometimes|string',
            'sex' => 'sometimes|string',
            'birthdate' => 'sometimes|date|nullable',
            'email' => 'sometimes|email|unique:students,email,'.$id,
            'contact_number' => 'sometimes|string|nullable',
            'address' => 'sometimes|string|nullable',
            'course' => 'sometimes|string',
            'department' => 'sometimes|string|nullable',
            'academic_year' => 'sometimes|string|nullable',
            'status' => 'sometimes|string|nullable',
        ]);

        $s = Student::findOrFail($id);
        $s->fill([
            'full_name' => $payload['full_name'] ?? $s->full_name,
            'sex' => $payload['sex'] ?? $s->sex,
            'birthdate' => $payload['birthdate'] ?? $s->birthdate,
            'email' => $payload['email'] ?? $s->email,
            'contact_number' => $payload['contact_number'] ?? $s->contact_number,
            'address' => $payload['address'] ?? $s->address,
            'course_code' => $payload['course'] ?? $s->course_code,
            'department_code' => $payload['department'] ?? $s->department_code,
            'academic_year' => $payload['academic_year'] ?? $s->academic_year,
            'status' => $payload['status'] ?? $s->status,
        ]);
        $s->save();

        return response()->json(['message' => 'Student updated', 'id' => $id, 'data' => $s]);
    }

    public function destroy(int $id): JsonResponse
    {
        $s = Student::findOrFail($id);
        $s->delete();
        return response()->json(['message' => 'Student archived']);
    }

    public function archived(Request $request): JsonResponse
    {
        $items = Student::onlyTrashed()->orderBy('id','desc')->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'student_id' => $s->student_id,
                'full_name' => $s->full_name,
                'email' => $s->email,
                'course' => $s->course_code,
                'status' => $s->status,
                'deleted_at' => $s->deleted_at,
            ];
        });
        return response()->json(['data' => $items, 'meta' => ['total' => $items->count()]]);
    }

    public function restore(int $id): JsonResponse
    {
        $s = Student::onlyTrashed()->findOrFail($id);
        $s->restore();
        return response()->json(['message' => 'Student restored']);
    }
}
