@component('mail::message')
# Document Request Received

Hi **{{ $req->resident->full_name }}**,

We have received your document request. Here are the details:

@component('mail::table')
| Field | Details |
|:------|:--------|
| Control Number | **{{ $req->control_number }}** |
| Document Type | {{ $req->documentType->name }} |
| Purpose | {{ $req->purpose }} |
| Date Filed | {{ $req->created_at->format('F j, Y') }} |
| Processing Time | {{ $req->documentType->processing_days }} business day(s) |
| Fee | ₱{{ number_format($req->documentType->fee, 2) }} |
@endcomponent

Your request is now **pending review** by barangay staff. You will receive another email once it has been processed.

@component('mail::button', ['url' => route('resident.requests.show', $req), 'color' => 'primary'])
Track Your Request
@endcomponent

Thanks,
**{{ config('app.name') }}**
@endcomponent
