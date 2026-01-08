<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

// USER controllers
use App\Http\Controllers\User\ProfilController as UserProfilController;
use App\Http\Controllers\User\BeritaController as UserBeritaController;
use App\Http\Controllers\User\GaleriController as UserGaleriController;
use App\Http\Controllers\User\PengumumanController as UserPengumumanController;

// ADMIN controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\ProfilWebController as AdminProfilWebController;

/*
|--------------------------------------------------------------------------
| Test Auth (Gunakan ini untuk cek status login kamu)
|--------------------------------------------------------------------------
*/
Route::get('/test-auth', function (Request $request) {
    $u = Auth::user();
    return $u ? "ANDA LOGIN SEBAGAI: {$u->email} | ROLE ANDA: " . ($u->role ?? 'TIDAK ADA ROLE') : "ANDA BELUM LOGIN";
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [UserProfilController::class, 'index'])->name('profil');
Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [UserBeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [UserGaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{id}', [UserGaleriController::class, 'show'])->name('galeri.show');
Route::get('/pengumuman', [UserPengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{id}', [UserPengumumanController::class, 'show'])->name('pengumuman.show');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // LOGIKA PENGALIHAN OTOMATIS
    Route::get('/dashboard', function () {
        // Kita paksa check role dengan strtolower agar tidak typo Besar/Kecil
        if (strtolower(Auth::user()->role) == 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/user/dashboard');
    })->name('dashboard');

    // Dashboard User
    Route::get('/user/dashboard', function () {
        return view('dashboards.user');
    })->name('user.dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Admin
    Route::resource('/admin/berita', AdminBeritaController::class)->names('admin.berita');
    Route::resource('/admin/galeri', AdminGaleriController::class)->names('admin.galeri');
    Route::resource('/admin/pengumuman', AdminPengumumanController::class)->names('admin.pengumuman');

    // Profil Website (Admin)
    Route::get('/profil-website', [AdminProfilWebController::class, 'index'])->name('profilweb.index');
    Route::post('/profil-website', [AdminProfilWebController::class, 'store'])->name('profilweb.store');
    Route::put('/profil-website/{id}', [AdminProfilWebController::class, 'update'])->name('profilweb.update');
    
    // Profile Akun (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});