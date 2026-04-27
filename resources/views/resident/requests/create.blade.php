@extends('layouts.app')
@section('title', 'New Request')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('resident.requests.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">Request a Document</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Select a document type and fill in the details</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('resident.requests.store') }}">
            @csrf

            {{-- Step 1: Document type --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="card-title d-flex align-items-center gap-2">
                        <span style="width:22px;height:22px;border-radius:50%;background:#1a56db;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700">1</span>
                        Select Document Type
                    </h6>
                </div>
                <div class="card-body">
                    @php
                    $icons = [
                        'Barangay Clearance'         => ['bi-file-earmark-person-fill', '#1a56db', '#eff6ff'],
                        'Certificate of Residency'   => ['bi-house-fill',               '#059669', '#f0fdf4'],
                        'Certificate of Indigency'   => ['bi-heart-fill',               '#dc2626', '#fef2f2'],
                        'Business Clearance'         => ['bi-shop',                     '#7c3aed', '#f5f3ff'],
                    ];
                    @endphp
                    <div class="row g-2">
                        @foreach($documentTypes as $dt)
                        @php [$ico, $clr, $bg] = $icons[$dt->name] ?? ['bi-file-earmark-text', '#64748b', '#f8fafc']; @endphp
                        <div class="col-sm-6">
                            <label class="d-block h-100">
                                <input type="radio" name="document_type_id" value="{{ $dt->id }}" class="d-none doc-radio"
                                    {{ old('document_type_id') == $dt->id ? 'checked' : '' }}>
                                <div class="doc-card p-3 rounded-3 h-100 d-flex align-items-center gap-3 border"
                                    style="cursor:pointer;border-color:#e2e8f0!important;transition:all .15s">
                                    <div style="width:42px;height:42px;border-radius:10px;background:{{ $bg }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="bi {{ $ico }}" style="color:{{ $clr }};font-size:1.1rem"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:.84rem;font-weight:700;color:#1e293b">{{ $dt->name }}</div>
                                        <div style="font-size:.74rem;color:#64748b">
                                            ₱{{ number_format($dt->fee, 2) }} · {{ $dt->processing_days }} day(s)
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('document_type_id')
                    <div class="text-danger mt-2" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Step 2: Purpose --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="card-title d-flex align-items-center gap-2">
                        <span style="width:22px;height:22px;border-radius:50%;background:#1a56db;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700">2</span>
                        State Your Purpose
                    </h6>
                </div>
                <div class="card-body">
                    @php
                    $purposes = [
                        'Employment / Job Application',
                        'Scholarship Application',
                        'Bank / Loan Requirements',
                        'Government Transaction',
                        'Travel / Visa Application',
                        'School / Academic Requirement',
                        'Business Permit Application',
                        'Senior Citizen Benefits',
                        'PWD Benefits',
                        'Social Welfare / DSWD',
                        'PhilHealth / SSS / Pag-IBIG',
                        'Court / Legal Requirement',
                        'Postal / Delivery Requirement',
                        'Other',
                    ];
                    $oldPurpose = old('purpose', '');
                    $isOther = $oldPurpose && !in_array($oldPurpose, $purposes);
                    @endphp

                    <select id="purposeSelect"
                        class="form-control @error('purpose') is-invalid @enderror"
                        style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem"
                        onchange="handlePurposeChange(this)">
                        <option value="">— Select a purpose —</option>
                        @foreach($purposes as $p)
                        <option value="{{ $p }}"
                            {{ ($oldPurpose === $p || (!$isOther && $oldPurpose === $p)) ? 'selected' : '' }}
                            {{ ($p === 'Other' && $isOther) ? 'selected' : '' }}>
                            {{ $p }}
                        </option>
                        @endforeach
                    </select>

                    <input type="text" id="purposeOther" name="purpose"
                        class="form-control mt-2 @error('purpose') is-invalid @enderror"
                        style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem;{{ $isOther ? '' : 'display:none' }}"
                        placeholder="Please specify your purpose..."
                        value="{{ $isOther ? $oldPurpose : '' }}"
                        {{ $isOther ? 'required' : '' }}>

                    <input type="hidden" id="purposeHidden" name="purpose"
                        value="{{ !$isOther ? $oldPurpose : '' }}"
                        {{ !$isOther ? 'required' : '' }}>

                    @error('purpose')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Notice --}}
            <div class="p-3 rounded-3 mb-4 d-flex gap-3" style="background:#eff6ff;border:1px solid #bfdbfe">
                <i class="bi bi-info-circle-fill mt-1" style="color:#1a56db;flex-shrink:0"></i>
                <div style="font-size:.82rem;color:#1e40af">
                    Your request will be reviewed by barangay staff. Processing takes
                    <strong>1–3 business days</strong>. You'll be notified once it's ready.
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-send me-2"></i>Submit Request
                </button>
                <a href="{{ route('resident.requests.index') }}" class="btn" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.doc-radio').forEach(radio => {
    const card = radio.nextElementSibling;
    const update = () => {
        document.querySelectorAll('.doc-card').forEach(c => {
            c.style.borderColor = '#e2e8f0';
            c.style.background = '#fff';
            c.style.boxShadow = 'none';
        });
        if (radio.checked) {
            card.style.borderColor = '#1a56db';
            card.style.background = '#eff6ff';
            card.style.boxShadow = '0 0 0 3px rgba(26,86,219,.1)';
        }
    };
    radio.addEventListener('change', update);
    if (radio.checked) update();
});

function handlePurposeChange(sel) {
    const other  = document.getElementById('purposeOther');
    const hidden = document.getElementById('purposeHidden');
    if (sel.value === 'Other') {
        other.style.display  = 'block';
        other.required       = true;
        hidden.value         = '';
        hidden.required      = false;
        hidden.name          = '';
        other.name           = 'purpose';
    } else {
        other.style.display  = 'none';
        other.required       = false;
        other.name           = '';
        hidden.value         = sel.value;
        hidden.required      = true;
        hidden.name          = 'purpose';
    }
}

// Init on load
document.addEventListener('DOMContentLoaded', function () {
    const sel = document.getElementById('purposeSelect');
    if (sel.value) handlePurposeChange(sel);
});
</script>
@endpush
