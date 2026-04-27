@extends('layouts.app')
@section('title', 'Blotter Reports')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Blotter Reports</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Manage incident and blotter records</p>
    </div>
    <a href="{{ route('admin.blotters.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>File Blotter
    </a>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <form class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text" style="background:#f8fafc;border-color:#e2e8f0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" style="border-color:#e2e8f0"
                        placeholder="Search blotter # or respondent..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm" style="border-color:#e2e8f0">
                    <option value="">All Status</option>
                    @foreach(['filed','under_mediation','settled','escalated','closed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('admin.blotters.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">Reset</a>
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
                        <th class="ps-3">Blotter #</th>
                        <th>Complainant</th>
                        <th>Respondent</th>
                        <th>Incident Date</th>
                        <th>Status</th>
                        <th class="pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $blotterStyles = [
                        'filed'           => 'badge-processing',
                        'under_mediation' => 'badge-pending',
                        'settled'         => 'badge-approved',
                        'escalated'       => 'badge-rejected',
                        'closed'          => '',
                    ];
                    @endphp
                    @forelse($blotters as $blotter)
                    <tr>
                        <td class="ps-3"><code style="font-size:.78rem;color:#1a56db">{{ $blotter->blotter_number }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:30px;height:30px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:#1a56db;flex-shrink:0">
                                    {{ strtoupper(substr($blotter->complainant->full_name, 0, 1)) }}
                                </div>
                                <span style="font-size:.84rem">{{ $blotter->complainant->full_name }}</span>
                            </div>
                        </td>
                        <td style="font-size:.84rem">{{ $blotter->respondent_name }}</td>
                        <td class="text-muted" style="font-size:.78rem">{{ $blotter->incident_datetime->format('M d, Y') }}</td>
                        <td>
                            <span class="badge status-badge {{ $blotterStyles[$blotter->status] ?? '' }}"
                                style="{{ $blotter->status === 'closed' ? 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0' : '' }}">
                                {{ ucfirst(str_replace('_',' ',$blotter->status)) }}
                            </span>
                        </td>
                        <td class="pe-3">
                            <a href="{{ route('admin.blotters.show', $blotter) }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-shield-check d-block fs-2 mb-2 opacity-25"></i>No blotter reports found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($blotters->hasPages())
    <div class="card-footer" style="background:#f8fafc;border-top:1px solid #f1f5f9">
        {{ $blotters->links() }}
    </div>
    @endif
</div>
@endsection
