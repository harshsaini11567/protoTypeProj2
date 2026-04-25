<div class="form_area">
    <div class="col-12">
        <div class="form-group position-relative select2_parent">
            <label for="category_id" class="form-label">@lang('cruds.event_offer.fields.category_id')  <span class="text-danger">*</span></label>
            <select name="category_id" id="category_id" class="form-control select2_field default_select outline_gray">
                <option value="">@lang('global.select')</option>
                @foreach ($categories as $category)
                    <option value="{{$category->uuid}}" {{ isset($eventOffer) && $eventOffer->category_id == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <label for="name" class="form-label">@lang('cruds.event_offer.fields.name') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" value="{{ isset($eventOffer) ? $eventOffer->name : '' }}" required>
        </div>
    </div>
</div>

<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">@lang('global.close')</button>
        <button type="submit" class="submitBtn fill-btn">{{ isset($eventOffer) ? __('global.update') : __('global.save') }}</button>
    </div>
</div>
