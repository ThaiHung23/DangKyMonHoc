<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Students
Route::resource('students', StudentController::class)
     ->only(['index', 'create', 'store']);

// Courses
Route::resource('courses', CourseController::class)
     ->only(['index', 'create', 'store']);

// Enrollments
Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
Route::delete('/enrollments/{student}/{course}', [EnrollmentController::class, 'destroy'])
     ->name('enrollments.destroy');