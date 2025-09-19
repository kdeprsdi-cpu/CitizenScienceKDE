<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ObservationController; // tambahkan ini
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // tambahkan route resource Observations di sini
    Route::resource('observations', ObservationController::class);

    // ✅ Route untuk verifikasi observasi (hanya admin & verifikator)
    // Daftar observasi menunggu verifikasi
    Route::get('/observations/verifikator', [ObservationController::class, 'verifikatorIndex'])
        ->name('observations.verifikatorIndex');

    // Detail satu observasi
    Route::get('/observations/verifikator/{observation}', [ObservationController::class, 'verifikatorDetail'])
        ->name('observations.verifikatorDetail');

    // Aksi verifikasi
    Route::post('/observations/verifikator/{observation}/verify', [ObservationController::class, 'verify'])
        ->name('observations.verify');
        

     // Halaman khusus admin
    Route::middleware([RoleMiddleware::class.':admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users/{user}/update-role', [AdminController::class, 'updateRole'])->name('admin.users.updateRole');
        Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
        
        // ✅ Tambahkan ini untuk Kelola Observasi
        Route::get('/admin/observations', [AdminController::class, 'observations'])->name('admin.observations');
        Route::delete('/admin/observations/{observation}', [AdminController::class, 'destroyObservation'])->name('admin.observations.destroy');
    });

});

require __DIR__.'/auth.php';
