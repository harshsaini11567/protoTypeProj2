<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>
<script src="{{ asset('admin-assets/vendor/select2/js/select2.min.js') }}"></script>

{!! $dataTable->scripts() !!}

<script>
/**
 * Fix: Initialize select2 inside the currently opened modal only
 * and move focus only after modal is fully visible.
 */
$(document).on('shown.bs.modal', '.modal', function () {
    // Init select2 only inside this modal
    $(this).find('.select2_field').select2({
        width: '100%',
        dropdownParent: $(this),
        dropdownPosition: 'below',
        selectOnClose: false
    });

    // Fix aria-hidden warning: focus after modal fully shown
    $(this).find('input, select, textarea, button')
           .filter(':visible:first')
           .trigger('focus');
});

@can('venue_type_create')
$(document).on("click", ".btnAddVenueType", function() {
    console.log("Venue type create");

    pageLoader();
    let url = $(this).data('href');

    $.ajax({
        type: 'get',
        url: url,
        dataType: 'json',
        success: function (response) {
            if(response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#AddVenueType').modal('show');
            } else {
                toasterAlert('error', response.error);
            }
        },
        error: function(res){
            toasterAlert('error', res.responseJSON.error);
        },
        complete: function(){
            pageLoader('hide');
        }
    });
});

$(document).on('submit','#AddVenueTypeForm', function(e) {
    e.preventDefault();
    pageLoader('show', true);

    $('.validation-error-block').remove();
    var formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: "{{ route('venue-types.store') }}",
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#AddVenueType').modal('hide');
                $('#venueTypes-table').DataTable().ajax.reload(null, false);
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
                    $(`input[name='${key}']`).after(errorLabelTitle);
                });
            }
        },
        complete: function(){
            pageLoader('hide', true);
        }
    });
});
@endcan

@can('venue_type_show')
$(document).on("click", ".btnViewVenueType", function() {
    console.log("Venue type view");
    let url = $(this).data('href');
    pageLoader();

    $.ajax({
        type: 'get',
        url: url,
        dataType: 'json',
        success: function (response) {
            if(response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#ViewVenueType').modal('show');
            } else {
                toasterAlert('error', response.error);
            }
        },
        error: function(res){
            toasterAlert('error', res.responseJSON.error);
        },
        complete: function(){
            pageLoader('hide');
        }
    });
});
@endcan

@can('venue_type_edit')
$(document).on("click", ".btnEditVenueType", function() {
    pageLoader('show');
    let url = $(this).data('href');

    $.ajax({
        type: 'get',
        url: url,
        dataType: 'json',
        success: function (response) {
            if(response.success) {
                $('.popup_render_div').html(response.htmlView);
                $('#EditVenueType').modal('show');
            } else {
                toasterAlert('error', response.error);
            }
        },
        error: function(res){
            toasterAlert('error', res.responseJSON.error);
        },
        complete: function(){
            pageLoader('hide');
        }
    });
});

$(document).on('submit','#EditVenueTypeForm', function(e) {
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
                $('#EditVenueType').modal('hide');
                $('#venueTypes-table').DataTable().ajax.reload(null, false);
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
                    $(`input[name='${key}']`).after(errorLabelTitle);
                });
            }
        },
        complete: function(){
            pageLoader('hide', true);
        }
    });
});
@endcan

@can('venue_type_delete')
$(document).on("click",".deleteVenueTypeBtn", function() {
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
                        $('#venueTypes-table').DataTable().ajax.reload(null, false);
                        toasterAlert('success', response.message);
                    } else {
                        toasterAlert('error', response.error);
                    }
                },
                error: function(res){
                    toasterAlert('error', res.responseJSON.error);
                },
                complete: function(){
                    pageLoader('hide');
                }
            });
        }
    });
});
@endcan
</script>
