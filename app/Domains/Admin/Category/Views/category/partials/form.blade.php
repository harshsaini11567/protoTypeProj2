<div class="form_area">

    {{-- CATEGORY NAME --}}
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">
                @lang('cruds.category.fields.name') <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control"
                   name="name"
                   value="{{ $category->name ?? '' }}"
                   required>
        </div>
    </div>

    {{-- PARENT CATEGORY (SUBCATEGORY SUPPORT) --}}
    <div class="col-sm-12 mt-3">
        <div class="form-group">
            <label class="form-label">
                Parent Category
            </label>

            <select name="parent_id" class="form-control select2_field">
                <option value="">-- Main Category --</option>

                @foreach($parentCategories ?? [] as $parent)
                    <option value="{{ $parent->id }}"
                        {{ isset($category) && $category->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }}
                    </option>
                @endforeach

            </select>
        </div>
    </div>

</div>

<div class="card-footer mt-3">
    <button type="submit" class="submitBtn fill-btn">
        {{ isset($category) ? __('global.update') : __('global.save') }}
    </button>
</div>