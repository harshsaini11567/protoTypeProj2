<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>
<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

{!! $dataTable->scripts() !!}

<script>
$(document).on('shown.bs.modal', '.modal', function () {
    $('.select2_field').select2({
        width: '100%',
        dropdownParent: $('.select2_parent'),
        dropdownPosition: 'below',
        selectOnClose: false
    });
});

@can('event_content_create')
    $(document).on("click", ".btnAddEventContent", function() {

        pageLoader();
        let url = $(this).data('href');
        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddEventContent').modal('show');
                } else {
                    toasterAlert('error', response.error);
                }
            },
            error: function(res){
                toasterAlert('error', res.responseJSON.error);
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });

    $(document).on('submit','#AddEventContentForm', function(e) {
        e.preventDefault();
        pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);
        let url = $(this).data('href');
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                if(response.success) {
                    $('#AddEventContent').modal('hide');
                    $('#event_content-table').DataTable().ajax.reload(null, false);
                    toasterAlert('success', response.message);
                } else {
                    toasterAlert('error', response.error);
                }
            },
            error: function (response) {
                if(response.status === 400){
                    toasterAlert('error', response.responseJSON.error);
                } else {
                    $.each(response.responseJSON.errors, function (key, item) {
                        let errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;
                        let inputElmt = $(`input[name='${key}']`);
                        inputElmt.after(errorLabelTitle);
                    });
                }
            },
            complete: function(xhr){
                pageLoader('hide', true);
            }
        });
    });
@endcan

@can('event_content_show')
    $(document).on("click", ".btnViewEventContent", function() {
        let url = $(this).data('href');
        pageLoader();

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewEventContent').modal('show');
                } else {
                    toasterAlert('error', response.error);
                }
            },
            error: function(res){
                toasterAlert('error', res.responseJSON.error);
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });
@endcan

@can('event_content_edit')
    $(document).on("click", ".btnEditEventContent", function() {
        pageLoader('show');
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#EditEventContent').modal('show');
                } else {
                    toasterAlert('error', response.error);
                }
            },
            error: function(res){
                toasterAlert('error', res.responseJSON.error);
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });

@endcan


@can('event_change_content_status')
    $(document).on('click', '.user_approval_status', function () {
        let memberId = $(this).data('member_id');
        let status = $(this).data('status');
        let actionText = status == 1 ? 'approve' : 'reject';
        let confirmColor = status == 1 ? '#198754' : '#dc3545';
        let actionUpper = actionText.toUpperCase();

        Swal.fire({
            title: `{{ trans('messages.swl_event_content_confirm_title', ['action' => ':action']) }}`
            .replace(':action', actionText),
            text: `{{ trans('messages.swl_event_content_confirm_text', ['status' => ':status']) }}`
            .replace(':status', actionUpper),
            icon: 'warning',
            showDenyButton: true,
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}", 
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/event-contents/' + memberId,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'PUT',
                        status: status,
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#event_content-table').DataTable().ajax.reload(null, false);
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function (res) {
                        Swal.fire('Error', res.responseJSON?.error || 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

@endcan


@can('event_content_delete')
    $(document).on("click",".deleteEventContentBtn", function() {
        let url = $(this).data('href');
        Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.onceClickedRecordDeleted') }}",
            icon: "warning",
            showDenyButton: true,
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
        })
        .then(function(result) {
            if (result.isConfirmed) {
                pageLoader('show');
                $.ajax({
                    type: 'DELETE',
                    url: url,
                    dataType: 'json',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (response) {
                        if(response.success) {
                            $('#event_content-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success', response.message);
                        } else {
                            toasterAlert('error', response.error);
                        }
                    },
                    error: function(res){
                        toasterAlert('error', res.responseJSON.error);
                    },
                    complete: function(xhr){
                        pageLoader('hide');
                    }
                });
            }
        });
    });
@endcan
</script>
