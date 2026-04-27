@extends('layouts.app')
@section('title', 'Add Resident')

@push('styles')
<style>
    html.dark .res-card-header { background: var(--card-bg) !important; border-color: var(--border) !important; }
    html.dark .form-check-label { color: var(--text) !important; }
    html.dark .btn-outline-secondary { color: var(--text-muted) !important; border-color: var(--border) !important; background: transparent !important; }
    html.dark .btn-outline-secondary:hover { background: var(--surface-2) !important; color: var(--text) !important; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.residents.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Add New Resident</h4>
</div>

<form method="POST" action="{{ route('admin.residents.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header res-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Personal Information</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Suffix</label>
                            <input type="text" name="suffix" class="form-control" value="{{ old('suffix') }}" placeholder="Jr.">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Birthdate <span class="text-danger">*</span></label>
                            <input type="date" name="birthdate" class="form-control @error('birthdate') is-invalid @enderror" value="{{ old('birthdate') }}" required>
                            @error('birthdate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sex <span class="text-danger">*</span></label>
                            <select name="sex" class="form-select" required>
                                <option value="">Select</option>
                                <option value="Male" {{ old('sex') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('sex') === 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Civil Status</label>
                            <select name="civil_status" class="form-select">
                                @foreach(['Single','Married','Widowed','Separated','Divorced'] as $cs)
                                <option value="{{ $cs }}" {{ old('civil_status') === $cs ? 'selected' : '' }}>{{ $cs }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" placeholder="09XXXXXXXXX">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Occupation</label>
                            <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" required>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Purok</label>
                            <input type="text" name="purok" class="form-control" value="{{ old('purok') }}" placeholder="Purok 1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Household</label>
                            <select name="household_id" class="form-select">
                                <option value="">None</option>
                                @foreach($households as $hh)
                                <option value="{{ $hh->id }}" {{ old('household_id') == $hh->id ? 'selected' : '' }}>
                                    {{ $hh->household_number }} - {{ $hh->address }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header res-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Classification</h6></div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_voter" id="is_voter" value="1" {{ old('is_voter') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_voter">Registered Voter</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_senior" id="is_senior" value="1" {{ old('is_senior') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_senior">Senior Citizen</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_pwd" id="is_pwd" value="1" {{ old('is_pwd') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_pwd">Person with Disability (PWD)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_indigent" id="is_indigent" value="1" {{ old('is_indigent') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_indigent">Indigent</label>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header res-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Photo</h6></div>
                <div class="card-body">
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Resident</button>
                <a href="{{ route('admin.residents.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
