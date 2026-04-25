<?php

use App\Domains\Admin\Project\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Route::get('daily_activity/change-password/{id}', [ProjectController::class, "changePassword"])->name('users.change-password');
// Route::post('daily_activity/change-password/{id}', [ProjectController::class, "changePasswordSubmit"])->name('users.change-password');

// Route::post('daily_activity/change-status', [ProjectController::class, "changeStatus"])->name('users.status');
Route::resource('project', ProjectController::class);