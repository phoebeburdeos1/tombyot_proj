<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Faculty;

class FacultyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $status = $request->query('status');
        $department = $request->query('department');

        $query = Faculty::query();
        if ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('faculty_id','like',"%$q%")
                   ->orWhere('full_name','like',"%$q%")
                   ->orWhere('email','like',"%$q%");
            });
        }
        if ($status) $query->where('status',$status);
        if ($department) $query->where('department_code',$department);

        $items = $query->orderBy('id','desc')->get()->map(function($f){
            return [
                'id' => $f->id,
                'faculty_id' => $f->faculty_id,
                'full_name' => $f->full_name,
                'email' => $f->email,
                'department' => $f->department_code,
                'position' => $f->position,
                'status' => $f->status,
            ];
        });
        return response()->json(['data'=>$items,'meta'=>['total'=>$items->count()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'full_name' => 'required|string',
            'sex' => 'nullable|string',
            'email' => 'required|email|unique:faculty,email',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'position' => 'required|string',
            'department' => 'required|string',
            'academic_year' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        $f = new Faculty();
        $f->faculty_id = (string)(120000 + (Faculty::max('id') + 1));
        $f->full_name = $payload['full_name'];
        $f->sex = $payload['sex'] ?? null;
        $f->email = $payload['email'];
        $f->contact_number = $payload['contact_number'] ?? null;
        $f->address = $payload['address'] ?? null;
        $f->position = $payload['position'];
        $f->department_code = $payload['department'];
        $f->academic_year = $payload['academic_year'] ?? null;
        $f->status = $payload['status'] ?? 'Active';
        $f->save();
        return response()->json(['message'=>'Faculty created','data'=>$f],201);
    }

    public function show(int $id): JsonResponse
    {
        $row = Faculty::find($id);
        if(!$row) return response()->json(['message'=>'Not found'],404);
        return response()->json($row);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $payload = $request->validate([
            'full_name' => 'sometimes|string',
            'sex' => 'sometimes|string|nullable',
            'email' => 'sometimes|email|unique:faculty,email,'.$id,
            'contact_number' => 'sometimes|string|nullable',
            'address' => 'sometimes|string|nullable',
            'position' => 'sometimes|string',
            'department' => 'sometimes|string',
            'academic_year' => 'sometimes|string|nullable',
            'status' => 'sometimes|string|nullable',
        ]);
        $f = Faculty::findOrFail($id);
        $f->fill([
            'full_name' => $payload['full_name'] ?? $f->full_name,
            'sex' => $payload['sex'] ?? $f->sex,
            'email' => $payload['email'] ?? $f->email,
            'contact_number' => $payload['contact_number'] ?? $f->contact_number,
            'address' => $payload['address'] ?? $f->address,
            'position' => $payload['position'] ?? $f->position,
            'department_code' => $payload['department'] ?? $f->department_code,
            'academic_year' => $payload['academic_year'] ?? $f->academic_year,
            'status' => $payload['status'] ?? $f->status,
        ]);
        $f->save();
        return response()->json(['message'=>'Faculty updated','data'=>$f]);
    }

    public function destroy(int $id): JsonResponse
    {
        $f = Faculty::findOrFail($id);
        $f->delete();
        return response()->json(['message'=>'Faculty archived']);
    }

    public function archived(Request $request): JsonResponse
    {
        $rows = Faculty::onlyTrashed()->orderBy('id','desc')->get()->map(function($f){
            return [
                'id'=>$f->id,
                'faculty_id'=>$f->faculty_id,
                'full_name'=>$f->full_name,
                'email'=>$f->email,
                'department'=>$f->department_code,
                'position'=>$f->position,
                'deleted_at'=>$f->deleted_at,
            ];
        });
        return response()->json(['data'=>$rows,'meta'=>['total'=>$rows->count()]]);
    }

    public function restore(int $id): JsonResponse
    {
        $f = Faculty::onlyTrashed()->findOrFail($id);
        $f->restore();
        return response()->json(['message'=>'Faculty restored']);
    }
}
