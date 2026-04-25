<div class="modal fade show common_modal" id="ViewSubscriptionPlan" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" >
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">{{ ucwords($subscriptionPlan->name) ?? 'N/A' }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-24px pb-32px simple_content_show">
                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.name')</h5></div>
                    <div class="col-md-8">{{ ucwords($subscriptionPlan->name) ?? '' }}</div>
                </div>

                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.price')</h5></div>
                    {{-- <div class="col-md-8">{{ $subscriptionPlan->price ?? '' }} {{ config('constant.currencySymbols.'.$subscriptionPlan->currency) ?? '' }}</div> --}}
                    <div class="col-md-8">{{ formatPrice($subscriptionPlan->price, $subscriptionPlan->currency) }}</div>
                </div>

                <div class="row">
                    <div class="col-md-4"><h4>@lang('cruds.subscription_plan.fields.features')</h4></div>
                </div>
                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.events_per_month')</h5></div>
                    <div class="col-md-8">{{ $subscriptionPlan->features['events_per_month'] ?? "N/A" }}</div>
                </div>

                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.placement')</h5></div>
                    <div class="col-md-8">{{ $subscriptionPlan->features['placement'] ?? "N/A" }}</div>
                </div>
                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.invitations')</h5></div>
                    <div class="col-md-8">{{ $subscriptionPlan->features['invitations'] ?? "N/A" }}</div>
                </div>
                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.support')</h5></div>
                    <div class="col-md-8">{{ $subscriptionPlan->features['support'] ?? "N/A" }}</div>
                </div>
                <div class="row">
                    <div class="col-md-4"><h5>@lang('cruds.subscription_plan.fields.cancellation')</h5></div>
                    <div class="col-md-8">{{ $subscriptionPlan->features['cancellation'] ?? "N/A" }}</div>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>
        </div>
    </div>
</div>
