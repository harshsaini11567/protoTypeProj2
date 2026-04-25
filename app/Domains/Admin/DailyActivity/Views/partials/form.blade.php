<div class="form_area">

    {{-- Common Fields --}}
    <div class="row g-3 mb-4 d-flex" style="width:100%;">

        {{-- Report Date --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">
                    Report Date <span class="text-danger">*</span>
                </label>

                <input type="date"
                    name="report_date"
                    class="form-control"
                    value="{{ date('Y-m-d') }}"
                    max="{{ date('Y-m-d') }}"
                    required>
            </div>
        </div>

        {{-- Total Work Hours --}}
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">
                    Total Work Hours <span class="text-danger">*</span>
                </label>

                <input type="number"
                    name="work_hours"
                    class="form-control"
                    min="0.5"
                    max="24"
                    step="0.5"
                    placeholder="Enter work hours"
                    required>
            </div>
        </div>

    </div>

    {{-- Dynamic Activity Wrapper --}}
    <div id="activity-wrapper">

        {{-- First Activity Block --}}
        <div class="activity-item border rounded p-4 mb-4">

            <div class="row g-3">

                {{-- Project --}}
                <div class="col-md-10">
                    <div class="form-group">
                        <label class="form-label">
                            Project <span class="text-danger">*</span>
                        </label>

                        <select name="activities[0][project_id]"
                            class="form-control select2_field"
                            required>
                            <option value="">Select Project</option>

                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Add Button --}}
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="form-label d-block invisible">
                            Button
                        </label>

                        <button type="button"
                            class="btn btn-success addMoreBtn w-100">
                            +
                        </button>
                    </div>
                </div>

                {{-- Task Type --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Task Type
                        </label>

                        <select name="activities[0][task_type]"
                            class="form-control">
                            <option value="">Select Option</option>
                            <option value="R&D">R & D</option>
                            <option value="Setup">Setup</option>
                            <option value="Main Task">Main Task</option>
                            <option value="Bug">Bug</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                {{-- Task Details --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Task Details
                        </label>

                        <input type="text"
                            name="activities[0][task_details]"
                            class="form-control"
                            placeholder="Enter task details">
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Status
                        </label>

                        <select name="activities[0][status]"
                            class="form-control">
                            <option value="">Select Status</option>
                            <option value="initial">Initial (0-30%)</option>
                            <option value="midlevel">Midlevel (30-70%)</option>
                            <option value="final">Final (70-100%)</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<div class="card-footer">
    <div class="form_btn p-0">
        <button type="button"
            class="def-btn"
            data-bs-dismiss="modal">
            @lang('global.close')
        </button>

        <button type="submit"
            class="submitBtn fill-btn">
            @lang('global.save')
        </button>
    </div>
</div>