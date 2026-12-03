<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BalanceAnalysisController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportPdfController;
use App\Http\Controllers\ReportStructureController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/workshop', [WorkshopController::class, 'index'])->name('workshop.index');
Route::get('/workshop/{report}', [WorkshopController::class, 'show'])->name('workshop.show');
Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('/s/{token}', [ReportController::class, 'shared'])->name('reports.shared');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/templates/{key}', [TemplateController::class, 'create'])->name('templates.create');

    Route::resource('reports', ReportController::class)->except(['show']);
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}/structure', [ReportStructureController::class, 'update'])->name('reports.structure');
    Route::put('/reports/{report}/balance-inputs', [BalanceAnalysisController::class, 'update'])->name('reports.balance-inputs');
    Route::post('/reports/{report}/publish', [ReportController::class, 'publish'])->name('reports.publish');
    Route::post('/reports/{report}/unpublish', [ReportController::class, 'unpublish'])->name('reports.unpublish');
    Route::post('/reports/{report}/duplicate', [ReportController::class, 'duplicate'])->name('reports.duplicate');
    Route::get('/reports/{report}/pdf', ReportPdfController::class)->name('reports.pdf');
    Route::post('/reports/{report}/like', [LikeController::class, 'toggle'])->middleware('throttle:60,1')->name('reports.like');
    Route::post('/reports/{report}/complaints', [ComplaintController::class, 'store'])->middleware('throttle:10,1')->name('reports.complaints');
    Route::post('/workshop/{report}/import', [ImportController::class, 'store'])->middleware('throttle:20,1')->name('workshop.import');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/complaints', [Admin\ComplaintController::class, 'index'])->name('complaints.index');
    Route::patch('/complaints/{complaint}/resolve', [Admin\ComplaintController::class, 'resolve'])->name('complaints.resolve');
    Route::patch('/complaints/{complaint}/dismiss', [Admin\ComplaintController::class, 'dismiss'])->name('complaints.dismiss');
    Route::delete('/complaints/{complaint}/report', [Admin\ComplaintController::class, 'deleteReport'])->name('complaints.delete-report');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}/hide', [Admin\ReportController::class, 'hide'])->name('reports.hide');
    Route::patch('`/reports`/{report}/unhide', [Admin\ReportController::class, 'unhide'])->name('reports.unhide');
    Route::delete('/reports/{report}', [Admin\ReportController::class, 'destroy'])->name('reports.destroy');
    Route::patch('/reports/{report}/restore', [Admin\ReportController::class, 'restore'])->name('reports.restore');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'toggleAdmin'])->name('users.role');
    Route::patch('/users/{user}/ban', [Admin\UserController::class, 'ban'])->name('users.ban');
    Route::patch('/users/{user}/unban', [Admin\UserController::class, 'unban'])->name('users.unban');
});
