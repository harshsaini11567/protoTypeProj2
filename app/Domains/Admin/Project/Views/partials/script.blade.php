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
@can('project_create')
$(document).on("click", ".btnAddProject", function() {
    pageLoader();

    $.ajax({
        type: 'GET',
        url: "{{ route('project.create') }}",
        success: function (response) {
            if(response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#AddProject').modal('show');
            } else {
                toasterAlert('error', response.error);
            }
        },
        complete: function() {
            pageLoader('hide');
        }
    });
});


$(document).on('submit','#AddProjectForm', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: "{{ route('project.store') }}",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#AddProject').modal('hide');
                $('#project-table').DataTable().ajax.reload();
                toasterAlert('success', response.message);
            } else {
                toasterAlert('error', response.error);
            }
        }
    });
});
@endcan


// ================= VIEW =================
@can('project_show')
$(document).on("click", ".btnViewProject", function() {
    let url = $(this).data('href');

    $.get(url, function(response){
        if(response.success){
            $('.popup_render_div').html(response.htmlView);
            $('#ViewProject').modal('show');
        }
    });
});
@endcan


// ================= EDIT =================
@can('project_edit')
$(document).on("click", ".btnEditProject", function() {
    let url = $(this).data('href');

    $.get(url, function(response){
        if(response.success){
            $('.popup_render_div').html(response.htmlView);
            $('#EditProject').modal('show');
        }
    });
});


$(document).on('submit','#EditProjectForm', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let url = $(this).data('href');

    $.ajax({
        type: 'POST', // or PUT
        url: url,
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#EditProject').modal('hide');
                $('#project-table').DataTable().ajax.reload();
                toasterAlert('success', response.message);
            }
        }
    });
});
@endcan


// ================= DELETE =================
@can('project_delete')
$(document).on("click",".deleteProjectBtn", function() {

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
                        $('#project-table').DataTable().ajax.reload();
                        toasterAlert('success', response.message);
                    }
                }
            });
        }
    });
});
@endcan

</script>