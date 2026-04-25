<div class="modal fade common_modal" id="ViewEvent" tabindex="-1" role="dialog" aria-labelledby="viewEventLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="viewEventLabel">
                    @lang('global.show') @lang('cruds.event.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>

                                <tr>
                                    <th style="width:150px;">@lang('cruds.event.fields.name')</th>
                                    <td id="event_name">{{ $event->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event.fields.category')</th>
                                    <td id="event_category">{{ $event->category->name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.event.fields.host')</th>
                                    <td id="event_host">{{ $hostName ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.member_limit')</th>
                                    <td id="event_member_limit">{{ $event->member_limit ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.city_location')</th>
                                    <td id="city_location">{{ $event->eventLocation->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.description')</th>
                                    <td id="event_description">{{ $event->description ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.event_date_time')</th>
                                    <td id="event_date_time">{{ $event->event_date_time->format(config('constant.frontend_date_format.date_time'))  ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.event_end_date_time')</th>
                                    <td id="event_end_date_time">{{ $event->event_end_date_time->format(config('constant.frontend_date_format.date_time'))  ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event.fields.created_at')</th>
                                    <td id="event_created_at">{{ $event->created_at->format(config('constant.frontend_date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>

                                {{-- IMAGES --}}
                                <tr>
                                    <th>@lang('cruds.event.fields.images')</th>
                                    <td id="event_images">
                                        @if(!empty($event->cover_image_url))
                                        <div class="d-flex flex-wrap gap-2 position-relative">
                                            {{-- @foreach($images as $img) --}}
                                            <div class="position-relative">
                                                <a href="{{$event->cover_image_url}}" data-fancybox="gallery-images">
                                                    <img src="{{$event->cover_image_url }}" class="img-thumbnail rounded" style="width:120px; height:120px; object-fit:cover;">
                                               </a>
                                               <!-- Download Button -->
                                                <a href="{{ $event->cover_image_url }}" download class="btn btn-sm btn-dark image_download_btn position-absolute">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                        <path d="M13.6997 7.41699C16.6997 7.67533 17.9247 9.21699 17.9247 12.592V12.7003C17.9247 16.4253 16.4331 17.917 12.7081 17.917H7.28307C3.55807 17.917 2.06641 16.4253 2.06641 12.7003V12.592C2.06641 9.24199 3.27474 7.70033 6.22474 7.42533" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <g opacity="0.4">
                                                            <path d="M10 1.66699V12.4003" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M12.7923 10.542L10.0007 13.3337L7.20898 10.542" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </g>
                                                    </svg>
                                                </a>
                                            </div>
                                            {{-- @endforeach --}}
                                        </div>
                                        @else
                                        <span>@lang('messages.images_unavailable_error')</span>
                                        @endif
                                    </td>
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