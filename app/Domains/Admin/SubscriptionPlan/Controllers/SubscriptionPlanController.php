<?php

namespace App\Domains\Admin\SubscriptionPlan\Controllers;

use App\Domains\Admin\SubscriptionPlan\DataTables\SubscriptionPlanDataTable;
use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use App\Domains\Admin\SubscriptionPlan\Requests\SubscriptionPlanStoreRequest;
use App\Domains\Admin\SubscriptionPlan\Requests\SubscriptionPlanUpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Product as StripeProduct;
use Stripe\Price as StripePrice;
class SubscriptionPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SubscriptionPlanDataTable $dataTable)
    {
        abort_if(Gate::denies('subscription_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('SubscriptionPlan::index');
        } catch (\Throwable $th) {
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('subscription_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return view('SubscriptionPlan::create');
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
        }
    }

    public function store(SubscriptionPlanStoreRequest $request)
    {
        abort_if(Gate::denies('subscription_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $inputs = $request->only(['name','price','features']);

            $subscriptionPlan = SubscriptionPlan::create($inputs);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);
            
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('subscription_plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $subscriptionPlan = SubscriptionPlan::where('id', $id)->firstOrFail();
                
                $viewHTML = view('SubscriptionPlan::show', compact('subscriptionPlan'))->render();
                return response()->json(array('success' => true, 'htmlView'=>$viewHTML));
            }
            catch (\Throwable $th) {
                return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
            }
        }
        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400 );
    }

    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('subscription_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $subscriptionPlan = SubscriptionPlan::where('id', $id)->first();
            return view('SubscriptionPlan::edit', compact('subscriptionPlan'));
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getmessage()], 400 );
        }
    }

    public function update(SubscriptionPlanUpdateRequest $request, SubscriptionPlan $subscriptionPlan)
    {
        abort_if(Gate::denies('subscription_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();

        try {
            $inputs = $request->only(['name', 'price', 'currency', 'features']);
            $oldPrice = $subscriptionPlan->price;

            // Update DB first
            $inputs['event_per_month'] = $inputs['features']['events_per_month'];
            $subscriptionPlan->update($inputs);

            // Sync with Stripe
            Stripe::setApiKey(config('services.stripe.secret'));

            // --- Update Product on Stripe ---
            if (!empty($subscriptionPlan->stripe_product_id)) {
                StripeProduct::update($subscriptionPlan->stripe_product_id, [
                    'name' => $subscriptionPlan->name,
                    'metadata' => [
                        'local_subscription_plan_id' => (string) $subscriptionPlan->id,
                        'currency' => $subscriptionPlan->currency,
                        'features' => json_encode($subscriptionPlan->features),
                        'app_env' => app()->environment(),
                    ],
                ]);
            }

            // --- Handle Price change ---
            if (!empty($subscriptionPlan->stripe_product_id) && $oldPrice != $subscriptionPlan->price) {
                $unitAmount = (int) round($subscriptionPlan->price * 100);

                $price = StripePrice::create([
                    'product' => $subscriptionPlan->stripe_product_id,
                    'currency' => strtolower($subscriptionPlan->currency ?? 'EUR'),
                    'unit_amount' => $unitAmount,
                    'recurring' => [
                        'interval' => 'month', // or pull dynamically if needed
                        'interval_count' => 1,
                    ],
                    'metadata' => [
                        'local_subscription_plan_id' => (string) $subscriptionPlan->id,
                        'app_env' => app()->environment(),
                    ],
                ]);

                // Save new Stripe Price ID
                $subscriptionPlan->stripe_price_id = $price->id;
                $subscriptionPlan->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $th->getMessage()], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('subscription_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $subscriptionPlan = SubscriptionPlan::where('id', $id)->first();
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.crud.delete_record'),
                ];
                return response()->json($response);
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => $th->getMessage()], 400 );
            }
        }
        return response()->json(['success' => false, 'error' => trans('messages.error_message')], 400 );
    }
}
