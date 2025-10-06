<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Mirror of /admin/overview.json (short version), still session-auth via web middleware
Route::middleware(['web','auth:admin'])->get('/admin/overview', function () {
    $a = auth('admin')->user();
    $c = function ($t) { try { return Schema::hasTable($t) ? DB::table($t)->count() : null; } catch (\Throwable $e) { return null; } };
    $students = $c('students');
    $faculty  = Schema::hasTable('faculty') ? $c('faculty') : (Schema::hasTable('instructors') ? $c('instructors') : null);
    $data = [
        'admin' => ['firstname'=>$a->firstname??null,'lastname'=>$a->lastname??null,'email'=>$a->email??null],
        'studentsCount'=>$students,
        'facultyCount'=>$faculty,
        'coursesCount'=>$c('courses'),
        'departmentsCount'=>$c('departments'),
    ];
    $data['activeUsers'] = (is_null($data['studentsCount']) && is_null($data['facultyCount'])) ? null : (int)($data['studentsCount']??0)+(int)($data['facultyCount']??0);
    return response()->json($data);
});
