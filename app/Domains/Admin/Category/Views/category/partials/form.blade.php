<div class="form_area">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="name" class="form-label">
                @lang('cruds.category.fields.name') <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="{{ isset($category) ? $category->name : '' }}" required>
        </div>
    </div>

    {{-- Optional: hidden fields for creator/updater --}}
    {{-- @if(isset($category))
        @if($category->created_by)
            <input type="hidden" name="created_by" value="{{ $category->created_by }}">
        @endif
        @if($category->updated_by)
            <input type="hidden" name="updated_by" value="{{ auth()->id() }}">
        @endif
    @else
        <input type="hidden" name="created_by" value="{{ auth()->id() }}">
        <input type="hidden" name="updated_by" value="{{ auth()->id() }}">
    @endif --}}
</div>

<div class="card-footer">
    <button type="submit" class="submitBtn fill-btn">{{ isset($category) ? __('global.update') : __('global.save') }}</button>
    <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button> -->
</div>
