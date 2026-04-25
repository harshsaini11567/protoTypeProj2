<?php

use App\Domains\Admin\Category\Controllers\CategoryController;
use App\Domains\Admin\Category\Controllers\EventController;
use App\Domains\Admin\Category\Controllers\EventMemberController;
use App\Domains\Admin\Category\Controllers\EventOfferController;
use App\Domains\Admin\Category\Controllers\EventRuleController;
use App\Domains\Admin\Category\Controllers\EventContentController;
use App\Domains\Admin\Category\Controllers\EventLocationController;
use App\Domains\Admin\Category\Controllers\EventReviewController;
use Illuminate\Support\Facades\Route;

Route::resource('categories', CategoryController::class);
Route::resource('events', EventController::class);
Route::resource('event-members', EventMemberController::class);
Route::resource('event-rules', EventRuleController::class);
Route::resource('event-offers', EventOfferController::class);
Route::resource('event-contents', EventContentController::class);
Route::resource('event-reviews', EventReviewController::class);
Route::resource('event-locations', EventLocationController::class);

Route::get('event/export/csv', [ EventController::class,'exportEventCsv'])->name('event.export.csv');