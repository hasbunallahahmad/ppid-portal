<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserLandingPageController;

// Public Routes
Route::get('/', [PublicController::class, 'index'])->name('public.landing');

// User Landing Pages
Route::get('/pengguna/{slug}', [UserLandingPageController::class, 'show'])->name('public.user.landing');

// Berita
Route::get('/berita', [PublicController::class, 'news'])->name('public.news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('public.news.show');

// Informasi Publik
Route::get('/informasi/{type}', [PublicController::class, 'information'])->name('public.information.index')
  ->where('type', 'berkala|setiap_saat|serta_merta|dikecualikan');
Route::get('/informasi/{type}/{slug}', [PublicController::class, 'informationDetail'])->name('public.information.show')
  ->where('type', 'berkala|setiap_saat|serta_merta|dikecualikan');

// Events
Route::get('/event', [PublicController::class, 'events'])->name('public.events.index');

// Services
Route::get('/layanan', [PublicController::class, 'services'])->name('public.services.index');
Route::get('/layanan/{id}', [PublicController::class, 'serviceDetail'])->name('public.services.show');

// Static Pages
Route::get('/tentang', [PublicController::class, 'about'])->name('public.about');
Route::get('/kontak', [PublicController::class, 'contact'])->name('public.contact');
