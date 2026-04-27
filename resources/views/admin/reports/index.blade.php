@extends('layouts.app')
@section('title', 'Reports & Analytics')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    html.dark .rp-card-header { background: var(--card-bg) !important; border-color: var(--border) !important; }
    html.dark .rp-table-head th { background: var(--surface-2) !important; color: var(--text-muted) !important; border-color: var(--border) !important; }
    html.dark .progress { background: var(--surface-2); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Reports & Analytics</h4>
    <div class="d-flex gap-2">
        <form class="d-flex gap-2">
            <select name="year" class="form-select form-select-sm">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button class="btn btn-sm btn-primary">Apply</button>
        </form>
        <a href="{{ route('admin.reports.export', ['year' => $year]) }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

{{-- Demographics --}}
<div class="row g-3 mb-4">
    @foreach(['male' => ['Male Residents', 'primary'], 'female' => ['Female Residents', 'pink'], 'senior' => ['Senior Citizens', 'warning'], 'pwd' => ['PWD', 'info'], 'indigent' => ['Indigent', 'secondary'], 'voter' => ['Registered Voters', 'success']] as $key => [$label, $color])
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-{{ $color }}">{{ number_format($demographics[$key]) }}</div>
                <div class="text-muted small">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header rp-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Monthly Document Requests ({{ $year }})</h6></div>
            <div class="card-body"><canvas id="docsChart" height="100"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header rp-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Monthly Revenue ({{ $year }})</h6></div>
            <div class="card-body"><canvas id="revenueChart" height="200"></canvas></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header rp-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Requests by Document Type</h6></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="rp-table-head">
                    <tr><th>Document Type</th><th>Total Requests</th><th>Share</th></tr>
                </thead>
                <tbody>
                    @php $total = $doc_type_stats->sum('count'); @endphp
                    @foreach($doc_type_stats as $stat)
                    <tr>
                        <td>{{ $stat->documentType?->name ?? 'Unknown' }}</td>
                        <td>{{ $stat->count }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px">
                                    <div class="progress-bar" style="width:{{ $total > 0 ? ($stat->count/$total*100) : 0 }}%"></div>
                                </div>
                                <span class="small text-muted">{{ $total > 0 ? round($stat->count/$total*100) : 0 }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const docsData    = @json($monthly_docs);
const revenueData = @json($monthly_revenue);

const docCounts = months.map((_, i) => docsData[i+1]?.count ?? 0);
const revTotals = months.map((_, i) => revenueData[i+1]?.total ?? 0);

function isDark() { return document.getElementById('htmlRoot').classList.contains('dark'); }
function gridColor()  { return isDark() ? '#2a3347' : '#f1f5f9'; }
function tickColor()  { return isDark() ? '#94a3b8' : '#94a3b8'; }

function buildCharts() {
    ['docsChart','revenueChart'].forEach(id => { const c = Chart.getChart(id); if(c) c.destroy(); });

    new Chart(document.getElementById('docsChart'), {
        type: 'bar',
        data: { labels: months, datasets: [{
            label: 'Requests', data: docCounts,
            backgroundColor: isDark() ? 'rgba(37,99,168,.55)' : 'rgba(37,99,168,.7)',
            borderRadius: 6
        }]},
        options: { responsive: true, plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { color: tickColor() }, grid: { color: gridColor() }, border: { display: false } },
                x: { ticks: { color: tickColor() }, grid: { display: false }, border: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: { labels: months, datasets: [{
            label: 'Revenue (₱)', data: revTotals,
            borderColor: '#16a34a',
            backgroundColor: isDark() ? 'rgba(22,163,74,.08)' : 'rgba(22,163,74,.1)',
            fill: true, tension: .4
        }]},
        options: { responsive: true, plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { color: tickColor() }, grid: { color: gridColor() }, border: { display: false } },
                x: { ticks: { color: tickColor() }, grid: { display: false }, border: { display: false } }
            }
        }
    });
}

buildCharts();

const _origToggle = window.toggleTheme;
window.toggleTheme = function() { _origToggle(); buildCharts(); };
</script>
@endpush
