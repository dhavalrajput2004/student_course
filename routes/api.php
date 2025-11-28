<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\StudentController;

Route::middleware(['api'])->prefix('v1')->group(function () {
    Route::apiResource('courses', CourseController::class);
    Route::apiResource('students', StudentController::class);
    //Route::post('/student/{studentId}/add-courses', [StudentController::class, 'addStudentToCourses']);
});