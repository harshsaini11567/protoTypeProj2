<?php

use App\Domains\Admin\HostManagement\Controllers\HostManagementController;
use Illuminate\Support\Facades\Route;

Route::get('host-management/change-password/{id}', [HostManagementController::class, "changePassword"])->name('host-management.change-password');
Route::post('host-management/change-password/{id}', [HostManagementController::class, "changePasswordSubmit"])->name('host-management.change-password');

Route::post('host-management/change-status', [HostManagementController::class, "changeStatus"])
    ->name('host-management.status');
Route::post('hosts/isapproved', [HostManagementController::class, "isHostApproved"])->name('hosts.isapproved');
Route::resource('host-management', HostManagementController::class);
Route::get('host-management/export/csv', [ HostManagementController::class,'exportHostManagementCsv'])->name('hosts.export.csv');

