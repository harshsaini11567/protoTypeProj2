<div class="form_area">
    <div class="col-12">
        <div class="form-group">
            <label for="name" class="form-label">
                @lang('cruds.subscription_plan.fields.name') <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="name" name="name"
                value="{{ old('name', $subscriptionPlan->name ?? '') }}" required>
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label for="price" class="form-label">
                @lang('cruds.subscription_plan.fields.price') <span class="text-danger">*</span>
            </label>
            <input type="number" class="form-control" min="0" step="0.01" id="price" name="price"
                value="{{ old('price', $subscriptionPlan->price ?? '') }}" required>
        </div>
    </div>

    <!-- Dynamic Features -->
    <div class="col-12">
        <div class="mb-3 form-group">
            <label class="form-label fw-bold text-white mb-2">
                @lang('cruds.subscription_plan.fields.features')
            </label>

            @foreach (config('subscription_plans.features') as $key => $feature)
                @php
                    $isRequired = in_array($key, ['placement', 'access', 'support']);
                    $currentValue = old("features.$key", $subscriptionPlan->features[$key] ?? '');
                @endphp
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">
                            {{ $feature['label'] }}
                            @if($isRequired)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                    </div>
                    <div class="col-md-8 feature-wrap">
                        @if ($feature['type'] === 'select')
                            <select name="features[{{ $key }}]" 
                                class="form-select feature-input {{ $isRequired ? 'required' : '' }}"
                                {{ $isRequired ? 'required' : '' }}>
                                <option value="">-- Select --</option>
                                @foreach ($feature['options'] as $option)
                                    <option value="{{ $option }}"
                                        {{ $currentValue == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input 
                            type="{{ $key === 'events_per_month' ? 'number' : 'text' }}" 
                            name="features[{{ $key }}]" 
                                class="form-control feature-input {{ $isRequired ? 'required' : '' }}"
                                placeholder="{{ $feature['placeholder'] ?? '' }}"
                                value="{{ $currentValue }}"
                                {{ $isRequired ? 'required' : '' }} />
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>

<div class="card-footer px-0 pt-3">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">@lang('global.cancel')</button>
        <button type="submit" class="fill-btn submitBtn">{{ isset($subscriptionPlan) ? __('global.update') : __('global.save') }}</button>
    </div>
</div>