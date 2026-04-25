<div class="modal fade show common_modal" id="ViewSubscription" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    @lang('global.show') @lang('cruds.event_review.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">

                            <tbody>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.name')</th>
                                    <td>{{ ucwords($subscription->user->name) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.plan')</th>
                                    <td>{{ $subscription->plan_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.price')</th>
                                    <td>{{ $subscription->price ?? 'N/A' }} {{ config('constant.currencySymbols.'.$subscription->currency) ?? '' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.start_date')</th>
                                    <td>{{ optional($subscription->start_date)->format(config('constant.date_format.date')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.end_date')</th>
                                    <td>{{ optional($subscription->end_date)->format(config('constant.date_format.date')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.status')</th>
                                    <td>
                                        @php
                                        $statusColors = [
                                            'active' => 'success',
                                            'expired' => 'danger',
                                            'cancelled' => 'warning',
                                            'active_cancelled' => 'info',
                                            'in_grace' => 'secondary',
                                        ];
                                        $statusLabel = config('constant.subscription_status')[$subscription->status] ?? 'N/A';
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$subscription->status] ?? 'secondary' }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.subscription.fields.created_at')</th>
                                    <td>{{ optional($subscription->created_at)->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="fill-btn m-0" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>
        </div>
    </div>
</div>