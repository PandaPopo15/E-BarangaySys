@extends('layouts.app')
@section('title', 'File Blotter Report')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.blotters.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">File Blotter Report</h4>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.blotters.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Complainant <span class="text-danger">*</span></label>
                            <select name="complainant_id" class="form-select @error('complainant_id') is-invalid @enderror" required>
                                <option value="">Select Resident</option>
                                @foreach($residents as $r)
                                <option value="{{ $r->id }}" {{ old('complainant_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->full_name }}
                                </option>
                                @endforeach
                            </select>
                            @error('complainant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Respondent Name <span class="text-danger">*</span></label>
                            <input type="text" name="respondent_name" class="form-control @error('respondent_name') is-invalid @enderror" value="{{ old('respondent_name') }}" required>
                            @error('respondent_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Respondent Address</label>
                            <input type="text" name="respondent_address" class="form-control" value="{{ old('respondent_address') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Incident Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="incident_datetime" class="form-control @error('incident_datetime') is-invalid @enderror" value="{{ old('incident_datetime') }}" required>
                            @error('incident_datetime')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Incident Location <span class="text-danger">*</span></label>
                            <input type="text" name="incident_location" class="form-control @error('incident_location') is-invalid @enderror" value="{{ old('incident_location') }}" required>
                            @error('incident_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Incident Description <span class="text-danger">*</span></label>
                            <textarea name="incident_description" class="form-control @error('incident_description') is-invalid @enderror" rows="5" required>{{ old('incident_description') }}</textarea>
                            @error('incident_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>File Report</button>
                            <a href="{{ route('admin.blotters.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
