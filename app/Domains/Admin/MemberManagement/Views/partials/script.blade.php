<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>

<!-- Include intlTelInput JS  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script src="{{ asset('admin-assets/vendor/dropify/dropify.min.js') }}"></script>

{!! $dataTable->scripts() !!}

<script>

$(document).on('shown.bs.modal', '.modal', function () {
    $('.select2_field').select2({
        width: '100%',
        dropdownParent: $('.modal'),
        dropdownPosition: 'below',
        selectOnClose: false
    });
});

const deletedImageIdsInput = [];
let selectedFiles = [];

$(document).ready(function () {
    // Listen for file input changes safely with jQuery
    $(document).on('change', '#profileImagesInput', function () {
        const files = Array.from(this.files);

        const newImagesPreview = $('#newImagesPreview');

        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;
            selectedFiles.push(file);
        });
        renderPreviews();
        updateFileInput();
    });

    // Delete new images from preview
    $(document).on('click', '.delete-new-image', function () {
        $(this).closest('.image-box').remove();
    });

    // Delete existing images
    $(document).on('click', '.delete-existing-image', function () {
        const col = $(this).closest('.image-box');

        let imageId = col.data('id');
        if(imageId == 0){
            const index = $(this).closest('.image-box').data('index');
            selectedFiles.splice(index, 1);

            renderPreviews();
            updateFileInput();
        } else {
            deletedImageIdsInput.push(col.data('id'));
        }
        col.remove();
    });
});

@can('member_management_show')
    $(document).on("click", ".btnViewMemberUser", function() {
        let url = $(this).data('href');
        pageLoader();

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewMemberUser').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(res){
                toasterAlert('error',res.responseJSON.error);
            },
            complete: function(){
                pageLoader('hide');
            }
        });
    });
@endcan

@can('member_management_edit')
    $(document).on("click", ".btnEditMemberUser", function() {
        selectedFiles = [];
        pageLoader('show');
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);

                    initDropify();
                    $('#editMemberUser').modal('show');
                    initIntlTelInput("#contact_number");

                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(res){
                toasterAlert('error',res.responseJSON.error);
            },
            complete: function(){
                pageLoader('hide');
            }
        });
    });

$(document).on('submit','#editMemberUserForm', function(e) {
    e.preventDefault();

    $('.validation-error-block').remove();

    // Check if featured image is selected
    const isChecked = $('input[name="featured_image_id"]:checked').length > 0;

        if (!isChecked) {
            Swal.fire({
                icon: 'warning',
                title: "{{ trans('messages.swl_event_feature_image_required') }}",
                text: "{{ trans('messages.swl_event_feature_image_required_text') }}",
                confirmButtonText: 'OK'
            });
            return; 
    }

    pageLoader('show', true);      
    addDeleteIdsInput(this);

    var formData = new FormData(this);
    let url = $(this).attr('action'); 

    $.ajax({
        type: 'POST',                
        url: url,
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (response) {
            if(response.success) {
                $('#editMemberUser').modal('hide');
                $('#member-user-table').DataTable().ajax.reload(null, false);
                toasterAlert('success', response.message);
            } else {
                toasterAlert('error', response.error);
            }
        },
        error: function (response) {
            if(response.status === 400){
                toasterAlert('error',response.responseJSON.error);
            } else if(response.status === 500){
                toasterAlert('error',"{{ trans('messages.error_message') }}");
            } else {
                $.each(response.responseJSON.errors, function (key, item) {
                    errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;

                    $("input[name='" + key + "']").after(errorLabelTitle);
                    $("textarea[name='" + key + "']").after(errorLabelTitle);

                    $("#" + key).siblings('.select2').after(errorLabelTitle);
                });
            }
        },
        complete: function(){
            pageLoader('hide', true);
        }
    });
});

@endcan

@can('member_management_delete')
    $(document).on("click",".deleteMemberUserBtn", function() {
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
                            $('#member-user-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success',response.message);
                        }
                        else {
                            toasterAlert('error',response.error);
                        }
                    },
                    error: function(res){
                        toasterAlert('error',res.responseJSON.error);
                    },
                    complete: function(){
                        pageLoader('hide');
                    }
                });
            }
        });
    });
