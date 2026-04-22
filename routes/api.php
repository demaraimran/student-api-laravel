<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\AuthController;

// ==========================================
// JALUR PUBLIK (Tidak perlu Token)
// ==========================================
// Siapapun bisa akses ini untuk daftar admin dan ambil token (login)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// ==========================================
// JALUR TERKUNCI (Wajib pakai Token)
// ==========================================
// Middleware 'auth:api' ini adalah gemboknya.
// Tanpa token di Postman, user akan ditolak masuk ke area mahasiswa ini.
Route::middleware('auth:api')->group(function () {
    Route::apiResource('students', StudentController::class);
});
