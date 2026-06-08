<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;

Route::get('/', function () {
    return view('welcome');
});

// Public Routes
Route::get('/guest', [AntrianController::class, 'guest']);
Route::post('/guest/daftar', [AntrianController::class, 'daftar']);
Route::get('/guest/tiket/{nomor}', [AntrianController::class, 'tiket']);
Route::get('/papan', [AntrianController::class, 'papan']);

// Admin Routes
Route::get('/admin', [AntrianController::class, 'admin']);
Route::post('/admin/panggil', [AntrianController::class, 'panggil']);
Route::post('/admin/terlambat', [AntrianController::class, 'tandaiTerlambat']);
Route::post('/admin/panggil-terlambat', [AntrianController::class, 'panggilTerlambat']);

// SSE Endpoint
Route::get('/sse/antrian', [AntrianController::class, 'stream']);

// Test/Debug Routes
Route::get('/test/cache', [AntrianController::class, 'testCache']);
Route::get('/papan-simple', [AntrianController::class, 'papanSimple']);
