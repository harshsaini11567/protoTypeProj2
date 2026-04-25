<div class="form_area">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="name" class="form-label">
                @lang('cruds.event_location.fields.name') <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="name" name="name" value="{{ isset($eventLocation) ? $eventLocation->name : '' }}" required>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="submitBtn fill-btn">@lang('global.save')</button>
</div>
