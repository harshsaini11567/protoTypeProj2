<?php

namespace App\Domains\Api\Subscription\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Core\Subscription\Models\PaymentMethod;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class PaymentMethodController extends APIController
{
      public function PaymentMethodsList(Request $request)
    {
        try {
            $user = $request->user();

            $paymentMethods = PaymentMethod::where('user_id', $user->id)->get()
            ->map(function($paymentMethod){
                return [
                    'id' => $paymentMethod->id,
                    'type' => $paymentMethod->type,
                    'stripe_payment_method_id' => $paymentMethod->stripe_payment_method_id,
                    'card_brand' => $paymentMethod->card_brand,
                    'card_last4' => $paymentMethod->card_last4,
                    'expiry_month' => $paymentMethod->expiry_month,
                    'expiry_year' => $paymentMethod->expiry_year,
                    'is_default' => $paymentMethod->is_default ?? 0
                ];
            });
            
            return $this->apiSuccess(['payment_methods' => $paymentMethods]);
        } catch (\Throwable $e) {
         
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function createSetupIntent(Request $request)
    {
        try {
            $user = $request->user();
            $stripe = new StripeClient(env('STRIPE_SECRET'));

            // Create SetupIntent for card or Twint
            $setupIntent = $stripe->setupIntents->create([
                'customer' => $user->stripe_customer_id,
                'payment_method_types' => ['card', 'twint'],
            ]);
            return $this->apiSuccess(['client_secret' => $setupIntent->client_secret]);
        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function savePaymentMethod(Request $request)
    {
        $request->validate([
            'type' => 'required|in:card,twint',
            'payment_method_id' => 'required|string|unique:payment_methods,stripe_payment_method_id',
            'is_default' => 'sometimes|boolean',
        ], [], [
            'type' => trans('cruds.api.type'),
            'payment_method_id' => trans('cruds.api.payment_id'),
            'is_default' => trans('cruds.api.is_default'),
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            // 🔹 Retrieve full payment method details from Stripe
            $stripePaymentMethod = $stripe->paymentMethods->retrieve($request->payment_method_id);

            // 🔹 Attach payment method to Stripe customer
            $stripe->paymentMethods->attach($request->payment_method_id, [
                'customer' => $user->stripe_user_id,
            ]);

            // 🔹 Extract card details safely
            $cardBrand = $stripePaymentMethod->card->brand ?? null;
            $cardLast4 = $stripePaymentMethod->card->last4 ?? null;
            $expMonth  = $stripePaymentMethod->card->exp_month ?? null;
            $expYear   = $stripePaymentMethod->card->exp_year ?? null;

            // 🔹 Save in your database
            $paymentMethod = PaymentMethod::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'stripe_payment_method_id' => $request->payment_method_id,
                'card_brand' => $cardBrand,
                'card_last4' => $cardLast4,
                'expiry_month' => $expMonth,
                'expiry_year' => $expYear,
                'is_default' => $request->is_default ?? true,
            ]);

            // 🔹 Update Stripe default payment method
            if ($paymentMethod->is_default) {
                $stripe->customers->update($user->stripe_user_id, [
                    'invoice_settings' => ['default_payment_method' => $request->payment_method_id]
                ]);
            }

            DB::commit();

            return $this->apiSuccess(['payment_method' => $paymentMethod]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }


    public function setDefault(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:payment_methods,id',
        ]);

        DB::beginTransaction();
        try {
            $user = $request->user();
            $stripe = new StripeClient(env('STRIPE_SECRET'));

            PaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);

            $paymentMethod = PaymentMethod::findOrFail($request->id);
            $paymentMethod->update(['is_default' => true]);

            $stripe->customers->update($user->stripe_user_id, [
                'invoice_settings' => ['default_payment_method' => $paymentMethod->stripe_payment_method_id]
            ]);

            DB::commit();
            
            return $this->apiSuccess([], 'Default payment method updated');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
        
    }

    public function remove($id)
    {
        DB::beginTransaction();
        try {
            $paymentMethod = PaymentMethod::findOrFail($id);
            if(!$paymentMethod){
                return $this->apiError('Payment Method Not Found', 'payment_method_not_found', [], 500);
            }
            $stripe = new StripeClient(env('STRIPE_SECRET'));
            $stripe->paymentMethods->detach($paymentMethod->stripe_payment_method_id);
            $paymentMethod->delete();

            DB::commit();
            
            return $this->apiSuccess([], 'Payment method removed');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }
}
