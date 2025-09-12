<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\SettingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Sertifikat akses publik (tanpa login)
Route::get('/media/{media}/sertifikat/view', [MediaController::class, 'viewSertifikat'])
    ->name('public.media.sertifikat.view');
Route::get('/media/{media}/sertifikat/download', [MediaController::class, 'downloadSertifikat'])
    ->name('public.media.sertifikat.download');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['guest:admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// agar middleware bawaan yang refer ke 'login' tidak error:
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// logout selalu boleh dipanggil (akan di-handle guard admin)
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:admin', 'prevent-back-history'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // CRUD Media
    Route::resource('/data-media', MediaController::class)
        ->names('media')                       // media.index, media.create, dst.
        ->parameters(['data-media' => 'media']); // {media} untuk route-model-binding

    // Sertifikat (admin area)
    Route::get('/data-media/{media}/sertifikat/view', [MediaController::class, 'viewSertifikat'])
        ->name('media.sertifikat.view');
    Route::get('/data-media/{media}/sertifikat/download', [MediaController::class, 'downloadSertifikat'])
        ->name('media.sertifikat.download');

    // ====== Profil Admin (ubah username/nama, password, avatar) ======
    Route::get('/profile',  [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/profile',  [AdminProfileController::class, 'update'])->name('admin.profile.update');

    // ====== Manajemen Admin (tambah/hapus admin lain) ======
    Route::get('/admins',        [AdminManagementController::class, 'index'])->name('admin.admins.index');
    Route::get('/admins/create', [AdminManagementController::class, 'create'])->name('admin.admins.create');
    Route::post('/admins',       [AdminManagementController::class, 'store'])->name('admin.admins.store');
    Route::delete('/admins/{admin}', [AdminManagementController::class, 'destroy'])->name('admin.admins.destroy');

    Route::get('/settings', [SettingController::class,'edit'])->name('admin.settings.edit');
    Route::put('/settings', [SettingController::class,'update'])->name('admin.settings.update');
});
