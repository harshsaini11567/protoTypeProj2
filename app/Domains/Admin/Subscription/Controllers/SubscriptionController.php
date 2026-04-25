<?php

namespace App\Domains\Admin\Subscription\Controllers;

use App\Domains\Admin\Subscription\DataTables\SubscriptionDataTable;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function index(SubscriptionDataTable $dataTable)
    {
        abort_if(Gate::denies('subscription_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Subscription::index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('subscription_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $subscription = UserSubscription::with('plan')->findOrFail($id);

            $subscription->plan_name = $subscription->plan?->name ?? 'N/A';
            $subscription->price     = $subscription->plan?->price ?? 'N/A';
            $subscription->currency  = $subscription->plan?->currency ?? 'N/A';

            $viewHTML = view('Subscription::show', compact('subscription'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400 );
        }
    }
}
