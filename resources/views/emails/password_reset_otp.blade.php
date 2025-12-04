<x-mail::message>
<br>
<h2>Hello {{ $username }},</h2>

<h4>You have requested to reset your password</h4>

<p>Your password reset verification code is:</p>

<div style="background-color:#f2f4f6; padding: 15px; border-radius: 8px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 2px; color: #333; border: 1px solid #ccc; max-width: 200px; margin: 0 auto 20px;">
    {{ $otp }}
</div>

<p>Please use this code within the next 10 minutes before it expires.</p>


Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
