<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('about', [PortfolioController::class, 'about'])->name('about');
Route::get('projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');
Route::get('skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('achievements', [PortfolioController::class, 'achievements'])->name('achievements');
Route::get('achievements/certificates/{certification}', [PortfolioController::class, 'certificate'])->name('certificates.show');
Route::get('contact', [PortfolioController::class, 'contact'])->name('contact');
Route::post('contact', [PortfolioController::class, 'submitContact'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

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
        Route::get('/', [DashboardController::class, 'index'])->name('home');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::resource('education', EducationController::class)->except('show');
        Route::resource('experiences', ExperienceController::class)->except('show');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::post('projects/{project}/images', [ProjectController::class, 'storeImage'])->name('projects.images.store');
        Route::put('projects/{project}/images/{image}', [ProjectController::class, 'updateImage'])->name('projects.images.update');
        Route::delete('projects/{project}/images/{image}', [ProjectController::class, 'destroyImage'])->name('projects.images.destroy');

        Route::resource('skill-categories', SkillCategoryController::class)
            ->parameters(['skill-categories' => 'skillCategory'])
            ->except('show');
        Route::resource('skills', SkillController::class)->except('show');

        Route::resource('certifications', CertificationController::class)->except('show');
        Route::resource('awards', AwardController::class)->except('show');

        Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::get('settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [WebsiteSettingController::class, 'update'])->name('settings.update');
    });
});
