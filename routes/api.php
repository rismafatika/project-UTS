<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;

// Rute publik (Login & Register) - Tidak perlu token
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute terproteksi (Harus pakai token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Ini otomatis membuat endpoint CRUD untuk students
    // GET /api/students
    // POST /api/students
    // GET /api/students/{id}
    // PATCH /api/students/{id}
    // DELETE /api/students/{id}
    Route::apiResource('students', StudentController::class);
});