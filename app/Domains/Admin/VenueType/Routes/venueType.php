<?php

use App\Domains\Admin\VenueType\Controllers\VenueTypeController;
use Illuminate\Support\Facades\Route;

Route::resource('venue-types', VenueTypeController::class);