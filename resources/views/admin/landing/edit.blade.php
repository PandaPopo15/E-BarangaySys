@extends('layouts.app')
@section('title', 'Edit Landing Page')

@push('styles')
<style>
    html.dark .card-header.lp-header { background: var(--card-bg) !important; border-color: var(--border) !important; }
    html.dark .lp-item { background: var(--surface-2) !important; border-color: var(--border) !important; }
    html.dark .lp-item .form-label { color: var(--text) !important; }
    html.dark .img-thumbnail { background: var(--surface-2); border-color: var(--border); }
    html.dark .btn-outline-secondary { color: var(--text-muted); border-color: var(--border); }
    html.dark .btn-outline-secondary:hover { background: var(--surface-2); color: var(--text); }
    html.dark .nav-tabs .nav-link { color: var(--text-muted); border-color: transparent; }
    html.dark .nav-tabs .nav-link.active { background: var(--card-bg); color: var(--text); border-color: var(--border) var(--border) var(--card-bg); }
    html.dark .nav-tabs { border-color: var(--border); }
    html.dark .text-muted { color: var(--text-muted) !important; }
    html.dark .form-label { color: var(--text); }
    html.dark small.text-muted { color: var(--text-muted) !important; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Landing Page Editor</h4>
        <small class="text-muted">Customize what visitors see on the public homepage</small>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-eye me-1"></i>Preview Page
    </a>
</div>

<form method="POST" action="{{ route('admin.landing.update') }}" enctype="multipart/form-data" id="landingForm">
    @csrf @method('PUT')

    {{-- Tab Navigation --}}
    <ul class="nav nav-tabs mb-4" id="editorTabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-identity"><i class="bi bi-building me-1"></i>Identity</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-hero"><i class="bi bi-image me-1"></i>Hero</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-highlights"><i class="bi bi-stars me-1"></i>Highlights</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-officials"><i class="bi bi-people me-1"></i>Officials</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-gallery"><i class="bi bi-images me-1"></i>Gallery</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-stats"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
    </ul>

    <div class="tab-content">

        {{-- IDENTITY TAB --}}
        <div class="tab-pane fade show active" id="tab-identity">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3"><h6 class="fw-bold mb-0">Barangay Identity</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Barangay Name <span class="text-danger">*</span></label>
                            <input type="text" name="barangay_name" class="form-control" value="{{ old('barangay_name', $page->barangay_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Municipality <span class="text-danger">*</span></label>
                            <input type="text" name="municipality" class="form-control" value="{{ old('municipality', $page->municipality) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Province <span class="text-danger">*</span></label>
                            <input type="text" name="province" class="form-control" value="{{ old('province', $page->province) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Region</label>
                            <input type="text" name="region" class="form-control" value="{{ old('region', $page->region) }}" placeholder="e.g. Region III">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tagline</label>
                            <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $page->tagline) }}" placeholder="e.g. Serving Our Community with Excellence">
                        </div>
                        <div class="col-12">
                            <label class="form-label">About the Barangay</label>
                            <textarea name="about" class="form-control" rows="5" placeholder="Write a brief description about your barangay...">{{ old('about', $page->about) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $page->contact_email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $page->contact_phone) }}" placeholder="(000) 000-0000">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Full Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $page->address) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Facebook Page URL</label>
                            <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $page->facebook_url) }}" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Barangay Logo</label>
                            @if($page->logo)
                            <div class="mb-2 d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/'.$page->logo) }}" class="rounded-circle" width="48" height="48" style="object-fit:cover">
                                <small class="text-muted">Current logo</small>
                            </div>
                            @endif
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <div class="mt-1 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.76rem;color:#0369a1">
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>Best:</strong> Square PNG or JPG with transparent background (e.g. official seal).<br>
                                <strong>Size:</strong> 200×200px to 512×512px &mdash; max 2 MB.<br>
                                <strong>Used as:</strong> Sidebar icon, navbar logo, and browser tab favicon.
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Favicon <span class="text-muted small">(browser tab icon)</span></label>
                            @if($page->favicon)
                            <div class="mb-2 d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/'.$page->favicon) }}" width="32" height="32" style="object-fit:contain;border-radius:4px">
                                <small class="text-muted">Current favicon</small>
                            </div>
                            @endif
                            <input type="file" name="favicon" class="form-control" accept="image/*,.ico">
                            <div class="mt-1 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.76rem;color:#0369a1">
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>Best:</strong> Square PNG or ICO file.<br>
                                <strong>Size:</strong> 32&times;32px or 64&times;64px &mdash; max 512 KB.<br>
                                <strong>Tip:</strong> If left blank, the barangay logo is used instead.
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Theme Primary Color <span class="text-muted small">(navbar, buttons, icons)</span></label>
                            <div class="input-group">
                                <input type="color" name="theme_primary" class="form-control form-control-color"
                                    value="{{ old('theme_primary', $page->theme_primary ?? '#166534') }}">
                                <input type="text" class="form-control" value="{{ old('theme_primary', $page->theme_primary ?? '#166534') }}"
                                    oninput="this.previousElementSibling.value=this.value">
                            </div>
                            <small class="text-muted">Default: green <code>#166534</code></small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Theme Accent Color <span class="text-muted small">(highlights, badges)</span></label>
                            <div class="input-group">
                                <input type="color" name="theme_accent" class="form-control form-control-color"
                                    value="{{ old('theme_accent', $page->theme_accent ?? '#ca8a04') }}">
                                <input type="text" class="form-control" value="{{ old('theme_accent', $page->theme_accent ?? '#ca8a04') }}"
                                    oninput="this.previousElementSibling.value=this.value">
                            </div>
                            <small class="text-muted">Default: yellow <code>#ca8a04</code></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- HERO TAB --}}
        <div class="tab-pane fade" id="tab-hero">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3"><h6 class="fw-bold mb-0">Hero / Banner Section</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Hero Title <span class="text-danger">*</span></label>
                            <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $page->hero_title) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Hero Subtitle</label>
                            <textarea name="hero_subtitle" class="form-control" rows="3">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Background Color</label>
                            <div class="input-group">
                                <input type="color" name="hero_bg_color" class="form-control form-control-color"
                                    value="{{ old('hero_bg_color', $page->hero_bg_color ?? '#0f2d5e') }}">
                                <input type="text" class="form-control" value="{{ old('hero_bg_color', $page->hero_bg_color ?? '#0f2d5e') }}"
                                    oninput="this.previousElementSibling.value=this.value" placeholder="#0f2d5e">
                            </div>
                            <small class="text-muted">Used as overlay/fallback color</small>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Hero Background Image</label>
                            @if($page->hero_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$page->hero_image) }}" class="img-thumbnail" style="height:80px;object-fit:cover">
                                <small class="text-muted d-block">Current image</small>
                            </div>
                            @endif
                            <input type="file" name="hero_image" class="form-control" accept="image/*">
                            <div class="mt-1 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.76rem;color:#0369a1">
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>Best:</strong> Wide landscape photo of the barangay, hall, or community event.<br>
                                <strong>Size:</strong> 1920&times;1080px (Full HD) &mdash; max 5 MB. JPG recommended.<br>
                                <strong>Tip:</strong> A dark or blurred photo works best since text overlays it.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- HIGHLIGHTS TAB --}}
        <div class="tab-pane fade" id="tab-highlights">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Service Highlights</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addHighlight">
                        <i class="bi bi-plus-circle me-1"></i>Add Highlight
                    </button>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">These cards appear in the "What We Offer" section. Use Bootstrap Icons names (e.g. <code>bi-file-earmark-text</code>).</p>
                    <div id="highlightsList">
                        @foreach(old('highlights', $page->highlights ?? []) as $i => $h)
                        <div class="highlight-item lp-item border rounded p-3 mb-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-3">
                                    <label class="form-label small">Icon Class</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="bi {{ $h['icon'] ?? 'bi-star' }}"></i></span>
                                        <input type="text" name="highlights[{{ $i }}][icon]" class="form-control icon-input"
                                            value="{{ $h['icon'] ?? '' }}" placeholder="bi-star">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">Title</label>
                                    <input type="text" name="highlights[{{ $i }}][title]" class="form-control form-control-sm"
                                        value="{{ $h['title'] ?? '' }}" placeholder="Service Title">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small">Description</label>
                                    <input type="text" name="highlights[{{ $i }}][description]" class="form-control form-control-sm"
                                        value="{{ $h['description'] ?? '' }}" placeholder="Brief description...">
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- OFFICIALS TAB --}}
        <div class="tab-pane fade" id="tab-officials">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Barangay Officials</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addOfficial">
                        <i class="bi bi-plus-circle me-1"></i>Add Official
                    </button>
                </div>
                <div class="card-body">
                    <div class="mb-3 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.76rem;color:#0369a1">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Official photos:</strong> Square or portrait JPG/PNG, at least 200&times;200px &mdash; max 2 MB.
                        Use a clear, professional headshot with a plain or light background.
                    </div>
                    <div id="officialsList">
                        @foreach(old('officials', $page->officials ?? []) as $i => $o)
                        <div class="official-item lp-item border rounded p-3 mb-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-3">
                                    <label class="form-label small">Photo</label>
                                    @if(!empty($o['photo']))
                                    <div class="mb-1"><img src="{{ asset('storage/'.$o['photo']) }}" class="rounded-circle" width="40" height="40" style="object-fit:cover"></div>
                                    <input type="hidden" name="officials[{{ $i }}][photo]" value="{{ $o['photo'] }}">
                                    @endif
                                    <input type="file" name="official_photos[{{ $i }}]" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small">Full Name</label>
                                    <input type="text" name="officials[{{ $i }}][name]" class="form-control form-control-sm"
                                        value="{{ $o['name'] ?? '' }}" placeholder="Hon. Juan dela Cruz">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small">Position</label>
                                    <input type="text" name="officials[{{ $i }}][position]" class="form-control form-control-sm"
                                        value="{{ $o['position'] ?? '' }}" placeholder="Barangay Captain">
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GALLERY TAB --}}
        <div class="tab-pane fade" id="tab-gallery">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Photo Gallery</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addGallery">
                        <i class="bi bi-plus-circle me-1"></i>Add Photo
                    </button>
                </div>
                <div class="card-body">
                    <div class="mb-3 p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:.76rem;color:#0369a1">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Gallery photos:</strong> Landscape JPG or PNG, at least 800&times;600px &mdash; max 5 MB each.
                        Ideal subjects: barangay events, community projects, hall interior/exterior.
                    </div>
                    <div class="row g-3" id="galleryList">
                        @foreach(old('gallery', $page->gallery ?? []) as $i => $g)
                        <div class="col-md-4 gallery-item">
                            <div class="card border">
                                @if(!empty($g['image']))
                                <img src="{{ asset('storage/'.$g['image']) }}" class="card-img-top" style="height:140px;object-fit:cover">
                                <input type="hidden" name="gallery[{{ $i }}][image]" value="{{ $g['image'] }}">
                                @endif
                                <div class="card-body p-2">
                                    <input type="file" name="gallery_images[{{ $i }}]" class="form-control form-control-sm mb-2" accept="image/*">
                                    <input type="text" name="gallery[{{ $i }}][caption]" class="form-control form-control-sm"
                                        value="{{ $g['caption'] ?? '' }}" placeholder="Caption (optional)">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100 mt-2">
                                        <i class="bi bi-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- STATS TAB --}}
        <div class="tab-pane fade" id="tab-stats">
            <div class="card border-0 shadow-sm">
                <div class="card-header lp-header border-0 pt-3"><h6 class="fw-bold mb-0">Community Statistics</h6></div>
                <div class="card-body">
                    <p class="text-muted small mb-3">These numbers appear in the stats banner on the landing page.</p>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-people me-1 text-primary"></i>Total Residents</label>
                            <input type="number" name="stat_residents" class="form-control" value="{{ old('stat_residents', $page->stat_residents) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-house me-1 text-success"></i>Households</label>
                            <input type="number" name="stat_households" class="form-control" value="{{ old('stat_households', $page->stat_households) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-calendar me-1 text-warning"></i>Years of Service</label>
                            <input type="number" name="stat_years" class="form-control" value="{{ old('stat_years', $page->stat_years) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-person-badge me-1 text-info"></i>Barangay Officials</label>
                            <input type="number" name="stat_officials" class="form-control" value="{{ old('stat_officials', $page->stat_officials) }}" min="0">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end tab-content --}}

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save me-2"></i>Save Changes
        </button>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary">
            <i class="bi bi-eye me-2"></i>Preview
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Live icon preview
document.addEventListener('input', e => {
    if (e.target.classList.contains('icon-input')) {
        const preview = e.target.closest('.input-group').querySelector('.input-group-text i');
        if (preview) { preview.className = 'bi ' + e.target.value; }
    }
    // Sync color picker ↔ text
    if (e.target.type === 'color') {
        const next = e.target.nextElementSibling;
        if (next) next.value = e.target.value;
    }
});

