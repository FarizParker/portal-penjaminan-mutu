<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminFacilityController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminQualityDocumentController;
use App\Http\Controllers\Admin\AdminStudyProgramController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAnnouncementController;
use App\Http\Controllers\PublicFacilityController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\PublicQualityDocumentController;
use App\Http\Controllers\PublicStudyProgramController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------------
// Health check (tanpa login, tanpa query database)
// ---------------------------------------------------------------------------
Route::get('/health', fn () => response()->json(['status' => 'ok']))->name('health');

// ---------------------------------------------------------------------------
// Halaman Publik (tanpa login)
// ---------------------------------------------------------------------------
Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');
Route::get('/berita', [PublicNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [PublicNewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicAnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/program-studi', [PublicStudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicStudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [PublicFacilityController::class, 'show'])->name('facilities.show');

// Modul khusus Project 30: Dokumen Mutu dan Akreditasi
Route::get('/dokumen', [PublicQualityDocumentController::class, 'index'])->name('documents.index');
Route::get('/dokumen/{slug}', [PublicQualityDocumentController::class, 'show'])->name('documents.show');
Route::get('/dokumen/{slug}/unduh', [PublicQualityDocumentController::class, 'download'])->name('documents.download');

// Gambar yang disimpan pada storage lokal (di mode Supabase dialihkan ke Storage URL)
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media.show');

// ---------------------------------------------------------------------------
// Autentikasi
// ---------------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------------------------------------------------------------------------
// Halaman Administrator & Editor
// ---------------------------------------------------------------------------
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Konten: dapat dikelola admin dan editor
    $crudNames = fn (string $resource) => [
        'index' => $resource.'.index',
        'create' => $resource.'.create',
        'store' => $resource.'.store',
        'edit' => $resource.'.edit',
        'update' => $resource.'.update',
        'destroy' => $resource.'.destroy',
    ];

    Route::resource('berita', AdminNewsController::class)->except(['show'])
        ->names($crudNames('news'))->parameters(['berita' => 'news']);
    Route::resource('pengumuman', AdminAnnouncementController::class)->except(['show'])
        ->names($crudNames('announcements'))->parameters(['pengumuman' => 'announcement']);
    Route::resource('program-studi', AdminStudyProgramController::class)->except(['show'])
        ->names($crudNames('study-programs'))->parameters(['program-studi' => 'studyProgram']);
    Route::resource('fasilitas', AdminFacilityController::class)->except(['show'])
        ->names($crudNames('facilities'))->parameters(['fasilitas' => 'facility']);
    Route::resource('dokumen', AdminQualityDocumentController::class)->except(['show'])
        ->names($crudNames('documents'))->parameters(['dokumen' => 'document']);

    // Khusus Admin: profil/visi misi dan manajemen pengguna (editor -> HTTP 403)
    Route::middleware('role:admin')->group(function () use ($crudNames) {
        Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::resource('pengguna', AdminUserController::class)->except(['show'])
            ->names($crudNames('users'))->parameters(['pengguna' => 'user']);
    });
});
