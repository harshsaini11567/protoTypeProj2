<?php

namespace App\Domains\Api\HostManagement\Controllers;

use App\Http\Controllers\APIController;
use App\Domains\Api\HostManagement\Requests\UpdateRequest;
use App\Domains\Api\HostManagement\Requests\SendEmailOtpRequest;
use App\Domains\Api\HostManagement\Requests\VerifyEmailOtpRequest;
use App\Domains\Api\HostManagement\Requests\SendPhoneOtpRequest;
use App\Domains\Api\HostManagement\Requests\VerifyPhoneOtpRequest;
use App\Domains\Core\VenueType\Models\VenueType;
use App\Domains\Core\Setting\Models\Setting;
use App\Domains\Core\BlockUser\Models\BlockUser;
use App\Domains\Core\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Response;
use Twilio\Rest\Client;

class HostManagementController extends APIController
{

    public function blockUnblockMember(Request $request)
    {
        try {
            $user = auth('api')->user();

            if (!$user) {
                return $this->apiError(trans('api.unauthenticated'), 'unauthorized', [], 401);
            }

            // Permission check — only host
            if (!$user->roles()->where('id', config('constant.roles.host', 3))->exists()) {
                return $this->apiError(trans('api.only_host_has_permission'), 'unauthorized', [], 403);
            }

            // Input validation
            $validated = $request->validate([
                'member_id' => 'required|exists:users,uuid',
                'status' => 'required|in:blocked,unblocked',
                'reason' => 'nullable|string|max:255',
            ]);

            // Get member by UUID
            $member = User::where('uuid', $validated['member_id'])
                ->whereHas('roles', fn($q) => $q->where('id', config('constant.roles.member')))
                ->first();

            if (!$member) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 404);
            }

            $memberId = $member->id;

            // Single DB hit for block record
            $blockRecord = BlockUser::where('user_id', $memberId)->first();

            if ($validated['status'] === 'blocked') {
                if ($blockRecord) {
                    return $this->apiError(trans('api.user_already_blocked'));
                }

                BlockUser::create([
                    'user_id' => $memberId,
                    'blocked_by' => $user->id,
                    'reason' => $validated['reason'] ?? null,
                    'blocked_at' => now(),
                ]);

                return $this->apiSuccess([], trans('api.user_blocked_successfully'));
            }

            // Unblock
            if (!$blockRecord) {
                return $this->apiError(trans('api.user_not_blocked'));
            }

            $blockRecord->delete();
            return $this->apiSuccess([], trans('api.user_unblocked_successfully'));
        } catch (\Throwable $th) {
            return $this->apiError(trans('api.something_went_wrong'));
        }
    }
}
