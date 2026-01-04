<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HODController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    //return view('welcome');
    return view('auth/login');
});

// Student Routes
Route::get('/register', [StudentController::class, 'create'])->name('student.register.form');
Route::post('/register', [StudentController::class, 'store'])->name('student.register');

// HOD Routes (protected by auth middleware if needed)
Route::get('/hod/dashboard', [HODController::class, 'index'])->name('hod.dashboard');

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Role-based dashboards
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    });
});

Route::middleware(['auth', 'role:hod'])->group(function () {
    Route::get('/hod/dashboard', function () {
        return view('hod.dashboard');
    });
});
