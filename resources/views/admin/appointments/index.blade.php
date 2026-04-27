@extends('layouts.app')
@section('title', 'Appointments')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    html.dark .flatpickr-calendar { background: var(--modal-bg); border-color: var(--border); color: var(--text); }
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
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Appointments</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Manage resident appointment schedules</p>
    </div>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <form class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach(['scheduled','confirmed','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Resident</th>
                        <th>Date & Time</th>
                        <th>Purpose</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th class="pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $statusStyles = [
                        'scheduled' => 'badge-pending',
                        'confirmed' => 'badge-released',
                        'completed' => 'badge-approved',
                        'cancelled' => 'badge-rejected',
                        'lapsed'    => 'badge-processing',
                    ];
                    @endphp
                    @forelse($appointments as $appt)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:30px;height:30px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:#1a56db;flex-shrink:0">
                                    {{ strtoupper(substr($appt->resident->full_name, 0, 1)) }}
                                </div>
                                <span style="font-size:.84rem;font-weight:600">{{ $appt->resident->full_name }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:.84rem;font-weight:600">{{ $appt->appointment_date->format('M d, Y') }}</div>
                            <div class="text-muted" style="font-size:.75rem"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</div>
                        </td>
                        <td class="text-muted" style="font-size:.82rem;max-width:160px">
                            <span class="text-truncate d-block">{{ $appt->purpose }}</span>
                        </td>
                        <td style="font-size:.82rem">{{ $appt->documentRequest?->documentType?->name ?? '—' }}</td>
                        <td>
                            <span class="badge status-badge {{ $statusStyles[$appt->status] ?? '' }}">{{ ucfirst($appt->status) }}</span>
                        </td>
                        <td class="pe-3">
                            <button class="btn btn-sm btn-ghost"
                                onclick="openApptModal(
                                    {{ $appt->id }},
                                    '{{ addslashes($appt->resident->full_name) }}',
                                    '{{ $appt->status }}',
                                    '{{ $appt->appointment_date->format('Y-m-d') }}',
                                    '{{ $appt->appointment_time }}',
                                    '{{ addslashes($appt->notes ?? '') }}'
                                )">
                                <i class="bi bi-pencil-fill me-1"></i>Update
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x d-block fs-2 mb-2 opacity-25"></i>No appointments found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer">{{ $appointments->links() }}</div>
    @endif
</div>

{{-- Update Appointment Modal --}}
<div class="modal fade" id="apptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="apptForm">
                @csrf @method('PUT')
                <div class="modal-header" style="border-color:var(--border)">
                    <h6 class="modal-title fw-bold"><i class="bi bi-calendar-check me-2 text-primary"></i>Update Appointment</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:.82rem">Updating appointment for <strong id="apptResidentName"></strong></p>

                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="apptStatus" class="form-select">
                            @foreach(['scheduled','confirmed','completed','cancelled','lapsed'] as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Appointment Date</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input type="text" id="apptDatePicker" name="appointment_date"
                                class="form-control" placeholder="Click to pick a date" readonly>
                        </div>
                        <small class="text-muted">Click the field to open the calendar.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Appointment Time</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                            <input type="text" id="apptTimePicker" name="appointment_time"
                                class="form-control" placeholder="Click to pick a time" readonly>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label">Notes <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="notes" id="apptNotes" class="form-control" rows="2"
                            placeholder="Additional notes for the resident..."></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border)">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-save me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
// Init Flatpickr on the date field — opens popup on click, no inline calendar
const datePicker = flatpickr('#apptDatePicker', {
    dateFormat: 'Y-m-d',
    minDate: 'today',
    disableMobile: true,
    allowInput: false,
});

// Init Flatpickr time picker
const timePicker = flatpickr('#apptTimePicker', {
    enableTime: true,
    noCalendar: true,
    dateFormat: 'H:i',
    minuteIncrement: 15,
    disableMobile: true,
    allowInput: false,
});

function openApptModal(id, name, status, date, time, notes) {
    // Set form action
    document.getElementById('apptForm').action = `/admin/appointments/${id}`;

    // Populate fields
    document.getElementById('apptResidentName').textContent = name;
    document.getElementById('apptStatus').value = status;
    document.getElementById('apptNotes').value  = notes;

    // Set Flatpickr values
    datePicker.setDate(date, false);
    timePicker.setDate(time, false);

    // Show modal
    bootstrap.Modal.getOrCreateInstance(document.getElementById('apptModal')).show();
}
</script>
@endpush
