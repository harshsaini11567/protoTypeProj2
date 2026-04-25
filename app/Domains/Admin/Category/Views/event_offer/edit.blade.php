<div class="modal fade edit_modal common_modal" id="EditEventOffer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true">
    <div class="modal-dialog max-w-550 modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.edit') @lang('cruds.event_offer.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" enctype="multipart/form-data">
                <form id="EditEventOfferForm" data-href="{{route('event-offers.update', $eventOffer->uuid)}}">
                    @csrf
                    @method('PUT')
                    @include('Category::event_offer.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>