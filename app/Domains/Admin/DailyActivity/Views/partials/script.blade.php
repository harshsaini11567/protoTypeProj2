<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" /> -->
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

{!! $dataTable->scripts() !!}

<script>
    $(document).on('shown.bs.modal', '.modal', function() {
        $('.select2_field').select2({
            width: '100%',
            dropdownParent: $(this),
        });
    });

    $(document).on('shown.bs.modal', '#AddActivity', function() {
        $('.select2_category').select2({
            width: '100%',
            dropdownParent: $('.work_log_top'),
            placeholder: "Select Category"
        });
    });

    function initSelect2(context = document) {

        $(context).find('.select2_field').each(function() {
            if (!$(this).hasClass("select2-hidden-accessible")) {
                $(this).select2({
                    width: '100%',
                    dropdownParent: $('#AddActivity')
                });
            }
        });

        $(context).find('.select2_time').each(function() {
            if (!$(this).hasClass("select2-hidden-accessible")) {
                $(this).select2({
                    width: '100%',
                    dropdownParent: $(this).closest('.work_log_hours'),
                    placeholder: "Select Time",
                    allowClear: false
                });
            }
        });

    }



    // ================= CREATE =================
    @can('daily_activity_create')
    $(document).on("click", ".btnAddActivity", function() {
        pageLoader();

        console.log("create");

        $.ajax({
            type: 'GET',
            url: "{{ route('daily_activity.create') }}",
            success: function(response) {
                if (response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddActivity').modal('show');

                    initSelect2('#AddActivity'); //  ADD THIS
                } else {
                    toasterAlert('error', response.error);
                }
            },
            complete: function() {
                pageLoader('hide');
            }
        });
    });


    $(document).on('submit', '#AddActivityForm', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: "{{ route('daily_activity.store') }}",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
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

        $.get(url, function(response) {
            if (response.success) {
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

        $.get(url, function(response) {
            if (response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#EditActivity').modal('show');
            }
        });
    });


    $(document).on('submit', '#EditActivityForm', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        let url = $(this).data('href');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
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
    $(document).on("click", ".deleteActivityBtn", function() {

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
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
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
    $(document).on('shown.bs.modal', '#AddActivity', function() {
        initializeSelect2();
    });

    // add new activity block
    $(document).on('click', '.addMoreBtn', function() {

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
    $(document).on('click', '.removeBtn', function() {
        $(this).closest('.activity-item').remove();
    });
</script>


<script>
    let taskIndex = 0;

    //  SVG CONSTANTS (IMPORTANT FIX)

    const deleteSVG = `<svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                            <path d="M7.21951 1.17073C6.4558 1.17073 5.80457 1.65856 5.56322 2.34141C5.45548 2.64622 5.12105 2.80599 4.81623 2.69825C4.51142 2.59051 4.35166 2.25608 4.4594 1.95127C4.86091 0.81529 5.94427 0 7.21951 0C8.49483 0 9.57815 0.81529 9.97971 1.95127C10.0874 2.25608 9.92765 2.59051 9.62287 2.69825C9.31801 2.80599 8.98357 2.64622 8.87586 2.34141C8.63454 1.65856 7.98322 1.17073 7.21951 1.17073Z" fill="#cfb7b9"/>
                            <path d="M0 3.70744C0 3.38415 0.26208 3.12207 0.585366 3.12207H13.8537C14.177 3.12207 14.4391 3.38415 14.4391 3.70744C14.4391 4.03072 14.177 4.2928 13.8537 4.2928H0.585366C0.26208 4.2928 0 4.03072 0 3.70744Z" fill="#cfb7b9"/>
                            <path d="M2.47023 5.61969C2.44873 5.29712 2.1698 5.05306 1.84723 5.07456C1.52466 5.09606 1.28059 5.37499 1.3021 5.69757L1.66382 11.1233C1.73054 12.1245 1.78444 12.9332 1.91086 13.5678C2.04229 14.2275 2.26584 14.7786 2.72758 15.2106C3.1893 15.6426 3.75403 15.8289 4.42107 15.9162C5.06266 16.0001 5.87318 16.0001 6.87657 16.0001H7.56246C8.56586 16.0001 9.37632 16.0001 10.018 15.9162C10.685 15.8289 11.2497 15.6426 11.7115 15.2106C12.1732 14.7786 12.3967 14.2275 12.5282 13.5678C12.6545 12.9332 12.7085 12.1245 12.7752 11.1233L13.1369 5.69757C13.1584 5.37499 12.9143 5.09606 12.5918 5.07456C12.2692 5.05306 11.9902 5.29712 11.9688 5.61969L11.6098 11.0043C11.5397 12.0564 11.4896 12.7883 11.38 13.339C11.2735 13.8733 11.125 14.156 10.9116 14.3557C10.6982 14.5553 10.4062 14.6847 9.86607 14.7554C9.30927 14.8282 8.57562 14.8294 7.52133 14.8294H6.9177C5.86342 14.8294 5.12972 14.8282 4.57292 14.7554C4.03282 14.6847 3.7408 14.5553 3.5274 14.3557C3.314 14.156 3.16545 13.8733 3.05903 13.339C2.94932 12.7883 2.89935 12.0564 2.82922 11.0043L2.47023 5.61969Z" fill="#cfb7b9"/>
                            <path d="M5.20978 7.02736C5.53147 6.9952 5.81828 7.2299 5.85051 7.55161L6.24076 11.4541C6.27291 11.7757 6.03822 12.0626 5.71651 12.0948C5.39484 12.1269 5.10797 11.8922 5.07581 11.5705L4.68557 7.66806C4.65339 7.34642 4.8881 7.05952 5.20978 7.02736Z" fill="#cfb7b9"/>
                            <path d="M9.75346 7.66806C9.78561 7.34642 9.55092 7.05952 9.22921 7.02736C8.90757 6.9952 8.62066 7.2299 8.5885 7.55161L8.19826 11.4541C8.1661 11.7757 8.4008 12.0626 8.72251 12.0948C9.04415 12.1269 9.33098 11.8922 9.36321 11.5705L9.75346 7.66806Z" fill="#cfb7b9"/>
                        </svg>`;

    const addTaskSVG = `
<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
    <path d="M13.4531 6.45312H7.54688V0.546875C7.54688 0.244836 7.30204 0 7 0C6.69796 0 6.45312 0.244836 6.45312 0.546875V6.45312H0.546875C0.244836 6.45312 0 6.69796 0 7C0 7.30204 0.244836 7.54688 0.546875 7.54688H6.45312V13.4531C6.45312 13.7552 6.69796 14 7 14C7.30204 14 7.54688 13.7552 7.54688 13.4531V7.54688H13.4531C13.7552 7.54688 14 7.30204 14 7C14 6.69796 13.7552 6.45312 13.4531 6.45312Z" fill="white"/>
</svg>`;

    const cancelSVG = `   <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <g clip-path="url(#clip0_2127_5)">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.256282 0.256282C0.59799 -0.0854272 1.15201 -0.0854272 1.49372 0.256282L7 5.76256L12.5063 0.256282C12.848 -0.0854272 13.402 -0.0854272 13.7437 0.256282C14.0854 0.59799 14.0854 1.15201 13.7437 1.49372L8.23744 7L13.7437 12.5063C14.0854 12.848 14.0854 13.402 13.7437 13.7437C13.402 14.0854 12.848 14.0854 12.5063 13.7437L7 8.23744L1.49372 13.7437C1.15201 14.0854 0.59799 14.0854 0.256282 13.7437C-0.0854272 13.402 -0.0854272 12.848 0.256282 12.5063L5.76256 7L0.256282 1.49372C-0.0854272 1.15201 -0.0854272 0.59799 0.256282 0.256282Z" fill="#cfb7b9"/>
                                    </g>
                                </svg>`;



    /* =========================
       GENERATE TIME OPTIONS
    ========================= */
function generateTimeOptions() {
    let options = '';

    for (let h = 0; h <= 12; h++) {
        for (let m = 0; m < 60; m += 1) {   // changed from 5 to 1
            let hh = String(h).padStart(2, '0');
            let mm = String(m).padStart(2, '0');

            options += `<option value="${hh}:${mm}"></option>`;
        }
    }

    return options;
}


    // ADD CATEGORY
    $(document).on("change", ".add-category", function() {

        // let categoryId = $(this).find("option:selected").val();
        // let categoryName = $(this).find("option:selected").text();

        let categoryId = $(this).val();
        let categoryName = $(this).find(":selected").text();

        if (!categoryId) return;

        let taskIndex = Date.now();

        let html = `
        <div class="work_log_item">

            <div class="work_log_item_top">
                <div class="work_log_item_left">
                    <span class="work_log_title blue_text">${categoryName}</span>
                    <span class="work_log_time">0 hrs</span>
                </div>

          

                          <div class="work_item_delete">
                            <button type="button" class="work_log_cancel">
                              ${deleteSVG}
                            </button>
                        </div>

            </div>

 

            <div class="work_log_item_body">

                <div class="work_log_itemRow">

                    <input type="hidden"
                        name="logs[${taskIndex}][category_id]"
                        value="${categoryId}">

                    <div class="work_log_input">
                        <input type="text"
                            name="logs[${taskIndex}][task_name]"
                            class="form-control"
                            placeholder="Enter your task">
                    </div>

                    <div class="work_log_hours">
                        <select name="logs[${taskIndex}][hours]"
                                class="form-control task-hours select2_time default_select outline_gray min-w-auto bg-light-theme arrow_none">
                            ${generateTimeSelectOptions()}
                        </select>
                        <span class="work_log_timeInfo">H</span>
                    </div>

                            <div class="work_log_close">
                                <button type="button" class="work_log_cancel">
                                ${cancelSVG}
                                </button>
                            </div>

                </div>

                <div class="new_task_block">
                    <button type="button"
                            class="new_task_addBtn"
                            data-category-id="${categoryId}">
                            ${addTaskSVG}
                        Add Task
                    </button>
                </div>

            </div>
        </div> `;

        $("#work_log_result").append(html);

        setTimeout(() => {
            initSelect2($('#work_log_result'));
        }, 50);
    });


    $(document).on("click", ".new_task_addBtn", function() {

        // let categoryId = $(this).data("category-id");
        let categoryId = $(this)
        .closest(".work_log_item_body")
        .find('input[name*="[category_id]"]')
        .first()
        .val();

        if (!categoryId) return;

        let taskIndex = Date.now();

        let html = `
        <div class="work_log_itemRow">

            <input type="hidden"
                name="logs[${taskIndex}][category_id]"
                value="${categoryId}">

            <div class="work_log_input">
                <input type="text"
                    name="logs[${taskIndex}][task_name]"
                    class="form-control"
                    placeholder="Enter your task">
            </div>

        <div class="work_log_hours">
            <select name="logs[${taskIndex}][hours]"
                    class="form-control task-hours select2_time default_select outline_gray min-w-auto bg-light-theme arrow_none">
                ${generateTimeSelectOptions()}
            </select>
             <span class="work_log_timeInfo">H</span>
        </div>

            <div class="work_log_close">
                <button type="button" class="work_log_cancel">
                    ${cancelSVG}
                </button>
            </div>

        </div> `;

        $(this)
            .closest(".work_log_item_body")
            .find(".new_task_block")
            .before(html);

        //  CRITICAL FIX: re-init select2 for new element
        let newRow = $(this)
            .closest(".work_log_item_body")
            .find(".work_log_itemRow")
            .last();

        initSelect2(newRow);
    });


    // REMOVE TASK
    $(document).on("click", ".work_log_cancel", function() {
        $(this).closest(".work_log_itemRow").remove();
        calculateTotalHours();
    });


    // REMOVE CATEGORY
    $(document).on("click", ".work_item_delete", function() {
        $(this).closest(".work_log_item").remove();
        calculateTotalHours();
    });
</script>

<script>
// function calculateTotalHours() {

//     let totalMinutes = 0;

//     $(".task-hours").each(function () {

//         let val = $(this).val();

//         if (!val || !val.includes(":")) return;

//         let parts = val.split(":");

//         let h = parseInt(parts[0]) || 0;
//         let m = parseInt(parts[1]) || 0;

//         let minutes = (h * 60) + m;

//         totalMinutes += minutes;
//     });

//     let totalHours = totalMinutes / 60;

//     // show clean format (BEST)
//     $(".total_time").text(formatHours(totalHours));
// } 

function calculateTotalHours() {
    let grandTotalMinutes = 0;

    // loop every category block
    $(".work_log_item").each(function () {

        let categoryMinutes = 0;

        $(this).find(".task-hours").each(function () {
            let val = $(this).val();

            if (!val || !val.includes(":")) return;

            let [h, m] = val.split(":");

            h = parseInt(h) || 0;
            m = parseInt(m) || 0;

            let minutes = (h * 60) + m;

            categoryMinutes += minutes;
            grandTotalMinutes += minutes;
        });

        // update category total
        $(this).find(".work_log_time").text(
            formatMinutes(categoryMinutes)
        );
    });

    // update overall total
    $(".total_time").text(
        formatMinutes(grandTotalMinutes)
    );
}

function formatMinutes(totalMinutes) {
    let h = Math.floor(totalMinutes / 60);
    let m = totalMinutes % 60;

    return `${h}h ${m}m`;
}

// LIVE INPUT EVENT (ALL INPUTS)
$(document).on("change", ".task-hours", function () {
    calculateTotalHours();
});

function formatHours(totalHours) {

    let h = Math.floor(totalHours);
    let m = Math.round((totalHours - h) * 60);

    if (m === 60) {
        h += 1;
        m = 0;
    }

    return `${h}h ${m}m`;
}

    $(document).ready(function() {

        $('.select2_category').select2({
            placeholder: "Select Category",
            width: '100%',
            dropdownParent: $('.work_log_top'),
        });

    });


    // ================= TIME OPTIONS (ONLY ONE FUNCTION) =================
    function generateTimeSelectOptions() {
        let options = '<option value="">Select Time</option>';

        for (let h = 0; h <= 12; h++) {
            for (let m = 0; m < 60; m += 1) {   // changed from 5 to 1
                let hh = String(h).padStart(2, '0');
                let mm = String(m).padStart(2, '0');

                options += `<option value="${hh}:${mm}">${hh}:${mm}</option>`;
            }
        }

        return options;
    }
</script>
