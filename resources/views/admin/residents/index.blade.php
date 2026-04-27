@extends('layouts.app')
@section('title', 'Residents')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Residents</div>
        <div class="page-header-sub">Manage registered barangay residents</div>
    </div>
    <a href="{{ route('admin.residents.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Add Resident
    </a>
</div>

{{-- Tabs --}}
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('admin.residents.index', ['filter'=>'active']) }}"
        class="btn btn-sm {{ $filter !== 'pending' ? 'btn-primary' : 'btn-ghost' }}">
        <i class="bi bi-people me-1"></i>Active Residents
    </a>
    <a href="{{ route('admin.residents.index', ['filter'=>'pending']) }}"
        class="btn btn-sm {{ $filter === 'pending' ? 'btn-primary' : 'btn-ghost' }}">
        <i class="bi bi-hourglass-split me-1"></i>Pending Approval
        @if($pending > 0)
        <span class="nav-badge ms-1" style="position:static;background:#ef4444;color:#fff;font-size:.62rem;padding:.15rem .42rem;border-radius:20px">{{ $pending }}</span>
        @endif
    </a>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <form class="row g-2 align-items-center">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search by name or contact..." value="{{ request('search') }}">
                </div>
            </div>
            @if($filter !== 'pending')
            <div class="col-6 col-md-3">
                <select name="purok" class="form-select form-select-sm">
                    <option value="">All Puroks</option>
                    @foreach($puroks as $p)
                    <option value="{{ $p }}" {{ request('purok') === $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('admin.residents.index', ['filter'=>$filter]) }}" class="btn btn-ghost btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    @if($filter === 'pending')
                    <tr>
                        <th class="ps-4">Applicant</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Submitted</th>
                        <th class="pe-4">Actions</th>
                    </tr>
                    @else
                    <tr>
                        <th class="ps-4">Resident</th>
                        <th>Age / Sex</th>
                        <th>Purok</th>
                        <th>Contact</th>
                        <th>Tags</th>
                        <th class="pe-4">Actions</th>
                    </tr>
                    @endif
                </thead>
                <tbody>
                    @forelse($residents as $resident)
                    @if($filter === 'pending')
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:36px;height:36px;border-radius:50%;overflow:hidden;flex-shrink:0;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:var(--blue)">
                                    @if($resident->avatar)
                                    <img src="{{ asset('storage/'.$resident->avatar) }}" style="width:36px;height:36px;object-fit:cover">
                                    @else
                                    {{ strtoupper(substr($resident->full_name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:.84rem;font-weight:600">{{ $resident->full_name }}</div>
                                    <div class="text-muted" style="font-size:.74rem">{{ $resident->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem">{{ $resident->contact_number ?? '—' }}</td>
                        <td style="font-size:.82rem;max-width:180px"><span class="text-truncate d-block">{{ $resident->address }}</span></td>
                        <td class="text-muted" style="font-size:.78rem">{{ $resident->created_at->format('M d, Y') }}</td>
                        <td class="pe-4">
                            <div class="d-flex gap-1">
                                <form method="POST" action="{{ route('admin.residents.approve', $resident) }}">
                                    @csrf
                                    <button class="btn btn-sm" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:.75rem">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                </form>
                                <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.75rem"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal{{ $resident->id }}">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            </div>

                            {{-- Reject Modal --}}
                            <div class="modal fade" id="rejectModal{{ $resident->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('admin.residents.reject', $resident) }}">
                                            @csrf
                                            <div class="modal-header" style="border-color:var(--border)">
                                                <h6 class="modal-title fw-bold">Reject Registration</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted mb-3" style="font-size:.84rem">
                                                    Rejecting <strong>{{ $resident->full_name }}</strong> ({{ $resident->email }}). An email will be sent to notify them.
                                                </p>
                                                <label class="form-label">Reason <span class="text-muted fw-normal">(optional)</span></label>
                                                <textarea name="reason" class="form-control" rows="3"
                                                    placeholder="e.g., Cannot verify identity, duplicate account..."></textarea>
                                            </div>
                                            <div class="modal-footer" style="border-color:var(--border)">
                                                <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Reject & Notify
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @else
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-initials">{{ strtoupper(substr($resident->full_name, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight:600">{{ $resident->full_name }}</div>
                                    <div style="font-size:.72rem;color:var(--text-muted)">{{ $resident->civil_status }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $resident->age }} / {{ $resident->sex }}</td>
                        <td>{{ $resident->purok ?? '—' }}</td>
                        <td>{{ $resident->contact_number ?? '—' }}</td>
                        <td>
                            @if($resident->is_voter)  <span class="status-badge badge-released me-1">Voter</span>@endif
                            @if($resident->is_senior) <span class="status-badge badge-pending me-1">Senior</span>@endif
                            @if($resident->is_pwd)    <span class="status-badge badge-processing me-1">PWD</span>@endif
                            @if($resident->is_indigent)<span class="status-badge" style="background:#f1f5f9;color:#475569;border:1px solid var(--border)">Indigent</span>@endif
                        </td>
                        <td class="pe-4">
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.residents.show', $resident) }}" class="btn btn-ghost btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.residents.edit', $resident) }}" class="btn btn-sm" style="background:var(--blue-light);border:1px solid var(--blue-mid);color:var(--blue)" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>{{ $filter === 'pending' ? 'No pending registrations' : 'No residents found' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($residents->hasPages())
    <div class="card-footer">{{ $residents->links() }}</div>
    @endif
</div>
@endsection
