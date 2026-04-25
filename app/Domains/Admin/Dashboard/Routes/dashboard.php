<?php

use App\Domains\Admin\Dashboard\Controllers\DashboardController;
use App\Domains\Admin\Dashboard\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Profile 
Route::get('profile', [ProfileController::class, 'showProfile'])->name('show.profile');
Route::post('profile', [ProfileController::class, 'updateProfile'])->name('update.profile');
Route::post('remove-profile-image', [ProfileController::class, 'removeProfileImage'])->name('remove.profile-image');

Route::post('change-password', [ProfileController::class, 'updateChangePassword'])->name('update.change.password');