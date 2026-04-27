@component('mail::message')
# 📄 Your Document Is Ready!

Hi **{{ $req->resident->full_name }}**,

Your document is now **ready for download**!

@component('mail::table')
| Field | Details |
|:------|:--------|
| Control Number | **{{ $req->control_number }}** |
| Document Type | {{ $req->documentType->name }} |
| Released On | {{ now()->format('F j, Y') }} |
@endcomponent

Click the button below to download your official document. The document contains a QR code for verification purposes.

@component('mail::button', ['url' => route('resident.requests.download', $req), 'color' => 'success'])
Download Document
@endcomponent

> **Note:** Keep this document safe. You can re-download it anytime from your portal account.

Thanks,
**{{ config('app.name') }}**
@endcomponent
