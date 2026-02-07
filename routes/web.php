<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Public pages
Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/alumni', [PageController::class, 'alumni'])->name('alumni');

// Auth routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
Route::get('/student/login', [AuthController::class, 'showStudentLogin'])->name('student.login');
Route::post('/student/login', [AuthController::class, 'studentLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/student/create', [AdminController::class, 'createStudent'])->name('admin.student.create');
    Route::post('/student/store', [AdminController::class, 'storeStudent'])->name('admin.student.store');
    Route::get('/student/{id}/edit', [AdminController::class, 'editStudent'])->name('admin.student.edit');
    Route::post('/student/{id}/update', [AdminController::class, 'updateStudent'])->name('admin.student.update');
    Route::post('/student/{id}/delete', [AdminController::class, 'deleteStudent'])->name('admin.student.delete');
});

// Student routes
Route::prefix('student')->group(function () {
    Route::get('/dashboard', function () {
        if (!session('student_id')) {
            return redirect()->route('student.login');
        }
        return view('student.dashboard');
    })->name('student.dashboard');
});
