<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManualController;
use App\Http\Controllers\Admin\SetupController;
use App\Http\Controllers\Admin\FormSubmissionController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\SectionItemController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('manual', [ManualController::class, 'index'])->name('manual');
    Route::get('setup', [SetupController::class, 'index'])->name('setup');
    Route::post('setup', [SetupController::class, 'store'])->name('setup.store');

    // Website settings & theme
    Route::get('settings', [WebsiteController::class, 'index'])->name('settings.index');
    Route::put('settings', [WebsiteController::class, 'update'])->name('settings.update');
    Route::get('theme', [ThemeController::class, 'index'])->name('theme.index');
    Route::put('theme', [ThemeController::class, 'update'])->name('theme.update');

    // Pages
    Route::resource('pages', PageController::class);
    Route::post('pages/{page}/duplicate', [PageController::class, 'duplicate'])->name('pages.duplicate');
    Route::patch('pages/reorder', [PageController::class, 'reorder'])->name('pages.reorder');

    // Page sections (section builder)
    Route::get('pages/{page}/sections', [PageSectionController::class, 'index'])->name('pages.sections.index');
    Route::post('pages/{page}/sections', [PageSectionController::class, 'store'])->name('pages.sections.store');
    Route::get('sections/{section}/edit', [PageSectionController::class, 'edit'])->name('sections.edit');
    Route::put('sections/{section}', [PageSectionController::class, 'update'])->name('sections.update');
    Route::delete('sections/{section}', [PageSectionController::class, 'destroy'])->name('sections.destroy');
    Route::patch('sections/reorder', [PageSectionController::class, 'reorder'])->name('sections.reorder');

    // Section items
    Route::post('sections/{section}/items', [SectionItemController::class, 'store'])->name('sections.items.store');
    Route::get('items/{item}/edit', [SectionItemController::class, 'edit'])->name('items.edit');
    Route::put('items/{item}', [SectionItemController::class, 'update'])->name('items.update');
    Route::delete('items/{item}', [SectionItemController::class, 'destroy'])->name('items.destroy');
    Route::patch('items/reorder', [SectionItemController::class, 'reorder'])->name('items.reorder');

    // Media
    Route::get('media', [MediaController::class, 'index'])->name('media.index');
    Route::post('media', [MediaController::class, 'store'])->name('media.store');
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');

    // Menus
    Route::resource('menus', MenuController::class)->except(['show']);
    Route::post('menus/{menu}/items', [MenuItemController::class, 'store'])->name('menus.items.store');
    Route::put('menu-items/{item}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::delete('menu-items/{item}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');
    Route::patch('menu-items/reorder', [MenuItemController::class, 'reorder'])->name('menu-items.reorder');

    // Users
    Route::resource('users', UserController::class)->except(['show']);

    // Form submissions
    Route::get('submissions', [FormSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('submissions/{submission}', [FormSubmissionController::class, 'show'])->name('submissions.show');
    Route::patch('submissions/{submission}/status', [FormSubmissionController::class, 'updateStatus'])->name('submissions.status');
    Route::delete('submissions/{submission}', [FormSubmissionController::class, 'destroy'])->name('submissions.destroy');
});
