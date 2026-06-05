<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

// Resourceful routes for courses
Route::resource('courses', CourseController::class);

// Redirect singular /course to /courses (convenience)
Route::get('/course', function () {
    return redirect()->route('courses.index');
});
