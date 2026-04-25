<?php

namespace App\Domains\Api\Auth\Controllers;

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\VenueType\Models\VenueType;
use Twilio\Rest\Client;
use Carbon\Carbon;

class RegisterController extends APIController
{    
    public function requestOtp(Request $request)
    {
        $request->validate([
            'contact_number' => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
        ]);

        $phone = $request->contact_number;
         // --- Set OTP based on environment ---
        if (app()->environment('production')) {
            $otp = rand(1000, 9999); 
        } else {
            $otp = 1234; 
        }

        $otpExpireMinutes = (int) config('otp.OTP_EXPIRE_MINUTES', 2);
        
        Cache::put("otp:$phone", $otp, now()->addMinutes($otpExpireMinutes));
        Cache::put("otp_attempts:$phone", 0, now()->addMinutes($otpExpireMinutes));
        Cache::put("otp_last_sent:$phone", Carbon::now(), now()->addMinutes($otpExpireMinutes));

        try {
            if (app()->environment('production')) {
                $this->sendTwilioOtp($phone, $otp);
            }
            
            // For testing purposes - include OTP in response
            $data = ['otp' => $otp];
            
            return $this->apiSuccess($data, trans('api.otp_sent'));
        } catch (\Throwable $th) {
            return $this->apiError(trans('api.otp_failed'), 'otp_failed', ['error' => $th->getMessage()], 500);
        }
    }
    
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'contact_number' => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
            'otp' => ['required', 'string', 'digits:4'],
        ]);

        $phone = $request->contact_number;
        $otp = $request->otp;

        $cachedOtp = Cache::get("otp:$phone");
        $attempts = Cache::get("otp_attempts:$phone", 0);

        if (!$cachedOtp) {
            return $this->apiError(trans('api.otp_expired'), 'otp_expired');
        }

        if ($attempts >= (int) config('otp.OTP_MAX_ATTEMPTS', 5)) {
            return $this->apiError(trans('api.otp_max_attempts'), 'otp_max_attempts');
        }

        if ($cachedOtp != $otp) {
            Cache::increment("otp_attempts:$phone");
            return $this->apiError(trans('api.otp_invalid'), 'otp_invalid');
        }

        // OTP correct → delete it
        Cache::forget("otp:$phone");
        Cache::forget("otp_attempts:$phone");

        return $this->apiSuccess([], trans('api.otp_verified'));
    }
    
    public function resendOtp(Request $request)
    {
        $request->validate([
            'contact_number' => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
        ]);

        $phone = $request->contact_number;
        $lastSent = Cache::get("otp_last_sent:$phone");

        $cooldownSeconds = (int) config('otp.OTP_RESEND_COOLDOWN', 30);
        
        if ($lastSent && $lastSent->diffInSeconds(now()) < $cooldownSeconds) {
            $remainingSeconds = round($cooldownSeconds - $lastSent->diffInSeconds(now()));
            return $this->apiError(trans('api.otp_cooldown', ['seconds' => $remainingSeconds]), 'otp_cooldown', [], 429);
        }                
        return $this->requestOtp($request);
    }

    public function registerStep1(Request $request)
    {
        $request->validate([
            'contact_number'     => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
            'user_type'          => ['required', 'in:host,member'], 
            'company_name'       => ['required_if:user_type,host', 'nullable', 'string', 'max:255'],
            'name'               => ['required_if:user_type,member', 'nullable', 'string', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'event_location_id' =>  ['required_if:user_type,member','nullable','integer','exists:event_locations,id'],
            'email'              => [
                'required',
                'email:dns',
                'regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i',
                'unique:users,email,NULL,id,deleted_at,NULL'
            ],
            'instagram_handle'  => ['required', 'string', 'max:255'],
            'tiktok'            => ['nullable', 'string', 'max:255'],
        ]);

        Cache::put(
            "reg_step1:$request->contact_number", 
            $request->only('user_type','company_name','name','event_location_id','email','instagram_handle','tiktok',
            ), 
            now()->addMinutes(30)
        );

        return $this->apiSuccess([], trans('api.step1_completed'));
    }

    
    public function registerStep2(Request $request)
    {
        $request->validate([
            'contact_number'        => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
            'venue_name'          => ['required', 'string', 'max:255'],
            'venue_type'          => ['required', 'exists:venue_types,uuid,deleted_at,NULL'], // unsigned BIGINT (no negatives)
            'venue_description'   => ['required', 'string'],
        ]);
        
        $step1 = Cache::get("reg_step1:$request->contact_number");
        if (!$step1) {
            return $this->apiError(trans('api.complete_step_1'), 'complete_step_1');
        }

        if ($step1['user_type'] !== 'host') {
            return $this->apiError(trans('api.registration.step2_host'), 'step2_host');
        }

        Cache::put("reg_step2:$request->contact_number", $request->only('venue_name','venue_type','venue_description'), now()->addMinutes(30));

        return $this->apiSuccess([], trans('api.step2_completed'));
    }

    public function registerStep3(Request $request)
    {
        $request->validate([
            'contact_number' => ['required', 'regex:/^\+\d{10,15}$/', 'unique:users,contact_number,NULL,id,deleted_at,NULL'],
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/',
            'is_consent' => ['required', 'boolean'],
        ]);
        
        $step1 = Cache::get("reg_step1:$request->contact_number");
        
        if (!$step1) {
            return $this->apiError(trans('api.registration.step1_notcomplete'), 'step1_notcomplete');
        }

        $userType = $step1['user_type'];
        
        // For host registration, step2 is required
        if ($userType === 'host') {
            $step2 = Cache::get("reg_step2:$request->contact_number");
            if (!$step2) {
                return $this->apiError(trans('api.registration.complete_venue_step'), 'complete_venue_step');
            }
        } else {
            // For member registration, step2 is not needed
            $step2 = null;
        }


        try {
            // Base user data
            $userData = [
                'name' => $step1['name'],   
                'company_name' => $step1['company_name'] ?? null, 
                'email' => $step1['email'],            
                'contact_number' => $request->contact_number,
                'instagram_handle' => normalize_social_handle($step1['instagram_handle'] ?? null),
                'tiktok'           => normalize_social_handle($step1['tiktok'] ?? null),
                'password' => Hash::make($request->password),
                'status' => 'active',
                'event_location_id' => $step1['event_location_id'] ?? null, // HERE
                'consent_at' => $request->is_consent ? now() : null
            ];

            if(isset($step2['venue_type']) && !empty($step2['venue_type'])){
                $venueType = VenueType::where('uuid', $step2['venue_type'])->first();
                $step2['venue_type'] = $venueType->id;
            }

            // Add venue data for hosts
            if ($userType === 'host' && $step2) {
                $userData['venue_name'] = $step2['venue_name'];
                $userData['venue_type'] = $step2['venue_type'];
                $userData['venue_description'] = $step2['venue_description'];
                $userData['approval_status'] = 0; // Hosts need approval
            } else {
                // Members don't need venue info or approval
                $userData['venue_name'] = null;
                $userData['venue_type'] = null;
                $userData['venue_description'] = null;
                $userData['approval_status'] = 0; // Members are auto-approved
            }

            $user = User::create($userData);
            
            // Assign appropriate role
            if ($userType === 'host') {
                $roleId = config('constant.roles.host', 3);
            } else {
                $roleId = config('constant.roles.member', 4);
            }
            
            if ($roleId) {
                $user->roles()->attach($roleId);
            }

            // Clean cache
            Cache::forget("reg_step1:$request->contact_number");
            if ($userType === 'host') {
                Cache::forget("reg_step2:$request->contact_number");
            }

            $data = [
                'user_id' => $user->id,
                'user_type' => $userType
            ];

            $message = $userType === 'host' ? trans('api.host.registration_completed') : trans('api.member.registration_completed');

            return $this->apiSuccess($data, $message);
            
        } catch (\Throwable $th) {
            return $this->apiError(trans('api.registration_failed'), 'registration_failed', ['error' => $th->getMessage()], 500);
        }
    }

    // --- HELPER: Send OTP via Twilio ---
    protected function sendTwilioOtp($phone, $otp)
    {
        $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));
        $twilio->messages->create($phone, [
            'from' => config('services.twilio.from'),
            'body' => "Your OTP is: $otp. It will expire in " . (int) config('otp.OTP_EXPIRE_MINUTES', 2) . " minutes."
        ]);
    }
}