@endcan

@can('member_management_status')
    $(document).on('click','.member_management_status_cb', function(){

        console.log('status change');
        let $this = $(this);
        let MemberManagementId = $this.data('member_management_id');
        let revertState = !$this.prop('checked');
        let csrf_token = $('meta[name="csrf-token"]').attr('content');

        Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.want_to_change_status') }}",
            icon: "warning",
            showDenyButton: true,
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
        })
        .then(function(result) {
            if (result.isConfirmed) { 
                pageLoader('show'); 
                $.ajax({
                    type: 'POST',
                    url: "{{ route('member-management.status') }}",
                    dataType: 'json',
                    data: { _token: csrf_token, id: MemberManagementId },
                    success: function (response) {

                        console.log(response);

                        if(response.status == true) {

                            console.log("table reload");
                            toasterAlert('success',response.message);
                            $('#member-user-table').DataTable().ajax.reload(null, false);
                        }
                    },
                    error:function (response){
                        $this.prop('checked', revertState);
                        toasterAlert('error',response.error);
                    },
                    complete: function(){
                        pageLoader('hide');
                    }
                });
            } else {
                $this.prop('checked', revertState);
            }
        });
    });
@endcan

@can('member_management_change_password')
    $(document).on("click", ".btnChangePassword", function() {
        pageLoader();
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ChangePassword').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(res){
                toasterAlert('error',res.responseJSON.error);
            },
            complete: function(){
                pageLoader('hide');
            }
        });
    });

    $(document).on('submit','#ChangePasswordForm', function(e) {
        e.preventDefault();

        let url = $(this).data('href');
        pageLoader('show', true);
        $('.validation-error-block').remove();
        
        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                if(response.success) {
                    $('#ChangePassword').modal('hide');
                    $('#member-user-table').DataTable().ajax.reload(null, false);
                    toasterAlert('success',response.message);
                }
                else {
                    toasterAlert('error', response.error);
                }
            },
            error: function (response) {
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                } else {
                    $.each(response.responseJSON.errors, function (key, item) {
                        let errorLabel = `<span class="validation-error-block">${item[0]}</span>`;
                        let inputElmt = $(`[name='${key}']`);
                        if (inputElmt.closest('.input-group').find('.password-eye').length > 0) {
                            inputElmt.closest('.input-group').after(errorLabel);
                        } else {
                            inputElmt.after(errorLabel);
                        }
                    });
                }
            },
            complete: function(){
                pageLoader('hide', true);
            }
        });
    }); 
@endcan

$(document).on('click','.member_approval_status', function(){
    let $this = $(this);
    let userId = $this.data('member_id');
    let isApproved = $this.data('status');
    let action = (isApproved == 1) ? "approve" : "reject"; // <- fix here

    let confirmTemplate = "{{ __('global.ban_unban_confirm_text') }}";
    let confirmText = confirmTemplate
        .replace(':action', action)
        .replace(':user_type', 'member');

    let flag = true;
    let csrf_token = $('meta[name="csrf-token"]').attr('content');
    if($this.prop('checked')){
        flag = false;
    }

    Swal.fire({
        title: "{{ trans('global.areYouSure') }}",
        text: confirmText,
        icon: "warning",
        showDenyButton: true, 
        confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",  
        denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
    })
    .then(function(result) {
        if (result.isConfirmed) { 
            pageLoader('show'); 
            $.ajax({
                type: 'POST',
                url: "{{ route('member.isapproved') }}",
                dataType: 'json',
                data: { _token: csrf_token, id: userId , isApproved: isApproved},
                success: function (response) {
                    if(response.status == 'true') {
                        toasterAlert('success',response.message);
                        $('#member-user-table').DataTable().ajax.reload(null, false);
                    }
                },
                error:function (response){
                    $this.prop('checked', flag);
                    toasterAlert('error',response.error);
                },
                complete: function(xhr){
                    pageLoader('hide');
                }
            });
        } else {
            $this.prop('checked', flag);
        }
    });
});

