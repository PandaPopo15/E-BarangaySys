@extends('layouts.app')
@section('title', 'My Appointments')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">My Appointments</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">View and manage your scheduled visits</p>
    </div>
    <a href="{{ route('resident.appointments.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-calendar-plus me-1"></i>Book Appointment
    </a>
</div>

@if($appointments->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-calendar-x d-block fs-1 mb-3 opacity-25 text-muted"></i>
        <div class="fw-semibold mb-1">No appointments booked</div>
        <p class="text-muted mb-3" style="font-size:.84rem">Schedule a visit to the barangay hall.</p>
        <a href="{{ route('resident.appointments.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-calendar-plus me-1"></i>Book Now
        </a>
    </div>
</div>
@else
<div class="row g-3">
    @php
    $apptStyles = [
        'scheduled' => ['badge-pending',  '#fffbeb', '#fde68a', '#92400e'],
        'confirmed' => ['badge-released', '#eff6ff', '#bfdbfe', '#1e40af'],
        'completed' => ['badge-approved', '#f0fdf4', '#bbf7d0', '#166534'],
        'cancelled' => ['badge-rejected', '#fef2f2', '#fecaca', '#991b1b'],
    ];
    @endphp
    @foreach($appointments as $appt)
    @php [$badgeClass, $bg, $border, $textColor] = $apptStyles[$appt->status] ?? ['', '#f8fafc', '#e2e8f0', '#64748b']; @endphp
    <div class="col-md-6">
        <div class="card h-100" style="border-color:{{ $border }}">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;border-radius:10px;background:{{ $bg }};display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;border:1px solid {{ $border }}">
                            <span style="font-size:.65rem;font-weight:700;color:{{ $textColor }};line-height:1">{{ $appt->appointment_date->format('M') }}</span>
                            <span style="font-size:1.1rem;font-weight:800;color:{{ $textColor }};line-height:1">{{ $appt->appointment_date->format('d') }}</span>
                        </div>
                        <div>
                            <div style="font-size:.88rem;font-weight:700;color:#1e293b">{{ $appt->purpose }}</div>
                            <div class="text-muted" style="font-size:.76rem"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</div>
                        </div>
                    </div>
                    <span class="badge status-badge {{ $badgeClass }}">{{ ucfirst($appt->status) }}</span>
                </div>
                @if($appt->documentRequest)
                <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded" style="background:#f8fafc;font-size:.78rem">
                    <i class="bi bi-file-earmark-text text-muted"></i>
                    <span class="text-muted">Related: {{ $appt->documentRequest->documentType->name }}</span>
                </div>
                @endif
                @if($appt->notes)
                <p class="text-muted mb-3" style="font-size:.8rem">{{ $appt->notes }}</p>
                @endif
                @if($appt->status === 'scheduled')
                <form method="POST" action="{{ route('resident.appointments.destroy', $appt) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm w-100" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.78rem"
                        onclick="return confirm('Cancel this appointment?')">
                        <i class="bi bi-x-circle me-1"></i>Cancel Appointment
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($appointments->hasPages())
<div class="mt-3">{{ $appointments->links() }}</div>
@endif
@endif
@endsection
