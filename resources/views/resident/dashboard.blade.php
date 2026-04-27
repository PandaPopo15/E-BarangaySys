@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')

{{-- Welcome header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:#1e293b">Hello, {{ $resident->first_name }}! 👋</h5>
        <p class="text-muted mb-0" style="font-size:.82rem">{{ now()->format('l, F j, Y') }} · Manage your barangay services below.</p>
    </div>
    <a href="{{ route('resident.requests.create') }}" class="btn btn-primary btn-sm d-none d-md-flex align-items-center gap-1">
        <i class="bi bi-plus-circle"></i> New Request
    </a>
</div>

{{-- Status summary --}}
<div class="row g-3 mb-4">
    @php
    $summary = [
        ['label'=>'Pending',  'value'=>$stats['pending'],  'color'=>'#d97706', 'bg'=>'#fffbeb', 'icon'=>'bi-hourglass-split'],
        ['label'=>'Approved', 'value'=>$stats['approved'], 'color'=>'#059669', 'bg'=>'#f0fdf4', 'icon'=>'bi-check-circle-fill'],
        ['label'=>'Released', 'value'=>$stats['released'] ?? 0, 'color'=>'#1a56db', 'bg'=>'#eff6ff', 'icon'=>'bi-download'],
        ['label'=>'Total',    'value'=>$stats['total'],    'color'=>'#7c3aed', 'bg'=>'#f5f3ff', 'icon'=>'bi-file-earmark-text-fill'],
    ];
    @endphp
    @foreach($summary as $s)
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:{{ $s['bg'] }};flex-shrink:0">
                    <i class="bi {{ $s['icon'] }}" style="color:{{ $s['color'] }}"></i>
                </div>
                <div>
                    <div class="stat-value" style="font-size:1.5rem">{{ $s['value'] }}</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Services + Sidebar --}}
