<?php

namespace App\Domains\Api\Subscription\Controllers;

use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\Subscription\Models\PaymentMethod;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\User\Models\User;
use App\Domains\Admin\Subscription\Mail\NewSubscriptionNotificationMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionSuccessfulMail;
use Illuminate\Http\Request;
use App\Http\Controllers\APIController;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class SubscriptionController extends APIController
{

    public function history()
    {
        $user = Auth::user();

        $subscriptions = UserSubscription::where('user_id', $user->id)
            ->with(['plan', 'transactions.paymentMethod'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($subscriptions->isEmpty()) {
            return $this->apiError(trans('messages.no_subscription_history'), 'no_subscription_history', [], 404);
        }

        $active = $subscriptions->filter(fn($s) => $s->end_date >= now() && $s->status == 'active') // $s->end_date >= now() && 
            ->map(function ($subscription) {
                $transaction = $subscription->transactions->first();
                return [
                    'subscription_id' => $subscription->id,
                    'plan_id'         => $subscription->plan_id,
                    'plan_name'       => $subscription->plan?->name ?? '',
                    'plan_status'     => $subscription->status,
                    'duration'        => 'month',
                    'currency'        => $transaction->currency,
                    'currency_symbol' => config('constant.currencySymbols.'.$transaction->currency) ?? '',
                    // 'plan_price'      => $transaction->amount ?? 0,
                    'plan_price'      => formatPrice($transaction->amount ?? 0,'' ?? null) ?? '',
                    'next_billing_date' => $subscription->end_date ? $subscription->end_date->format(config('constant.date_format.date_time')): null,
                    'card_brand'      => $transaction?->paymentMethod?->card_brand ?? null,
                    'card_last4'      => $transaction?->paymentMethod?->card_last4 ?? null,
                    'is_cancelled'   => $subscription->cancel_at ? true : false,
                ];
            })
            ->values();

        $expired = $subscriptions->filter(fn($s) => $s->end_date < now() || $s->status != 'active')
            ->map(function ($subscription) {
                $transaction = $subscription->transactions->first();
                return [
                    'plan_id'       => $subscription->plan_id,
                    'plan_name'     => $subscription->plan?->name ?? '',
                    'plan_status'   => $subscription->status,
                    'duration'        => 'month',
                    'currency'        => $transaction->currency,
                    // 'plan_price'    => $transaction->amount ?? 0,
                    'plan_price'      => formatPrice($transaction->amount ?? 0,'' ?? null) ?? '',
                    'card_brand'    => $transaction?->paymentMethod?->card_brand ?? null,
                    'card_last4'    => $transaction?->paymentMethod?->card_last4 ?? null,
                    'plan_end_date' => optional(
                        $subscription->status == 'expired' ? $subscription->end_date : $subscription->canceled_at
                    )->format(config('constant.frontend_date_format.date_time')),
                ];
            })
            ->values();

        return $this->apiSuccess([
            'active_subscriptions'  => $active,
            'expired_subscriptions' => $expired,
        ]);
    }


    public function createStripeCustomer(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = $request->user();

            // if already exists
            if (!empty($user->stripe_user_id)) {
                $stripeCustomerId = $user->stripe_user_id;
            } else {
                $stripe = new StripeClient(env('STRIPE_SECRET'));

                $customer = $stripe->customers->create([
                    'name'  => $user->name,
                    'email' => $user->email,
                    'metadata' => [
                        'user_id' => $user->id
                    ]
                ]);
                $stripeCustomerId = $customer->id;
            }

            DB::commit(); 

            // save in DB
            $user->update([
                'stripe_user_id' => $stripeCustomerId
            ]);

            return $this->apiSuccess(['stripe_customer_id' => $stripeCustomerId]);
        } catch (\Throwable $th) {
            DB::rollBack(); // rollback if any error
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function createSubscription(Request $request)
    {
        $request->validate([
            'plan_id'        => ['required', 'exists:subscription_plans,id,deleted_at,NULL'],
            'payment_method_id' => ['nullable', 'string', 'max:255'],
 
        ], [], [
            'plan_id' => trans('cruds.api.plan_id'),
            'payment_method_id' => trans('cruds.api.payment_id'),
        ]);
 
        DB::beginTransaction();
 
        try {
            $user = $request->user();
            // Check if user exists
            if (!$user) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 403);
            }
 
            //  $user = Auth::user();
            $roleId = $user->roles()->first()?->id;
 
            //  Restrict only users with role "host"
            if ($roleId !== config('constant.roles.host')) {
                return $this->apiError(trans('messages.only_host_can_buy_plan'), 'only_host_can_buy_plan', [], 403);
            }
 
            $plan = SubscriptionPlan::where('id', $request->plan_id)->firstOrFail();
 
            // 🔹 Save Payment Method first
            $paymentMethod = $this->savePaymentMethodForUser($user, $request);
 
            $planAlreadySubscribed = UserSubscription::where('user_id', $user->id)
                ->where('plan_id', $plan->id)
                ->where('end_date', '>=', now())
                ->whereStatus('active')
                // ->with('plan.translation')
                ->exists();
 
            if ($planAlreadySubscribed) {
                return $this->apiError(trans('messages.already_subscribed_plan'), 'already_subscribed_plan', [], 403);
            }
 
            
            UserSubscription::where('user_id', $user->id)->where('status', 'active')->update(['status' => 'cancelled', 'canceled_at' => now()]);
 
                
            // Save subscription in DB
            $sub = UserSubscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                // 'stripe_subscription_id' => $subscription->id,
                'stripe_subscription_id' => "sub_".uniqid(), // dummy id for now
                
                'status' => 'active',
                'start_date' => now(),
                'plan_details'      => $plan->toArray(),
                'end_date' => now()->addMonth(), // adjust according to plan interval
                'auto_renew' => true, // adjust according to plan interval
            ]);

            Transaction::create([
                'user_id'         => $user->id,
                'subscription_id' => $sub->id,
                'plan_id'         => $plan->id,
                'payment_method_id' => $paymentMethod->id,
                'amount'          => $plan->price,
                'currency'        => $plan->currency ?? config('constant.currency', 'CHF'),
                'currency_symbol' => config('constant.currencySymbols.'.$plan->currency) ?? '',
                'payment_status'  => 'paid',
                'payment_method'  => 'stripe',
                'payment_data'    => json_encode(config('constant.payment_data_dummy_need_remove_after_ios')), // aad json data here
                'user_data'       => $user->toArray(),
                'plan_data'       => $plan->toArray(),
            ]);

            DB::commit();
 
            Mail::to($user->email)->send(
                new SubscriptionSuccessfulMail(
                    $user,
                    $plan,
                    $sub->start_date,
                    $sub->end_date,
                    $plan->price
                )
            );


            $superAdmin = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Super Admin');
            })->first();

            Mail::to($superAdmin['email'])->send(
                new NewSubscriptionNotificationMail(
                    $superAdmin,
                    $user,
                    $plan,
                    $sub->start_date,
                    $sub->end_date,
                    $plan->price
                )
            );
 
            return $this->apiSuccess(['subscription' => $sub], 'Subscription added successfully', 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    protected function savePaymentMethodForUser($user, $request)
    {
        /* $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        // Retrieve Stripe payment method
        $stripePaymentMethod = $stripe->paymentMethods->retrieve($request->payment_method_id);

        // Detect type automatically if not passed
        $type = $request->type ?? $stripePaymentMethod->type; // 'card', 'twint', etc.

        // Attach to Stripe customer
        $stripe->paymentMethods->attach($request->payment_method_id, [
            'customer' => $user->stripe_user_id,
        ]);

        // Extract card details safely if type is card
        $cardBrand = $cardLast4 = $expMonth = $expYear = null;
        if ($type === 'card' && isset($stripePaymentMethod->card)) {
            $cardBrand = $stripePaymentMethod->card->brand ?? null;
            $cardLast4 = $stripePaymentMethod->card->last4 ?? null;
            $expMonth  = $stripePaymentMethod->card->exp_month ?? null;
            $expYear   = $stripePaymentMethod->card->exp_year ?? null;
        } */

        // Save or update in DB
        $paymentMethod = PaymentMethod::create(
            [
                'user_id' => $user->id,
                'type' => "card",
                'card_brand' => "IOS",
                'card_last4' => "2219",
                'expiry_month' => "12",
                'expiry_year' => "2047",
                'is_default' =>  true,
            ]
        );

        // Update Stripe default if needed
        /* if ($paymentMethod->is_default) {
            $stripe->customers->update($user->stripe_user_id, [
                'invoice_settings' => ['default_payment_method' => $request->payment_method_id]
            ]);
        } */

        return $paymentMethod;
    }

    public function cancel(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:user_subscriptions,id',
        ], [], [
            'subscription_id' => trans('cruds.api.subscription_id'),
        ]);

        DB::beginTransaction();

        try {
            $subscription = UserSubscription::findOrFail($request->subscription_id);

            $subscription->status = "active_cancelled";
            $subscription->save();

            DB::commit();

            return $this->apiSuccess([], trans('messages.subscription_cancelled'));
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->apiError($e->getMessage() ?: trans('messages.error_message'));
        }
    }

    // iOS IAP Verify Apple Purchase
    public function verifyApplePurchase(Request $request)
    {
        $request->validate([
            'receipt_data' => 'required|string'
        ]);

        DB::beginTransaction();

        try {

            $url = config('services.apple.url') . "verifyReceipt";
            $receiptData = $request->receipt_data;

            Log::info('Verify Apple: receiptData Data:', ['receiptData' => $receiptData]);

            $response = Http::post($url, [
                'receipt-data' => $receiptData,
                'password' => config('services.apple.shared_secret'),
                'exclude-old-transactions' => true
            ]);

            $data = $response->json();

            // Sandbox redirect
            if (($data['status'] ?? null) == 21007) {
                // Log::info('Verify Sandbox receipt detected. Retrying in sandbox.');

                $sandboxUrl = config('services.apple.sandbox_url') . "verifyReceipt";

                $response = Http::post($sandboxUrl, [
                    'receipt-data' => $receiptData,
                    'password' => config('services.apple.shared_secret'),
                    'exclude-old-transactions' => true
                ]);

                $data = $response->json();
            }

            Log::info('Verify Apple: response data:', ['data' => $data]);

            if (($data['status'] ?? null) !== 0) {
                return $this->apiError('Invalid receipt');
            }

            if (empty($data['latest_receipt_info'])) {
                return $this->apiError('No subscription data found');
            }

            $master = $request->user();
            // $language = $master->language;

            if (!$master->roles()->where('name', 'Host')->exists()) {
                 return $this->apiError(trans('messages.only_host_can_buy_plan'));
            }

            $nowMs = now()->timestamp * 1000;

            $activeItem = collect($data['latest_receipt_info'])
                ->filter(fn($item) =>
                    isset($item['expires_date_ms']) &&
                    $item['expires_date_ms'] > $nowMs
                )
                ->sortByDesc('expires_date_ms')
                ->first();

            Log::info('Verify Apple: Active subscription item:', ['latest' => $activeItem]);

            if (!$activeItem) {
                return $this->apiError('No active subscription found');
            }

            # Prevent Duplicate Transaction

            $existingTransaction = Transaction::where('payment_id', $activeItem['transaction_id'])->first();


            $productId = $activeItem['product_id'];
            $plan = SubscriptionPlan::where('ios_product_id', $productId)->firstOrFail();
            $price = $plan->price;

            // Fetch next plan once and reuse
            $nextPlanData = $this->getNextPlan($data, $productId);

            $activeSubscription = UserSubscription::where('user_id', $master->id)
            ->where('status', 'active')
            ->latest()
            ->first();

            Log::info('Verify Apple: Active subscription before update:', ['active_subscription' => $activeSubscription]);
            
            if ($activeSubscription && $nextPlanData) {
                $activeSubscription->update(['scheduled_plan' => $nextPlanData['plan_id']]);
            }
            #

            if ($existingTransaction) {

                $currentPlanName = $existingTransaction->subscription->plan->{"name"} ?? null;

                $responseData = [
                    'current_plan' => $currentPlanName,
                    // 'next_plan' => $this->getNextPlan($data, $activeItem['product_id'], $language)
                    'next_plan' => $nextPlanData
                ];

                $message = trans('messages.subscription_payment_added', [
                    'plan_name' => $currentPlanName ?? ''
                ]);

                 Log::info('Verify Apple: Duplicate transaction prevented', [
                    'user_id' => $master->id,
                    'transaction_id' => $activeItem['transaction_id'],
                    'response' => [
                        'success' => true,
                        'message' => $message,
                        'data' => $responseData
                    ]
                ]); 

                DB::commit();

                return $this->apiSuccess($responseData, $message);
            }

            // $productId = $activeItem['product_id'];
            // $plan = Plan::where('ios_product_id', $productId)->firstOrFail();
            // $price = $plan->monthly_price;

            $startDate = Carbon::createFromTimestampMs(
                $activeItem['purchase_date_ms'],
                'UTC'
            )->setTimezone(config('app.timezone'));

            $endDate = Carbon::createFromTimestampMs(
                $activeItem['expires_date_ms'],
                'UTC'
            )->setTimezone(config('app.timezone'));

            // $activeSubscription = UserSubscription::where('user_id', $master->id)
            //     ->where('status', 'active')
            //     ->latest()
            //     ->first();

            if ($activeSubscription && $activeSubscription->plan_id !== $plan->id) {
                // $activeSubscription->update(['status' => 'active_cancelled']);
            }

            $userSubscription = UserSubscription::create([
                'user_id' => $master->id,
                'plan_id' => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'original_transaction_id' => $activeItem['original_transaction_id'],
                'transaction_id' => $activeItem['transaction_id'],
                'price' => $price,
                'plan_details' => $plan->toArray(),
            ]);

            Transaction::create([
                'user_id' => $master->id,
                'subscription_id' => $userSubscription->id,
                'payment_id' => $activeItem['transaction_id'],
                'registration_id' => $activeItem['transaction_id'],
                'amount' => $price,
                'plan_id' => $plan->id,
                'payment_status' => 'paid',
                'payment_method' => 'app_store',
                'payment_data' => $activeItem,
                'user_data' => $master->toArray(),
            ]);

            // if ($master->is_ban == 1) {
            //     $master->update(['is_ban' => 0]);
            //     sendUserNotification(
            //         $master->id,
            //         'master_unbanned_title',
            //         'master_sub_unbanned_message',
            //         'subscription_ban_status'
            //     );
            // }

            DB::commit();

            $responseData = [
                'current_plan' => $plan->{'name'},
                // 'next_plan' => $this->getNextPlan($data, $productId, $language)
                'next_plan' => $nextPlanData
            ];

            $message = trans('messages.subscription_payment_added', [
                'plan_name' => $plan->{'name'}
            ]);

            Log::info('Verify Apple: Subscription stored successfully', [
                'user_id' => $master->id,
                'plan_id' => $plan->id,
                'transaction_id' => $activeItem['transaction_id'],
                'response' => [
                    'success' => true,
                    'message' => $message,
                    'data' => $responseData
                ]
            ]); 


            // Change Date format
            $startDate = $startDate->format(config('constant.date_format.date'));
            $endDate   = $endDate->format(config('constant.date_format.date'));

            //   Send Mail To Master
            Mail::to($master->email)->send(new SubscriptionSuccessfulMail($master, $plan, $startDate, $endDate, $price));
            $superAdmin = User::whereHas('roles', function ($query) {
                $query->where('name', 'Super Admin');
            })->first();

            // // Send Mail to Superadmin
            Mail::to($superAdmin['email'])->send(new NewSubscriptionNotificationMail($superAdmin['name'], $master, $plan, $startDate, $endDate, $price));


            return $this->apiSuccess($responseData, $message);

        } catch (\Throwable $th) {

            DB::rollBack();

            Log::info('Error:', [
                'error' => $th->getMessage(),
                'line' => $th->getLine()
            ]);

            return $this->apiError($th->getMessage());
        }
    }

    private function getNextPlan($data, $currentProductId)
    {
        if (!empty($data['pending_renewal_info'][0]['auto_renew_product_id'])) {

            $nextProductId = $data['pending_renewal_info'][0]['auto_renew_product_id'];

            if ($nextProductId !== $currentProductId) {

                $nextPlan = SubscriptionPlan::where('ios_product_id', $nextProductId)->first();

                if ($nextPlan) {
                    return [
                        'plan_id' => $nextPlan->id,
                        'plan_name' => $nextPlan->{'name'},
                        'product_id' => $nextProductId
                    ];
                }
            }
        }
        return false;
    }

}
