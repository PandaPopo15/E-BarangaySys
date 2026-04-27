@extends('layouts.app')
@section('title', 'Edit Resident')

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
    <a href="{{ route('admin.residents.show', $resident) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Edit: {{ $resident->full_name }}</h4>
</div>

<form method="POST" action="{{ route('admin.residents.update', $resident) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header res-card-header border-0 pt-3"><h6 class="fw-bold mb-0">Personal Information</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $resident->first_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $resident->middle_name) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $resident->last_name) }}" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Suffix</label>
                            <input type="text" name="suffix" class="form-control" value="{{ old('suffix', $resident->suffix) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Birthdate <span class="text-danger">*</span></label>
                            <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $resident->birthdate->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sex <span class="text-danger">*</span></label>
                            <select name="sex" class="form-select" required>
                                <option value="Male" {{ old('sex', $resident->sex) === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('sex', $resident->sex) === 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Civil Status</label>
                            <select name="civil_status" class="form-select">
                                @foreach(['Single','Married','Widowed','Separated','Divorced'] as $cs)
                                <option value="{{ $cs }}" {{ old('civil_status', $resident->civil_status) === $cs ? 'selected' : '' }}>{{ $cs }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $resident->contact_number) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $resident->email) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $resident->address) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Purok</label>
                            <input type="text" name="purok" class="form-control" value="{{ old('purok', $resident->purok) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Household</label>
                            <select name="household_id" class="form-select">
                                <option value="">None</option>
                                @foreach($households as $hh)
                                <option value="{{ $hh->id }}" {{ old('household_id', $resident->household_id) == $hh->id ? 'selected' : '' }}>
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
                    @foreach(['is_voter' => 'Registered Voter', 'is_senior' => 'Senior Citizen', 'is_pwd' => 'PWD', 'is_indigent' => 'Indigent'] as $field => $label)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1"
                            {{ old($field, $resident->$field) ? 'checked' : '' }}>
                        <label class="form-check-label" for="{{ $field }}">{{ $label }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Resident</button>
                <a href="{{ route('admin.residents.show', $resident) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
