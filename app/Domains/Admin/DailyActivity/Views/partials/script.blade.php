<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>

{!! $dataTable->scripts() !!}

<script>

$(document).on('shown.bs.modal', '.modal', function () {
    $('.select2_field').select2({
        width: '100%',
        dropdownParent: $(this),
    });
});


// ================= CREATE =================
@can('daily_activity_create')
$(document).on("click", ".btnAddActivity", function() {
    pageLoader();

    console.log("create");

    $.ajax({
        type: 'GET',
        url: "{{ route('daily_activity.create') }}",
        success: function (response) {
            if(response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#AddActivity').modal('show');
            } else {
                toasterAlert('error', response.error);
            }
        },
        complete: function() {
            pageLoader('hide');
        }
    });
});


$(document).on('submit','#AddActivityForm', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: "{{ route('daily_activity.store') }}",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#AddActivity').modal('hide');
                $('#activity-table').DataTable().ajax.reload();
                toasterAlert('success', response.message);
            } else {
                toasterAlert('error', response.error);
            }
        }
    });
});
@endcan


// ================= VIEW =================
@can('daily_activity_show')
$(document).on("click", ".btnViewActivity", function() {
    let url = $(this).data('href');

    $.get(url, function(response){
        if(response.success){
            $('.popup_render_div').html(response.htmlView);
            $('#ViewActivity').modal('show');
        }
    });
});
@endcan


// ================= EDIT =================
@can('daily_activity_edit')
$(document).on("click", ".btnEditActivity", function() {
    let url = $(this).data('href');

    $.get(url, function(response){
        if(response.success){
            $('.popup_render_div').html(response.htmlView);
            $('#EditActivity').modal('show');
        }
    });
});


$(document).on('submit','#EditActivityForm', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let url = $(this).data('href');

    $.ajax({
        type: 'POST',
        url: url,
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#EditActivity').modal('hide');
                $('#activity-table').DataTable().ajax.reload();
                toasterAlert('success', response.message);
            }
        }
    });
});
@endcan


// ================= DELETE =================
@can('daily_activity_delete')
$(document).on("click",".deleteActivityBtn", function() {

    let url = $(this).data('href');

    Swal.fire({
        title: "Are you sure?",
        icon: "warning",
        showCancelButton: true,
    }).then(function(result) {
        if (result.isConfirmed) {
            $.ajax({
                type: 'DELETE',
                url: url,
                data: { _token: "{{ csrf_token() }}" },
                success: function (response) {
                    if(response.success) {
                        $('#activity-table').DataTable().ajax.reload();
                        toasterAlert('success', response.message);
                    }
                }
            });
        }
    });
});
@endcan

////////////////////////////////////////////////////////


let activityIndex = 1;

// initialize select2
function initializeSelect2() {
    $('.select2_field').select2({
        width: '100%',
        dropdownParent: $('#AddActivity')
    });
}

// modal open
$(document).on('shown.bs.modal', '#AddActivity', function () {
    initializeSelect2();
});

// add new activity block
$(document).on('click', '.addMoreBtn', function () {

    let projectOptions = `
        <option value="">Select Project</option>
        @foreach ($projects as $project)
            <option value="{{ $project->id }}">
                {{ $project->name }}
            </option>
        @endforeach
    `;

    let html = `
        <div class="activity-item border rounded p-4 mb-4">

            <div class="row g-3">

                <div class="col-md-10">
                    <div class="form-group">
                        <label class="form-label">
                            Project <span class="text-danger">*</span>
                        </label>

                        <select name="activities[${activityIndex}][project_id]"
                            class="form-control select2_field"
                            required>
                            ${projectOptions}
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label class="form-label d-block invisible">
                            Button
                        </label>

                        <button type="button"
                            class="btn btn-danger removeBtn w-100">
                            -
                        </button>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Task Type
                        </label>

                        <select name="activities[${activityIndex}][task_type]"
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

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Task Details
                        </label>

                        <input type="text"
                            name="activities[${activityIndex}][task_details]"
                            class="form-control"
                            placeholder="Enter task details">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            Status
                        </label>

                        <select name="activities[${activityIndex}][status]"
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
    `;

    $('#activity-wrapper').append(html);

    initializeSelect2();

    activityIndex++;
});

// remove block
$(document).on('click', '.removeBtn', function () {
    $(this).closest('.activity-item').remove();
});

</script>