<div class="row g-3 mb-4">
    {{-- Available Services --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="card-title">Available Services</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @php
                    $services = [
                        ['icon'=>'bi-file-earmark-person-fill', 'name'=>'Barangay Clearance',       'desc'=>'General purpose clearance',         'color'=>'#1a56db', 'bg'=>'#eff6ff'],
                        ['icon'=>'bi-house-fill',               'name'=>'Certificate of Residency',  'desc'=>'Proof of residency in the barangay','color'=>'#059669', 'bg'=>'#f0fdf4'],
                        ['icon'=>'bi-heart-fill',               'name'=>'Certificate of Indigency',  'desc'=>'For qualified low-income residents', 'color'=>'#dc2626', 'bg'=>'#fef2f2'],
                        ['icon'=>'bi-shop',                     'name'=>'Business Clearance',        'desc'=>'For business permit applications',   'color'=>'#7c3aed', 'bg'=>'#f5f3ff'],
                        ['icon'=>'bi-shield-fill-exclamation',  'name'=>'Blotter Report',            'desc'=>'File an incident report',            'color'=>'#d97706', 'bg'=>'#fffbeb'],
                        ['icon'=>'bi-calendar-check-fill',      'name'=>'Book Appointment',          'desc'=>'Schedule a visit to the barangay',   'color'=>'#0891b2', 'bg'=>'#ecfeff'],
                    ];
                    @endphp
                    @foreach($services as $svc)
                    <div class="col-sm-6 col-md-4">
                        <a href="{{ route('resident.requests.create') }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 h-100 d-flex align-items-start gap-3 border"
                                style="border-color:#e2e8f0!important;transition:all .15s;background:#fff"
                                onmouseover="this.style.borderColor='{{ $svc['color'] }}';this.style.background='{{ $svc['bg'] }}'"
                                onmouseout="this.style.borderColor='#e2e8f0';this.style.background='#fff'">
                                <div style="width:38px;height:38px;border-radius:9px;background:{{ $svc['bg'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="bi {{ $svc['icon'] }}" style="color:{{ $svc['color'] }};font-size:1rem"></i>
                                </div>
                                <div>
                                    <div style="font-size:.82rem;font-weight:700;color:#1e293b">{{ $svc['name'] }}</div>
                                    <div style="font-size:.74rem;color:#64748b">{{ $svc['desc'] }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Right column --}}
    <div class="col-lg-4 d-flex flex-column gap-3">
        {{-- Upcoming Appointments --}}
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="card-title">Upcoming Appointments</h6>
                <a href="{{ route('resident.appointments.index') }}" style="font-size:.75rem;color:#1a56db">View all</a>
            </div>
            <div class="card-body p-0">
                @forelse($appointments as $appt)
                <div class="px-3 py-2 border-bottom d-flex align-items-center gap-3" style="border-color:#f8fafc!important">
                    <div style="width:36px;height:36px;border-radius:8px;background:#eff6ff;display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0">
                        <span style="font-size:.65rem;font-weight:700;color:#1a56db;line-height:1">{{ $appt->appointment_date->format('M') }}</span>
                        <span style="font-size:.9rem;font-weight:800;color:#1a56db;line-height:1">{{ $appt->appointment_date->format('d') }}</span>
                    </div>
                    <div>
                        <div style="font-size:.82rem;font-weight:600;color:#1e293b">{{ Str::limit($appt->purpose, 30) }}</div>
                        <div style="font-size:.72rem;color:#64748b"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</div>
                    </div>
                </div>
                @empty
                <div class="p-3 text-center text-muted" style="font-size:.8rem">
                    <i class="bi bi-calendar-x d-block fs-3 mb-1 opacity-25"></i>No upcoming appointments
                </div>
                @endforelse
            </div>
        </div>

        {{-- Announcements --}}
        <div class="card flex-grow-1">
            <div class="card-header">
                <h6 class="card-title">Announcements</h6>
            </div>
            <div class="card-body p-0">
                @forelse($announcements as $ann)
                <div class="px-3 py-2 border-bottom" style="border-color:#f8fafc!important">
                    <span class="badge status-badge mb-1
                        {{ $ann->type === 'urgent' ? 'badge-rejected' : ($ann->type === 'event' ? 'badge-released' : 'badge-processing') }}">
                        {{ ucfirst($ann->type) }}
                    </span>
                    <div style="font-size:.82rem;font-weight:600;color:#1e293b">{{ $ann->title }}</div>
                    <div style="font-size:.72rem;color:#94a3b8">{{ $ann->published_at?->diffForHumans() }}</div>
                </div>
                @empty
                <div class="p-3 text-center text-muted" style="font-size:.8rem">
                    <i class="bi bi-megaphone d-block fs-3 mb-1 opacity-25"></i>No announcements
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- AI Request Tracker --}}
<div class="card mb-4" id="ai-tracker-card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="card-title d-flex align-items-center gap-2 mb-0">
            <span style="width:26px;height:26px;border-radius:7px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:inline-flex;align-items:center;justify-content:center">
                <i class="bi bi-stars" style="color:#fff;font-size:.75rem"></i>
            </span>
            AI Request Tracker
        </h6>
        <button id="ai-refresh-btn" onclick="loadAiInsight()" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#6366f1;font-size:.75rem">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>
    <div class="card-body py-3">
        <div id="ai-insight-loading" class="d-flex align-items-center gap-2 text-muted" style="font-size:.84rem">
            <div class="spinner-border spinner-border-sm" style="color:#6366f1"></div>
            Analyzing your requests...
        </div>
        <div id="ai-insight-text" class="d-none" style="font-size:.88rem;color:#1e293b;line-height:1.6">
        </div>
    </div>
</div>

{{-- Recent Requests --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="card-title">My Recent Requests</h6>
        <a href="{{ route('resident.requests.index') }}" style="font-size:.75rem;color:#1a56db">View all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Control #</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th>Date Filed</th>
                        <th class="pe-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td class="ps-3"><code style="font-size:.78rem;color:#1a56db">{{ $req->control_number }}</code></td>
                        <td style="font-size:.84rem">{{ $req->documentType->name }}</td>
                        <td><span class="badge status-badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td class="text-muted" style="font-size:.78rem">{{ $req->created_at->format('M d, Y') }}</td>
                        <td class="pe-3">
                            <a href="{{ route('resident.requests.show', $req) }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox d-block fs-2 mb-2 opacity-25"></i>
                            No requests yet.
                            <a href="{{ route('resident.requests.create') }}" style="color:#1a56db">Make your first request</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function loadAiInsight() {
    const loading = document.getElementById('ai-insight-loading');
    const text    = document.getElementById('ai-insight-text');
    const btn     = document.getElementById('ai-refresh-btn');

    loading.classList.remove('d-none');
    text.classList.add('d-none');
    btn.disabled = true;

    fetch('{{ route('resident.ai.track') }}')
        .then(r => r.json())
        .then(data => {
            text.innerHTML = '<i class="bi bi-stars me-1" style="color:#6366f1"></i>' + data.insight;
            loading.classList.add('d-none');
            text.classList.remove('d-none');
        })
        .catch(() => {
            text.innerHTML = '<span class="text-muted">Unable to load AI insight right now. Please try again.</span>';
            loading.classList.add('d-none');
            text.classList.remove('d-none');
        })
        .finally(() => { btn.disabled = false; });
}

document.addEventListener('DOMContentLoaded', loadAiInsight);
</script>
@endpush
