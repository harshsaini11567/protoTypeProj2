<div class="modal fade show common_modal" id="ViewEventRule" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    @lang('global.show') @lang('cruds.event_rule.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_rule.fields.name')</th>
                                    <td>{{ $eventRule->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_rule.fields.name')</th>
                                    <td>{{ $eventRule->eventCategory ? $eventRule->eventCategory?->name : 'N/A' }}</td>
                                </tr>
                                @if(!empty($eventRule->creator))
                                    <tr>
                                        <th>@lang('cruds.event_rule.fields.created_by')</th>
                                        <td>{{ $eventRule->creator->name }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <th>@lang('cruds.event_rule.fields.created_at')</th>
                                    <td>{{ $eventRule->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_rule.fields.updated_at')</th>
                                    <td>{{ $eventRule->updated_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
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