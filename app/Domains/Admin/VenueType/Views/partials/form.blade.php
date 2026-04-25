<div class="form_area">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="name" class="form-label">
                @lang('cruds.venue_type.fields.name') <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="{{ isset($venueType) ? $venueType->name : '' }}" required>
        </div>
    </div>


    @if(isset($venueType))
        @if($venueType->created_by)
            <input type="hidden" name="created_by" value="{{ $venueType->created_by }}">
        @endif
        @if($venueType->updated_by)
            <input type="hidden" name="updated_by" value="{{ auth()->id() }}">
        @endif
    @else
        <input type="hidden" name="created_by" value="{{ auth()->id() }}">
        <input type="hidden" name="updated_by" value="{{ auth()->id() }}">
    @endif
</div>

<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">@lang('global.close')</button>
        <button type="submit" class="submitBtn fill-btn">{{ isset($venueType) ? __('global.update') : __('global.save') }}</button>
    </div>
</div>
