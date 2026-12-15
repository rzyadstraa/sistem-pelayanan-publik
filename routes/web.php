<?php

use Illuminate\Support\Facades\Route;

// DOKUMEN (bersama admin & warga)
use App\Http\Controllers\DocumentFileController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationProcessController;
use App\Http\Controllers\Admin\UploadController as AdminUploadController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ServiceManagementController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\StaffProfileController;

// WARGA CONTROLLERS
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\ApplicationController as WargaApplicationController;
use App\Http\Controllers\Warga\ScheduleController as WargaScheduleController;
use App\Http\Controllers\Warga\DownloadController;
use App\Http\Controllers\Warga\ReviewController as WargaReviewController;
use App\Http\Controllers\Warga\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (landing page) dengan daftar layanan dari database
Route::get('/', fn () => view('landing', [
    'services' => rescue(fn () => \App\Models\Service::orderBy('id')->get(), collect(), false),
]))->name('home');

// ========================================================================
// GRUP RUTE UNTUK ADMIN
// ========================================================================
Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Permohonan
        Route::get('/applications/incoming', [ApplicationProcessController::class, 'incoming'])->name('applications.incoming');
        Route::get('/applications/processing', [ApplicationProcessController::class, 'processing'])->name('applications.processing');
        Route::post('/applications/{application}/approve', [ApplicationProcessController::class, 'approve'])->name('applications.approve');
        Route::post('/applications/{application}/reject', [ApplicationProcessController::class, 'reject'])->name('applications.reject');
        Route::post('/applications/{application}/complete', [ApplicationProcessController::class, 'complete'])->name('applications.complete');

        // Upload Hasil
        Route::get('/uploads', [AdminUploadController::class, 'index'])->name('uploads.index');
        Route::post('/uploads', [AdminUploadController::class, 'store'])->name('uploads.store');
        Route::delete('/uploads/{doc}', [AdminUploadController::class, 'destroy'])->name('uploads.destroy');

        // Ulasan Warga
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');

        // Jadwal Layanan
        Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [AdminScheduleController::class, 'store'])->name('schedules.store');
        Route::put('/schedules/{schedule}', [AdminScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [AdminScheduleController::class, 'destroy'])->name('schedules.destroy');

        // Kelola Jenis Layanan
        Route::resource('services', ServiceManagementController::class)->except(['show']);

        // Profil Petugas (Admin)
        Route::get('/profile', [StaffProfileController::class, 'index'])->name('profile');
        Route::post('/profile', [StaffProfileController::class, 'update'])->name('profile.update');


    });

// ========================================================================
// GRUP RUTE UNTUK WARGA
// ========================================================================
Route::middleware(['auth', 'role:WARGA'])
    ->prefix('warga')
    ->name('warga.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');

        // Permohonan
        Route::get('/applications', [WargaApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/create', [WargaApplicationController::class, 'create'])->name('applications.create');
        Route::post('/applications', [WargaApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications/{application}', [WargaApplicationController::class, 'show'])->name('applications.show');
        Route::delete('/applications/{application}', [WargaApplicationController::class, 'destroy'])
        ->name('applications.destroy');


        // Jadwal
        Route::get('/schedules', [WargaScheduleController::class, 'index'])->name('schedules.index');

        // Download
        Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
        Route::get('/downloads/{document}', [DownloadController::class, 'download'])->name('downloads.download');

        // Ulasan
        Route::get('/reviews', [WargaReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [WargaReviewController::class, 'store'])->name('reviews.store');

        // Kontak
        Route::get('/contact', [ContactController::class, 'index'])->name('contact');

        Route::get('/profile', [\App\Http\Controllers\Warga\ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [\App\Http\Controllers\Warga\ProfileController::class, 'update'])->name('profile.update');

    });

// ========================================================================
// RUTE BERSAMA (ADMIN & WARGA) & AUTENTIKASI
// ========================================================================
Route::middleware('auth')->group(function () {
    // Dokumen warga (privat): hanya admin atau pemilik permohonan
    Route::get('/files/application-documents/{document}', [DocumentFileController::class, 'application'])->name('files.application');
    Route::get('/files/output-documents/{document}', [DocumentFileController::class, 'output'])->name('files.output');
});

// Autentikasi: daftar, masuk, keluar
require __DIR__ . '/auth.php';
