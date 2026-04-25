<?php
 
namespace App\Domains\Api\Subscription\Controllers;
 
use Illuminate\Http\Request;
use App\Http\Controllers\APIController;
use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Auth;
use App\Domains\Core\Subscription\Models\UserSubscription;
 
class PlanController extends APIController
{
 
     public function list()
    {
        try {
            $user = Auth::user();
 
            // Get all available plans
            $buyPlans = SubscriptionPlan::all();
 
            // Default: no active plan
            $activePlanId = null;
 
            $activeSubscription = UserSubscription::where('user_id', $user->id)
            ->where('end_date', '>=', now())
            ->whereStatus('active')
            ->with('plan')
            ->first();
 
            // Check if user is logged in and has an active plan
            if ($user) {
                $activePlan = DB::table('user_subscriptions')
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->latest('id')
                    ->first();
 
                if ($activePlan) {
                    $activePlanId = $activePlan->plan_id;
                }
            }
            // Clean and format plans
            $cleanPlans = $buyPlans->map(function ($plan) use ($activePlanId, $activeSubscription) {
                $planData = collect($plan)->except(['created_at', 'updated_at', 'deleted_at']);
               
                $featureOrder = [
                    'events_offers',
                    'events_per_month',
                    'placement',
                    'access',
                    'invitations',
                    'analytics',
                    'support',
                ];
 
                $features = $plan->features ?? [];
 
                $orderedFeatures = [];
                foreach ($featureOrder as $key) {
                    if (array_key_exists($key, $features)) {
                        $orderedFeatures[$key] = $features[$key];
                    }
                }
 
                foreach ($features as $key => $value) {
                    if (!array_key_exists($key, $orderedFeatures)) {
                        $orderedFeatures[$key] = $value;
                    }
                }
 
                $planData['features'] = $orderedFeatures;
 
                $planData['price'] = formatPrice($plan->price, '') ?? '';
                $planData['plan_status'] = ($plan->id == $activePlanId) ? 'active' : null;
                $planData['duration'] = 'month';
                $planData['currency_symbol'] = config('constant.currencySymbols.'.$plan->currency) ?? '';
                $planData['scheduled_plan'] = $activeSubscription && $activeSubscription->scheduled_plan === $plan->id ?? 0;
 
                return $planData;
            });
 
            return $this->apiSuccess(['buy_plans' => $cleanPlans]);
 
        } catch (\Exception $e) {
            return $this->apiError(__('api.something_went_wrong'));
        }
    }
}
 