@extends('Layouts::app')
@section('title', trans('global.edit')." ".trans('cruds.subscription_plan.title'))

@section('custom_css')

@endsection

@section('main-content')
<div class="content_area">
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('global.edit') @lang('cruds.subscription_plan.title_singular')</h2>
    </div>

    <div class="card">
        <form id="editRecordForm" method="POST" data-href="{{route('subscription-plans.update', $subscriptionPlan->id)}}">
            @csrf
            @method('PUT')
            @include('SubscriptionPlan::partials.form')
        </form>
    </div>
</div>


@endsection


@section('custom_js')
<script>
    $(function(e){
        @can('subscription_plan_edit')
            $(document).on('submit','#editRecordForm', function(e) {
                e.preventDefault();
                pageLoader('show', true);

                $('.validation-error-block').remove();
                var formData = $(this).serialize();

                var url = $(this).data('href');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        if(response.success) {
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
                            var errorLabelTitle = '';
                            $.each(response.responseJSON.errors, function (key, item) {
                                errorLabelTitle = '<span class="validation-error-block">'+item[0]+'</span>';
                                if(key == 'features'){
                                    $(`label[for="${key}"]`).closest('.form-group').append(errorLabelTitle);
                                } else {
                                    $("input[name='" + key + "']").after(errorLabelTitle);
                                }
                            });
                        }
                    },
                    complete: function(xhr){
                        pageLoader('hide', true);
                    }
                });
            }); 

            
        @endcan
    }); 
</script>
@endsection
