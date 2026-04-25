<?php

// namespace App\Domains\Api\SubscriptionPlan\Controllers;
namespace App\Domains\Api\Subscription\Controllers;


use App\Domains\Admin\Subscription\Mail\NewSubscriptionNotificationMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionSuccessfulMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionExpiredMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionExpiredRenewMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionCancelledMail;
use App\Domains\Core\Subscription\Models\Transactions;
use App\Http\Controllers\APIController;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use App\Domains\Core\User\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class WebhookController extends APIController
{
    public function handle(Request $request)
    {

        $signedPayload = $request->input('signedPayload');

        // Decode outer JWT header
        $header = json_decode(base64_decode(explode('.', $signedPayload)[0]), true);

        // Extract Apple's certificate from header
        $x5c = $header['x5c'][0];

        $publicKey = "-----BEGIN CERTIFICATE-----\n"
            . chunk_split($x5c, 64, "\n")
            . "-----END CERTIFICATE-----\n";

        // Decode & verify outer JWT
        $decoded = JWT::decode($signedPayload, new Key($publicKey, 'ES256'));

        $payload = (array) $decoded;

        // Decode nested signedTransactionInfo
        $transactionInfoJWT = $payload['data']->signedTransactionInfo ?? null;
        $transactionInfo = null;

        if ($transactionInfoJWT) {
            $transactionInfoDecoded = JWT::decode($transactionInfoJWT, new Key($publicKey, 'ES256'));
            $transactionInfo = (array) $transactionInfoDecoded;
        }

        // Decode nested signedRenewalInfo
        $renewalInfoJWT = $payload['data']->signedRenewalInfo ?? null;
        $renewalInfo = null;

        if ($renewalInfoJWT) {
            $renewalInfoDecoded = JWT::decode($renewalInfoJWT, new Key($publicKey, 'ES256'));
            $renewalInfo = (array) $renewalInfoDecoded;
        }

        // Merge everything for logging / processing
        $fullPayload = [
            'outer' => $payload,
            'transactionInfo' => $transactionInfo,
            'renewalInfo' => $renewalInfo,
        ];

        Log::info('Full Apple Payload:', $fullPayload);

        $type = $fullPayload['outer']['notificationType'];

        $info = $fullPayload['transactionInfo'];

        if (!$info) {
            return response()->json(['status' => 'ignored']);
        }

        // Only process renewal / purchase events
        if (!in_array($type, ['DID_RENEW', 'INTERACTIVE_RENEWAL', 'EXPIRED', 'DID_FAIL_TO_RENEW', 'DID_CHANGE_RENEWAL_PREF', 'DID_CHANGE_RENEWAL_STATUS'])) {
            return response()->json(['status' => 'ignored']);
        }

        switch ($type) {
            case 'DID_RENEW':
            case 'INTERACTIVE_RENEWAL':
                $this->updateSubscription($info);

                break;

            /**
             * ❌ FAIL (Billing issue)
             * Keep active until expiry
             */
            case 'DID_FAIL_TO_RENEW':

                $subscription = UserSubscription::where('transaction_id', $info['transactionId'])
                    ->where('status', 'active')
                    ->first();

                if ($subscription) {
                    $subscription->update(['status' => 'in_grace']);

                    $master = User::find($subscription->user_id);

                    if ($master) {
                        Mail::to($master->email)->send(new SubscriptionExpiredRenewMail($master));
                    }
                }

                break;

            /**
             * ⏰ DID_CHANGE_RENEWAL_PREF
             */
            case 'DID_CHANGE_RENEWAL_PREF':
                $subtype = $fullPayload['outer']['subtype'];
                if ($subtype == "UPGRADE") {
                    $subscription = UserSubscription::whereHas('plan', function ($q) {
                        $q->where('ios_product_id', 'BasicPartner');
                    })->where('original_transaction_id', $info['originalTransactionId'])->whereIn('status', ['active', 'active_cancelled', 'in_grace'])->first();

                    Log::info('DID_CHANGE_RENEWAL_PREF : subscription active', ['sub_act' => $subscription->plan->name ?? 'no', 'sub_id' => $subscription->id ?? 'no']);

                    $master = User::find($subscription->user_id);
                    $subscription->update(['status' => 'expired']);

                    // send mail to client regarding subscription expired due to subscription expire
                    Mail::to($master->email)->send(new SubscriptionExpiredMail($master));
                }

                break;

            case 'DID_CHANGE_RENEWAL_STATUS':
                $subtype = $fullPayload['outer']['subtype'];
                if ($subtype == "AUTO_RENEW_DISABLED") {
                    $subscription = UserSubscription::where('original_transaction_id', $info['originalTransactionId'])->whereIn('status', ['active', 'in_grace'])->first();
                    $subscription->update(['status' => 'active_cancelled']);

                    Log::info('DID_CHANGE_RENEWAL_PREF : subscription active', ['sub_act' => $subscription->plan->name ?? 'no', 'sub_id' => $subscription->id ?? 'no']);

                    $userId = $subscription->user_id;
                    // $master = User::with('masterDetail')->find($userId);
                    $master = User::find($userId);

                    // send mail to client regarding subscription expired due to subscription cancelled
                    Mail::to($master->email)->send(new SubscriptionCancelledMail($master));
                }
                break;

            case 'EXPIRED':
                // $subscription = UserSubscription::where('original_transaction_id', $info['originalTransactionId'])
                $subscription = UserSubscription::where('transaction_id', $info['transactionId'])
                    ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
                    ->first();

                Log::info('Verify Apple Webhook: Processing EXPIRED event', [
                    'transaction_id' => $info['transactionId'],
                    'original_transaction_id' => $info['originalTransactionId'],
                    'active_subscription_found' => $subscription ? 'yes' : 'no',
                ]);

                if ($subscription) {
                    $subscription->update(['status' => 'expired']);
                    $userId = $subscription->user_id;

                    // $master = User::with('masterDetail')->find($userId);
                    $master = User::find($userId);

                    Mail::to($master->email)->send(new SubscriptionExpiredMail($master));

                    Log::info('Apple Webhook: Subscription expired updated', [
                        'user_id' => $userId,
                        'transaction_id' => $info['transactionId'],
                        'status' => 'expired'
                    ]);
                } else {
                    Log::warning('Apple Webhook: No active subscription found to expire', [
                        'original_transaction_id' => $info['originalTransactionId']
                    ]);
                }
                break;

            /**
             * 🚫 CANCEL
             * User cancelled auto-renew
             * Access continues until expires_at
             */
            case 'CANCEL':

                $subscription = UserSubscription::where('transaction_id', $info['transactionId'])
                    ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])->first();
                    
                $userId = $subscription->user_id;
                
                if ($subscription) {
                }

                break;

            default:
                return response()->json(['status' => 'ignored']);
        }
        return response()->json(['status' => 'ok']);
    }


    private function updateSubscription($info)
    {
        DB::beginTransaction();
        try {
            // Prevent duplicate renewal
            if (UserSubscription::where('transaction_id', $info['transactionId'])->exists()) {
                return response()->json(['status' => 'duplicate']);
            }

            $startDate = Carbon::createFromTimestampMs($info['purchaseDate'], 'UTC')->setTimezone('UTC')->setTimezone(config('app.timezone'));
            $endDate = Carbon::createFromTimestampMs($info['expiresDate'], 'UTC')->setTimezone('UTC')->setTimezone(config('app.timezone'));

            $plan = SubscriptionPlan::where('ios_product_id', $info['productId'])->first();

            if (!$plan) {
                return response()->json(['status' => 'plan does not exists']);
            }

            // Expire previous active subscription
            $subscription = UserSubscription::where('original_transaction_id', $info['originalTransactionId'])->where('status', 'active')->first(); //->where('plan_id', $plan->id)

            if (!$subscription) {
                Log::warning('No active subscription found', $info);
                DB::rollBack();
                return;
            }

            $userId = $subscription->user_id;
            $subscription->update(['status' => 'expired']);

            // $master = User::with('masterDetail')->find($userId);
            $master = User::find($userId);

            $isHost = $master->roles()->where('name', 'Host')->exists();
            if (!$isHost) {
                return $this->apiError(trans('messages.only_host_can_buy_plan'));
            }
            // $masterDetails = $master->masterDetail;
            $masterDetails = $master;


            $price = $plan->price;

            // Create Subscription
            $userSubscription = UserSubscription::create([
                'user_id' => $userId,
                'plan_id'  => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'original_transaction_id' => $info['originalTransactionId'],
                'transaction_id' => $info['transactionId'],
                'plan_details' => $plan->toArray(),
            ]);
            // create Transaction Record
            $userSubscriptionId = $userSubscription->id;
            Transaction::create([
                'user_id' => $userId,
                'subscription_id' => $userSubscriptionId,
                'payment_id' => $info['transactionId'],
                'registration_id' => $info['transactionId'] ?? null,
                'amount' => $price,
                'plan_id' => $plan->id,
                'payment_status' => 'paid',
                'payment_method' => 'app_store',
                'payment_data'   => $info,
                'user_data' => $masterDetails->toArray(),
            ]);

            // Update if Master Ban
            // if ($master->is_ban == 1) {
            //     $master->update(['is_ban' => 0]);

            //     sendUserNotification($master->id, 'master_unbanned_title', 'master_sub_unbanned_message', 'subscription_ban_status');
            // }
            DB::commit();
        } catch (\Exception $th) {
            DB::rollback();
            Log::info('Apple Webhook updateSubscription error: ' . $th->getMessage() . ' at '  . $th->getLine());
        }

        try {
            // Change Date format
            $startDate = $startDate->format(config('constant.date_format.date'));
            $endDate   = $endDate->format(config('constant.date_format.date'));
            // Send Mail To Master
            Mail::to($master->email)->send(new SubscriptionSuccessfulMail($master, $plan, $startDate, $endDate, $price));

            // // Send Mail To Super Admin
            $superAdmin = User::whereHas('roles', function ($query) {
                $query->where('name', 'Super Admin');
            })->first();
            Mail::to(getSetting('support_email'))->send(new NewSubscriptionNotificationMail($superAdmin['name'], $master, $plan, $startDate, $endDate, $price));
        } catch (\Exception $th) {
            Log::info('Apple Webhook Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
        }
        Log::info('Apple Webhook Completed');
    }
}
