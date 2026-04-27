@extends('layouts.app')
@section('title', 'Feedback & Reports')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Feedback & Reports</h4>
        <small class="text-muted">Resident feedback, suggestions, complaints, and bug reports</small>
    </div>
    <div class="d-flex gap-2">
        @if($counts['new'] > 0)
        <span class="badge badge-pending" style="font-size:.78rem;padding:.4rem .8rem">
            {{ $counts['new'] }} new
        </span>
        @endif
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <select name="type" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="feedback"   {{ request('type')=='feedback'   ? 'selected':'' }}>Feedback</option>
                <option value="suggestion" {{ request('type')=='suggestion' ? 'selected':'' }}>Suggestion</option>
                <option value="complaint"  {{ request('type')=='complaint'  ? 'selected':'' }}>Complaint</option>
                <option value="bug_report" {{ request('type')=='bug_report' ? 'selected':'' }}>Bug Report</option>
            </select>
            <select name="status" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="new"      {{ request('status')=='new'      ? 'selected':'' }}>New</option>
                <option value="read"     {{ request('status')=='read'     ? 'selected':'' }}>Read</option>
                <option value="resolved" {{ request('status')=='resolved' ? 'selected':'' }}>Resolved</option>
            </select>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Type</th>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="pe-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedbacks as $fb)
                <tr>
                    <td class="ps-3">
                        <span class="badge status-badge {{ $fb->type_badge }}">{{ $fb->type_label }}</span>
                    </td>
                    <td>
                        <div style="font-size:.84rem;font-weight:600">{{ $fb->name ?? '—' }}</div>
                        <div style="font-size:.74rem;color:#64748b">{{ $fb->email ?? '' }}</div>
                    </td>
                    <td style="font-size:.84rem;max-width:260px">
                        <div class="text-truncate">{{ $fb->subject }}</div>
                        <div style="font-size:.74rem;color:#64748b" class="text-truncate">{{ Str::limit($fb->message, 60) }}</div>
                    </td>
                    <td>
                        <span class="badge status-badge {{ $fb->status === 'new' ? 'badge-pending' : ($fb->status === 'resolved' ? 'badge-approved' : 'badge-processing') }}">
                            {{ ucfirst($fb->status) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.78rem">{{ $fb->created_at->format('M d, Y') }}</td>
                    <td class="pe-3">
                        <button class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b"
                            data-bs-toggle="modal" data-bs-target="#fbModal{{ $fb->id }}">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>

                {{-- Detail Modal --}}
                <div class="modal fade" id="fbModal{{ $fb->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div>
                                    <h6 class="modal-title fw-bold">{{ $fb->subject }}</h6>
                                    <div style="font-size:.75rem;color:#64748b">
                                        <span class="badge status-badge {{ $fb->type_badge }}">{{ $fb->type_label }}</span>
                                        &nbsp;from {{ $fb->name }} &bull; {{ $fb->created_at->format('M d, Y g:i A') }}
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="p-3 rounded mb-3" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.88rem;white-space:pre-wrap">{{ $fb->message }}</div>
                                <form method="POST" action="{{ route('admin.feedbacks.update', $fb) }}">
                                    @csrf @method('PUT')
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold" style="font-size:.8rem">Status</label>
                                            <select name="status" class="form-control">
                                                <option value="new"      {{ $fb->status==='new'      ? 'selected':'' }}>New</option>
                                                <option value="read"     {{ $fb->status==='read'     ? 'selected':'' }}>Read</option>
                                                <option value="resolved" {{ $fb->status==='resolved' ? 'selected':'' }}>Resolved</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label fw-semibold" style="font-size:.8rem">Admin Notes</label>
                                            <input type="text" name="admin_notes" class="form-control"
                                                value="{{ $fb->admin_notes }}" placeholder="Internal notes (not shown to resident)">
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i>Save</button>
                                        <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox d-block fs-2 mb-2 opacity-25"></i>No feedback yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($feedbacks->hasPages())
    <div class="card-footer">{{ $feedbacks->links() }}</div>
    @endif
</div>
@endsection
