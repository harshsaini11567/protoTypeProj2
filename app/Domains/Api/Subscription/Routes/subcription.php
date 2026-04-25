<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Api\Subscription\Controllers\SubscriptionController;
use App\Domains\Api\Subscription\Controllers\PlanController;
use App\Domains\Api\Subscription\Controllers\PaymentMethodController;

// Plans
Route::get('plans', [PlanController::class, 'list']);

// Payment Methods
Route::get('payment-methods', [PaymentMethodController::class, 'PaymentMethodsList']);
Route::post('payment-method/setup-intent', [PaymentMethodController::class, 'createSetupIntent']);
Route::post('payment-method/save', [PaymentMethodController::class, 'savePaymentMethod']);
Route::post('payment-method/set-default', [PaymentMethodController::class, 'setDefault']);
Route::post('payment-method/remove/{id}', [PaymentMethodController::class, 'remove']);

// Subscriptions
Route::get('subscriptions/stripe-customer-create', [SubscriptionController::class, 'createStripeCustomer']);
Route::post('subscriptions/create', [SubscriptionController::class, 'createSubscription']);
Route::get('subscriptions/history', [SubscriptionController::class, 'history']);
Route::post('subscriptions/cancel', [SubscriptionController::class, 'cancel']);

// iOS Subscriptions with Webhook
Route::post('ios/verify-receipt', [SubscriptionController::class, 'verifyApplePurchase']);
// Route::post('webhook/apple', [WebhookController::class, 'handle']);