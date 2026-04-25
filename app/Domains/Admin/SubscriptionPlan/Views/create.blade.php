@extends('Layouts::app')
@section('title', trans('global.create')." ".trans('cruds.subscription_plan.title'))

@section('custom_css')

@endsection

@section('main-content')
<div class="content_area">
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('global.create') @lang('cruds.subscription_plan.title_singular')</h2>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <form id="addSubscriptionPlanForm" method="POST" class="common_form" data-href="{{ route('subscription-plans.store') }}">
                    @csrf
                    @include('SubscriptionPlan::partials.form')
                </form>
            </div> 
        </div> 
    </div>
</div>

@endsection


@section('custom_js')
<script>
    $(function(e){
        @can('subscription_plan_create')
            $(document).on('submit','#addSubscriptionPlanForm', function(e) {
                e.preventDefault();
                pageLoader('show', true);

                $('.validation-error-block').remove();
                var formData = $(this).serialize();

                $.ajax({
                    type: 'POST',
                    url: "{{ route('subscription-plans.store') }}",
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        if(response.success) {
                            toasterAlert('success',response.message);
                            setTimeout(() => {
                                window.location.href = "{{ route('subscription-plans.index') }}";
                            }, 100);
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
                                errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;
                                if (key.indexOf("features") != -1) 
                                {
                                    var array = key.split(".");
                                    console.log(array);
                                    $(errorLabelTitle).insertAfter("input[name='"+array[0]+"["+array[1]+"]']");
                                    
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
