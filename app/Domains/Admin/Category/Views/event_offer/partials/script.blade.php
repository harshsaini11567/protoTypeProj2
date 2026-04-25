<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>
<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>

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

@can('event_offer_create')
    $(document).on("click", ".btnAddEventOffer", function() {

        pageLoader();
        let url = $(this).data('href');
        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddEventOffer').modal('show');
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

    $(document).on('submit','#AddEventOfferForm', function(e) {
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
                    $('#AddEventOffer').modal('hide');
                    $('#event_offer-table').DataTable().ajax.reload(null, false);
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

@can('event_offer_show')
    $(document).on("click", ".btnViewEventOffer", function() {
        let url = $(this).data('href');
        pageLoader();

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewEventOffer').modal('show');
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

@can('event_offer_edit')
    $(document).on("click", ".btnEditEventOffer", function() {
        pageLoader('show');
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#EditEventOffer').modal('show');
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

    $(document).on('submit','#EditEventOfferForm', function(e) {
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

                    $('#EditEventOffer').modal('hide');
                    $('#event_offer-table').DataTable().ajax.reload(null, false);
                    toasterAlert('success', response.message);
                } else {
                    toasterAlert('error', response.error);
                }
            },
            error: function(response) {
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

@can('event_offer_delete')
    $(document).on("click",".deleteEventOfferBtn", function() {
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
                            $('#event_offer-table').DataTable().ajax.reload(null, false);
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
