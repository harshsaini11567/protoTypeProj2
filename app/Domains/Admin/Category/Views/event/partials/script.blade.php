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

@can('event_show')
    $(document).on("click", ".btnViewEvent", function() {
        let url = $(this).data('href');
        pageLoader();

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewEvent').modal('show');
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

@can('event_change_status')

    $(document).on('click', '.user_approval_status', function () {
        let memberId = $(this).data('member_id');
        let status = $(this).data('status');
        let actionText = status == 1 ? 'approved' : 'rejected';
        let confirmColor = status == 1 ? '#198754' : '#dc3545';
        let actionUpper = actionText.toUpperCase();

        Swal.fire({
            title: `{{ trans('messages.swl_event_confirm_title', ['action' => ':action']) }}`
            .replace(':action', actionText),
        text: `{{ trans('messages.swl_event_confirm_text', ['status' => ':status']) }}`
            .replace(':status', actionUpper),
            icon: 'warning',
            showDenyButton: true,
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}", 
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
        }).then((result) => {
            if (result.isConfirmed) {
                pageLoader('show', true);
                $.ajax({
                    url: '/events/' + memberId,
                    type: 'PUT',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'PUT',
                        status: status,
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#events-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success', response.message);
                        } else {
                            toasterAlert('error', response.message);
                        }
                    },
                    // error: function (res) {
                    //     toasterAlert('error', res.responseJSON?.error || 'Something went wrong');
                    // },
                    error: function (res) {
                        let message = res.responseJSON?.message || 'Something went wrong';
                        toasterAlert('error', message);
                    },
                    complete: function(xhr){
                        pageLoader('hide', true);
                    }
                });
            }
        });
    });


@endcan

@can('event_delete')
    $(document).on("click",".deleteEventBtn", function() {
        let url = $(this).data('href');
        Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('messages.swl_event_confirm_delete') }}",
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
                            $('#events-table').DataTable().ajax.reload(null, false);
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