// Remove item
document.addEventListener('click', e => {
    if (e.target.closest('.remove-item')) {
        e.target.closest('.highlight-item, .official-item, .gallery-item')?.remove();
    }
});

// Add Highlight
let hIdx = {{ count($page->highlights ?? []) }};
document.getElementById('addHighlight').addEventListener('click', () => {
    document.getElementById('highlightsList').insertAdjacentHTML('beforeend', `
        <div class="highlight-item lp-item border rounded p-3 mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small">Icon Class</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-star"></i></span>
                        <input type="text" name="highlights[${hIdx}][icon]" class="form-control icon-input" placeholder="bi-star">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Title</label>
                    <input type="text" name="highlights[${hIdx}][title]" class="form-control form-control-sm" placeholder="Service Title">
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Description</label>
                    <input type="text" name="highlights[${hIdx}][description]" class="form-control form-control-sm" placeholder="Brief description...">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>`);
    hIdx++;
});

// Add Official
let oIdx = {{ count($page->officials ?? []) }};
document.getElementById('addOfficial').addEventListener('click', () => {
    document.getElementById('officialsList').insertAdjacentHTML('beforeend', `
        <div class="official-item lp-item border rounded p-3 mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small">Photo</label>
                    <input type="file" name="official_photos[${oIdx}]" class="form-control form-control-sm" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Full Name</label>
                    <input type="text" name="officials[${oIdx}][name]" class="form-control form-control-sm" placeholder="Hon. Juan dela Cruz">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Position</label>
                    <input type="text" name="officials[${oIdx}][position]" class="form-control form-control-sm" placeholder="Barangay Captain">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>`);
    oIdx++;
});

// Add Gallery
let gIdx = {{ count($page->gallery ?? []) }};
document.getElementById('addGallery').addEventListener('click', () => {
    document.getElementById('galleryList').insertAdjacentHTML('beforeend', `
        <div class="col-md-4 gallery-item">
            <div class="card border">
                <div class="card-body p-2">
                    <input type="file" name="gallery_images[${gIdx}]" class="form-control form-control-sm mb-2" accept="image/*">
                    <input type="text" name="gallery[${gIdx}][caption]" class="form-control form-control-sm" placeholder="Caption (optional)">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item w-100 mt-2">
                        <i class="bi bi-trash me-1"></i>Remove
                    </button>
                </div>
            </div>
        </div>`);
    gIdx++;
});
</script>
@endpush
