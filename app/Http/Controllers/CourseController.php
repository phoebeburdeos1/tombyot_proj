<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $department = $request->query('department');
        $query = Course::query();
        if ($q) {
            $query->where(function($qq) use ($q){
                $qq->where('code','like',"%$q%")
                   ->orWhere('name','like',"%$q%")
                   ->orWhere('department_code','like',"%$q%");
            });
        }
        if ($department) $query->where('department_code',$department);
        $items = $query->orderBy('department_code')->orderBy('name')->get();
        return response()->json(['data'=>$items,'meta'=>['total'=>$items->count()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:32|unique:courses,code',
            'name' => 'required|string',
            'department_code' => 'required|string|exists:departments,code',
        ]);
        $row = Course::create($data);
        return response()->json(['message'=>'Course created','data'=>$row],201);
    }

    public function show(int $id): JsonResponse
    {
        $row = Course::find($id);
        return $row ? response()->json($row) : response()->json(['message'=>'Not found'],404);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $row = Course::findOrFail($id);
        $data = $request->validate([
            'code' => 'sometimes|string|max:32|unique:courses,code,'.$id,
            'name' => 'sometimes|string',
            'department_code' => 'sometimes|string|exists:departments,code',
        ]);
        $row->fill($data)->save();
        return response()->json(['message'=>'Course updated','data'=>$row]);
    }

    public function destroy(int $id): JsonResponse
    {
        Course::where('id',$id)->delete();
        return response()->json(['message'=>'Course deleted']);
    }
}
