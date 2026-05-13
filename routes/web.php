<?php

use App\Http\Controllers\InstallerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ── Installer (no auth, no DB requirement) ───────────────────────────────────
Route::get('/install',                 [InstallerController::class, 'index'])->name('install.index');
Route::get('/install/database',        [InstallerController::class, 'database'])->name('install.database');
Route::post('/install/database',       [InstallerController::class, 'storeDatabase'])->name('install.database.store');
Route::post('/install/test-connection',[InstallerController::class, 'testConnection'])->name('install.test-connection');
Route::get('/install/account',         [InstallerController::class, 'account'])->name('install.account');
Route::post('/install/account',        [InstallerController::class, 'storeAccount'])->name('install.account.store');
Route::get('/install/complete',        [InstallerController::class, 'complete'])->name('install.complete');

// ── Auth & admin routes registered so their paths win over public wildcards ──
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

// Redirect /dashboard to admin panel
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Public frontend — maintenance middleware + wildcards last ─────────────────
Route::middleware('maintenance')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

    Route::get('/{parentSlug}/{slug}', [PageController::class, 'showNested'])
        ->name('page.nested')
        ->where('parentSlug', '[a-z0-9\-]+')
        ->where('slug', '[a-z0-9\-]+');

    Route::get('/{slug}', [PageController::class, 'show'])
        ->name('page.show')
        ->where('slug', '[a-z0-9\-]+');
});
