<div class="modal fade show common_modal" id="ViewEventReview" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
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
                                    <th style="width:150px;">@lang('cruds.event_review.fields.event_name')</th>
                                    <td>{{ $eventName ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_review.fields.member')</th>
                                    <td>{{ $eventReview->member?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_review.fields.host')</th>
                                    <td>{{ $hostName ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.event_review.fields.review')</th>
                                    <td>{{ $eventReview->review ? $eventReview->review : 'N/A' }}</td>
                                </tr>
                                @if(!empty($eventReview->creator))
                                    <tr>
                                        <th>@lang('cruds.event_review.fields.created_by')</th>
                                        <td>{{ $eventReview->creator->name }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <th>@lang('cruds.event_review.fields.created_at')</th>
                                    <td>{{ $eventReview->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.event_review.fields.updated_at')</th>
                                    <td>{{ $eventReview->updated_at?->translatedFormat(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>

                                  <!-- Attachments Section -->
                                @if(!empty($eventReview->attachment_urls) && count($eventReview->attachment_urls) > 0)

                                    @php
                                        $images = [];
                                        $videos = [];

                                        foreach ($eventReview->attachment_urls as $url) {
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
                                        <th style="width:150px;">@lang('cruds.event_review.fields.images')</th>
                                        <td>
                                            @if(count($images) > 0)
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($images as $img)
                                                        <a href="{{ $img }}" data-fancybox="gallery-images">
                                                            <img src="{{ $img }}" class="img-thumbnail rounded"
                                                                style="width:120px; height:120px; object-fit:cover;">
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span>@lang('messages.images_unavailable_error')</span>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- VIDEOS ROW --}}
                                    <tr>
                                        <th style="width:150px;">@lang('cruds.event_review.fields.videos')</th>
                                        <td>
                                            @if(count($videos) > 0)
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($videos as $vid)
                                                        <a href="{{ $vid }}" data-fancybox="gallery-videos">
                                                            <video class="rounded border"
                                                                style="width:120px; height:120px; object-fit:cover;">
                                                                <source src="{{ $vid }}" type="video/mp4">
                                                            </video>
                                                        </a>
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