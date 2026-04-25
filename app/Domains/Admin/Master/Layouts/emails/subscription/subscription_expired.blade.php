@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px;">
        Hello {{ $user->name }},
    </h4>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px;">
        Your subscription has expired as the current billing period has ended.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        You no longer have access to premium features associated with your subscription.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        You can renew your subscription anytime by opening the app and selecting a plan that works best for you.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        We would love to have you back!
    </p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0;">
        Regards,
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection