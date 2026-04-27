@extends('layouts.app')
@section('title', 'My Requests')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">My Document Requests</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Track the status of all your submitted requests</p>
    </div>
    <a href="{{ route('resident.requests.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>New Request
    </a>
</div>

@if($requests->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-file-earmark-text d-block fs-1 mb-3 opacity-25 text-muted"></i>
        <div class="fw-semibold mb-1">No requests yet</div>
        <p class="text-muted mb-3" style="font-size:.84rem">Submit your first document request to get started.</p>
        <a href="{{ route('resident.requests.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Make a Request
        </a>
    </div>
</div>
@else
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Control #</th>
                        <th>Document</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Date Filed</th>
                        <th class="pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td class="ps-3"><code style="font-size:.78rem;color:#1a56db">{{ $req->control_number }}</code></td>
                        <td style="font-size:.84rem;font-weight:600">{{ $req->documentType->name }}</td>
                        <td class="text-muted" style="font-size:.82rem;max-width:160px">
                            <span class="text-truncate d-block">{{ $req->purpose }}</span>
                        </td>
                        <td><span class="badge status-badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td class="text-muted" style="font-size:.78rem">{{ $req->created_at->format('M d, Y') }}</td>
                        <td class="pe-3">
                            <div class="d-flex gap-1">
                                <a href="{{ route('resident.requests.show', $req) }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($req->status === 'released')
                                <a href="{{ route('resident.requests.download', $req) }}" class="btn btn-sm" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer" style="background:#f8fafc;border-top:1px solid #f1f5f9">
        {{ $requests->links() }}
    </div>
    @endif
</div>
@endif
@endsection
