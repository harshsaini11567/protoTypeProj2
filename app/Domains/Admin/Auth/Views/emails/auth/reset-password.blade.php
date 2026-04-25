@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #464B70; font-weight: 700; font-size: 18px;margin-top: 0;color: #dfcdce;margin-bottom: 20px;">Dear {{ $name ?? "" }}</h4>
    <p style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;margin-bottom: 16px;">You are receiving this email because we received a password reset request for your account</p>
    <p style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;margin-bottom: 10px;">Please click on the link below to reset your password and get access to your account :</p>

    <a href="{{ $reset_password_url }}" style="font-family: 'Barlow', sans-serif; color:#fff;font-size: 15px;line-height: 20px;border-radius: 8px;background-color: #c6ad6d; padding: 10px 20px;display: inline-block;text-decoration: none;margin-bottom: 20px;">Reset Password</a>

    <p style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;margin-bottom: 22px;"> If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:<span style="display: block;color: #c6ad6d;">{{ $reset_password_url }}</span></p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #464B70; font-weight: 700; font-size: 18px;margin-top: 0;color: #dfcdce;">
        Regards,
        <span style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;display: block;margin-top: 5px;">{{ config('app.name') }}</span>
    </div>

@endsection
