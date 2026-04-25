<div class="modal fade show common_modal" id="ViewTransaction" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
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
                                    <th>@lang('cruds.transaction.fields.name')</th>
                                    <td>
                                        {{ ucwords($transaction['user']['name'] 
                                            ?? $transaction['user_data']['name'] 
                                            ?? '-') }}
                                    </td>

                                 </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.plan')</th>
                                    <td>{{ $transaction['subscription']['plan']['name'] ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.amount')</th>
                                    <td>{{ formatPrice($transaction['amount'], $transaction['currency']) ?? '' }}</td>
                                </tr>

                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'paid'    => 'success',
                                        'failed'  => 'danger',
                                    ];
                                @endphp
                                <tr>
                                    <th>@lang('cruds.transaction.fields.payment_status')</th>
                                    <td>
                                        <span class="badge bg-{{ $statusColors[$transaction['payment_status']] ?? 'secondary' }}">
                                            {{ ucfirst($transaction['payment_status'] ?? 'N/A') }}
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.payment_method')</th>
                                    <td>{{ ucfirst($transaction['payment_method'] ?? 'N/A') }}</td>
                                </tr>

                                @php
                                    $paymentData = $transaction['payment_data'] ?? [];
                                @endphp
                                @if(!empty($paymentData))

                                    <!-- <tr><th>Gateway</th><td>{{ ucfirst($paymentData['gateway'] ?? 'N/A') }}</td></tr>
                                    <tr><th>Card Type</th><td>{{ $paymentData['card_type'] ?? 'N/A' }}</td></tr> -->
                       
                                @endif

                                @php
                                    $userData = $transaction['user_data'] ?? [];
                                @endphp
                                @if(!empty($userData))
                                    <tr><th>Status</th><td>{{ ucfirst($userData['status'] ?? 'N/A') }}</td></tr>
                                @endif

                                <tr>
                                    <th>@lang('cruds.transaction.fields.created_at')</th>
                                    <td>{{ \Carbon\Carbon::parse($transaction['created_at'])->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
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