@extends('layouts.app')
@section('title', $resident->full_name)

@push('styles')
<style>
    html.dark .res-card-header { background: var(--card-bg) !important; border-color: var(--border) !important; }
    html.dark .res-table-head th { background: var(--surface-2) !important; color: var(--text-muted) !important; border-color: var(--border) !important; }
    html.dark .btn-outline-secondary { color: var(--text-muted) !important; border-color: var(--border) !important; background: transparent !important; }
    html.dark .btn-outline-secondary:hover { background: var(--surface-2) !important; color: var(--text) !important; }
    html.dark .btn-outline-primary { color: var(--blue) !important; border-color: var(--blue) !important; background: transparent !important; }
    html.dark .res-info-label { color: var(--text-muted) !important; }
    html.dark .res-info-value { color: var(--text) !important; }
    html.dark .res-avatar-placeholder { background: var(--blue-light) !important; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.residents.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">{{ $resident->full_name }}</h4>
    <a href="{{ route('admin.residents.edit', $resident) }}" class="btn btn-sm btn-outline-primary ms-auto">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3 text-center">
            <div class="card-body py-4">
                @if($resident->photo)
                    <img src="{{ asset('storage/' . $resident->photo) }}" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover">
                @else
                    <div class="res-avatar-placeholder bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px">
                        <i class="bi bi-person fs-2 text-primary"></i>
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $resident->full_name }}</h5>
                <div class="text-muted small">{{ $resident->age }} years old &bull; {{ $resident->sex }}</div>
                <div class="mt-2">
                    @if($resident->is_voter)<span class="badge bg-primary me-1">Voter</span>@endif
                    @if($resident->is_senior)<span class="badge bg-warning text-dark me-1">Senior</span>@endif
                    @if($resident->is_pwd)<span class="badge bg-info me-1">PWD</span>@endif
                    @if($resident->is_indigent)<span class="badge bg-secondary me-1">Indigent</span>@endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-2">
                    <div class="res-info-label text-muted small">Contact</div>
                    <div class="res-info-value">{{ $resident->contact_number ?? '—' }}</div>
                </div>
                <div class="mb-2">
                    <div class="res-info-label text-muted small">Email</div>
                    <div class="res-info-value">{{ $resident->email ?? '—' }}</div>
                </div>
                <div class="mb-2">
                    <div class="res-info-label text-muted small">Address</div>
                    <div class="res-info-value">{{ $resident->address }}</div>
                </div>
                <div class="mb-2">
                    <div class="res-info-label text-muted small">Purok</div>
                    <div class="res-info-value">{{ $resident->purok ?? '—' }}</div>
                </div>
                <div>
                    <div class="res-info-label text-muted small">Civil Status</div>
                    <div class="res-info-value">{{ $resident->civil_status }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header res-card-header border-0 pt-3 d-flex justify-content-between">
                <h6 class="fw-bold mb-0">Document Requests</h6>
                <span class="badge bg-secondary">{{ $resident->documentRequests->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="res-table-head">
                            <tr><th>Control #</th><th>Document</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @forelse($resident->documentRequests as $req)
                            <tr>
                                <td><code class="small">{{ $req->control_number }}</code></td>
                                <td>{{ $req->documentType->name }}</td>
                                <td><span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                                <td class="text-muted small">{{ $req->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No requests</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header res-card-header border-0 pt-3 d-flex justify-content-between">
                <h6 class="fw-bold mb-0">Blotter Reports</h6>
                <span class="badge bg-secondary">{{ $resident->blotterReports->count() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="res-table-head">
                            <tr><th>Blotter #</th><th>Respondent</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @forelse($resident->blotterReports as $blotter)
                            <tr>
                                <td><code class="small">{{ $blotter->blotter_number }}</code></td>
                                <td>{{ $blotter->respondent_name }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $blotter->status)) }}</span></td>
                                <td class="text-muted small">{{ $blotter->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No blotter reports</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
