<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('landing');

Route::get('/dashboard', DashboardController::class)->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Placeholder routes for sidebar navigation
    Route::get('/departments', fn () => redirect()->route('dashboard'))->name('departments.index');
    Route::get('/positions', fn () => redirect()->route('dashboard'))->name('positions.index');
    Route::get('/employees', fn () => redirect()->route('dashboard'))->name('employees.index');
    Route::get('/attendances', fn () => redirect()->route('dashboard'))->name('attendances.index');
    Route::get('/reports', fn () => redirect()->route('dashboard'))->name('reports.index');
});

require __DIR__.'/auth.php';
