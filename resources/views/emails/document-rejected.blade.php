@component('mail::message')
# Document Request Update

Hi **{{ $req->resident->full_name }}**,

Unfortunately, your document request has been **rejected**.

@component('mail::table')
| Field | Details |
|:------|:--------|
| Control Number | **{{ $req->control_number }}** |
| Document Type | {{ $req->documentType->name }} |
@endcomponent

@if($req->remarks)
**Reason for rejection:** {{ $req->remarks }}
@endif

You may submit a new request after addressing the issue above. If you need assistance, please visit the barangay hall or contact us.

@component('mail::button', ['url' => route('resident.requests.create'), 'color' => 'primary'])
Submit a New Request
@endcomponent

Thanks,
**{{ config('app.name') }}**
@endcomponent
