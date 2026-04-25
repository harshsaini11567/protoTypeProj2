<?php

use App\Domains\Admin\DailyActivity\Controllers\DailyActivityController;
use Illuminate\Support\Facades\Route;

Route::get('daily_activity/change-password/{id}', [DailyActivityController::class, "changePassword"])->name('users.change-password');
Route::post('daily_activity/change-password/{id}', [DailyActivityController::class, "changePasswordSubmit"])->name('users.change-password');

Route::post('daily_activity/change-status', [DailyActivityController::class, "changeStatus"])->name('users.status');
Route::resource('daily_activity', DailyActivityController::class);