<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <i class="bi bi-building fs-1 text-primary"></i>
                    <h4 class="fw-bold mt-2">E-Barangay Document Verification</h4>
                    <p class="text-muted">Verify the authenticity of barangay documents</p>
                </div>

                @if($request)
                <div class="card border-0 shadow">
                    <div class="card-body text-center py-4">
                        @if(in_array($request->status, ['approved', 'released']))
                        <div class="text-success mb-3">
                            <i class="bi bi-patch-check-fill" style="font-size:3rem"></i>
                        </div>
                        <h5 class="text-success fw-bold">Document Verified</h5>
                        <p class="text-muted small">This document is authentic and issued by Barangay Sample.</p>
                        @else
                        <div class="text-warning mb-3">
                            <i class="bi bi-exclamation-triangle-fill" style="font-size:3rem"></i>
                        </div>
                        <h5 class="text-warning fw-bold">Document Not Yet Released</h5>
                        <p class="text-muted small">This document has not been officially released yet.</p>
                        @endif

                        <hr>
                        <div class="text-start">
                            <div class="row g-2">
                                <div class="col-5 text-muted small">Control Number</div>
                                <div class="col-7 fw-semibold small">{{ $request->control_number }}</div>
                                <div class="col-5 text-muted small">Document Type</div>
                                <div class="col-7 fw-semibold small">{{ $request->documentType->name }}</div>
                                <div class="col-5 text-muted small">Issued To</div>
                                <div class="col-7 fw-semibold small">{{ $request->resident->full_name }}</div>
                                <div class="col-5 text-muted small">Status</div>
                                <div class="col-7">
                                    <span class="badge bg-{{ $request->status === 'released' ? 'success' : 'warning' }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </div>
                                @if($request->released_at)
                                <div class="col-5 text-muted small">Released On</div>
                                <div class="col-7 fw-semibold small">{{ $request->released_at->format('F j, Y') }}</div>
                                @endif
                                @if($request->processedBy)
                                <div class="col-5 text-muted small">Processed By</div>
                                <div class="col-7 fw-semibold small">{{ $request->processedBy->name }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="card border-0 shadow">
                    <div class="card-body text-center py-5">
                        <div class="text-danger mb-3">
                            <i class="bi bi-x-circle-fill" style="font-size:3rem"></i>
                        </div>
                        <h5 class="text-danger fw-bold">Document Not Found</h5>
                        <p class="text-muted">Control number <code>{{ $controlNumber }}</code> does not exist in our records.</p>
                    </div>
                </div>
                @endif

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-house me-1"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
