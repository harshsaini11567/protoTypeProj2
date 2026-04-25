<?php

use App\Domains\Admin\SubscriptionPlan\Controllers\SubscriptionPlanController;
use Illuminate\Support\Facades\Route;

Route::resource('subscription-plans', SubscriptionPlanController::class);