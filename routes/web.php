<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\AuthController;

// Show Forms
// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// // Process Forms
// Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);

// // Logout
// Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// // Auth routes
use App\Http\Controllers\CourseController;

// // Courses CRUD
Route::resource('courses', CourseController::class);

// use App\Http\Controllers\DashboardController;

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

use App\Http\Controllers\DashboardController;

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Route (Protected)
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

use App\Http\Controllers\EnrollmentController;

Route::middleware('auth')->group(function(){
    // Student enroll/unenroll
    Route::post('courses/{course}/enroll', [EnrollmentController::class,'store'])->name('courses.enroll');
    Route::delete('courses/{course}/unenroll', [EnrollmentController::class,'destroy'])->name('courses.unenroll');

    // Student: my enrollments
    Route::get('my-enrollments', [EnrollmentController::class,'myEnrollments'])->name('enrollments.my');

    // Instructor: students list for a course
    Route::get('courses/{course}/students', [EnrollmentController::class,'students'])->name('courses.students');
});
