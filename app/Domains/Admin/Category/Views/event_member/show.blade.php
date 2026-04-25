<div class="modal fade common_modal" id="ViewEventMember" tabindex="-1" role="dialog" aria-labelledby="viewEventLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="viewEventLabel">
                    @lang('global.show') @lang('cruds.event_member.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.name')</th>
                                    <td>{{ $member->member?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.event_name')</th>
                                    <td>{{ $member->event?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.invited_by')</th>
                                    <td>{{ $member->invitedBy?->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event_member.fields.status')</th>
                                    {{-- <td>{{ ucfirst($member->status) ?? 'N/A' }}</td> --}}
                                    <td>
                                        @php $status = strtolower($member->status); @endphp

                                        @if($status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($status === 'accepted')
                                            <span class="badge bg-success">Accepted</span>
                                        @elseif($status === 'denied')
                                            <span class="badge bg-danger">Denied</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($member->status) }}</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event_member.fields.is_event_attended')</th>
                                    {{-- <td>{{ $member->is_event_attended ? 'Checked In' : 'Not Checked In' }}</td> --}}
                                    <td>
                                        @if($member->is_event_attended)
                                            <span class="badge bg-success">Checked In</span>
                                        @else
                                            <span class="badge bg-secondary">Not Checked In</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.attended_at')</th>
                                    <td>{{ $member->attended_at ? $member->attended_at->format(config('constant.frontend_date_format.date_time')) : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.scanned_by')</th>
                                    <td>{{ $member->event?->createdBy?->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event.title_singular') @lang('cruds.event.fields.event_date_time')</th>
                                    <td>{{ $member->event?->event_date_time?->format(config('constant.frontend_date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event.title_singular') @lang('cruds.event.fields.event_end_date_time')</th>
                                    <td>{{ $member->event?->event_end_date_time?->format(config('constant.frontend_date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_member.fields.qr_code')</th>
                                    <td>
                                        @if($member->qrImageUrl)
                                        <img src="{{ $member->qrImageUrl }}" alt="QR Code" style="width:150px;height:150px;">
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event_member.fields.created_at')</th>
                                    <td>{{ $member->created_at ?? 'N/A' }}</td>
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