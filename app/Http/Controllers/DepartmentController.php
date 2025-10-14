<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $query = Department::query();
        if ($q) {
            $query->where(function($qq) use ($q){
                $qq->where('code','like',"%$q%")->orWhere('name','like',"%$q%");
            });
        }
        $items = $query->orderBy('code')->get();
        return response()->json(['data'=>$items,'meta'=>['total'=>$items->count()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:32|unique:departments,code',
            'name' => 'required|string',
        ]);
        $row = Department::create($data);
        return response()->json(['message'=>'Department created','data'=>$row],201);
    }

    public function show(int $id): JsonResponse
    {
        $row = Department::find($id);
        return $row ? response()->json($row) : response()->json(['message'=>'Not found'],404);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $row = Department::findOrFail($id);
        $data = $request->validate([
            'code' => 'sometimes|string|max:32|unique:departments,code,'.$id,
            'name' => 'sometimes|string',
        ]);
        $row->fill($data)->save();
        return response()->json(['message'=>'Department updated','data'=>$row]);
    }

    public function destroy(int $id): JsonResponse
    {
        Department::where('id',$id)->delete();
        return response()->json(['message'=>'Department deleted']);
    }
}
