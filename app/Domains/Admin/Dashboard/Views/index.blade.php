@extends('Layouts::app')
@section('title', trans('global.dashboard'))

@section('custom_css')
@endsection

@section('main-content')

<div class="row">
    @can('host_management_access')
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('host-management.index')}}">
                    <div class="float-end">
                        <i class="ri-user-star-fill widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Users">@lang('cruds.dashboard.host')</h6>
                    <h2 class="my-2">{{ $hostCount }}</h2>
                </a>
            </div>
        </div>
    </div>
    @endcan
    @can('member_management_access')
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('member-management.index')}}">
                    <div class="float-end">
                        <i class="ri-group-fill widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Users">@lang('cruds.dashboard.member')</h6>
                    <h2 class="my-2">{{ $memberCount }}</h2>
                </a>
            </div>
        </div>
    </div>
    @endcan
   
    <!-- Active-Event-Count -->
    @can('event_access')
     <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('events.index',['status'=>'active_events'])}}">
                    <div class="float-end">
                        <i class="ri-calendar-event-fill widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Active Events">@lang('cruds.dashboard.active_events')</h6>
                    <h2 class="my-2">{{ $activeEventCount }}</h2>
                </a>
            </div>
        </div>
    </div>
    @endcan

    <!-- Engagement (RSVP) -->
     @can('member_management_access')
     <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('member-management.rsvp-index')}}">
                    <div class="float-end">
                        <i class="ri-hand-heart-fill widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="RSVPs Accepted">@lang('cruds.dashboard.rsvp_accepted')</h6>
                    <h2 class="my-2">{{ $rsvpsAcceptedCount }}</h2>
                </a>
            </div>
        </div>
    </div>
    @endcan

    <!-- Retention (Frequent Member) -->
     <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                    <div class="float-end">
                        <i class="ri-line-chart-fill widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Retention">@lang('cruds.dashboard.retention')</h6>
                    <h2 class="my-2">{{ $retentionCount }}</h2>
            </div>
        </div>
    </div>
</div>

@endsection

@section('custom_js')

@endsection