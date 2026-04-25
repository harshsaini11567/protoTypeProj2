@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0; margin-bottom: 20px;">
        Hello {{ $user->name }},
    </h4>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 16px;">
        We were unable to renew your subscription because of a payment issue with your App Store account.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        <strong>Good news:</strong> your subscription is still active for now, and you can continue enjoying all premium features without interruption.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        To avoid losing access in the future, please update your payment method in your Apple ID settings
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        Apple will retry the payment automatically once your payment details are updated.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        The payment was declined by your bank
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        If the payment is not completed before the end of the grace period, your subscription may expire.
    </p>

    <p style="font-size: 15px; line-height: 22px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; margin-bottom: 10px;">
        If you need any help, feel free to contact our support team.
    </p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #dfcdce; font-weight: 700; font-size: 18px; margin-top: 0;">
        Regards,
        <span style="font-size: 15px; line-height: 20px; font-weight: 400; font-family: 'Nunito Sans', sans-serif; color: #dfcdce; display: block; margin-top: 5px;">
            {{ config('app.name') }}
        </span>
    </div>

@endsection