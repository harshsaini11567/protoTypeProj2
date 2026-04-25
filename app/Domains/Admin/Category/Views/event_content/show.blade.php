<div class="modal fade show common_modal" id="ViewEventContent" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    @lang('global.show') @lang('cruds.event_content.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-24px pb-32px">
                <div class="card-body">
                    <div class="normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.event_name')</th>
                                    <td>{{ $eventName ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.title')</th>
                                    <td>{{ $eventContent->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.host')</th>
                                    <td>{{ $hostName ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.description')</th>
                                    <td>{{ $eventContent->description ? $eventContent->description : 'N/A' }}</td>
                                </tr>
                                @if(!empty($eventContent->creator))
                                <tr>
                                    <th>@lang('cruds.event_content.fields.created_by')</th>
                                    <td>{{ $eventContent->creator->name }}</td>
                                </tr>
                                @endif

                                <tr>
                                    <th>@lang('cruds.event_content.fields.created_at')</th>
                                    <td>{{ $eventContent->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_content.fields.updated_at')</th>
                                    <td>{{ $eventContent->updated_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <!-- Attachments Section -->
                                @if(!empty($eventContent->attachment_urls) && count($eventContent->attachment_urls) > 0)

                                @php
                                $images = [];
                                $videos = [];

                                foreach ($eventContent->attachment_urls as $url) {
                                $ext = strtolower(pathinfo($url, PATHINFO_EXTENSION));
                                if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                                $images[] = $url;
                                } elseif (in_array($ext, ['mp4','mov','webm'])) {
                                $videos[] = $url;
                                }
                                }
                                @endphp

                                {{-- IMAGES ROW --}}
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.images')</th>
                                    <td>
                                        @if(count($images) > 0)
                                        <div class="d-flex flex-wrap gap-2">
                                            {{-- @foreach($images as $img)
                                                        <a href="{{ $img }}" data-fancybox="gallery-images">
                                                            <img src="{{ $img }}" class="img-thumbnail rounded"
                                                                style="width:120px; height:120px; object-fit:cover;">
                                                        </a>
                                                    @endforeach --}}
                                            @foreach($images as $img)
                                            <div class="position-relative">
                                                <a href="{{ $img }}" data-fancybox="gallery-images">
                                                    <img src="{{ $img }}" class="img-thumbnail rounded"
                                                        style="width:120px; height:120px; object-fit:cover;">
                                                </a>

                                                <!-- Download Button -->
                                                <a href="{{ $img }}" download class="btn btn-sm btn-dark image_download_btn position-absolute">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                        <path d="M13.6997 7.41699C16.6997 7.67533 17.9247 9.21699 17.9247 12.592V12.7003C17.9247 16.4253 16.4331 17.917 12.7081 17.917H7.28307C3.55807 17.917 2.06641 16.4253 2.06641 12.7003V12.592C2.06641 9.24199 3.27474 7.70033 6.22474 7.42533" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <g opacity="0.4">
                                                            <path d="M10 1.66699V12.4003" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M12.7923 10.542L10.0007 13.3337L7.20898 10.542" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </g>
                                                    </svg>
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <span>@lang('messages.images_unavailable_error')</span>
                                        @endif
                                    </td>
                                </tr>

                                {{-- VIDEOS ROW --}}
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_content.fields.videos')</th>
                                    <td>
                                        @if(count($videos) > 0)
                                        <div class="d-flex flex-wrap gap-2">
                                            {{-- @foreach($videos as $vid)
                                            <a href="{{ $vid }}" data-fancybox="gallery-videos">
                                                <video class="rounded border"
                                                    style="width:120px; height:120px; object-fit:cover;">
                                                    <source src="{{ $vid }}" type="video/mp4">
                                                </video>
                                            </a>
                                            @endforeach --}}
                                            @foreach($videos as $vid)
                                            <div class="position-relative">
                                                <a href="{{ $vid }}" data-fancybox="gallery-videos">
                                                    <video class="rounded border"
                                                        style="width:120px; height:120px; object-fit:cover;">
                                                        <source src="{{ $vid }}" type="video/mp4">
                                                    </video>
                                                </a>

                                                <!-- Download Button -->
                                                <a href="{{ $vid }}" download class="btn btn-sm btn-dark image_download_btn position-absolute">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                        <path d="M13.6997 7.41699C16.6997 7.67533 17.9247 9.21699 17.9247 12.592V12.7003C17.9247 16.4253 16.4331 17.917 12.7081 17.917H7.28307C3.55807 17.917 2.06641 16.4253 2.06641 12.7003V12.592C2.06641 9.24199 3.27474 7.70033 6.22474 7.42533" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <g opacity="0.4">
                                                            <path d="M10 1.66699V12.4003" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M12.7923 10.542L10.0007 13.3337L7.20898 10.542" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </g>
                                                    </svg>
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <span>@lang('messages.videos_unavailable_error')</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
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