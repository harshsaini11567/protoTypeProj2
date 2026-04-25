@extends('Layouts::app')
@section('title', trans('cruds.event.title'))

@section('custom_css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

@endsection

@section('main-content')
<div class="content_area">
    <!-- <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('cruds.event.title')</h2>
        <a href="javascript:void(0);" class="fill-btn hidden_btn">Btn</a>
        <div class="top_right_panel d-flex">
            @can('event_csv')
            <a href="{{ route('event.export.csv') }}" class="fill-btn ">
                @lang('global.export_as_csv')
            </a>
            @endcan
        </div>
    </div> -->



    @php
        $currentRoute = Route::currentRouteName();
        $status = request('status');

        // dd($currentRoute, $status);
    @endphp


 
    @if(($currentRoute === 'events.index') && ($status !== 'active_events'))
    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('cruds.event.title')</h2>
        <a href="javascript:void(0);" class="fill-btn hidden_btn">Btn</a>
        <div class="top_right_panel d-flex">
            @can('event_csv')
            <a href="{{ route('event.export.csv') }}" class="fill-btn ">
                @lang('global.export_as_csv')
            </a>
            @endcan
        </div>
    </div>
    @else

    {{-- Header for RSVPS --}}
    <div class="common_breadcream">
        <ul>
            <li><a href="{{route('events.index')}}">@lang('cruds.event.title')</a></li>
            <li><a href="{{route('events.index', ['status' => 'active_events'])}}">@lang('cruds.dashboard.active_events')</a></li>
        </ul>
    </div>
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">@lang('cruds.dashboard.active_events')</h2>
        <a href="javascript:void(0);" class="fill-btn hidden_btn">Btn</a>
    </div>
    @endif

    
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

    @include('Category::event.partials.script')

@endsection