@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px; text-align: left;">
        {!! trans('emails.subscription_activation_mail_super_admin.body.line1', ['super_admin_name' => $superadminName]) !!}
    </h4>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px; text-align: left;">
        {!! trans('emails.subscription_activation_mail_super_admin.body.line2') !!}
    </p>

    <ul style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 20px; padding-left: 20px; text-align: left; list-style-type: disc;">
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line3', ['user_name' => $user->name]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line4', ['user_email' => $user->email]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line5', ['phone_number' => $user->contact_number]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line6', ['plan_name' => $plan->name]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line8', ['price' => formatPrice($price, config('constant.currency_symbol'))]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line9', ['start_date' => $startDate]) !!}</li>
        <li>{!! trans('emails.subscription_activation_mail_super_admin.body.line10', ['end_date' => $endDate]) !!}</li>
    </ul>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; text-align: left;">
        {{ trans('emails.regards') }},
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection
