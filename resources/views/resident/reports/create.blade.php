@extends('layouts.app')
@section('title', 'Report / Complaint')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('resident.dashboard') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">Report / Complaint</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Submit a bug report, complaint, or suggestion to the barangay</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">

        {{-- Type cards --}}
        <div class="row g-3 mb-4">
            @php
            $types = [
                ['value'=>'complaint',  'icon'=>'bi-megaphone-fill',     'color'=>'#d97706','bg'=>'#fffbeb','label'=>'Complaint',   'desc'=>'Report an issue or concern about barangay services'],
                ['value'=>'bug_report', 'icon'=>'bi-bug-fill',           'color'=>'#dc2626','bg'=>'#fef2f2','label'=>'Bug Report',  'desc'=>'Report a technical problem with the portal'],
                ['value'=>'suggestion', 'icon'=>'bi-lightbulb-fill',     'color'=>'#7c3aed','bg'=>'#f5f3ff','label'=>'Suggestion',  'desc'=>'Share an idea to improve our services'],
            ];
            @endphp
            @foreach($types as $t)
            <div class="col-4">
                <label class="d-block h-100" style="cursor:pointer">
                    <input type="radio" name="_type_select" value="{{ $t['value'] }}" class="d-none type-radio"
                        {{ old('type', 'complaint') === $t['value'] ? 'checked' : '' }}>
                    <div class="type-card p-3 rounded-3 text-center border h-100"
                        style="border-color:#e2e8f0!important;transition:all .15s;background:#fff">
                        <div style="width:44px;height:44px;border-radius:12px;background:{{ $t['bg'] }};display:flex;align-items:center;justify-content:center;margin:0 auto .75rem">
                            <i class="bi {{ $t['icon'] }}" style="color:{{ $t['color'] }};font-size:1.1rem"></i>
                        </div>
                        <div style="font-size:.82rem;font-weight:700;color:#1e293b">{{ $t['label'] }}</div>
                        <div style="font-size:.72rem;color:#64748b;margin-top:3px">{{ $t['desc'] }}</div>
                    </div>
                </label>
            </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('resident.reports.store') }}">
            @csrf
            <input type="hidden" name="type" id="typeInput" value="{{ old('type', 'complaint') }}">

            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject"
                            class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}"
                            placeholder="Brief description of your report"
                            required>
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Details <span class="text-danger">*</span></label>
                        <textarea name="message" rows="6"
                            class="form-control @error('message') is-invalid @enderror"
                            placeholder="Please describe your report in detail. Include any relevant information that may help us address it..."
                            required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="text-muted mt-1" style="font-size:.75rem">Max 2,000 characters</div>
                    </div>

                    <div class="p-3 rounded-3" style="background:#eff6ff;border:1px solid #bfdbfe">
                        <div class="d-flex gap-2" style="font-size:.82rem;color:#1e40af">
                            <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
                            <div>
                                Your report will be reviewed by barangay staff. You are submitting as
                                <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).
                                We will follow up if needed.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Submit Report
                    </button>
                    <a href="{{ route('resident.dashboard') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.type-radio').forEach(radio => {
    const card = radio.nextElementSibling;
    const colors = {
        complaint:  { border: '#d97706', bg: '#fffbeb' },
        bug_report: { border: '#dc2626', bg: '#fef2f2' },
        suggestion: { border: '#7c3aed', bg: '#f5f3ff' },
    };
    const reset = () => {
        document.querySelectorAll('.type-card').forEach(c => {
            c.style.borderColor = '#e2e8f0';
            c.style.background  = '#fff';
            c.style.boxShadow   = 'none';
        });
    };
    const apply = () => {
        if (!radio.checked) return;
        const c = colors[radio.value];
        reset();
        card.style.borderColor = c.border;
        card.style.background  = c.bg;
        card.style.boxShadow   = `0 0 0 3px ${c.border}22`;
        document.getElementById('typeInput').value = radio.value;
    };
    radio.addEventListener('change', apply);
    if (radio.checked) apply();
});
</script>
@endpush
