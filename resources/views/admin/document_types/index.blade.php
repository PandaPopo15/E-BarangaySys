@extends('layouts.app')
@section('title', 'Document Types & Fees')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Document Types & Fees</div>
        <div class="page-header-sub">Manage document categories, fees, and processing times</div>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle me-1"></i> Add Document Type
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Document Type</th>
                    <th>Description</th>
                    <th>Fee (₱)</th>
                    <th>Processing Days</th>
                    <th>Status</th>
                    <th class="pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($types as $type)
                <tr>
                    <form method="POST" action="{{ route('admin.document-types.update', $type) }}">
                        @csrf @method('PUT')
                        <td class="ps-4">
                            <div class="fw-semibold">{{ $type->name }}</div>
                            <div class="text-muted" style="font-size:.74rem">{{ $type->code }}</div>
                        </td>
                        <td class="text-muted" style="font-size:.82rem;max-width:200px">
                            <span class="text-truncate d-block">{{ $type->description ?? '—' }}</span>
                        </td>
                        <td style="width:150px">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₱</span>
                                <input type="number" name="fee" class="form-control"
                                    value="{{ number_format($type->fee, 2, '.', '') }}"
                                    min="0" max="99999" step="0.01" required
                                    style="max-width:90px">
                            </div>
                        </td>
                        <td style="width:170px">
                            <div class="input-group input-group-sm">
                                <input type="number" name="processing_days" class="form-control"
                                    value="{{ $type->processing_days }}"
                                    min="1" max="30" required
                                    style="max-width:65px">
                                <span class="input-group-text">day(s)</span>
                            </div>
                        </td>
                        <td style="width:110px">
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                    value="1" {{ $type->is_active ? 'checked' : '' }}
                                    style="cursor:pointer">
                                <label class="form-check-label" style="font-size:.8rem">
                                    {{ $type->is_active ? 'Active' : 'Inactive' }}
                                </label>
                            </div>
                        </td>
                        <td class="pe-4">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-save me-1"></i>Save
                                </button>
                            </div>
                        </td>
                    </form>
                    {{-- Delete (separate form, outside the update form) --}}
                    <td style="display:none"></td>
                </tr>
                <tr style="display:none" id="del-row-{{ $type->id }}"></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Delete buttons rendered outside table forms to avoid nesting --}}
@foreach($types as $type)
<form id="del-form-{{ $type->id }}" method="POST"
    action="{{ route('admin.document-types.destroy', $type) }}"
    onsubmit="return confirm('Delete \'{{ addslashes($type->name) }}\'? This cannot be undone.')">
    @csrf @method('DELETE')
</form>
@endforeach

<div class="mt-3 p-3 rounded" style="background:#fffbeb;border:1px solid #fde68a;font-size:.8rem;color:#92400e">
    <i class="bi bi-info-circle me-1"></i>
    Fee changes apply to <strong>new requests only</strong>. Existing requests retain their original fee.
    Setting a fee to <strong>₱0.00</strong> marks the document as free of charge.
    Documents with existing requests <strong>cannot be deleted</strong>.
</div>

{{-- Add Document Type Modal --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.document-types.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>Add Document Type
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Document Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="e.g. Certificate of Good Moral" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}"
                            placeholder="e.g. CERT_GOOD_MORAL" required
                            style="text-transform:uppercase"
                            oninput="this.value=this.value.toUpperCase().replace(/\s+/g,'_')">
                        <small class="text-muted">Unique identifier — auto-formatted to UPPERCASE_WITH_UNDERSCORES</small>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="description" class="form-control" rows="2"
                            placeholder="Brief description of this document...">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Fee (₱) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" name="fee" class="form-control @error('fee') is-invalid @enderror"
                                    value="{{ old('fee', '0.00') }}"
                                    min="0" max="99999" step="0.01" required>
                            </div>
                            @error('fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Processing Days <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="processing_days" class="form-control @error('processing_days') is-invalid @enderror"
                                    value="{{ old('processing_days', 3) }}"
                                    min="1" max="30" required>
                                <span class="input-group-text">day(s)</span>
                            </div>
                            @error('processing_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Add Document Type
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Attach delete buttons to the save button cells after DOM loads
document.addEventListener('DOMContentLoaded', function () {
    @foreach($types as $type)
    (function() {
        const row = document.querySelector('form[action="{{ route('admin.document-types.update', $type) }}"]').closest('tr');
        const btnCell = row.querySelector('td:last-child .d-flex');
        if (btnCell) {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'btn btn-sm';
            delBtn.style = 'background:#fef2f2;border:1px solid #fecaca;color:#dc2626';
            delBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Delete';
            delBtn.onclick = () => document.getElementById('del-form-{{ $type->id }}').submit();
            btnCell.appendChild(delBtn);
        }
    })();
    @endforeach

    // Auto-open modal if there are validation errors for the add form
    @if($errors->any() && old('name'))
    new bootstrap.Modal(document.getElementById('addModal')).show();
    @endif
});
</script>
@endpush
