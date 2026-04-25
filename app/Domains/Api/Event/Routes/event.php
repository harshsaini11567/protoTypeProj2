<?php

use App\Domains\Api\Event\Controllers\EventContentController;
use App\Domains\Api\Event\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/get-event-categories', [EventController::class, 'getEventCategories']);
// Route::get('/get-event-locations', [EventController::class, 'getLocationSuggestions']);
Route::get('/get-event-rules-offers/{category_id}', [EventController::class, 'getEventRulesAndOffers']);
Route::get('/get-members', [EventController::class, 'getMembers']);
Route::get('events/{id}/members/for-basic-host', [EventController::class, 'getMembersForBasicHost']);

Route::get('events', [EventController::class, 'eventsList']);
Route::get('events/members/{id}/details', [EventController::class, 'getAcceptMemberDetails']);
Route::get('events/{id}/details', [EventController::class, 'eventDetails']);
Route::get('events/{id}/reviews', [EventController::class, 'eventReviews']);

Route::post('events/create', [EventController::class, 'createEvent']);
Route::post('events/invite-members', [EventController::class, 'inviteMembers']);
Route::post('events/invite-members/resend/{event_member_id}', [EventController::class, 'inviteMembersResend']);
Route::post('events/add-content', [EventContentController::class, 'eventContentStore']);

Route::get('events/{id}/edit', [EventController::class, 'editEvent']);
Route::post('events/{id}/update', [EventController::class, 'updateEvent']);
Route::get('events/{id}/get-invited-members', [EventController::class, 'getInvitedMembers']);
Route::post('events/member/{id}/change-status', [EventController::class, 'updateEventMemberStatus']);

// Get Event Contents
Route::get('events/{id}/contents', [EventContentController::class, 'eventContents']); 
Route::get('events/{event_id}/contents/{content_id}/', [EventContentController::class, 'eventContentDetail']); 
Route::get('events/{event_id}/contents/{content_id}/edit', [EventContentController::class, 'editEventContent']); 
Route::post('events/contents/{content_id}/update', [EventContentController::class, 'updateEventContent']); 
Route::post('events/contents/{content_id}/delete', [EventContentController::class, 'deleteEventContent']);

Route::get('contents', [EventContentController::class, 'getContents']);

// Member Event Routes
Route::get('events/send-invite-request/{id}', [EventController::class, 'sendEventInviteRequest']);
Route::post('events/cancel-invite-request', [EventController::class, 'memberCancelEventRequest']);
Route::post('events/{id}/review/create', [EventController::class, 'eventReviewStore']);
Route::post('event-contents/{id}/like', [EventContentController::class, 'likeEventContent']);

// Member Explore Section
Route::get('explore/events', [EventController::class, 'exploreSectionEvents']);
Route::get('explore/event-contents', [EventController::class, 'exploreSectionEventContents']);

// Active Events Section
// Route::get('active/events', [EventController::class, 'activenEvents']);