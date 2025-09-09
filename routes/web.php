<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\MediaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Sertifikat akses publik
Route::get('/media/{media}/sertifikat/view', [MediaController::class, 'viewSertifikat'])
    ->name('public.media.sertifikat.view');
Route::get('/media/{media}/sertifikat/download', [MediaController::class, 'downloadSertifikat'])
    ->name('public.media.sertifikat.download');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['guest:admin','prevent-back-history'])->group(function () {
    Route::get('/admin', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');
/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:admin','prevent-back-history'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::resource('/data-media', MediaController::class)
        ->names('media')
        ->parameters(['data-media' => 'media']);

    // Sertifikat untuk admin
    Route::get('/data-media/{media}/sertifikat/view', [MediaController::class, 'viewSertifikat'])
        ->name('media.sertifikat.view');
    Route::get('/data-media/{media}/sertifikat/download', [MediaController::class, 'downloadSertifikat'])
        ->name('media.sertifikat.download');
});
