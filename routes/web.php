<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JobseekerController;

// Authentication Routes
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::prefix('jobs')->name('jobs.')->group(function () {
        Route::get('/create', [AdminController::class, 'createJob'])->name('create');
        Route::post('/store', [AdminController::class, 'storeJob'])->name('store');
        Route::get('/{job}/edit', [AdminController::class, 'editJob'])->name('edit');
        Route::put('/{job}', [AdminController::class, 'updateJob'])->name('update');
        Route::get('/{job}/delete', [AdminController::class, 'deleteJob'])->name('delete');
        Route::delete('/{job}', [AdminController::class, 'destroyJob'])->name('destroy');
    });
});

// Jobseeker Routes
Route::prefix('jobseeker')->name('jobseeker.')->group(function () {
    Route::get('/dashboard', [JobseekerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [JobseekerController::class, 'profile'])->name('profile');
    Route::put('/profile', [JobseekerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/apply/{job}', [JobseekerController::class, 'showApplyForm'])->name('apply');
    Route::post('/apply/{job}', [JobseekerController::class, 'applyJob'])->name('apply.submit');
});
