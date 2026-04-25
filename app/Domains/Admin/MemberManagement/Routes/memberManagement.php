<?php

use App\Domains\Admin\MemberManagement\Controllers\MemberManagementController;
use Illuminate\Support\Facades\Route;

Route::get('member-management/change-password/{id}', [MemberManagementController::class, "changePassword"])->name('member-management.change-password');
Route::post('member-management/change-password/{id}', [MemberManagementController::class, "changePasswordSubmit"])->name('member-management.change-password');
Route::post('member-management/change-status', [MemberManagementController::class, "changeStatus"])->name('member-management.status');
Route::post('member/isapproved', [MemberManagementController::class, "isMemberApproved"])->name('member.isapproved');
Route::post('member-management/{uuid}/toggle-vip', [MemberManagementController::class, 'toggleVip'])->name('member-management.toggle-vip');
Route::get(
    'member-management/rsvps/list',
    [MemberManagementController::class, 'rsvpIndex']
)->name('member-management.rsvp-index');

Route::resource('member-management', MemberManagementController::class);

Route::resource('member-management', MemberManagementController::class);
Route::get('member-management/export/csv', [ MemberManagementController::class,'exportMemberManagementCsv'])->name('members.export.csv');