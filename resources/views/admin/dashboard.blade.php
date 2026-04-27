@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
    .quick-action {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: .5rem; padding: 1rem .75rem; border-radius: var(--radius);
        border: 1px solid var(--border); background: var(--card-bg);
        text-decoration: none; color: var(--text);
        font-size: .78rem; font-weight: 600; text-align: center;
        transition: all .2s;
    }
    .quick-action i { font-size: 1.4rem; }
    .quick-action:hover { background: var(--blue-light); border-color: var(--blue-mid); color: var(--blue); transform: translateY(-2px); box-shadow: var(--shadow); }
    .ann-row { border-bottom: 1px solid var(--border); }
    .ann-row:last-child { border-bottom: none; }
</style>
@endpush

@section('content')

{{-- Page header --}}
<div class="page-header">
    <div>
        <div class="page-header-title">
            Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}! 👋
        </div>
        <div class="page-header-sub">{{ now()->format('l, F j, Y') }} &mdash; Here&apos;s what&apos;s happening today.</div>
    </div>
    <a href="{{ route('admin.requests.index') }}" class="btn btn-primary btn-sm d-none d-md-flex align-items-center gap-1">
        <i class="bi bi-file-earmark-plus"></i> View Requests
    </a>
</div>

{{-- KPI Cards --}}
@php
$kpis = [
    ['label'=>'Total Residents',    'value'=>number_format($stats['total_residents']),          'icon'=>'bi-people-fill',         'color'=>'#1a56db', 'bg'=>'#eff6ff', 'stat'=>'#1a56db'],
    ['label'=>'Pending Requests',   'value'=>$stats['pending_requests'],                        'icon'=>'bi-hourglass-split',      'color'=>'#d97706', 'bg'=>'#fffbeb', 'stat'=>'#f59e0b'],
    ['label'=>'Approved Today',     'value'=>$stats['approved_today'],                          'icon'=>'bi-check-circle-fill',    'color'=>'#059669', 'bg'=>'#f0fdf4', 'stat'=>'#22c55e'],
    ['label'=>'Total Revenue',      'value'=>'₱'.number_format($stats['total_revenue'],2),      'icon'=>'bi-cash-coin',            'color'=>'#7c3aed', 'bg'=>'#f5f3ff', 'stat'=>'#8b5cf6'],
    ['label'=>'Appointments Today', 'value'=>$stats['appointments_today'],                      'icon'=>'bi-calendar-check-fill',  'color'=>'#0891b2', 'bg'=>'#ecfeff', 'stat'=>'#06b6d4'],
    ['label'=>'Active Blotters',    'value'=>$stats['active_blotters'],                         'icon'=>'bi-shield-exclamation',   'color'=>'#dc2626', 'bg'=>'#fef2f2', 'stat'=>'#ef4444'],
];
@endphp
<div class="kpi-grid">
    @foreach($kpis as $k)
    <div class="stat-card" style="--stat-color:{{ $k['stat'] }}">
        <div class="stat-icon" style="background:{{ $k['bg'] }}">
            <i class="bi {{ $k['icon'] }}" style="color:{{ $k['color'] }}"></i>
        </div>
        <div class="stat-value">{{ $k['value'] }}</div>
        <div class="stat-label">{{ $k['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- Quick Actions --}}
<div class="row g-2 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Quick Actions</span>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.residents.create') }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-person-plus-fill" style="color:#1a56db"></i>Add Resident
                    </a>
                    <a href="{{ route('admin.requests.index', ['status'=>'pending']) }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-hourglass-split" style="color:#d97706"></i>Pending Requests
                    </a>
                    <a href="{{ route('admin.appointments.index') }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-calendar-plus" style="color:#0891b2"></i>Appointments
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-megaphone-fill" style="color:#7c3aed"></i>Announce
                    </a>
                    <a href="{{ route('admin.blotters.create') }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-shield-plus" style="color:#dc2626"></i>New Blotter
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="quick-action" style="min-width:110px">
                        <i class="bi bi-bar-chart-fill" style="color:#059669"></i>Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart + Announcements --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Monthly Document Requests — {{ now()->year }}</span>
                <span style="background:var(--blue-light);color:var(--blue);font-size:.72rem;padding:.25rem .65rem;border-radius:20px;font-weight:600">This Year</span>
            </div>
            <div class="card-body">
                <canvas id="requestsChart" height="95"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title"><i class="bi bi-megaphone me-2 text-primary"></i>Announcements</span>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost btn-sm">Manage</a>
            </div>
            <div style="overflow-y:auto;max-height:280px">
                @forelse($announcements as $ann)
                <div class="px-3 py-2 ann-row">
                    <span class="status-badge mb-1
                        {{ $ann->type === 'urgent' ? 'badge-rejected' : ($ann->type === 'event' ? 'badge-released' : 'badge-processing') }}">
                        {{ ucfirst($ann->type) }}
                    </span>
                    <div style="font-size:.83rem;font-weight:600;color:var(--text);margin-top:.2rem">{{ $ann->title }}</div>
                    <div style="font-size:.72rem;color:var(--text-muted)">{{ $ann->published_at?->diffForHumans() }}</div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-megaphone"></i>
                    <p>No announcements yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent Requests --}}
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Recent Document Requests</span>
        <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">
            View All <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Control #</th>
                        <th>Resident</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="pe-4"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_requests as $req)
                    <tr>
                        <td class="ps-4"><code>{{ $req->control_number }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-initials">{{ strtoupper(substr($req->resident->full_name, 0, 1)) }}</div>
                                <span style="font-weight:500">{{ $req->resident->full_name }}</span>
                            </div>
                        </td>
                        <td>{{ $req->documentType->name }}</td>
                        <td><span class="status-badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td style="color:var(--text-muted);font-size:.78rem">{{ $req->created_at->format('M d, Y') }}</td>
                        <td class="pe-4">
                            <a href="{{ route('admin.requests.show', $req) }}" class="btn btn-ghost btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No requests yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pending User Registrations --}}
@if($pendingUsers->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <span class="card-title"><i class="bi bi-person-fill-exclamation me-2 text-warning"></i>Pending Account Approvals</span>
        <a href="{{ route('admin.users.index', ['filter'=>'pending']) }}" class="btn btn-ghost btn-sm">
            View All <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Applicant</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Registered</th>
                        <th class="pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingUsers as $pu)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;overflow:hidden;flex-shrink:0;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:var(--blue)">
                                    @if($pu->avatar)
                                    <img src="{{ asset('storage/'.$pu->avatar) }}" style="width:34px;height:34px;object-fit:cover">
                                    @else
                                    {{ strtoupper(substr($pu->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:.84rem;font-weight:600">{{ $pu->name }}</div>
                                    <div class="text-muted" style="font-size:.74rem">{{ $pu->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem">{{ $pu->phone ?? '—' }}</td>
                        <td style="font-size:.82rem;max-width:180px">
                            <span class="text-truncate d-block">{{ $pu->address ?? '—' }}</span>
                        </td>
                        <td class="text-muted" style="font-size:.78rem">{{ $pu->created_at->format('M d, Y') }}</td>
                        <td class="pe-4">
                            <div class="d-flex gap-1">
                                <form method="POST" action="{{ route('admin.users.approve', $pu) }}">
                                    @csrf
                                    <button class="btn btn-sm" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:.75rem">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                </form>
                                <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.75rem"
                                    data-bs-toggle="modal" data-bs-target="#dashRejectModal{{ $pu->id }}">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            </div>

                            {{-- Reject modal --}}
                            <div class="modal fade" id="dashRejectModal{{ $pu->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" action="{{ route('admin.users.reject', $pu) }}">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header" style="border-color:var(--border)">
                                                <h6 class="modal-title fw-bold">Reject Registration</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted mb-3" style="font-size:.84rem">
                                                    Rejecting <strong>{{ $pu->name }}</strong>. An email will be sent to notify them.
                                                </p>
                                                <label class="form-label">Reason <span class="text-muted fw-normal">(optional)</span></label>
                                                <textarea name="reason" class="form-control" rows="3" placeholder="e.g., Cannot verify identity..."></textarea>
                                            </div>
                                            <div class="modal-footer" style="border-color:var(--border)">
                                                <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Reject & Notify
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Pending User Registrations --}}
@if($pendingUsers->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <span class="card-title"><i class="bi bi-person-fill-exclamation me-2 text-warning"></i>Pending Account Approvals
            <span class="badge ms-2" style="background:#fef9c3;color:#92400e;border:1px solid #fde68a;font-size:.7rem">{{ $pendingUsers->count() }}</span>
        </span>
        <a href="{{ route('admin.users.index', ['filter'=>'pending']) }}" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Applicant</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Registered</th>
                        <th class="pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingUsers as $pu)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;overflow:hidden;flex-shrink:0;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:var(--blue)">
                                    @if($pu->avatar)
                                    <img src="{{ asset('storage/'.$pu->avatar) }}" style="width:34px;height:34px;object-fit:cover">
                                    @else
                                    {{ strtoupper(substr($pu->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:.84rem;font-weight:600">{{ $pu->name }}</div>
                                    <div class="text-muted" style="font-size:.74rem">{{ $pu->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem">{{ $pu->phone ?? '—' }}</td>
                        <td style="font-size:.82rem;max-width:180px"><span class="text-truncate d-block">{{ $pu->address ?? '—' }}</span></td>
                        <td class="text-muted" style="font-size:.78rem">{{ $pu->created_at->format('M d, Y') }}</td>
                        <td class="pe-4">
                            <div class="d-flex gap-1">
                                <form method="POST" action="{{ route('admin.users.approve', $pu) }}">
                                    @csrf
                                    <button class="btn btn-sm" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:.75rem">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                </form>
                                <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.75rem"
                                    data-bs-toggle="modal" data-bs-target="#dashRejectModal{{ $pu->id }}">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            </div>
                            <div class="modal fade" id="dashRejectModal{{ $pu->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('admin.users.reject', $pu) }}">
                                            @csrf
                                            <div class="modal-header" style="border-color:var(--border)">
                                                <h6 class="modal-title fw-bold">Reject Registration</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted mb-3" style="font-size:.84rem">Rejecting <strong>{{ $pu->name }}</strong>. An email will be sent to notify them.</p>
                                                <label class="form-label">Reason <span class="text-muted fw-normal">(optional)</span></label>
                                                <textarea name="reason" class="form-control" rows="3" placeholder="e.g., Cannot verify identity..."></textarea>
                                            </div>
                                            <div class="modal-footer" style="border-color:var(--border)">
                                                <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-x-circle me-1"></i>Reject & Notify</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const data   = @json($monthly_requests);
const counts = months.map((_, i) => (data.find(d => d.month === i + 1) || {count:0}).count);
const curMon = new Date().getMonth();

function getCssVar(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim(); }

function buildChart() {
    const isDark   = document.getElementById('htmlRoot').classList.contains('dark');
    const gridCol  = isDark ? '#2a3347' : '#f1f5f9';
    const tickCol  = isDark ? '#94a3b8' : '#94a3b8';
    const barActive = '#1a56db';
    const barRest   = isDark ? '#1e3a6e' : '#bfdbfe';

    const existing = Chart.getChart('requestsChart');
    if (existing) existing.destroy();

    new Chart(document.getElementById('requestsChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Requests',
                data: counts,
                backgroundColor: counts.map((_, i) => i === curMon ? barActive : barRest),
                borderRadius: 7,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} requests` } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 }, color: tickCol }, grid: { color: gridCol }, border: { display: false } },
                x: { ticks: { font: { size: 11 }, color: tickCol }, grid: { display: false }, border: { display: false } }
            }
        }
    });
}

buildChart();

// Rebuild chart when theme toggles
const _origToggle = window.toggleTheme;
window.toggleTheme = function() { _origToggle(); buildChart(); };
</script>
@endpush
