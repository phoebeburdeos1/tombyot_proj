<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (no Blade): serve static files for GET, keep POST handlers
Route::get('/login', function () { return response()->file(public_path('login.html')); })->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
// Registration (admin-only): static page for GET, keep POST handler
Route::get('/register', function () { return response()->file(public_path('register.html')); })->name('register.create');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin dashboard only (protected by admin guard) - serve static file from public/
Route::middleware('auth:admin')->get('/admin', function () {
    return response()->file(public_path('admin.html'));
})->name('admin.dashboard');

// Admin subpages (protected) - serve static HTML files from public/
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/students', fn() => response()->file(public_path('admin-students.html')));
    Route::get('/admin/faculty', fn() => response()->file(public_path('admin-faculty.html')));
    Route::get('/admin/report', fn() => response()->file(public_path('admin-report.html')));
    Route::get('/admin/settings', fn() => response()->file(public_path('admin-settings.html')));
});

// Admin dashboard JSON data (protected)
Route::middleware('auth:admin')->get('/admin/overview.json', function () {
    $admin = auth('admin')->user();

    $safeCount = function (string $table) {
        try {
            return Schema::hasTable($table) ? DB::table($table)->count() : null;
        } catch (\Throwable $e) { return null; }
    };

    // Attempt to read from common table names if they exist
    $studentsCount    = $safeCount('students');
    $facultyCount     = Schema::hasTable('faculty') ? $safeCount('faculty') : (Schema::hasTable('instructors') ? $safeCount('instructors') : null);
    $coursesCount     = $safeCount('courses');
    $departmentsCount = $safeCount('departments');

    $activeUsers = (is_null($studentsCount) && is_null($facultyCount))
        ? null
        : (int) ($studentsCount ?? 0) + (int) ($facultyCount ?? 0);

    return response()->json([
        'admin' => [
            'firstname' => $admin->firstname ?? null,
            'lastname'  => $admin->lastname ?? null,
            'email'     => $admin->email ?? null,
        ],
        'studentsCount'    => $studentsCount,
        'facultyCount'     => $facultyCount,
        'coursesCount'     => $coursesCount,
        'departmentsCount' => $departmentsCount,
        'activeUsers'      => $activeUsers,
    ]);
});

// CSRF token endpoint for JS clients (public, web middleware already sets token cookie)
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

Route::resource('profiles', ProfileController::class);

// Mirror admin APIs under web session to avoid auth redirects when using cookies
Route::prefix('api')->middleware(['web','auth:admin'])->group(function () {
    // Students
    Route::apiResource('students', StudentController::class);
    Route::get('students-archived', [StudentController::class, 'archived']);
    Route::post('students/{id}/restore', [StudentController::class, 'restore']);

    // Faculty
    Route::apiResource('faculty', FacultyController::class);
    Route::get('faculty-archived', [FacultyController::class, 'archived']);
    Route::post('faculty/{id}/restore', [FacultyController::class, 'restore']);

    // Departments & Courses
    Route::apiResource('departments', DepartmentController::class);
    Route::apiResource('courses', CourseController::class);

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

    // Metadata
    Route::get('meta/courses', [MetadataController::class, 'courses']);
    Route::get('meta/departments', [MetadataController::class, 'departments']);
    Route::get('meta/sexes', [MetadataController::class, 'sexes']);
    Route::get('meta/positions', [MetadataController::class, 'positions']);

    // Admin profile & security
    Route::get('admin/profile', [AdminController::class, 'profile']);
    Route::put('admin/profile', [AdminController::class, 'updateProfile']);
    Route::post('admin/change-password', [AdminController::class, 'changePassword']);
});
