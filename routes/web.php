<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ManageVerificationController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use App\Http\Middleware\EnsureManageVerified;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/blog', [PortfolioController::class, 'blog'])->name('portfolio.blog');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('portfolio.cv');
Route::post('/contact', [PortfolioController::class, 'sendContact'])
    ->middleware('throttle:10,1')
    ->name('portfolio.contact');

Route::prefix('manage')->group(function (): void {
    Route::get('/verify', [ManageVerificationController::class, 'show'])->name('manage.verify.show');
    Route::post('/verify/send', [ManageVerificationController::class, 'sendCode'])
        ->middleware('throttle:5,1')
        ->name('manage.verify.send');
    Route::post('/verify/check', [ManageVerificationController::class, 'verifyCode'])
        ->middleware('throttle:10,1')
        ->name('manage.verify.check');
    Route::post('/logout', [ManageVerificationController::class, 'logout'])->name('manage.logout');
});

Route::prefix('manage')
    ->middleware(EnsureManageVerified::class)
    ->group(function (): void {
        Route::get('/', [PortfolioController::class, 'manage'])->name('portfolio.manage');

        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

        Route::put('/about', [AboutController::class, 'update'])->name('about.update');
        Route::post('/experiences', [AboutController::class, 'storeExperience'])->name('experiences.store');
        Route::put('/experiences/{experience}', [AboutController::class, 'updateExperience'])->name('experiences.update');
        Route::delete('/experiences/{experience}', [AboutController::class, 'destroyExperience'])->name('experiences.destroy');
    });
