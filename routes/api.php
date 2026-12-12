<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

// Endpoint Master Data Klinik Utama Astina
Route::get('/dokter', [ApiController::class, 'getDokter']);
Route::get('/layanan', [ApiController::class, 'getLayanan']);
Route::get('/templates', [ApiController::class, 'getTemplates']);

// Endpoint CRUD Reservasi Pasien
Route::get('/reservasi', [ApiController::class, 'getReservasi']);
Route::post('/reservasi', [ApiController::class, 'storeReservasi']);
Route::put('/reservasi/{id}', [ApiController::class, 'updateReservasi']);
Route::delete('/reservasi/{id}', [ApiController::class, 'destroyReservasi']);