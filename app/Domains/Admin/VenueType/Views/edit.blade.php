<div class="modal fade edit_modal common_modal" id="EditVenueType" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog max-w-550 modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.edit') @lang('cruds.venue_type.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" enctype="multipart/form-data">
                <form id="EditVenueTypeForm" data-href="{{route('venue-types.update', $venueType->uuid)}}">
                    @csrf
                    @method('PUT')
                    @include('VenueType::partials.form')
                </form>
            </div>
        </div>
    </div>
</div>