<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

// Students
Route::get('students', 'App\\Http\\Controllers\\StudentController@index')
    ->name('students.index');

Route::resource('students', 'App\\Http\\Controllers\\StudentController');
Route::get('students/{student}/courses', 'App\\Http\\Controllers\\StudentController@courses')
    ->name('students.courses');


// Courses
Route::resource('courses', 'App\\Http\\Controllers\\CourseController');
