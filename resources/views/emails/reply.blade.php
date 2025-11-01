@component('mail::message')
# Reply from {{ config('app.name') }}

Hello {{ $submission->name }},

{!! nl2br(e($replyMessage)) !!}

You will find your QR code attached to this email.

Thanks,<br>
{{ config('app.name') }}
@endcomponent