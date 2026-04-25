<div class="form_area">

    {{-- Project Name --}}
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label class="form-label">
                Project Name <span class="text-danger">*</span>
            </label>

            <input type="text"
                name="name"
                class="form-control"
                placeholder="Enter project name"
                value="{{ isset($project) ? $project->name : '' }}"
                required>
        </div>
    </div>

    {{-- Status --}}
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label class="form-label">
                Status <span class="text-danger">*</span>
            </label>

            <select name="status" class="form-control" required>
                <option value="">Select Status</option>

                <option value="active"
                    {{ (isset($project) && $project->status == 'active') ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ (isset($project) && $project->status == 'inactive') ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>
    </div>

    {{-- Description --}}
    <div class="col-12">
        <div class="form-group">
            <label class="form-label">
                Description
            </label>

            <textarea name="description"
                class="form-control"
                placeholder="Enter project description">{{ isset($project) ? $project->description : '' }}</textarea>
        </div>
    </div>

</div>

<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">
            @lang('global.close')
        </button>

        <button type="submit" class="submitBtn fill-btn">
            @lang('global.save')
        </button>
    </div>
</div>