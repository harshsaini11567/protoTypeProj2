@extends('Layouts::emails.layouts.admin')

@section('styles')
@endsection

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px;">
        Dear {{ $user->name ?? "" }},
    </h4>

    <p style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px;">
        We received a request to reset your password. Please use the following One-Time Password (OTP) to proceed:
    </p>

    <p style="font-size: 20px; line-height: 28px; font-weight: 700; font-family: 'Barlow', sans-serif; color: #c6ad6d; margin-bottom: 16px; letter-spacing: 2px;">
        {{ $token }}
    </p>

    <p style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        This OTP will expire in {{ $expiretime }}. If you did not request a password reset, please ignore this email.
    </p>

    <p style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 22px;">
        If you did not request a password reset, no further action is required.
    </p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0;">
        Regards,
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection
