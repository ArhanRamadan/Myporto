<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\OtpController;


Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/project/{slug}', [PortfolioController::class, 'projectDetail'])->name('project.detail');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');

Route::get('/otp', [OtpController::class, 'index'])->name('auth.otp.verify');
Route::post('/otp-verify', [OtpController::class, 'verify'])->name('auth.otp.check');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    Route::prefix('admin/projects')->group(function () {

        Route::get('/', [AdminController::class, 'projectIndex'])
            ->name('admin.project.index');

        Route::get('/create', [AdminController::class, 'projectCreate'])
            ->name('admin.project.create');

        Route::post('/store', [AdminController::class, 'projectStore'])
            ->name('admin.project.store');

        Route::get('/edit/{id}', [AdminController::class, 'projectEdit'])
            ->name('admin.project.edit');

        Route::put('/update/{id}', [AdminController::class, 'projectUpdate'])
            ->name('admin.project.update');

        Route::delete('/delete/{id}', [AdminController::class, 'projectDelete'])
            ->name('admin.project.delete');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__ . '/auth.php';
