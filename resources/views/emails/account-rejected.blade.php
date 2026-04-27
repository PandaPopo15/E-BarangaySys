@component('mail::message')
# Account Registration Update

Hi **{{ $user->name }}**,

We regret to inform you that your E-Barangay Portal account registration could not be approved at this time.

@if($reason)
**Reason:** {{ $reason }}
@endif

If you believe this is a mistake or need further assistance, please visit the barangay hall in person or contact us directly.

@component('mail::button', ['url' => route('register'), 'color' => 'primary'])
Try Registering Again
@endcomponent

Thanks,
**{{ config('app.name') }}**
@endcomponent
