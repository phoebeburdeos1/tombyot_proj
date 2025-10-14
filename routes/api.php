<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\AdminController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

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

// Protected admin API for UI screens
Route::middleware(['web','auth:admin'])->group(function () {
    // Students CRUD (stubbed)
    Route::apiResource('students', StudentController::class);
    Route::get('students-archived', [StudentController::class, 'archived']);
    Route::post('students/{id}/restore', [StudentController::class, 'restore']);

    // Faculty CRUD (stubbed)
    Route::apiResource('faculty', FacultyController::class);

    // Settings
    Route::get('settings', [SettingsController::class, 'show']);
    Route::put('settings', [SettingsController::class, 'update']);

    // Reports
    Route::post('reports/generate', [ReportController::class, 'generate']);

    // Academic Years
    Route::get('academic-years', [AcademicYearController::class, 'index']);
    Route::post('academic-years', [AcademicYearController::class, 'store']);
    Route::put('academic-years/{id}', [AcademicYearController::class, 'update']);
    Route::delete('academic-years/{id}', [AcademicYearController::class, 'destroy']);

    // Metadata for dropdowns
    Route::get('meta/courses', [MetadataController::class, 'courses']);
    Route::get('meta/departments', [MetadataController::class, 'departments']);
    Route::get('meta/sexes', [MetadataController::class, 'sexes']);
    Route::get('meta/positions', [MetadataController::class, 'positions']);

    // Admin profile & security
    Route::get('admin/profile', [AdminController::class, 'profile']);
    Route::put('admin/profile', [AdminController::class, 'updateProfile']);
    Route::post('admin/change-password', [AdminController::class, 'changePassword']);
});
