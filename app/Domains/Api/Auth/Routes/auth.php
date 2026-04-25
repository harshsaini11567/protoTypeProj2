<?php

use App\Domains\Api\Auth\Controllers\ForgotPasswordController;
use App\Domains\Api\Auth\Controllers\LoginController;
use App\Domains\Api\Auth\Controllers\RegisterController;
use App\Domains\Api\Event\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Domains\Api\Subscription\Controllers\WebhookController;
use App\Domains\Api;


Route::post('login', [LoginController::class, 'login']);
Route::post('login/request-otp', [LoginController::class, 'requestLoginOtp']);
Route::post('login/verify-otp', [LoginController::class, 'verifyLoginOtp']);
Route::post('login/resend-otp', [LoginController::class, 'resendLoginOtp']);

Route::post('forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
Route::post('password/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
Route::post('password/reset-password', [ForgotPasswordController::class, 'resetPassword']);
Route::get('/get-event-locations', [EventController::class, 'getLocationSuggestions']);

// Route::post('logout', [LoginController::class, 'logout'])->middleware(['auth:api']);
Route::middleware(['auth:sanctum'])->group(function () {
    // Logout
    Route::post('logout', [LoginController::class, 'logout']);
});

Route::prefix('auth')->group(function () {

    // OTP Routes (same for all roles if needed)
    Route::post('request-otp', [RegisterController::class, 'requestOtp']);
    Route::post('verify-otp', [RegisterController::class, 'verifyOtp']);
    Route::post('resend-otp', [RegisterController::class, 'resendOtp']);

    // Universal Registration Steps (works for both host and member)
    Route::prefix('register')->group(function () {
        Route::post('step1', [RegisterController::class, 'registerStep1']);        // For both host and member
        Route::post('step2', [RegisterController::class, 'registerStep2']);        // Only for host (will return error for member)
        Route::post('step3', [RegisterController::class, 'registerStep3']);        // For both host and member (final step)
    });

    // Keep existing host-specific routes for backward compatibility (optional)
    Route::prefix('register/host')->group(function () {
        Route::post('step1', [RegisterController::class, 'registerStep1']);
        Route::post('step2', [RegisterController::class, 'registerStep2']);
        Route::post('step3', [RegisterController::class, 'registerStep3']);
    });
});

Route::post('webhook/apple', [WebhookController::class, 'handle']);