<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\FaqController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\ReasonController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;

// Auth Controller (untuk login/logout)
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::name('public.')->group(function () {
    Route::get('/', [WelcomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::get('/faq', [FaqController::class, 'index'])->name('faq');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Hanya tamu yang bisa akses login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Logout bisa diakses siapa saja (tapi biasanya user yang login)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Redirect /admin ke dashboard
Route::redirect('/admin', '/admin/dashboard')->name('admin.index');

// Dashboard (dilindungi auth)
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware(['auth', 'verified']);

// Admin CRUD Resources (dilindungi auth)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {

    // Profile
    Route::resource('profile', AdminProfileController::class)->except(['create', 'show']);

    // Services → menggunakan ServiceAdminController seperti di file Anda
    Route::resource('services', ServiceAdminController::class);

    // Reasons
    Route::resource('reasons', ReasonController::class);

    // Testimonials
    Route::resource('testimonials', TestimonialController::class);

    // FAQ
    Route::resource('faq', AdminFaqController::class);
});