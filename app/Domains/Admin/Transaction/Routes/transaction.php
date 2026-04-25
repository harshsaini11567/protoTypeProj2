<?php

use App\Domains\Admin\Transaction\Controllers\TransactionController;

use Illuminate\Support\Facades\Route;



Route::resource('transactions', TransactionController::class);
