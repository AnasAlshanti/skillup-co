<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiController::class, 'login']);
Route::get('/courses', [ApiController::class, 'courses']);
Route::get('/courses/{course}', [ApiController::class, 'course']);
Route::get('/verify/{certificate_number}', [ApiController::class, 'verify']);

Route::middleware('jwt')->group(function () {
    Route::get('/me', [ApiController::class, 'me']);
    Route::get('/my-courses', [ApiController::class, 'myCourses']);
});
