@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px;">
        Hello {{ $user->name }},
    </h4>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px;">
        Your subscription for the <strong>{{ $plan->name }}</strong> plan has been successfully activated.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        <strong>Start Date:</strong> {{ $startDate }}
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        <strong>End Date:</strong> {{ $endDate }}
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        <strong>Price:</strong> {{ formatPrice($price, config('constant.currency_symbol')) }} 
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 22px;">
        Thank you for choosing our service. Enjoy your subscription!
    </p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0;">
        Regards,
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection
