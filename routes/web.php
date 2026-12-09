<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('about', [PortfolioController::class, 'about'])->name('about');
Route::get('projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');
Route::get('skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('achievements', [PortfolioController::class, 'achievements'])->name('achievements');
Route::get('contact', [PortfolioController::class, 'contact'])->name('contact');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('login.store');
    });

    Route::post('logout', [LoginController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::view('/', 'admin.landing')->name('home');
    });
});