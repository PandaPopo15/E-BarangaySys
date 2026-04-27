@component('mail::message')
# 🎉 Account Approved!

Hi **{{ $user->name }}**,

Great news! Your E-Barangay Portal account has been **approved** by the barangay staff.

You can now log in and access all barangay services online — request documents, book appointments, and more.

@component('mail::button', ['url' => route('login'), 'color' => 'success'])
Sign In to Your Account
@endcomponent

**What you can do now:**
- 📄 Request barangay documents online
- 📅 Book appointments without the queue
- 💬 Message barangay staff directly
- 🔔 Get real-time status updates

If you have any questions, feel free to contact the barangay office.

Thanks,
**{{ config('app.name') }}**
@endcomponent
