@extends('layouts.app')
@section('title', 'Barangay Officials')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Barangay Officials</h4>
        <small class="text-muted">Manage officials shown on the public site and used in issued documents</small>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle me-1"></i> Add Official
    </button>
</div>

{{-- Officials Table --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Captain</th>
                    <th>Order</th>
                    <th class="pe-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($officials as $official)
                <tr>
                    <td class="ps-3">
                        @if($official->photo)
                            <img src="{{ asset('storage/' . $official->photo) }}" width="38" height="38"
                                class="rounded-circle" style="object-fit:cover;border:2px solid #e2e8f0">
                        @else
                            <div style="width:38px;height:38px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-person" style="color:#1a56db"></i>
                            </div>
                        @endif
                    </td>
                    <td style="font-weight:600">{{ $official->prefix }} {{ $official->name }}</td>
                    <td class="text-muted">{{ $official->position }}</td>
                    <td>
                        @if($official->is_captain)
                            <span class="badge badge-approved">
                                <i class="bi bi-star-fill me-1"></i>Punong Barangay
                            </span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $official->sort_order }}</td>
                    <td class="pe-3">
                        <div class="d-flex gap-1 justify-content-end">
                            <button class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b"
                                onclick="openEdit({{ $official->id }}, '{{ addslashes($official->prefix) }}', '{{ addslashes($official->name) }}', '{{ addslashes($official->position) }}', {{ $official->is_captain ? 'true' : 'false' }}, {{ $official->sort_order }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.officials.destroy', $official) }}"
                                onsubmit="return confirm('Remove {{ addslashes($official->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-people d-block fs-2 mb-2 opacity-25"></i>
                        No officials added yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.officials.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Add Official</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.officials._form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i>Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Official</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.officials._form', ['edit' => true])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEdit(id, prefix, name, position, isCaptain, sortOrder) {
    const form = document.getElementById('editForm');
    form.action = `/admin/officials/${id}`;
    form.querySelector('[name=prefix]').value        = prefix;
    form.querySelector('[name=name]').value          = name;
    form.querySelector('[name=position]').value      = position;
    form.querySelector('[name=is_captain]').checked  = isCaptain;
    form.querySelector('[name=sort_order]').value    = sortOrder;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
