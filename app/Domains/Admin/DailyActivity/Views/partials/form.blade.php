<div class="form_area">

    {{-- COMMON FIELDS --}}
    <div class="row g-3 mb-4">

        {{-- REPORT DATE --}}
        <div class="col-md-6">
            <label class="form-label">
                Report Date <span class="text-danger">*</span>
            </label>

            <input type="date"
                   name="report_date"
                   class="form-control"
                   value="{{ old('report_date', date('Y-m-d')) }}"
                   max="{{ date('Y-m-d') }}"
                   required>
        </div>

        {{-- WORK HOURS --}}
        <div class="col-md-6">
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

    {{-- DYNAMIC WRAPPER --}}
    <div id="activity-wrapper">

        {{-- FIRST ROW --}}
        <div class="activity-item border rounded p-3 mb-3">

            <div class="row g-3 align-items-end">

                {{-- PROJECT --}}
                <div class="col-md-10">
                    <label class="form-label">
                        Project <span class="text-danger">*</span>
                    </label>

                    <select name="activities[0][project_id]"
                            class="form-control select2_field"
                            required>
                        <option value="">Select Project</option>

                        @foreach ($projects ?? [] as $project)
                            <option value="{{ $project->id }}">
                                {{ $project->name ?? $project->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ADD BUTTON --}}
                <div class="col-md-2">
                    <label class="form-label invisible">+</label>

                    <button type="button"
                            class="btn btn-success w-100 addMoreBtn">
                        +
                    </button>
                </div>

                {{-- TASK TYPE --}}
                <div class="col-md-4">
                    <label class="form-label">Task Type</label>

                    <select name="activities[0][task_type]"
                            class="form-control">
                        <option value="">Select</option>
                        <option value="R&D">R & D</option>
                        <option value="Setup">Setup</option>
                        <option value="Main Task">Main Task</option>
                        <option value="Bug">Bug</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                {{-- TASK DETAILS --}}
                <div class="col-md-4">
                    <label class="form-label">Task Details</label>

                    <input type="text"
                           name="activities[0][task_details]"
                           class="form-control"
                           placeholder="Enter task details">
                </div>

                {{-- STATUS --}}
                <div class="col-md-4">
                    <label class="form-label">Status</label>

                    <select name="activities[0][status]"
                            class="form-control">
                        <option value="">Select</option>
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

{{-- FOOTER --}}
<div class="card-footer">
    <div class="form_btn d-flex gap-2 justify-content-end">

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