@extends('layouts.app')
@section('title', 'Book Appointment')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('resident.appointments.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">Book an Appointment</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Schedule your visit to the barangay hall</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('resident.appointments.store') }}">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600">
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="appointment_date"
                                class="form-control @error('appointment_date') is-invalid @enderror"
                                style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem"
                                value="{{ old('appointment_date') }}"
                                min="{{ now()->addDay()->format('Y-m-d') }}" required>
                            @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600">
                                Time <span class="text-danger">*</span>
                            </label>
                            <select name="appointment_time"
                                class="form-select @error('appointment_time') is-invalid @enderror"
                                style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem" required>
                                <option value="">Select time</option>
                                @foreach(['08:00','09:00','10:00','11:00','13:00','14:00','15:00','16:00'] as $t)
                                <option value="{{ $t }}" {{ old('appointment_time') === $t ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $t)->format('h:i A') }}
                                </option>
                                @endforeach
                            </select>
                            @error('appointment_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600">
                            Purpose <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="purpose"
                            class="form-control @error('purpose') is-invalid @enderror"
                            style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem"
                            value="{{ old('purpose') }}"
                            placeholder="e.g., Pick up document, Inquiry, Follow-up" required>
                        @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @if($pendingRequests->count())
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600">
                            Related Document Request <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <select name="document_request_id" class="form-select" style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem">
                            <option value="">None</option>
                            @foreach($pendingRequests as $req)
                            <option value="{{ $req->id }}" {{ old('document_request_id') == $req->id ? 'selected' : '' }}>
                                {{ $req->control_number }} — {{ $req->documentType->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label" style="font-size:.82rem;font-weight:600">
                            Additional Notes <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea name="notes" rows="2"
                            class="form-control"
                            style="border-color:#e2e8f0;border-radius:8px;font-size:.88rem"
                            placeholder="Any additional information...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="p-3 rounded-3 mb-3 d-flex gap-3" style="background:#fffbeb;border:1px solid #fde68a">
                        <i class="bi bi-cash-coin mt-1" style="color:#d97706;flex-shrink:0;font-size:1.1rem"></i>
                        <div style="font-size:.82rem;color:#92400e">
                            <div class="fw-bold mb-1">Payment Notice</div>
                            Document fees are <strong>paid in person at the Barangay Hall</strong> upon release of your document.
                            Please bring the exact amount or prepare cash. No online payment is accepted at this time.
                        </div>
                    </div>

                    <div class="p-3 rounded-3 mb-4 d-flex gap-3" style="background:#eff6ff;border:1px solid #bfdbfe">
                        <i class="bi bi-clock-fill mt-1" style="color:#1a56db;flex-shrink:0"></i>
                        <div style="font-size:.82rem;color:#1e40af">
                            <div class="fw-bold mb-1">Reminders</div>
                            <ul class="mb-0 ps-3">
                                <li>Office hours: <strong>Monday–Friday, 8:00 AM – 5:00 PM</strong>.</li>
                                <li>Please <strong>arrive on time</strong> or a few minutes early for your appointment.</li>
                                <li>Bring a <strong>valid government-issued ID</strong> and your <strong>control number</strong>.</li>
                                <li>Late arrivals may need to reschedule.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-calendar-check me-2"></i>Book Appointment
                        </button>
                        <a href="{{ route('resident.appointments.index') }}" class="btn" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
