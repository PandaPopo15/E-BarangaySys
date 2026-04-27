@php
$honorifics = ['Hon.', 'Honorable', 'Dr.', 'Atty.', 'Engr.', 'Mr.', 'Ms.', 'Mrs.'];
$positions  = [
    'Punong Barangay',
    'Barangay Kagawad',
    'SK Chairperson',
    'Barangay Secretary',
    'Barangay Treasurer',
    'Barangay Tanod Chief',
    'Barangay Tanod',
    'Lupon Tagapamayapa',
    'BCPC Chairperson',
    'GAD Focal Person',
];
$prefix   = isset($edit) ? '' : old('prefix', 'Hon.');
$nameVal  = isset($edit) ? '' : old('name', '');
$posVal   = isset($edit) ? '' : old('position', '');
$orderVal = isset($edit) ? 0  : old('sort_order', 0);
@endphp

<div class="mb-3">
    <label class="form-label">Honorific / Prefix <span class="text-danger">*</span></label>
    <select name="prefix" class="form-control" required>
        @foreach($honorifics as $h)
        <option value="{{ $h }}" {{ $prefix === $h ? 'selected' : '' }}>{{ $h }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Full Name <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" required
        placeholder="Juan dela Cruz"
        value="{{ $nameVal }}">
    <small class="text-muted">Do not include the honorific — it will be prepended automatically.</small>
</div>

<div class="mb-3">
    <label class="form-label">Position <span class="text-danger">*</span></label>
    <select name="position" class="form-control" required>
        <option value="">— Select Position —</option>
        @foreach($positions as $p)
        <option value="{{ $p }}" {{ $posVal === $p ? 'selected' : '' }}>{{ $p }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Photo <span class="text-muted" style="font-weight:400">(optional)</span></label>
    <input type="file" name="photo" class="form-control" accept="image/*">
    <div class="mt-1 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.75rem;color:#0369a1">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Best:</strong> Square or portrait JPG/PNG with a plain or light background.<br>
        <strong>Size:</strong> At least 200&times;200px, ideally 400&times;400px &mdash; max 2 MB.<br>
        <strong>Tip:</strong> A clear professional headshot works best on the public officials page.
    </div>
</div>

<div class="row g-3">
    <div class="col-6">
        <label class="form-label">Display Order</label>
        <input type="number" name="sort_order" class="form-control" min="0"
            value="{{ $orderVal }}" placeholder="0 = first">
    </div>
    <div class="col-6 d-flex align-items-end pb-1">
        <div class="form-check">
            <input type="checkbox" name="is_captain"
                id="isCaptain{{ isset($edit) ? '_edit' : '' }}"
                class="form-check-input" value="1">
            <label class="form-check-label" for="isCaptain{{ isset($edit) ? '_edit' : '' }}">
                <i class="bi bi-star-fill text-warning me-1"></i>
                Punong Barangay / Captain
            </label>
        </div>
    </div>
</div>

<div class="mt-3 p-2 rounded" style="background:#fffbeb;border:1px solid #fde68a;font-size:.78rem;color:#92400e">
    <i class="bi bi-info-circle me-1"></i>
    Marking as <strong>Punong Barangay</strong> will use this official's name on all issued certificates.
    Only one official can hold this role at a time.
</div>
