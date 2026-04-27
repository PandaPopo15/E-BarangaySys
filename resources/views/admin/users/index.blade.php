@extends('layouts.app')
@section('title', 'User Management')

@push('styles')
<style>
    html.dark .pending-banner { background: rgba(245,158,11,.1) !important; border-color: rgba(245,158,11,.25) !important; }
    html.dark .pending-banner .fw-semibold { color: #fcd34d !important; }
    html.dark .pending-banner div[style*="color:#b45309"] { color: #fbbf24 !important; }
    html.dark .pending-banner a { background: rgba(245,158,11,.15) !important; border-color: rgba(245,158,11,.3) !important; color: #fcd34d !important; }
    html.dark .filter-btn-inactive { background: var(--surface-2) !important; border-color: var(--border) !important; color: var(--text-muted) !important; }
    html.dark .user-avatar-cell { background: var(--blue-light) !important; }
    html.dark .btn-approve { background: rgba(22,163,74,.12) !important; border-color: rgba(22,163,74,.3) !important; color: #86efac !important; }
    html.dark .btn-reject-sm { background: rgba(239,68,68,.12) !important; border-color: rgba(239,68,68,.3) !important; color: #fca5a5 !important; }
    html.dark .btn-edit-sm { background: var(--blue-light) !important; border-color: var(--blue-mid) !important; color: var(--blue) !important; }
    html.dark .modal-content { background: var(--modal-bg); border-color: var(--border); }
    html.dark .modal-header, html.dark .modal-footer { border-color: var(--border) !important; }
    html.dark .modal-body p, html.dark .modal-body label { color: var(--text); }
    html.dark .card-footer { background: var(--surface-2); border-color: var(--border); }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">User Management</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Manage accounts and approve new registrations</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Add User
    </a>
</div>

{{-- Pending approvals banner --}}
@if($pending > 0)
<div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4 pending-banner" style="background:#fffbeb;border:1px solid #fde68a">
    <i class="bi bi-hourglass-split fs-5" style="color:#d97706;flex-shrink:0"></i>
    <div class="flex-grow-1">
        <div class="fw-semibold" style="font-size:.88rem;color:#92400e">
            {{ $pending }} account{{ $pending > 1 ? 's' : '' }} pending approval
        </div>
        <div style="font-size:.78rem;color:#b45309">New resident registrations are waiting for your review.</div>
    </div>
    <a href="{{ route('admin.users.index', ['filter'=>'pending']) }}" class="btn btn-sm" style="background:#fef3c7;border:1px solid #fde68a;color:#92400e;white-space:nowrap">
        Review Now <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
@endif

{{-- Filter tabs --}}
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ request('filter') !== 'pending' ? 'btn-primary' : 'filter-btn-inactive' }}"
        style="{{ request('filter') === 'pending' ? 'background:#f8fafc;border:1px solid #e2e8f0;color:#64748b' : '' }}">
        All Users
    </a>
    <a href="{{ route('admin.users.index', ['filter'=>'pending']) }}" class="btn btn-sm {{ request('filter') === 'pending' ? 'btn-primary' : 'filter-btn-inactive' }}"
        style="{{ request('filter') !== 'pending' ? 'background:#f8fafc;border:1px solid #e2e8f0;color:#64748b' : '' }}">
        Pending Approval
        @if($pending > 0)
        <span class="badge rounded-pill ms-1" style="background:rgba(239,68,68,.9);font-size:.65rem">{{ $pending }}</span>
        @endif
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-cell" style="width:34px;height:34px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:#1a56db;flex-shrink:0;overflow:hidden">
                                    @if($user->avatar)
                                    <img src="{{ asset('storage/'.$user->avatar) }}" style="width:34px;height:34px;object-fit:cover">
                                    @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:.84rem;font-weight:600">{{ $user->name }}</div>
                                    <div class="text-muted" style="font-size:.74rem">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge status-badge badge-released">{{ $user->role?->display_name ?? 'No Role' }}</span>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge status-badge badge-approved">Active</span>
                            @else
                                <span class="badge status-badge badge-pending">Pending Approval</span>
                            @endif
                        </td>
                        <td class="text-muted" style="font-size:.78rem">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="pe-3">
                            <div class="d-flex gap-1 align-items-center">
                                {{-- Approve / Reject for pending accounts --}}
                                @if(!$user->is_active)
                                <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-approve" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:.75rem" title="Approve">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                </form>
                                <button class="btn btn-sm btn-reject-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.75rem"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal{{ $user->id }}" title="Reject">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>

                                {{-- Reject modal --}}
                                <div class="modal fade" id="rejectModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                            @csrf
                                            <div class="modal-content" style="border-radius:12px">
                                                <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                                                    <h6 class="modal-title fw-bold">Reject Registration</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="text-muted mb-3" style="font-size:.84rem">
                                                        Rejecting <strong>{{ $user->name }}</strong> ({{ $user->email }}). An email will be sent to notify them.
                                                    </p>
                                                    <label class="form-label" style="font-size:.82rem;font-weight:600">Reason <span class="text-muted fw-normal">(optional)</span></label>
                                                    <textarea name="reason" class="form-control" rows="3" style="font-size:.84rem;border-color:#e2e8f0;border-radius:8px"
                                                        placeholder="e.g., Cannot verify identity, duplicate account..."></textarea>
                                                </div>
                                                <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                                                    <button type="button" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-weight:600">
                                                        <i class="bi bi-x-circle me-1"></i>Reject & Notify
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @else
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-edit-sm" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1a56db" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b"
                                        onclick="return confirm('Delete this user?')" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people d-block fs-2 mb-2 opacity-25"></i>No users found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
