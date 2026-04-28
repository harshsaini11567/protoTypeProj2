<div class="form_area">
    <div class="row">
        {{-- TITLE --}}
        <div class="col-12">
            <div class="form-group">
                <label class="form-label">Project Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter project title" value="{{ $project->title ?? '' }}">
            </div>
        </div>

        {{-- CLIENT --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Client</label>
                <select name="client" class="form-control select2_field default_select outline_gray">
                    <option value="">Select Client</option>
                    @foreach(config('constant.clients', []) as $client)
                        <option value="{{ $client }}"
                            {{ isset($project) && $project->client == $client ? 'selected' : '' }}>
                            {{ $client }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- TYPE --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Project Type</label>
                <select name="type" class="form-control select2_field default_select outline_gray">
                    <option value="web" {{ isset($project) && $project->type == 'web' ? 'selected' : '' }}>Web App</option>
                    <option value="mobile" {{ isset($project) && $project->type == 'mobile' ? 'selected' : '' }}>Mobile App</option>
                    <option value="both" {{ isset($project) && $project->type == 'both' ? 'selected' : '' }}>Web + Mobile</option>
                </select>
            </div>
        </div>

        {{-- TECH STACK --}}
        <div class="col-12">
            <div class="form-group">
                <label class="form-label">Tech Stack</label>
                <select name="tech_stack[]" class="form-control select2_field default_select outline_gray" multiple>
                    @foreach(config('constant.tech_stack', []) as $tech)
                        <option value="{{ $tech }}"
                            @if(isset($project) && in_array($tech, $project->tech_stack ?? [])) selected @endif>
                            {{ $tech }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- PRE SALES --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Pre Sales Person</label>
                <select name="pre_sales_person_id" class="form-control select2_field default_select outline_gray">
                    <option value="">Select Pre Sales</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}"
                            {{ isset($project) && $project->pre_sales_person_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- POST SALES --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Post Sales Person</label>
                <select name="post_sales_person_id" class="form-control select2_field default_select outline_gray">
                    <option value="">Select Post Sales</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}"
                            {{ isset($project) && $project->post_sales_person_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- DURATION --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Duration Value</label>
                <input type="number"  name="duration_value" class="form-control" placeholder="e.g. 10" value="{{ $project->duration_value ?? '' }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Duration Type</label>
                <select name="duration_type" class="form-control default_select outline_gray">
                    <option value="hours" {{ isset($project) && $project->duration_type == 'hours' ? 'selected' : '' }}>Hours</option>
                    <option value="days" {{ isset($project) && $project->duration_type == 'days' ? 'selected' : '' }}>Days</option>
                </select>
            </div>
        </div>

        {{-- AWARD DATE (ONLY DATE) --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Award Date</label>
                <input type="date" name="award_date" class="form-control" value="{{ $project->award_date ?? '' }}">
            </div>
        </div>

        {{-- DELIVERY DATE (ONLY DATE) --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Estimated Delivery Date</label>
                <input type="date" name="estimated_delivery_date" class="form-control" value="{{ $project->estimated_delivery_date ?? '' }}">
            </div>
        </div>

        {{-- DESCRIPTION --}}
        <div class="col-12">
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Enter project description">{{ $project->description ?? '' }}</textarea>
            </div>
        </div>

    </div>
</div>

{{-- FOOTER --}}
<div class="card-footer mt-3">
    <div class="form_btn p-0 d-flex gap-2 justify-content-end">
        <button type="button" class="def-btn" data-bs-dismiss="modal">
            @lang('global.close')
        </button>
        <button type="submit" class="submitBtn fill-btn">
            @lang('global.save')
        </button>
    </div>
</div>