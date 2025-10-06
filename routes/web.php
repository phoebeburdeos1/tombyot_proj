<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