function initIntlTelInput(selector) {
    var input = document.querySelector(selector);

    if (!input) {
        console.warn("⚠️ Input not found for selector:", selector);
        return null;
    }

    // Initialize intlTelInput
    var iti = window.intlTelInput(input, {
        initialCountry: "ch",                  // Default country: Switzerland
        separateDialCode: true,                // Show country code (+41) separately
        preferredCountries: ["ch", "de", "in", "us"], // Switzerland, Germany, India, US
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
    });

    // On form submit → always set full international number
    $(input.form).on("submit", function () {
        input.value = iti.getNumber(); // e.g., +416377608043
        console.log("📞 Final Phone Value:", input.value);
    });

    // Optional: you can listen for country changes
    // input.addEventListener("countrychange", function () {
    //     input.value = iti.getNumber(); // Update full number on country change
    // });

    return iti; // Return the instance in case you need it later
}




$(document).on('click', '.vipToggleBtn', function () {
    let uuid = $(this).data('uuid');
    let isAdding = $(this).data('vip') !== 'vip';

    let title = isAdding ? "{{ __('messages.add_vip_title') }}" : "{{ __('messages.remove_vip_title') }}";

    let text  = isAdding ? "{{ __('messages.add_vip_text') }}" : "{{ __('messages.remove_vip_text') }}";

    let successMessage = isAdding ? "{{ __('messages.vip_added_success') }}" : "{{ __('messages.vip_removed_success') }}";

    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showDenyButton: true,
        confirmButtonText: "{{ __('global.swl_confirm_button_text') }}",
        denyButtonText: "{{ __('global.swl_deny_button_text') }}",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('member-management.toggle-vip', ':uuid') }}".replace(':uuid', uuid),
                type: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        // Swal.fire('Updated!', successMessage, 'success');
                        toasterAlert('success',successMessage);
                        $('#member-user-table').DataTable().ajax.reload(null, false);
                    } else {
                        toasterAlert('error',response.error);
                    }
                },
                error: function (res) {
                    toasterAlert('error',res.responseJSON?.error || "{{ __('messages.error_message') }}");
                }
            });
        }
    });
});



function initDropify() {
    $('.dropify').dropify({
        messages: {
            'default': 'Drag and drop a file or click',
            'replace': 'Drag and drop or click to replace',
            'remove':  'Remove',
            'error':   'Oops, something went wrong.'
        }
    });
}

function addDeleteIdsInput(formElement){
    $('input[name="deleted_image_ids"]').remove();    
    if (deletedImageIdsInput.length > 0) {
        $('<input>').attr({
            type: 'hidden',
            name: 'deleted_image_ids',
            value: deletedImageIdsInput.join(',')
        }).appendTo(formElement);
    }
}

function renderPreviews() {
    const newImagesPreview = $('#newImagesPreview');
    newImagesPreview.empty();

    selectedFiles.forEach((file, index) => {
        const reader = new FileReader();

        reader.onload = function (event) {
            const col = $(`
                <div class="col-6 col-md-3 text-center image-box new-image-box position-relative" data-id="0" data-key="new_${index}" data-index="${index}">
                    <img src="${event.target.result}" class="img-fluid rounded border mb-3">
                    <div class="form-check form_new_check mt-2 ms-2 position-absolute left-0 top-0">
                        <input type="radio" name="featured_image_id" value="new_${index}" class="form-check-input">
                    </div>
                    <button type="button" class="btn btn-sm btn-danger mt-2 mr-2 delete-existing-image">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `);

            newImagesPreview.append(col);
        };

        reader.readAsDataURL(file);
    });
}

function updateFileInput() {
    const dataTransfer = new DataTransfer();

    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });

    document.getElementById('profileImagesInput').files = dataTransfer.files;
}

$(document).ready(function() {
    initDropify(); // initialize on page load
});

// Reinitialize when modal is shown
$('#editHostUser').on('shown.bs.modal', function() {
    initDropify();
});
</script>
