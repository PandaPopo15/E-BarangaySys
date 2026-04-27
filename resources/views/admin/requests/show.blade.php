@extends('layouts.app')
@section('title', 'Request — ' . $documentRequest->control_number)

@section('content')
{{-- Back + header --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.requests.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">{{ $documentRequest->control_number }}</h5>
        <p class="text-muted mb-0" style="font-size:.78rem">Filed {{ $documentRequest->created_at->format('F j, Y \a\t h:i A') }}</p>
    </div>
    <span class="badge status-badge badge-{{ $documentRequest->status }} ms-1">{{ ucfirst($documentRequest->status) }}</span>
</div>

<div class="row g-3">
    {{-- Left: details --}}
    <div class="col-lg-8">
        {{-- Status timeline --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                @php
                $steps = ['pending'=>'Filed','processing'=>'Processing','approved'=>'Approved','released'=>'Released'];
                $order = array_keys($steps);
                $cur = array_search($documentRequest->status, $order);
                @endphp
                @if($documentRequest->status === 'rejected')
                <div class="alert mb-0" style="background:#fef2f2;border-left:4px solid #ef4444;color:#991b1b;font-size:.84rem">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    <strong>Request Rejected</strong> — {{ $documentRequest->remarks }}
                </div>
                @else
                <div class="d-flex align-items-center">
                    @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $order); $done = $cur >= $idx; @endphp
                    <div class="text-center" style="flex:1">
                        <div class="mx-auto mb-1 d-flex align-items-center justify-content-center rounded-circle fw-bold"
                            style="width:34px;height:34px;font-size:.78rem;
                            background:{{ $done ? '#1a56db' : '#f1f5f9' }};
                            color:{{ $done ? '#fff' : '#94a3b8' }};
                            border:2px solid {{ $done ? '#1a56db' : '#e2e8f0' }}">
                            @if($done)<i class="bi bi-check" style="font-size:.9rem"></i>@else{{ $idx+1 }}@endif
                        </div>
                        <div style="font-size:.72rem;font-weight:{{ $done ? '700' : '400' }};color:{{ $done ? '#1a56db' : '#94a3b8' }}">{{ $label }}</div>
                    </div>
                    @if(!$loop->last)
                    <div style="flex:1;height:2px;background:{{ $cur > $idx ? '#1a56db' : '#e2e8f0' }};margin-bottom:1.4rem"></div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Request info --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="card-title">Request Information</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Document Type</div>
                        <div class="fw-semibold mt-1">{{ $documentRequest->documentType->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Fee</div>
                        <div class="fw-semibold mt-1">₱{{ number_format($documentRequest->documentType->fee, 2) }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Purpose</div>
                        <div class="mt-1">{{ $documentRequest->purpose }}</div>
                    </div>
                    @if($documentRequest->remarks && $documentRequest->status !== 'rejected')
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Remarks</div>
                        <div class="mt-1 p-2 rounded" style="background:#f8fafc;font-size:.84rem">{{ $documentRequest->remarks }}</div>
                    </div>
                    @endif
                    @if($documentRequest->approved_at)
                    <div class="col-md-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Approved At</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->approved_at->format('M d, Y h:i A') }}</div>
                    </div>
                    @endif
                    @if($documentRequest->processedBy)
                    <div class="col-md-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Processed By</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->processedBy->name }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Resident info --}}
        <div class="card">
            <div class="card-header"><h6 class="card-title">Resident Information</h6></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom:1px solid #f1f5f9">
                    <div style="width:48px;height:48px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:800;color:#1a56db;flex-shrink:0">
                        {{ strtoupper(substr($documentRequest->resident->full_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $documentRequest->resident->full_name }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $documentRequest->resident->address }}</div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Age / Sex</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->resident->age }} yrs / {{ $documentRequest->resident->sex }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Civil Status</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->resident->civil_status }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Contact</div>
                        <div class="mt-1" style="font-size:.84rem">{{ $documentRequest->resident->contact_number ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: actions --}}
    <div class="col-lg-4">
        @if(in_array($documentRequest->status, ['pending','processing']))
        <div class="card mb-3">
            <div class="card-header"><h6 class="card-title">Actions</h6></div>
            <div class="card-body d-grid gap-2">
                <button class="btn btn-sm d-flex align-items-center justify-content-center gap-2"
                    style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-weight:600"
                    data-bs-toggle="modal" data-bs-target="#approveModal">
                    <i class="bi bi-check-circle-fill"></i> Approve Request
                </button>
                <button class="btn btn-sm d-flex align-items-center justify-content-center gap-2"
                    style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-weight:600"
                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle-fill"></i> Reject Request
                </button>
            </div>
        </div>
        @endif

        @if($documentRequest->status === 'approved')
        <div class="card mb-3">
            <div class="card-body">
                <p class="text-muted mb-2" style="font-size:.82rem">Generate and release the document PDF to the resident.</p>
                <a href="{{ route('admin.requests.pdf', $documentRequest) }}" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-file-pdf me-2"></i>Generate & Release PDF
                </a>
            </div>
        </div>
        @endif

        @if($documentRequest->status === 'released')
        <div class="card mb-3" style="border-color:#bbf7d0">
            <div class="card-body text-center py-3">
                <i class="bi bi-check-circle-fill text-success d-block fs-3 mb-2"></i>
                <div class="fw-semibold" style="font-size:.84rem">Document Released</div>
                <a href="{{ route('admin.requests.pdf', $documentRequest) }}" class="btn btn-sm mt-2" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534">
                    <i class="bi bi-download me-1"></i>Re-download PDF
                </a>
            </div>
        </div>
        @endif

        @if($documentRequest->payment)
        <div class="card">
            <div class="card-header"><h6 class="card-title">Payment</h6></div>
            <div class="card-body p-0">
                @foreach([['OR Number', $documentRequest->payment->or_number], ['Amount', '₱'.number_format($documentRequest->payment->amount,2)]] as [$lbl,$val])
                <div class="d-flex justify-content-between px-3 py-2 border-bottom" style="border-color:#f8fafc!important">
                    <span class="text-muted" style="font-size:.8rem">{{ $lbl }}</span>
                    <span class="fw-semibold" style="font-size:.84rem">{{ $val }}</span>
                </div>
                @endforeach
                <div class="d-flex justify-content-between px-3 py-2">
                    <span class="text-muted" style="font-size:.8rem">Status</span>
                    <span class="badge status-badge {{ $documentRequest->payment->status === 'paid' ? 'badge-approved' : 'badge-pending' }}">
                        {{ ucfirst($documentRequest->payment->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.requests.approve', $documentRequest) }}">
            @csrf
            <div class="modal-content" style="border-radius:12px;border:none">
                <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:8px;background:#f0fdf4;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </div>
                        <h6 class="modal-title fw-bold mb-0">Approve Request</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:.84rem">
                        Approving <strong>{{ $documentRequest->control_number }}</strong> for <strong>{{ $documentRequest->resident->full_name }}</strong>.
                    </p>
                    <label class="form-label" style="font-size:.82rem;font-weight:600">Remarks <span class="text-muted fw-normal">(optional)</span></label>
                    <textarea name="remarks" class="form-control" rows="3" style="font-size:.84rem;border-color:#e2e8f0;border-radius:8px" placeholder="Add any notes for the resident..."></textarea>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                    <button type="button" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-weight:600">
                        <i class="bi bi-check-circle me-1"></i>Confirm Approval
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.requests.reject', $documentRequest) }}">
            @csrf
            <div class="modal-content" style="border-radius:12px;border:none">
                <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:8px;background:#fef2f2;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-x-circle-fill text-danger"></i>
                        </div>
                        <h6 class="modal-title fw-bold mb-0">Reject Request</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:.84rem">
                        Please provide a reason so the resident can resubmit correctly.
                    </p>
                    <label class="form-label" style="font-size:.82rem;font-weight:600">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea name="remarks" class="form-control" rows="3" required style="font-size:.84rem;border-color:#e2e8f0;border-radius:8px" placeholder="e.g., Incomplete information, invalid purpose..."></textarea>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                    <button type="button" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-weight:600">
                        <i class="bi bi-x-circle me-1"></i>Confirm Rejection
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
