<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::patch('courses/{course}/status', [CourseController::class, 'toggleStatus'])->name('courses.toggle-status');
Route::resource('courses', CourseController::class);
Route::resource('students', StudentController::class);
