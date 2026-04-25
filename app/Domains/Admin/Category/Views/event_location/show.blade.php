<div class="modal fade show common_modal" id="ViewEventLocation" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    @lang('global.show') @lang('cruds.event_location.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_location.fields.name')</th>
                                    <td>{{ $eventLocation->name ?? 'N/A' }}</td>
                                </tr>
                                @if(!empty($eventLocation->creator))
                                <tr>
                                    <th>@lang('cruds.event_location.fields.created_by')</th>
                                    <td>{{ $eventLocation->creator->name }}</td>
                                </tr>
                                @endif

                                @if(!empty($eventLocation->updater))
                                <tr>
                                    <th>@lang('cruds.event_location.fields.updated_by')</th>
                                    <td>{{ $eventLocation->updater->name }}</td>
                                </tr>
                                @endif

                                <tr>
                                    <th>@lang('cruds.event_location.fields.created_at')</th>
                                    <td>{{ $eventLocation->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_location.fields.updated_at')</th>
                                    <td>{{ $eventLocation->updated_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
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