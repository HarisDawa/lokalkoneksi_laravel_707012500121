<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// Endpoint autentikasi publik
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Endpoint publik kategori & pesanan
Route::get('/kategoris', [KategoriController::class, 'index']);
Route::get('/kategoris/{id}', [KategoriController::class, 'show']);
Route::get('/pesanans', [PesananController::class, 'index']);
Route::get('/pesanans/{id}', [PesananController::class, 'show']);
Route::get('/pesanans/{id}/foto', [PesananController::class, 'foto']);

// Endpoint yang wajib menyertakan Bearer Token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::post('/kategoris', [KategoriController::class, 'store']);
    Route::delete('/kategoris/{id}', [KategoriController::class, 'destroy']);

    Route::post('/pesanans', [PesananController::class, 'store']);
    Route::patch('/pesanans/{id}', [PesananController::class, 'update']);
    Route::delete('/pesanans/{id}', [PesananController::class, 'destroy']);
});
