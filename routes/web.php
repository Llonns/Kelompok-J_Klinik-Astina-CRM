<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CrmTemplateController;

// Halaman Publik (Form Pendaftaran Pasien Mandiri & Terima Kasih)
Route::get('/', [PublicController::class, 'index'])->name('pendaftaran.form');
Route::post('/daftar', [PublicController::class, 'store'])->name('pendaftaran.store');
Route::get('/terima-kasih', [PublicController::class, 'thanks'])->name('pendaftaran.thanks');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua Route di Bawah Ini Wajib Login Admin
Route::middleware('auth')->group(function () {

    // Halaman Admin 
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/verifikasi', [AdminController::class, 'verifikasi'])->name('admin.verifikasi');
        Route::post('/verifikasi/{id}', [AdminController::class, 'konfirmasiPasien'])->name('admin.verifikasi.konfirmasi');

        Route::get('/jadwal-kontrol', [AdminController::class, 'jadwalKontrol'])->name('admin.kontrol');
        Route::get('/follow-up', [AdminController::class, 'followUp'])->name('admin.followup');
        Route::get('/data-pasien', [AdminController::class, 'dataPasien'])->name('admin.pasien');
        Route::post('/tambah-pasien', [AdminController::class, 'tambahPasien'])->name('admin.pasien.store');

        // Update & Delete Data Pasien
        Route::put('/pasien/{id}', [AdminController::class, 'updatePasien'])->name('admin.pasien.update');
        Route::delete('/pasien/{id}', [AdminController::class, 'deletePasien'])->name('admin.pasien.delete');

        // Endpoint WhatsApp CRM One-Click (AJAX dari Pop-up)
        Route::post('/crm/send-wa', [CrmController::class, 'sendWhatsapp'])->name('admin.crm.send');
    });

    // CRUD Data Dokter 
    Route::get('/dokter', [DoctorController::class, 'index'])->name('admin.dokter.index');
    Route::post('/dokter', [DoctorController::class, 'store'])->name('admin.dokter.store');
    Route::put('/dokter/{id}', [DoctorController::class, 'update'])->name('admin.dokter.update');
    Route::delete('/dokter/{id}', [DoctorController::class, 'destroy'])->name('admin.dokter.destroy');

    // CRUD Data Layanan 
    Route::get('/layanan', [ServiceController::class, 'index'])->name('admin.layanan.index');
    Route::post('/layanan', [ServiceController::class, 'store'])->name('admin.layanan.store');
    Route::put('/layanan/{id}', [ServiceController::class, 'update'])->name('admin.layanan.update');
    Route::delete('/layanan/{id}', [ServiceController::class, 'destroy'])->name('admin.layanan.destroy');

    // CRUD Template Pesan WhatsApp CRM 
    Route::get('/template-crm', [CrmTemplateController::class, 'index'])->name('admin.template.index');
    Route::post('/template-crm', [CrmTemplateController::class, 'store'])->name('admin.template.store');
    Route::put('/template-crm/{id}', [CrmTemplateController::class, 'update'])->name('admin.template.update');
    Route::delete('/template-crm/{id}', [CrmTemplateController::class, 'destroy'])->name('admin.template.destroy');
});