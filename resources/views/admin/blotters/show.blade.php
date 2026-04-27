@extends('layouts.app')
@section('title', 'Blotter ' . $blotter->blotter_number)

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.blotters.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">{{ $blotter->blotter_number }}</h4>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Incident Details</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Complainant</label>
                        <div class="fw-semibold">{{ $blotter->complainant->full_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Respondent</label>
                        <div class="fw-semibold">{{ $blotter->respondent_name }}</div>
                        @if($blotter->respondent_address)
                        <div class="text-muted small">{{ $blotter->respondent_address }}</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Incident Date & Time</label>
                        <div>{{ $blotter->incident_datetime->format('F j, Y h:i A') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Location</label>
                        <div>{{ $blotter->incident_location }}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Description</label>
                        <div class="p-3 bg-light rounded">{{ $blotter->incident_description }}</div>
                    </div>
                    @if($blotter->resolution)
                    <div class="col-12">
                        <label class="text-muted small">Resolution</label>
                        <div class="p-3 bg-success bg-opacity-10 rounded">{{ $blotter->resolution }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Update Status</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.blotters.update', $blotter) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['filed','under_mediation','settled','escalated','closed'] as $s)
                            <option value="{{ $s }}" {{ $blotter->status === $s ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ',$s)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Resolution Notes</label>
                        <textarea name="resolution" class="form-control" rows="3">{{ $blotter->resolution }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted small">Handled By</div>
                    <div>{{ $blotter->handledBy?->name ?? '—' }}</div>
                </div>
                <div>
                    <div class="text-muted small">Filed On</div>
                    <div>{{ $blotter->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
