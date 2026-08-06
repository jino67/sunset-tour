<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CroisiereController as AdminCroisiereController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OffreController as AdminOffreController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/presentation', [PageController::class, 'presentation'])->name('presentation');
Route::get('/nos-croisieres', [PageController::class, 'nosCroisieres'])->name('nos-croisieres');
Route::get('/nos-offres', [PageController::class, 'nosOffres'])->name('nos-offres');
Route::get('/vie-a-bord', [PageController::class, 'vieABord'])->name('vie-a-bord');
Route::get('/privatisation', [PageController::class, 'privatisation'])->name('privatisation');
Route::get('/flotte', [PageController::class, 'flotte'])->name('flotte');
Route::get('/reservation', [PageController::class, 'reservation'])->name('reservation');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/mentions-legales', [PageController::class, 'mentionsLegales'])->name('mentions-legales');
Route::get('/cgv', [PageController::class, 'cgv'])->name('cgv');
Route::get('/confidentialite', [PageController::class, 'confidentialite'])->name('confidentialite');

Route::post('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('webhooks.whatsapp');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::patch('/croisieres/{croisiere}/toggle-places', [AdminCroisiereController::class, 'togglePlaces'])->name('croisieres.toggle-places');
        Route::resource('croisieres', AdminCroisiereController::class)->except(['show']);

        Route::resource('offres', AdminOffreController::class)->except(['show']);
    });
});
