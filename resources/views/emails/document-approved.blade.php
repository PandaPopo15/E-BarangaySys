@component('mail::message')
# ✅ Document Request Approved

Hi **{{ $req->resident->full_name }}**,

Your document request has been **approved** and is now being prepared.

@component('mail::table')
| Field | Details |
|:------|:--------|
| Control Number | **{{ $req->control_number }}** |
| Document Type | {{ $req->documentType->name }} |
| Approved On | {{ now()->format('F j, Y') }} |
@endcomponent

@if($req->remarks)
**Note from staff:** {{ $req->remarks }}
@endif

Your document will be released shortly. You will receive another email with a download link once it is ready.

@component('mail::button', ['url' => route('resident.requests.show', $req), 'color' => 'success'])
View Request Status
@endcomponent

Thanks,
**{{ config('app.name') }}**
@endcomponent
