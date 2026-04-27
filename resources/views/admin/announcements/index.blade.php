@extends('layouts.app')
@section('title', 'Announcements')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Announcements</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Post and manage public announcements</p>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newAnnouncementModal">
        <i class="bi bi-plus-circle me-1"></i>New Announcement
    </button>
</div>

@if($announcements->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-megaphone d-block fs-1 mb-3 opacity-25"></i>
        <div class="fw-semibold mb-1">No announcements yet</div>
        <p style="font-size:.84rem">Post your first announcement to inform residents.</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newAnnouncementModal">
            <i class="bi bi-plus-circle me-1"></i>Create Announcement
        </button>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($announcements as $ann)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <span class="badge status-badge
                        {{ $ann->type === 'urgent' ? 'badge-rejected' : ($ann->type === 'event' ? 'badge-released' : 'badge-processing') }}">
                        @if($ann->type === 'urgent')<i class="bi bi-exclamation-triangle me-1"></i>@endif
                        {{ ucfirst($ann->type) }}
                    </span>
                    <form method="POST" action="{{ route('admin.announcements.destroy', $ann) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;width:30px;height:30px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:6px"
                            onclick="return confirm('Delete this announcement?')">
                            <i class="bi bi-trash" style="font-size:.8rem"></i>
                        </button>
                    </form>
                </div>
                <h6 class="fw-bold mb-1" style="font-size:.9rem">{{ $ann->title }}</h6>
                <p class="text-muted mb-3" style="font-size:.82rem;line-height:1.5">{{ Str::limit($ann->content, 160) }}</p>
                <div class="d-flex align-items-center gap-3" style="font-size:.72rem;color:#94a3b8">
                    <span><i class="bi bi-person me-1"></i>{{ $ann->author->name }}</span>
                    <span><i class="bi bi-calendar me-1"></i>{{ $ann->published_at?->format('M d, Y') }}</span>
                    @if($ann->expires_at)
                    <span><i class="bi bi-clock me-1"></i>Expires {{ $ann->expires_at->format('M d') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($announcements->hasPages())
<div class="mt-3">{{ $announcements->links() }}</div>
@endif
@endif

{{-- New Announcement Modal --}}
<div class="modal fade" id="newAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none">
            <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-megaphone-fill" style="color:#1a56db"></i>
                        </div>
                        <h6 class="modal-title fw-bold mb-0">New Announcement</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" style="font-size:.84rem;border-color:#e2e8f0;border-radius:8px" required placeholder="Announcement title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="4" style="font-size:.84rem;border-color:#e2e8f0;border-radius:8px" required placeholder="Write the announcement content..."></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600">Type</label>
                            <select name="type" class="form-select form-select-sm" style="border-color:#e2e8f0">
                                <option value="general">General</option>
                                <option value="urgent">Urgent</option>
                                <option value="event">Event</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600">Expires At</label>
                            <input type="date" name="expires_at" class="form-control form-control-sm" style="border-color:#e2e8f0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                    <button type="button" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-send me-1"></i>Post Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
