@component('mail::message')
# Welcome to {{ config('app.name') }}

Your account has been created by an administrator. Here are your login details:

**Name:** {{ $user->first_name }} {{ $user->last_name }}
**Username:** {{ $user->username }}
**Email:** {{ $user->email }}
**Temporary Password:** {{ $password }}

@component('mail::button', ['url' => url('/login')])
Login to Your Account
@endcomponent

For security reasons, we recommend changing your password after first login.

If you did not request this account, please contact our support team immediately.

Thanks,
The {{ config('app.name') }} Team

@component('mail::subcopy')
This is an automated message. Please do not reply directly to this email.
@endcomponent
@endcomponent
