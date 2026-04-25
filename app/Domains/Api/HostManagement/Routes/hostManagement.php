<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Api\HostManagement\Controllers\HostManagementController;
use App\Domains\Api\HostManagement\Controllers\HostAddMemberController;




Route::post('/block-unblock-member', [HostManagementController::class, 'blockUnblockMember']);


// HostAddMemberController 
Route::get('host/added-members-list', [HostAddMemberController::class, 'addedMembersList']);
Route::get('host/search-members', [HostAddMemberController::class, 'searchMembersByNameEmail']);
Route::get('host/member/{uuid}/profile', [HostAddMemberController::class, 'memberProfile']);
Route::post('host/add-members', [HostAddMemberController::class, 'addMembers']);
Route::post('host/toggle-favorite-member', [HostAddMemberController::class, 'toggleFavoriteMember']);
Route::post('host/remove-member', [HostAddMemberController::class, 'removeMember']);
Route::get('host/member/all-attended-events', [HostAddMemberController::class, 'allAttendedEvents']);






