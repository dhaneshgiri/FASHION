@php
    $greetingName = $organizationName ?: 'there';
@endphp

<p>Hello {{ $greetingName }},</p>

<p>Welcome to Fashion! To complete the creation of your organization account, please enter the verification code below on the signup page:</p>

<p style="font-size: 24px; font-weight: bold; letter-spacing: 4px; margin: 16px 0;">{{ $otp }}</p>

<p>This code expires in 10 minutes. If you did not initiate this request, you can safely ignore this email.</p>

<p>Thank you,<br>Fashion Team</p>

