<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IntegrationController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Required API Endpoints
Route::get('/system/message', [IntegrationController::class, 'systemMessage']);
Route::get('/students', [IntegrationController::class, 'getStudents']);
Route::get('/students/{id}/grades', [IntegrationController::class, 'getStudentGrades']);

// Secure endpoint with middleware
Route::get('/secure/students', [IntegrationController::class, 'secureStudents'])
    ->middleware('check.key');
