<x-mail::message>
<br>
 <h2>Welcome {{ $username }} </h>

<h4>Help us protect your account</h4>

<p>Before you finish creating your account, we need to verify your identity.</p>

<p>Your verification code is:</p>

<div style="background-color:#f2f4f6; padding: 15px; border-radius: 8px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 2px; color: #333; border: 1px solid #ccc; max-width: 200px; margin: 0 auto 20px;">
    {{ $otp }}
</div>

<p>Note: This code will expire in 10 minutes.</p>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
