<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeBlockController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\FormController;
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

// Public Form Submissions
Route::post('/lien-he-tu-van', [FormController::class, 'submitConsultation'])
    ->middleware('throttle:10,1')
    ->name('forms.consultation');
Route::post('/tuyen-dung/ung-tuyen', [FormController::class, 'submitApplication'])
    ->middleware('throttle:10,1')
    ->name('forms.application');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Protected Admin Pages (Vue 3 + Inertia.js)
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
    Route::post('/media/upload-video', [MediaController::class, 'uploadVideo'])->name('media.upload-video');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Page Contents & SEO (6 pages)
    Route::get('/pages', [PageContentController::class, 'index'])->name('pages.index');
    Route::put('/pages/{pageKey}', [PageContentController::class, 'update'])->name('pages.update');

    // Home Blocks (Metrics & Ticker Keywords — embedded inside Pages?page=home)
    Route::get('/home-blocks', fn () => redirect()->route('admin.pages.index', ['page' => 'home']))->name('home-blocks.index');
    Route::post('/home-blocks/metrics', [HomeBlockController::class, 'storeMetric'])->name('home-blocks.metrics.store');
    Route::put('/home-blocks/metrics/{metric}', [HomeBlockController::class, 'updateMetric'])->name('home-blocks.metrics.update');
    Route::delete('/home-blocks/metrics/{metric}', [HomeBlockController::class, 'destroyMetric'])->name('home-blocks.metrics.destroy');
    Route::post('/home-blocks/keywords', [HomeBlockController::class, 'storeKeyword'])->name('home-blocks.keywords.store');
    Route::put('/home-blocks/keywords/{keyword}', [HomeBlockController::class, 'updateKeyword'])->name('home-blocks.keywords.update');
    Route::delete('/home-blocks/keywords/{keyword}', [HomeBlockController::class, 'destroyKeyword'])->name('home-blocks.keywords.destroy');

    // About Page Modules (Core Values, Team, Partners — embedded inside Pages?page=about)
    Route::get('/about', fn () => redirect()->route('admin.pages.index', ['page' => 'about']))->name('about.index');
    Route::post('/about/values', [AboutController::class, 'storeValue'])->name('about.values.store');
    Route::put('/about/values/{coreValue}', [AboutController::class, 'updateValue'])->name('about.values.update');
    Route::delete('/about/values/{coreValue}', [AboutController::class, 'destroyValue'])->name('about.values.destroy');
    Route::post('/about/members', [AboutController::class, 'storeMember'])->name('about.members.store');
    Route::put('/about/members/{teamMember}', [AboutController::class, 'updateMember'])->name('about.members.update');
    Route::delete('/about/members/{teamMember}', [AboutController::class, 'destroyMember'])->name('about.members.destroy');
    Route::post('/about/partners', [AboutController::class, 'storePartner'])->name('about.partners.store');
    Route::put('/about/partners/{partner}', [AboutController::class, 'updatePartner'])->name('about.partners.update');
    Route::delete('/about/partners/{partner}', [AboutController::class, 'destroyPartner'])->name('about.partners.destroy');

    // Services & 4-Step Process
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [ServiceController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroyService'])->name('services.destroy');
    Route::post('/services/steps', [ServiceController::class, 'storeStep'])->name('services.steps.store');
    Route::put('/services/steps/{step}', [ServiceController::class, 'updateStep'])->name('services.steps.update');
    Route::delete('/services/steps/{step}', [ServiceController::class, 'destroyStep'])->name('services.steps.destroy');

    // Projects & Categories
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('/projects/categories', [ProjectController::class, 'storeCategory'])->name('projects.categories.store');
    Route::put('/projects/categories/{category}', [ProjectController::class, 'updateCategory'])->name('projects.categories.update');
    Route::delete('/projects/categories/{category}', [ProjectController::class, 'destroyCategory'])->name('projects.categories.destroy');

    // Articles & Categories
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    Route::post('/articles/categories', [ArticleController::class, 'storeCategory'])->name('articles.categories.store');
    Route::put('/articles/categories/{category}', [ArticleController::class, 'updateCategory'])->name('articles.categories.update');
    Route::delete('/articles/categories/{category}', [ArticleController::class, 'destroyCategory'])->name('articles.categories.destroy');

    // Careers (Benefits, Departments, Jobs)
    Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
    Route::post('/careers/benefits', [CareerController::class, 'storeBenefit'])->name('careers.benefits.store');
    Route::put('/careers/benefits/{benefit}', [CareerController::class, 'updateBenefit'])->name('careers.benefits.update');
    Route::delete('/careers/benefits/{benefit}', [CareerController::class, 'destroyBenefit'])->name('careers.benefits.destroy');
    Route::post('/careers/departments', [CareerController::class, 'storeDepartment'])->name('careers.departments.store');
    Route::put('/careers/departments/{department}', [CareerController::class, 'updateDepartment'])->name('careers.departments.update');
    Route::delete('/careers/departments/{department}', [CareerController::class, 'destroyDepartment'])->name('careers.departments.destroy');
    Route::post('/careers/jobs', [CareerController::class, 'storeJob'])->name('careers.jobs.store');
    Route::put('/careers/jobs/{job}', [CareerController::class, 'updateJob'])->name('careers.jobs.update');
    Route::delete('/careers/jobs/{job}', [CareerController::class, 'destroyJob'])->name('careers.jobs.destroy');

    // Leads & Job Applications
    Route::get('/consultations', [LeadController::class, 'consultations'])->name('consultations.index');
    Route::put('/consultations/{consultation}', [LeadController::class, 'updateConsultation'])->name('consultations.update');
    Route::delete('/consultations/{consultation}', [LeadController::class, 'destroyConsultation'])->name('consultations.destroy');

    Route::get('/applications', [LeadController::class, 'applications'])->name('applications.index');
    Route::get('/applications/{application}/cv', [LeadController::class, 'downloadCv'])->name('applications.cv');
    Route::put('/applications/{application}', [LeadController::class, 'updateApplication'])->name('applications.update');
    Route::delete('/applications/{application}', [LeadController::class, 'destroyApplication'])->name('applications.destroy');

    // Global Site Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Admin Account (Password Change)
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
});
