<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Company;
use App\Http\Controllers\CvController;
use App\Http\Controllers\Graph;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Seeker;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/lowongan', [PublicController::class, 'jobs'])->name('jobs.index');
Route::get('/lowongan/{posting}', [PublicController::class, 'job'])->name('jobs.show');
Route::get('/daftar-perusahaan', [PublicController::class, 'companies'])->name('companies.index');
Route::get('/daftar-perusahaan/{company}', [PublicController::class, 'company'])->name('companies.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (A1)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])->middleware('throttle:register')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->homeRoute()))->name('dashboard');

    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('/notifikasi/{notification}/buka', [NotificationController::class, 'open'])->name('notifications.open');

    Route::get('/cv/lamaran/{application}', [CvController::class, 'application'])->name('cv.application');
});

/*
|--------------------------------------------------------------------------
| Pencari kerja
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seeker'])->prefix('pencari-kerja')->name('seeker.')->group(function () {
    Route::get('/dashboard', [Seeker\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [Seeker\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [Seeker\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/skill', [Seeker\ProfileController::class, 'updateSkills'])->name('profile.skills');
    Route::get('/profil/cv', [CvController::class, 'own'])->name('profile.cv');

    Route::get('/lowongan/{posting}/lamar', [Seeker\ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/lowongan/{posting}/lamar', [Seeker\ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/lamaran', [Seeker\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/lamaran/{application}', [Seeker\ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/lamaran/{application}/batal', [Seeker\ApplicationController::class, 'withdraw'])->name('applications.withdraw');

    Route::get('/tersimpan', [Seeker\SavedJobController::class, 'index'])->name('saved.index');
    Route::post('/lowongan/{posting}/simpan', [Seeker\SavedJobController::class, 'toggle'])->name('saved.toggle');

    // Modul B — fitur berbasis Neo4j
    Route::get('/rekomendasi', [Graph\RecommendationController::class, 'index'])->name('recommendations');      // Q1
    Route::get('/skill-gap', [Graph\SkillGapController::class, 'index'])->name('skill-gap');                     // Q2
    Route::get('/jalur-karier', [Graph\CareerPathController::class, 'index'])->name('career-path');              // Q5
    Route::get('/pekerjaan-mirip', [Graph\SimilarJobController::class, 'index'])->name('similar-jobs');          // Q8
});

/*
|--------------------------------------------------------------------------
| Perusahaan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:company'])->prefix('perusahaan')->name('company.')->group(function () {
    Route::get('/dashboard', [Company\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [Company\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [Company\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('lowongan', Company\PostingController::class)->parameters(['lowongan' => 'posting'])->names('postings');
    Route::patch('/lowongan/{posting}/status', [Company\PostingController::class, 'toggleStatus'])->name('postings.status');
    Route::get('/lowongan/{posting}/kandidat', [Graph\CandidateController::class, 'index'])->name('postings.candidates');

    Route::get('/lamaran', [Company\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/lamaran/{application}', [Company\ApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/lamaran/{application}/status', [Company\ApplicationController::class, 'updateStatus'])->name('applications.status');

    Route::get('/laporan', [Company\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/unduh/{format}', [Company\ReportController::class, 'download'])->whereIn('format', ['pdf', 'xlsx'])->name('reports.download');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pengguna', Admin\UserController::class)->except('show')->parameters(['pengguna' => 'user'])->names('users');
    Route::patch('/pengguna/{user}/aktif', [Admin\UserController::class, 'toggleActive'])->name('users.toggle');

    Route::get('/perusahaan', [Admin\CompanyController::class, 'index'])->name('companies.index');
    Route::get('/perusahaan/{company}', [Admin\CompanyController::class, 'show'])->name('companies.show');
    Route::patch('/perusahaan/{company}/verifikasi', [Admin\CompanyController::class, 'verify'])->name('companies.verify');

    // Data master (A3): industri, kota, pendidikan, kategori pekerjaan, skill, kursus, sertifikasi
    Route::get('/master/{resource}', [Admin\MasterDataController::class, 'index'])->name('master.index');
    Route::get('/master/{resource}/tambah', [Admin\MasterDataController::class, 'create'])->name('master.create');
    Route::post('/master/{resource}', [Admin\MasterDataController::class, 'store'])->name('master.store');
    Route::get('/master/{resource}/{id}/edit', [Admin\MasterDataController::class, 'edit'])->whereNumber('id')->name('master.edit');
    Route::put('/master/{resource}/{id}', [Admin\MasterDataController::class, 'update'])->whereNumber('id')->name('master.update');
    Route::delete('/master/{resource}/{id}', [Admin\MasterDataController::class, 'destroy'])->whereNumber('id')->name('master.destroy');

    Route::get('/lowongan', [Admin\PostingController::class, 'index'])->name('postings.index');
    Route::patch('/lowongan/{posting}/status', [Admin\PostingController::class, 'updateStatus'])->name('postings.status');
    Route::delete('/lowongan/{posting}', [Admin\PostingController::class, 'destroy'])->name('postings.destroy');

    Route::get('/lamaran', [Admin\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/lamaran/{application}', [Admin\ApplicationController::class, 'show'])->name('applications.show');

    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/unduh/{format}', [Admin\ReportController::class, 'download'])->whereIn('format', ['pdf', 'xlsx'])->name('reports.download');

    // Modul B — dashboard pasar kerja (Q3, Q4, Q6, Q7) & graph explorer
    Route::get('/pasar-kerja', [Graph\MarketController::class, 'index'])->name('market');
    Route::get('/graph-explorer', [Graph\ExplorerController::class, 'index'])->name('explorer');
    Route::post('/graph-sync', [Graph\ExplorerController::class, 'sync'])->name('graph.sync');
});
