@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #464B70; font-weight: 700; font-size: 18px;margin-top: 0;color: #dfcdce;margin-bottom: 20px;">
          Dear {{ $data['host'] ?? $data['name'] ?? $data['member'] ?? 'User' }},
    </h4>
    <p style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;margin-bottom: 16px;"> {{ $data['message'] ?? 'You have a new notification.' }}</p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #464B70; font-weight: 700; font-size: 18px;margin-top: 0;color: #dfcdce;">
        Regards,
        <span style="font-size: 15px;line-height: 20px;font-weight: 400;font-family: 'Nunito Sans', sans-serif;color: #dfcdce;display: block;margin-top: 5px;">{{ config('app.name') }}</span>
    </div>

@endsection
