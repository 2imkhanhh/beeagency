<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Customer Pages (Laravel Blade)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/ve-chung-toi', [PageController::class, 'about'])->name('about');
Route::get('/du-an', [PageController::class, 'projects'])->name('projects');
Route::get('/du-an/{slug}', [PageController::class, 'projectDetail'])->name('projects.show');
Route::get('/dich-vu', [PageController::class, 'services'])->name('services');
Route::get('/tin-tuc', [PageController::class, 'news'])->name('news');
Route::get('/tin-tuc/{slug}', [PageController::class, 'articleDetail'])->name('news.show');
Route::get('/tuyen-dung', [PageController::class, 'careers'])->name('careers');

// Admin Pages (Vue 3 + Inertia.js)
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
