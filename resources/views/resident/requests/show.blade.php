@extends('layouts.app')
@section('title', 'Request — ' . $documentRequest->control_number)

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    html.dark .flatpickr-calendar { background: var(--modal-bg); border-color: var(--border); }
    html.dark .flatpickr-day { color: var(--text); }
    html.dark .flatpickr-day:hover { background: var(--blue-light); }
    html.dark .flatpickr-day.selected { background: var(--blue); border-color: var(--blue); color:#fff; }
    html.dark .flatpickr-day.disabled { color: var(--border); }
    html.dark .flatpickr-months, html.dark .flatpickr-weekdays { background: var(--surface-2); }
    html.dark .flatpickr-current-month, html.dark .flatpickr-weekday { color: var(--text); }
    html.dark .flatpickr-prev-month svg, html.dark .flatpickr-next-month svg { fill: var(--text); }
    html.dark .numInputWrapper input { color: var(--text); background: var(--surface-2); }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('resident.requests.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">{{ $documentRequest->control_number }}</h5>
        <p class="text-muted mb-0" style="font-size:.78rem">Filed {{ $documentRequest->created_at->format('F j, Y') }}</p>
    </div>
    <span class="badge status-badge badge-{{ $documentRequest->status }}">{{ ucfirst($documentRequest->status) }}</span>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">

        {{-- Status timeline --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                @php
                $steps = ['pending'=>'Filed','processing'=>'Processing','approved'=>'Approved','released'=>'Released'];
                $order = array_keys($steps);
                $cur = array_search($documentRequest->status, $order);
                @endphp
                @if($documentRequest->status === 'rejected')
                <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:#fef2f2;border:1px solid #fecaca">
                    <i class="bi bi-x-circle-fill text-danger mt-1"></i>
                    <div>
                        <div class="fw-bold" style="font-size:.84rem;color:#991b1b">Request Rejected</div>
                        <div style="font-size:.82rem;color:#b91c1c">{{ $documentRequest->remarks }}</div>
                    </div>
                </div>
                @else
                <div class="d-flex align-items-center">
                    @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $order); $done = $cur >= $idx; $active = $cur === $idx; @endphp
                    <div class="text-center" style="flex:1">
                        <div class="mx-auto mb-1 d-flex align-items-center justify-content-center rounded-circle"
                            style="width:36px;height:36px;font-size:.8rem;font-weight:700;
                            background:{{ $done ? '#1a56db' : '#f1f5f9' }};
                            color:{{ $done ? '#fff' : '#94a3b8' }};
                            border:2px solid {{ $done ? '#1a56db' : '#e2e8f0' }};
                            {{ $active ? 'box-shadow:0 0 0 4px rgba(26,86,219,.15)' : '' }}">
                            @if($done && !$active)<i class="bi bi-check" style="font-size:.9rem"></i>@else{{ $idx+1 }}@endif
                        </div>
                        <div style="font-size:.72rem;font-weight:{{ $done ? '700' : '400' }};color:{{ $done ? '#1a56db' : '#94a3b8' }}">{{ $label }}</div>
                    </div>
                    @if(!$loop->last)
                    <div style="flex:1;height:2px;background:{{ $cur > $idx ? '#1a56db' : '#e2e8f0' }};margin-bottom:1.5rem"></div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Details --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="card-title">Request Details</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Document</div>
                        <div class="fw-semibold mt-1" style="font-size:.88rem">{{ $documentRequest->documentType->name }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Fee</div>
                        <div class="fw-semibold mt-1" style="font-size:.88rem">₱{{ number_format($documentRequest->documentType->fee, 2) }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Purpose</div>
                        <div class="mt-1" style="font-size:.88rem">{{ $documentRequest->purpose }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Date Filed</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->created_at->format('F j, Y') }}</div>
                    </div>
                    @if($documentRequest->approved_at)
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Date Approved</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->approved_at->format('F j, Y') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- APPOINTMENT SECTION (only when approved) --}}
        @if($documentRequest->status === 'approved')
            @if($appointment)
            {{-- Already booked --}}
            <div class="card mb-3" style="border-color:#bfdbfe">
                <div class="card-header" style="border-color:#bfdbfe">
                    <h6 class="card-title" style="color:#1a56db"><i class="bi bi-calendar-check-fill me-2"></i>Appointment Scheduled</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Date</div>
                            <div class="fw-semibold mt-1" style="font-size:.88rem">{{ $appointment->appointment_date->format('F j, Y') }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Time</div>
                            <div class="fw-semibold mt-1" style="font-size:.88rem">{{ $appointment->appointment_time }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Status</div>
                            <div class="mt-1">
                                <span class="badge status-badge
                                    {{ $appointment->status === 'confirmed' ? 'badge-released' : ($appointment->status === 'completed' ? 'badge-approved' : ($appointment->status === 'cancelled' ? 'badge-rejected' : 'badge-pending')) }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        </div>
                        @if($appointment->notes)
                        <div class="col-12">
                            <div class="text-muted" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Notes</div>
                            <div class="mt-1" style="font-size:.84rem">{{ $appointment->notes }}</div>
                        </div>
                        @endif
                    </div>
                    @if($appointment->status === 'scheduled')
                    <div class="mt-3 pt-3" style="border-top:1px solid var(--border)">
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#apptModal">
                            <i class="bi bi-pencil me-1"></i>Change Date / Time
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            @else
            {{-- Not yet booked --}}
            <div class="card mb-3" style="border-color:#bbf7d0">
                <div class="card-body text-center py-4">
                    <div style="width:56px;height:56px;border-radius:50%;background:#f0fdf4;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem">
                        <i class="bi bi-calendar-plus-fill text-success fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Your request has been approved!</h6>
                    <p class="text-muted mb-3" style="font-size:.84rem">
                        Please book an appointment to pick up your document at the barangay hall.
                    </p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#apptModal">
                        <i class="bi bi-calendar-check me-2"></i>Book Appointment
                    </button>
                </div>
            </div>
            @endif
        @endif

        {{-- Download CTA --}}
        @if($documentRequest->status === 'released')
        <div class="card" style="border-color:#bbf7d0">
            <div class="card-body text-center py-4">
                <div style="width:56px;height:56px;border-radius:50%;background:#f0fdf4;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem">
                    <i class="bi bi-file-earmark-check-fill text-success fs-3"></i>
                </div>
                <h6 class="fw-bold mb-1">Your document is ready!</h6>
                <p class="text-muted mb-3" style="font-size:.84rem">Click below to download your official document.</p>
                <a href="{{ route('resident.requests.download', $documentRequest) }}" class="btn" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-weight:600">
                    <i class="bi bi-download me-2"></i>Download Document
                </a>
            </div>
        </div>
        @endif

        {{-- Pending notice --}}
        @if($documentRequest->status === 'pending')
        <div class="p-3 rounded-3 d-flex gap-3" style="background:#fffbeb;border:1px solid #fde68a">
            <i class="bi bi-hourglass-split mt-1" style="color:#d97706;flex-shrink:0"></i>
            <div style="font-size:.82rem;color:#92400e">
                Your request is <strong>pending review</strong>. Barangay staff will process it within 1–3 business days.
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Appointment Booking Modal --}}
@if($documentRequest->status === 'approved')
<div class="modal fade" id="apptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('resident.appointments.store') }}">
                @csrf
                <input type="hidden" name="document_request_id" value="{{ $documentRequest->id }}">
                <input type="hidden" name="purpose" value="Pick up {{ $documentRequest->documentType->name }}">
                <div class="modal-header" style="border-color:var(--border)">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-calendar-check-fill me-2 text-primary"></i>
                        {{ $appointment ? 'Change Appointment' : 'Book Appointment' }}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-4" style="font-size:.82rem">
                        Select a date and time to pick up your <strong>{{ $documentRequest->documentType->name }}</strong>.
                        Office hours: <strong>Mon–Fri, 8:00 AM – 5:00 PM</strong>.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Appointment Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input type="text" id="residentDatePicker" name="appointment_date"
                                class="form-control @error('appointment_date') is-invalid @enderror"
                                placeholder="Click to choose a date" readonly required>
                        </div>
                        @error('appointment_date')<div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>@enderror
                        <small class="text-muted">Click the field to open the calendar. Weekends are disabled.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Time <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                            <input type="text" id="residentTimePicker" name="appointment_time"
                                class="form-control @error('appointment_time') is-invalid @enderror"
                                placeholder="Click to choose a time" readonly required>
                        </div>
                        @error('appointment_time')<div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-1">
                        <label class="form-label">Notes <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="notes" class="form-control" rows="2"
                            placeholder="Any additional information...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border)">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-calendar-check me-1"></i>Confirm Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
@if($documentRequest->status === 'approved')
flatpickr('#residentDatePicker', {
    dateFormat: 'Y-m-d',
    minDate: 'today',
    disable: [
        // Disable weekends
        function(date) { return date.getDay() === 0 || date.getDay() === 6; }
    ],
    disableMobile: true,
    allowInput: false,
    @if($appointment && $appointment->status === 'scheduled')
    defaultDate: '{{ $appointment->appointment_date->format('Y-m-d') }}',
    @endif
});

flatpickr('#residentTimePicker', {
    enableTime: true,
    noCalendar: true,
    dateFormat: 'H:i',
    minTime: '08:00',
    maxTime: '17:00',
    minuteIncrement: 30,
    disableMobile: true,
    allowInput: false,
    @if($appointment && $appointment->status === 'scheduled')
    defaultDate: '{{ $appointment->appointment_time }}',
    @endif
});

{{-- Auto-open modal if validation failed --}}
@if($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    bootstrap.Modal.getOrCreateInstance(document.getElementById('apptModal')).show();
});
@endif
@endif
</script>
@endpush
