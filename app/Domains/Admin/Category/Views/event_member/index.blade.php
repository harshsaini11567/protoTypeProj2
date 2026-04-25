@extends('Layouts::app')
@section('title', trans('cruds.event_memebr.title'))

@section('custom_css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

@endsection

@section('main-content')
<div class="content_area">
    <div class="common_breadcream">
        <ul>
            <li><a href="{{route('events.index')}}">@lang('cruds.event.title')</a></li>
            <li>{{ $event->name ?? 'Event' }}</li>
        </ul>
    </div>
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('cruds.event_member.title')</h2>
        <a href="javascript:void(0);" class="fill-btn hidden_btn">Btn</a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="table-responsive common_table">
                    {{$dataTable->table(['class' => 'table mb-0', 'style' => 'width:100%;'])}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_js')

    @include('Category::event_member.partials.script')

@endsection