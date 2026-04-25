@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px; text-align: left;">
        {!! trans('emails.event_status_change_by_admin.body.line1', ['user_name' => $name]) !!}
    </h4>

    @if($eventChangeStatus == 'approved')
        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            {{ trans('emails.event_status_change_by_admin.body.approved.line1', ['event_name' => $event->name]) }}
        </p>

        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            <strong>{{ trans('emails.event_status_change_by_admin.body.approved.line2') }}</strong>
        </p>

        <ul style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 20px; padding-left: 20px; text-align: left; list-style-type: disc;">
            <li><strong>{{ trans('emails.event_status_change_by_admin.body.approved.line2_a') }}</strong>: {{ $event->name }}</li>
            <li><strong>{{ trans('emails.event_status_change_by_admin.body.approved.line2_b') }}</strong>: {{ $event->event_date_time->format(config('constant.date_format.date_time')) }}</li>
            <li><strong>{{ trans('emails.event_status_change_by_admin.body.approved.line2_c') }}</strong>: {{ $event->eventLocation->name }}</li>
        </ul>

        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            {{ trans('emails.event_status_change_by_admin.body.approved.line4') }}
        </p>
    @else
        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            {{ trans('emails.event_status_change_by_admin.body.rejected.line1', ['event_name' => $event->name]) }}
        </p>

        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            {{ trans('emails.event_status_change_by_admin.body.rejected.line2') }}
        </p>

        <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
            {{ trans('emails.event_status_change_by_admin.body.rejected.line3') }}
        </p>
    @endif    

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; text-align: left;">
        {{ trans('emails.regards') }},
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection