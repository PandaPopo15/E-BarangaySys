@extends('layouts.app')
@section('title', 'My Profile')

@push('styles')
<style>
    .avatar-wrap { position: relative; width: 100px; height: 100px; flex-shrink: 0; }
    .avatar-wrap img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--border); }
    .avatar-edit-btn {
        position: absolute; bottom: 2px; right: 2px;
        width: 28px; height: 28px; border-radius: 50%;
        background: var(--blue); color: #fff; border: 2px solid var(--card-bg);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .75rem; transition: background .15s;
    }
    .avatar-edit-btn:hover { background: var(--navy-light); }
    html.dark .form-control,
    html.dark .form-select { background: var(--input-bg); color: var(--text); border-color: var(--border); }
    html.dark .form-label { color: var(--text); }
    /* Camera modal */
    #cameraFeed { width: 100%; border-radius: 10px; background: #000; display: block; }
    #cameraCanvas { display: none; }
    .cam-snap-btn {
        width: 52px; height: 52px; border-radius: 50%;
        background: var(--blue); border: 3px solid #fff;
        color: #fff; font-size: 1.2rem;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: background .15s; margin: 0 auto;
    }
    .cam-snap-btn:hover { background: var(--navy-light); }
</style>
@endpush

@section('content')

@if(session('status') === 'profile-updated')
<div class="alert alert-success alert-dismissible fade show mb-4">
    <i class="bi bi-check-circle-fill"></i>
    <div>Profile updated successfully.</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="page-header">
    <div>
        <div class="page-header-title">My Profile</div>
        <div class="page-header-sub">Manage your account information and password</div>
    </div>
</div>

<div class="row g-4">

    {{-- LEFT: Avatar + Info --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="avatarForm">
                    @csrf @method('PATCH')
                    <div class="d-flex justify-content-center mb-3">
                        <div class="avatar-wrap">
                            <img src="{{ auth()->user()->avatarUrl() }}" id="avatarPreview" alt="Avatar">
                            {{-- Dropdown trigger --}}
                            <div class="avatar-edit-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Change photo">
                                <i class="bi bi-camera-fill"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width:160px;font-size:.82rem">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="document.getElementById('avatarInput').click();return false;">
                                        <i class="bi bi-upload me-2"></i>Upload Photo
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cameraModal">
                                        <i class="bi bi-camera me-2"></i>Take Photo
                                    </a>
                                </li>
                            </ul>
                            <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*"
                                onchange="previewAvatar(this)">
                        </div>
                    </div>
                    <div class="fw-bold" style="font-size:.95rem;color:var(--text)">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:.78rem">{{ auth()->user()->role?->display_name ?? 'Resident' }}</div>
                    <div class="text-muted" style="font-size:.75rem;margin-top:.2rem">{{ auth()->user()->email }}</div>

                    <div id="avatarSaveBar" class="mt-3 d-none">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-upload me-1"></i>Save Photo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- RIGHT: Forms --}}
    <div class="col-lg-8 d-flex flex-column gap-4">

        {{-- Profile Info --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="bi bi-person-fill me-2 text-primary"></i>Profile Information</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Change Password</span>
            </div>
            <div class="card-body">
                @if(session('status') === 'password-updated')
                <div class="alert alert-success mb-3" style="padding:.6rem .9rem;font-size:.82rem">
                    <i class="bi bi-check-circle-fill me-1"></i>Password updated.
                </div>
                @endif
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                autocomplete="new-password">
                            @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation"
                                class="form-control" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-key-fill me-1"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="card" style="border-color:#fecaca">
            <div class="card-header" style="border-color:#fecaca">
                <span class="card-title" style="color:#dc2626"><i class="bi bi-exclamation-triangle-fill me-2"></i>Danger Zone</span>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3" style="font-size:.84rem">Once your account is deleted, all data will be permanently removed. This action cannot be undone.</p>
                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash me-1"></i>Delete Account
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Camera Modal --}}
<div class="modal fade" id="cameraModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="border-color:var(--border)">
                <h6 class="modal-title fw-bold"><i class="bi bi-camera-fill me-2 text-primary"></i>Take a Photo</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="stopCamera()"></button>
            </div>
            <div class="modal-body">
                <video id="cameraFeed" autoplay playsinline></video>
                <canvas id="cameraCanvas"></canvas>
                <div id="cameraError" class="text-danger text-center mt-2 d-none" style="font-size:.82rem">
                    <i class="bi bi-exclamation-triangle me-1"></i>Camera not available or permission denied.
                </div>
            </div>
            <div class="modal-footer justify-content-center" style="border-color:var(--border)">
                <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal" onclick="stopCamera()">Cancel</button>
                <button type="button" class="cam-snap-btn" id="snapBtn" title="Take photo">
                    <i class="bi bi-camera"></i>
                </button>
                <button type="button" class="btn btn-sm btn-primary d-none" id="usePhotoBtn">
                    <i class="bi bi-check-circle me-1"></i>Use This Photo
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('DELETE')
                <div class="modal-header" style="border-color:var(--border)">
                    <h6 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Delete Account</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:.84rem">Please enter your password to confirm account deletion.</p>
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                        placeholder="Enter your password">
                    @error('password', 'userDeletion')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer" style="border-color:var(--border)">
                    <button type="button" class="btn btn-sm btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Delete Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Upload from file ──────────────────────────────────
function previewAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('avatarPreview').src = e.target.result;
        document.getElementById('avatarSaveBar').classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
}

// ── Camera ────────────────────────────────────────────
let stream = null;
let capturedBlob = null;

const cameraModal = document.getElementById('cameraModal');
cameraModal.addEventListener('show.bs.modal', startCamera);
cameraModal.addEventListener('hide.bs.modal', stopCamera);

async function startCamera() {
    const video = document.getElementById('cameraFeed');
    const err   = document.getElementById('cameraError');
    document.getElementById('snapBtn').classList.remove('d-none');
    document.getElementById('usePhotoBtn').classList.add('d-none');
    capturedBlob = null;
    err.classList.add('d-none');
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
        video.srcObject = stream;
    } catch (e) {
        err.classList.remove('d-none');
        video.style.display = 'none';
    }
}

function stopCamera() {
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
    const video = document.getElementById('cameraFeed');
    video.srcObject = null;
    video.style.display = 'block';
}

document.getElementById('snapBtn').addEventListener('click', function () {
    const video  = document.getElementById('cameraFeed');
    const canvas = document.getElementById('cameraCanvas');
    canvas.width  = video.videoWidth  || 400;
    canvas.height = video.videoHeight || 300;
    canvas.getContext('2d').drawImage(video, 0, 0);
    canvas.toBlob(blob => {
        capturedBlob = blob;
        // Show preview in avatar
        document.getElementById('avatarPreview').src = canvas.toDataURL('image/jpeg');
        // Switch buttons
        document.getElementById('snapBtn').classList.add('d-none');
        document.getElementById('usePhotoBtn').classList.remove('d-none');
    }, 'image/jpeg', 0.92);
});

document.getElementById('usePhotoBtn').addEventListener('click', function () {
    if (!capturedBlob) return;
    // Inject the captured blob into the file input via DataTransfer
    const file = new File([capturedBlob], 'camera-photo.jpg', { type: 'image/jpeg' });
    const dt   = new DataTransfer();
    dt.items.add(file);
    document.getElementById('avatarInput').files = dt.files;
    document.getElementById('avatarSaveBar').classList.remove('d-none');
    stopCamera();
    bootstrap.Modal.getInstance(document.getElementById('cameraModal')).hide();
});
</script>
@endpush
