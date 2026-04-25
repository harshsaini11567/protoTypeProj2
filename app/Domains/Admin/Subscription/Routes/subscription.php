<?php

use App\Domains\Admin\Subscription\Controllers\SubscriptionController;

use Illuminate\Support\Facades\Route;


Route::resource('subscriptions', SubscriptionController::class,['parameters' => ['subscriptions' => 'subscriptions']]);
