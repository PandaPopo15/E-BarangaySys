@extends('layouts.app')
@section('title', 'Document Requests')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Document Requests</div>
        <div class="page-header-sub">Review and process resident document requests</div>
    </div>
</div>

{{-- Filter bar --}}
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <form class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search control # or resident name..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach(['pending','processing','approved','rejected','released'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Status tabs --}}
<div class="d-flex gap-2 mb-3 flex-wrap">
    @php $tabs = [''=>'All', 'pending'=>'Pending', 'processing'=>'Processing', 'approved'=>'Approved', 'rejected'=>'Rejected', 'released'=>'Released']; @endphp
    @foreach($tabs as $val => $label)
    <a href="{{ route('admin.requests.index', array_merge(request()->query(), ['status'=>$val])) }}"
        class="btn btn-sm {{ request('status', '') === $val ? 'btn-primary' : 'btn-ghost' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Control #</th>
                        <th>Resident</th>
                        <th>Document</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Date Filed</th>
                        <th class="pe-4"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td class="ps-4"><code>{{ $req->control_number }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-initials">{{ strtoupper(substr($req->resident->full_name, 0, 1)) }}</div>
                                <div style="font-weight:500">{{ $req->resident->full_name }}</div>
                            </div>
                        </td>
                        <td>{{ $req->documentType->name }}</td>
                        <td style="max-width:160px">
                            <span class="text-truncate d-block" style="color:var(--text-muted);font-size:.82rem">{{ $req->purpose }}</span>
                        </td>
                        <td><span class="status-badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td style="color:var(--text-muted);font-size:.78rem">{{ $req->created_at->format('M d, Y') }}</td>
                        <td class="pe-4">
                            <a href="{{ route('admin.requests.show', $req) }}" class="btn btn-ghost btn-sm">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No requests found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
