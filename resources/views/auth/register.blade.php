@extends('layouts.guest')
@section('title', 'Create Account')

@push('styles')
<style>
    .section-divider {
        display: flex; align-items: center; gap: .6rem;
        margin: 1.4rem 0 1rem;
    }
    .section-divider span {
        font-size: .7rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .08em; color: rgba(255,255,255,.4); white-space: nowrap;
    }
    .section-divider::before, .section-divider::after {
        content: ''; flex: 1; height: 1px; background: rgba(255,255,255,.1);
    }
    .sibling-row { display: flex; gap: .5rem; align-items: flex-start; margin-bottom: .5rem; }
    .sibling-row .form-control { flex: 1; }
    .sibling-row .age-input { width: 80px; flex: none; }
    .btn-icon {
        background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
        border-radius: 8px; color: rgba(255,255,255,.6); cursor: pointer;
        padding: .45rem .6rem; font-size: .85rem; transition: background .15s;
        line-height: 1;
    }
    .btn-icon:hover { background: rgba(255,255,255,.15); color: #fff; }
    .btn-add-sibling {
        background: none; border: 1px dashed rgba(255,255,255,.2);
        border-radius: 10px; color: rgba(255,255,255,.45); font-size: .8rem;
        padding: .45rem 1rem; cursor: pointer; width: 100%;
        transition: border-color .15s, color .15s; margin-top: .25rem;
    }
    .btn-add-sibling:hover { border-color: rgba(99,179,237,.5); color: #93c5fd; }
    .upload-box {
        border: 1.5px dashed rgba(255,255,255,.18); border-radius: 12px;
        padding: .9rem 1rem; cursor: pointer; transition: border-color .2s, background .2s;
        background: rgba(255,255,255,.04); margin-bottom: 1rem;
    }
    .upload-box:hover { border-color: rgba(99,179,237,.5); background: rgba(59,130,246,.06); }
    .upload-box input[type=file] { display: none; }
    .upload-label { display: flex; align-items: center; gap: .75rem; cursor: pointer; }
    .upload-icon { font-size: 1.4rem; color: #60a5fa; }
    .upload-text { font-size: .8rem; color: rgba(255,255,255,.55); }
    .upload-text strong { display: block; color: rgba(255,255,255,.8); font-size: .82rem; margin-bottom: .1rem; }
    .upload-filename { font-size: .75rem; color: #86efac; margin-top: .35rem; display: none; }
    .upload-filename.show { display: block; }
    /* Avatar picker */
    .avatar-picker { display: flex; flex-direction: column; align-items: center; gap: .75rem; margin-bottom: 1rem; }
    .avatar-preview-wrap { position: relative; width: 90px; height: 90px; }
    .avatar-preview-wrap img { width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,.2); }
    .avatar-preview-wrap .avatar-placeholder {
        width: 90px; height: 90px; border-radius: 50%;
        background: rgba(255,255,255,.08); border: 2px dashed rgba(255,255,255,.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; color: rgba(255,255,255,.3);
    }
    .avatar-btns { display: flex; gap: .5rem; }
    .avatar-btn {
        background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15);
        border-radius: 8px; color: rgba(255,255,255,.7); font-size: .78rem;
        padding: .4rem .85rem; cursor: pointer; transition: background .15s;
        display: flex; align-items: center; gap: .4rem;
    }
    .avatar-btn:hover { background: rgba(255,255,255,.15); color: #fff; }
    /* Camera modal */
    #regCameraFeed { width: 100%; border-radius: 10px; background: #000; display: block; }
    #regCameraCanvas { display: none; }
    .cam-snap-btn {
        width: 52px; height: 52px; border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #6366f1); border: 3px solid #fff;
        color: #fff; font-size: 1.2rem;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; margin: 0 auto; transition: opacity .15s;
    }
    .cam-snap-btn:hover { opacity: .85; }
    .terms-row { display: flex; align-items: flex-start; gap: .6rem; margin-top: .5rem; }
    .terms-row input[type=checkbox] { margin-top: 3px; flex-shrink: 0; width:16px; height:16px; cursor:pointer; }
    .terms-row label { font-size: .78rem; color: rgba(255,255,255,.55); line-height: 1.5; cursor:pointer; }
    .terms-row a { color: #93c5fd; text-decoration: none; }
    .terms-row a:hover { text-decoration: underline; }
    .terms-error { font-size:.75rem; color:#fca5a5; margin-top:.45rem; display:none; align-items:center; gap:.35rem; }
    .terms-error.show { display:flex; }
    .btn-submit:disabled { opacity:.45; cursor:not-allowed; transform:none !important; box-shadow:none !important; }
    @keyframes shake {
        0%,100%{ transform:translateX(0); }
        20%    { transform:translateX(-7px); }
        40%    { transform:translateX(7px); }
        60%    { transform:translateX(-4px); }
        80%    { transform:translateX(4px); }
    }
    .shake { animation: shake .4s ease; }
    .field-wrap textarea.form-control {
        padding-top: .7rem; padding-bottom: .7rem; resize: vertical; min-height: 70px;
    }
    .step-badge {
        display: inline-flex; align-items: center; justify-content: center;
        width: 20px; height: 20px; border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        font-size: .65rem; font-weight: 700; color: #fff; margin-right: .4rem;
    }
</style>
@endpush

@section('content')
<div class="auth-card" style="max-width:560px">

    {{-- Brand --}}
    <div class="auth-brand">
        @php $__lp = $barangaySettings ?? \App\Models\LandingPage::settings(); @endphp
        <div class="logo-ring">
            @if($__lp->logo)
            <img src="{{ asset('storage/'.$__lp->logo) }}" alt="{{ $__lp->barangay_name }}"
                 onerror="this.parentElement.innerHTML='<i class=bi\ bi-building-fill></i>'">
            @else
            <i class="bi bi-building-fill"></i>
            @endif
        </div>
        <h1>{{ $__lp->barangay_name ?? 'E-Barangay Portal' }}</h1>
        <p>Digital Services for Every Resident</p>
    </div>

    <div class="auth-heading">
        <h2>Create your account ✨</h2>
        <p>Fill in all details below — your account will be reviewed before activation.</p>
    </div>

    {{-- Feature pills --}}
    <div class="feature-pills">
        <div class="feature-pill"><i class="bi bi-file-earmark-check"></i>Online Documents</div>
        <div class="feature-pill"><i class="bi bi-calendar2-check"></i>Book Appointments</div>
        <div class="feature-pill"><i class="bi bi-shield-check"></i>QR Verified</div>
        <div class="feature-pill"><i class="bi bi-bell"></i>Live Updates</div>
    </div>

    {{-- Errors --}}
    @if($errors->any())
    <div class="auth-alert" style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#fca5a5;margin-bottom:1.25rem">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" autocomplete="off">
        @csrf

        {{-- ── STEP 1: Profile Photo ── --}}
        <div class="section-divider"><span><span class="step-badge">1</span>Profile Photo <span style="color:rgba(255,255,255,.3);font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></span></div>

        <div class="avatar-picker">
            <div class="avatar-preview-wrap" id="avatarPreviewWrap">
                <div class="avatar-placeholder" id="avatarPlaceholder"><i class="bi bi-person"></i></div>
                <img id="avatarPreviewImg" src="" alt="Preview" style="display:none">
            </div>
            <div class="avatar-btns">
                <button type="button" class="avatar-btn" onclick="document.getElementById('avatarFileInput').click()">
                    <i class="bi bi-upload"></i> Upload Photo
                </button>
                <button type="button" class="avatar-btn" id="openCameraBtn">
                    <i class="bi bi-camera"></i> Take Photo
                </button>
            </div>
            <input type="file" id="avatarFileInput" name="avatar" accept="image/*" style="display:none"
                onchange="previewRegAvatar(this)">
            {{-- Hidden input to hold camera-captured blob --}}
        </div>

        {{-- ── STEP 2: Account Info ── --}}
        <div class="section-divider"><span><span class="step-badge">2</span>Account Information</span></div>

        {{-- Full name --}}
        <div>
            <label class="form-label">Full Name</label>
            <div class="field-wrap">
                <i class="bi bi-person field-icon"></i>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required autofocus
                    placeholder="Juan dela Cruz">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label class="form-label">Email Address</label>
            <div class="field-wrap">
                <i class="bi bi-envelope field-icon"></i>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required
                    placeholder="you@example.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Phone --}}
        <div>
            <label class="form-label">Mobile Number</label>
            <div class="field-wrap">
                <i class="bi bi-phone field-icon"></i>
                <input type="tel" name="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}" required
                    placeholder="09XX XXX XXXX">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Birthdate + Age --}}
        <div>
            <label class="form-label">Birthdate &amp; Age</label>
            <div class="bdate-row">
                <div class="field-wrap" style="margin-bottom:0">
                    <i class="bi bi-calendar3 field-icon"></i>
                    <input type="date" name="birthdate" id="birthdate"
                        class="form-control @error('birthdate') is-invalid @enderror"
                        value="{{ old('birthdate') }}"
                        max="{{ now()->subYears(1)->toDateString() }}"
                        required onchange="computeAge()">
                    @error('birthdate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="field-wrap" style="margin-bottom:0">
                    <i class="bi bi-person-badge field-icon"></i>
                    <input type="number" name="age" id="ageDisplay"
                        class="form-control" placeholder="Age"
                        readonly style="cursor:default;padding-left:2.6rem">
                </div>
            </div>
            <div style="margin-bottom:1.1rem"></div>
        </div>

        {{-- Address — Province → City → Municipality → Barangay --}}
        <div>
            <label class="form-label">Province</label>
            <div class="field-wrap">
                <i class="bi bi-map field-icon"></i>
                <select name="province" id="selProvince"
                    class="form-control @error('province') is-invalid @enderror" required>
                    <option value="">— Select Province —</option>
                </select>
                @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="addr-loading" id="loadCity"><i class="bi bi-arrow-repeat"></i> Loading cities…</div>
        </div>

        <div>
            <label class="form-label">City / Municipality</label>
            <div class="field-wrap">
                <i class="bi bi-building field-icon"></i>
                <select name="city" id="selCity"
                    class="form-control @error('city') is-invalid @enderror" required disabled>
                    <option value="">— Select City / Municipality —</option>
                </select>
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="addr-loading" id="loadBrgy"><i class="bi bi-arrow-repeat"></i> Loading barangays…</div>
        </div>

        <div>
            <label class="form-label">Barangay</label>
            <div class="field-wrap">
                <i class="bi bi-geo-alt field-icon"></i>
                <select name="barangay" id="selBarangay"
                    class="form-control @error('barangay') is-invalid @enderror" required disabled>
                    <option value="">— Select Barangay —</option>
                </select>
                @error('barangay')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div>
            <label class="form-label">Street / House No. <span style="color:rgba(255,255,255,.35);font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
            <div class="field-wrap">
                <i class="bi bi-signpost field-icon"></i>
                <input type="text" name="street"
                    class="form-control @error('street') is-invalid @enderror"
                    value="{{ old('street') }}"
                    placeholder="e.g. 123 Rizal St.">
                @error('street')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        {{-- Hidden combined address --}}
        <input type="hidden" name="address" id="hiddenAddress">

        {{-- Password --}}
        <div>
            <label class="form-label">Password</label>
            <div class="field-wrap has-toggle">
                <i class="bi bi-lock field-icon"></i>
                <input type="password" name="password" id="regPwd"
                    class="form-control @error('password') is-invalid @enderror"
                    required placeholder="Minimum 8 characters"
                    oninput="checkStrength(this.value)">
                <button type="button" class="pwd-toggle" onclick="togglePwd('regPwd','eyeReg')">
                    <i class="bi bi-eye" id="eyeReg"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="pwd-strength">
                <div class="pwd-strength-bar"><div class="pwd-strength-fill" id="strengthFill"></div></div>
                <div class="pwd-strength-label" id="strengthLabel">Enter a password</div>
            </div>
        </div>

        {{-- Confirm password --}}
        <div style="margin-top:.9rem">
            <label class="form-label">Confirm Password</label>
            <div class="field-wrap has-toggle">
                <i class="bi bi-lock-fill field-icon"></i>
                <input type="password" name="password_confirmation" id="regPwdConfirm"
                    class="form-control" required placeholder="Repeat your password"
                    oninput="checkMatch()">
                <button type="button" class="pwd-toggle" onclick="togglePwd('regPwdConfirm','eyeConfirm')">
                    <i class="bi bi-eye" id="eyeConfirm"></i>
                </button>
            </div>
            <div id="matchMsg" style="font-size:.72rem;margin-top:.25rem;display:none"></div>
        </div>

        {{-- ── STEP 3: Family Background ── --}}
        <div class="section-divider"><span><span class="step-badge">3</span>Family Background</span></div>

        {{-- Father's name --}}
        <div>
            <label class="form-label">Father's Full Name</label>
            <div class="field-wrap">
                <i class="bi bi-person-fill field-icon"></i>
                <input type="text" name="father_name"
                    class="form-control @error('father_name') is-invalid @enderror"
                    value="{{ old('father_name') }}" required
                    placeholder="Pedro dela Cruz">
                @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Mother's name --}}
        <div>
            <label class="form-label">Mother's Full Name</label>
            <div class="field-wrap">
                <i class="bi bi-person-fill field-icon"></i>
                <input type="text" name="mother_name"
                    class="form-control @error('mother_name') is-invalid @enderror"
                    value="{{ old('mother_name') }}" required
                    placeholder="Maria Santos dela Cruz">
                @error('mother_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Siblings --}}
        <div>
            <label class="form-label">Siblings <span style="color:rgba(255,255,255,.35);font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
            <div id="siblingsContainer">
                @if(old('siblings'))
                    @foreach(old('siblings') as $i => $sib)
                    <div class="sibling-row">
                        <input type="text" name="siblings[{{ $i }}][name]"
                            class="form-control" placeholder="Full name"
                            value="{{ $sib['name'] ?? '' }}" style="padding-left:.85rem">
                        <input type="number" name="siblings[{{ $i }}][age]"
                            class="form-control age-input" placeholder="Age" min="0" max="120"
                            value="{{ $sib['age'] ?? '' }}" style="padding-left:.85rem">
                        <button type="button" class="btn-icon" onclick="removeSibling(this)">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn-add-sibling" onclick="addSibling()">
                <i class="bi bi-plus-circle"></i> Add Sibling
            </button>
        </div>

        {{-- ── STEP 4: Supporting Documents ── --}}
        <div class="section-divider"><span><span class="step-badge">4</span>Supporting Documents</span></div>

        <p style="font-size:.78rem;color:rgba(255,255,255,.45);margin-bottom:1rem">
            Upload clear photos or scanned copies. Accepted: JPG, PNG, PDF (max 5 MB each).
        </p>

        {{-- Valid ID --}}
        <div class="upload-box @error('valid_id') is-invalid @enderror" onclick="document.getElementById('validIdInput').click()">
            <input type="file" id="validIdInput" name="valid_id"
                accept=".jpg,.jpeg,.png,.pdf" onchange="showFilename(this,'validIdName')">
            <label class="upload-label" for="validIdInput">
                <i class="bi bi-card-heading upload-icon"></i>
                <div class="upload-text">
                    <strong>Government-Issued Valid ID</strong>
                    Passport, Driver's License, PhilSys, UMID, Voter's ID, etc.
                </div>
            </label>
            <div class="upload-filename" id="validIdName"></div>
        </div>
        @error('valid_id')<div style="font-size:.76rem;color:#fca5a5;margin-top:-.6rem;margin-bottom:.75rem">{{ $message }}</div>@enderror

        {{-- PSA Birth Certificate --}}
        <div class="upload-box @error('psa') is-invalid @enderror" onclick="document.getElementById('psaInput').click()">
            <input type="file" id="psaInput" name="psa"
                accept=".jpg,.jpeg,.png,.pdf" onchange="showFilename(this,'psaName')">
            <label class="upload-label" for="psaInput">
                <i class="bi bi-file-earmark-person upload-icon"></i>
                <div class="upload-text">
                    <strong>PSA Birth Certificate</strong>
                    Philippine Statistics Authority issued copy
                </div>
            </label>
            <div class="upload-filename" id="psaName"></div>
        </div>
        @error('psa')<div style="font-size:.76rem;color:#fca5a5;margin-top:-.6rem;margin-bottom:.75rem">{{ $message }}</div>@enderror

        {{-- ── STEP 5: Agreement ── --}}
        <div class="section-divider"><span><span class="step-badge">5</span>Agreement</span></div>

        <div class="terms-row" id="termsRow">
            <input type="checkbox" name="terms" id="terms" value="1"
                class="form-check-input @error('terms') is-invalid @enderror"
                {{ old('terms') ? 'checked' : '' }}
                onchange="onTermsChange()">
            <label for="terms">
                I have read and agree to the
                <a href="#" onclick="return false">Terms and Conditions</a> and
                <a href="#" onclick="return false">Data Privacy Policy</a>
                of the E-Barangay Portal. I certify that all information provided is true and correct.
            </label>
        </div>
        <div class="terms-error" id="termsError">
            <i class="bi bi-exclamation-circle-fill"></i>
            You must agree to the Terms and Conditions before submitting.
        </div>
        @error('terms')<div style="font-size:.76rem;color:#fca5a5;margin-top:.3rem">{{ $message }}</div>@enderror

        {{-- Notice --}}
        <div class="auth-alert auth-alert-info" style="margin-top:1rem">
            <i class="bi bi-info-circle-fill" style="flex-shrink:0"></i>
            Your account will be reviewed by barangay staff before activation. You will receive an email once approved.
        </div>

        <button type="submit" id="submitBtn" class="btn-submit"
            {{ old('terms') ? '' : 'disabled' }}>
            <i class="bi bi-person-plus"></i> Submit Registration
        </button>
    </form>

    <div class="auth-divider">already have an account?</div>

    <div class="auth-footer">
        <a href="{{ route('login') }}">← Sign in instead</a>
    </div>
</div>

{{-- Camera Modal --}}
<div id="regCameraOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9999;align-items:center;justify-content:center">
    <div style="background:#1e293b;border-radius:16px;padding:1.25rem;width:360px;max-width:calc(100vw - 2rem)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.75rem">
            <span style="color:#fff;font-weight:600;font-size:.9rem"><i class="bi bi-camera-fill me-2"></i>Take a Photo</span>
            <button onclick="closeRegCamera()" style="background:none;border:none;color:rgba(255,255,255,.6);font-size:1.1rem;cursor:pointer"><i class="bi bi-x-lg"></i></button>
        </div>
        <video id="regCameraFeed" autoplay playsinline></video>
        <canvas id="regCameraCanvas"></canvas>
        <div id="regCameraError" style="display:none;color:#fca5a5;font-size:.8rem;text-align:center;margin:.5rem 0">
            <i class="bi bi-exclamation-triangle me-1"></i>Camera not available or permission denied.
        </div>
        <div style="display:flex;justify-content:center;align-items:center;gap:1rem;margin-top:.85rem">
            <button onclick="closeRegCamera()" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:rgba(255,255,255,.7);padding:.4rem 1rem;font-size:.82rem;cursor:pointer">Cancel</button>
            <button class="cam-snap-btn" id="regSnapBtn" title="Take photo"><i class="bi bi-camera"></i></button>
            <button id="regUsePhotoBtn" onclick="useRegPhoto()" style="display:none;background:linear-gradient(135deg,#3b82f6,#6366f1);border:none;border-radius:8px;color:#fff;padding:.4rem 1rem;font-size:.82rem;cursor:pointer">
                <i class="bi bi-check-circle me-1"></i>Use Photo
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let siblingIndex = {{ old('siblings') ? count(old('siblings')) : 0 }};

// ── Birthdate → Age ──────────────────────────────────────────
function computeAge() {
    const val = document.getElementById('birthdate').value;
    if (!val) { document.getElementById('ageDisplay').value = ''; return; }
    const birth = new Date(val);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    document.getElementById('ageDisplay').value = age >= 0 ? age : '';
}

// ── PSGC Cascade Dropdowns ───────────────────────────────────
const PSGC = 'https://psgc.gitlab.io/api';

async function psgcGet(url) {
    const r = await fetch(url);
    return r.ok ? r.json() : [];
}

function fillSelect(sel, items, placeholder) {
    sel.innerHTML = `<option value="">${placeholder}</option>`;
    items.sort((a,b) => a.name.localeCompare(b.name))
         .forEach(i => {
             const o = document.createElement('option');
             o.value = i.name; o.dataset.code = i.code;
             o.textContent = i.name;
             sel.appendChild(o);
         });
    sel.disabled = false;
}

function resetSelect(sel, placeholder) {
    sel.innerHTML = `<option value="">${placeholder}</option>`;
    sel.disabled = true;
}

function buildAddress() {
    const parts = [
        document.getElementById('selBarangay').value,
        document.getElementById('selCity').value,
        document.getElementById('selProvince').value,
    ].filter(Boolean);
    const street = document.querySelector('[name=street]')?.value.trim();
    if (street) parts.unshift(street);
    document.getElementById('hiddenAddress').value = parts.join(', ');
}

// Load provinces on page load
(async () => {
    const provinces = await psgcGet(`${PSGC}/provinces/`);
    fillSelect(document.getElementById('selProvince'), provinces, '— Select Province —');

    // Restore old values after validation error
    @if(old('province'))
    const pSel = document.getElementById('selProvince');
    [...pSel.options].forEach(o => { if(o.value === @json(old('province'))) o.selected = true; });
    await loadCities(pSel.options[pSel.selectedIndex]?.dataset.code);
    @endif
})();

async function loadCities(provinceCode) {
    if (!provinceCode) return;
    document.getElementById('loadCity').classList.add('show');
    const [cities, munis] = await Promise.all([
        psgcGet(`${PSGC}/provinces/${provinceCode}/cities/`),
        psgcGet(`${PSGC}/provinces/${provinceCode}/municipalities/`),
    ]);
    document.getElementById('loadCity').classList.remove('show');
    fillSelect(document.getElementById('selCity'), [...cities, ...munis], '— Select City / Municipality —');
    resetSelect(document.getElementById('selBarangay'), '— Select Barangay —');

    @if(old('city'))
    const cSel = document.getElementById('selCity');
    [...cSel.options].forEach(o => { if(o.value === @json(old('city'))) o.selected = true; });
    await loadBarangays(cSel.options[cSel.selectedIndex]?.dataset.code);
    @endif
}

async function loadBarangays(cityCode) {
    if (!cityCode) return;
    document.getElementById('loadBrgy').classList.add('show');
    const brgys = await psgcGet(`${PSGC}/cities-municipalities/${cityCode}/barangays/`);
    document.getElementById('loadBrgy').classList.remove('show');
    fillSelect(document.getElementById('selBarangay'), brgys, '— Select Barangay —');

    @if(old('barangay'))
    const bSel = document.getElementById('selBarangay');
    [...bSel.options].forEach(o => { if(o.value === @json(old('barangay'))) o.selected = true; });
    @endif
}

document.getElementById('selProvince').addEventListener('change', function() {
    resetSelect(document.getElementById('selCity'), '— Select City / Municipality —');
    resetSelect(document.getElementById('selBarangay'), '— Select Barangay —');
    const code = this.options[this.selectedIndex]?.dataset.code;
    if (code) loadCities(code);
});

document.getElementById('selCity').addEventListener('change', function() {
    resetSelect(document.getElementById('selBarangay'), '— Select Barangay —');
    const code = this.options[this.selectedIndex]?.dataset.code;
    if (code) loadBarangays(code);
});

// Build hidden address + guard terms before submit
document.querySelector('form').addEventListener('submit', function(e) {
    buildAddress();
    if (!document.getElementById('terms').checked) {
        e.preventDefault();
        const err = document.getElementById('termsError');
        const row = document.getElementById('termsRow');
        err.classList.add('show');
        row.classList.remove('shake');
        void row.offsetWidth; // reflow to restart animation
        row.classList.add('shake');
        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

function onTermsChange() {
    const checked = document.getElementById('terms').checked;
    document.getElementById('submitBtn').disabled = !checked;
    if (checked) document.getElementById('termsError').classList.remove('show');
}

// ── Avatar preview (file upload)
function previewRegAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => setAvatarPreview(e.target.result);
    reader.readAsDataURL(input.files[0]);
}
function setAvatarPreview(src) {
    const img = document.getElementById('avatarPreviewImg');
    img.src = src; img.style.display = 'block';
    document.getElementById('avatarPlaceholder').style.display = 'none';
}

// ── Camera
let regStream = null, regCapturedBlob = null;
document.getElementById('openCameraBtn').addEventListener('click', openRegCamera);
document.getElementById('regSnapBtn').addEventListener('click', snapRegPhoto);

async function openRegCamera() {
    document.getElementById('regCameraOverlay').style.display = 'flex';
    document.getElementById('regSnapBtn').style.display = 'flex';
    document.getElementById('regUsePhotoBtn').style.display = 'none';
    document.getElementById('regCameraError').style.display = 'none';
    regCapturedBlob = null;
    try {
        regStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
        document.getElementById('regCameraFeed').srcObject = regStream;
    } catch(e) {
        document.getElementById('regCameraError').style.display = 'block';
    }
}
function closeRegCamera() {
    if (regStream) { regStream.getTracks().forEach(t => t.stop()); regStream = null; }
    document.getElementById('regCameraFeed').srcObject = null;
    document.getElementById('regCameraOverlay').style.display = 'none';
}
function snapRegPhoto() {
    const video = document.getElementById('regCameraFeed');
    const canvas = document.getElementById('regCameraCanvas');
    canvas.width = video.videoWidth || 400;
    canvas.height = video.videoHeight || 300;
    canvas.getContext('2d').drawImage(video, 0, 0);
    canvas.toBlob(blob => {
        regCapturedBlob = blob;
        setAvatarPreview(canvas.toDataURL('image/jpeg'));
        document.getElementById('regSnapBtn').style.display = 'none';
        document.getElementById('regUsePhotoBtn').style.display = 'inline-block';
    }, 'image/jpeg', 0.92);
}
function useRegPhoto() {
    if (!regCapturedBlob) return;
    const file = new File([regCapturedBlob], 'camera-photo.jpg', { type: 'image/jpeg' });
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('avatarFileInput').files = dt.files;
    closeRegCamera();
}

function addSibling() {
    const container = document.getElementById('siblingsContainer');
    const row = document.createElement('div');
    row.className = 'sibling-row';
    row.innerHTML = `
        <input type="text" name="siblings[${siblingIndex}][name]"
            class="form-control" placeholder="Full name" style="padding-left:.85rem">
        <input type="number" name="siblings[${siblingIndex}][age]"
            class="form-control age-input" placeholder="Age" min="0" max="120" style="padding-left:.85rem">
        <button type="button" class="btn-icon" onclick="removeSibling(this)">
            <i class="bi bi-x"></i>
        </button>`;
    container.appendChild(row);
    siblingIndex++;
}

function removeSibling(btn) {
    btn.closest('.sibling-row').remove();
}

function showFilename(input, labelId) {
    const el = document.getElementById(labelId);
    if (input.files.length) {
        el.textContent = '✓ ' + input.files[0].name;
        el.classList.add('show');
    } else {
        el.classList.remove('show');
    }
}

function togglePwd(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w: '0%',   color: 'transparent', text: 'Enter a password' },
        { w: '25%',  color: '#ef4444',     text: 'Weak' },
        { w: '50%',  color: '#f59e0b',     text: 'Fair' },
        { w: '75%',  color: '#3b82f6',     text: 'Good' },
        { w: '100%', color: '#22c55e',     text: 'Strong 💪' },
    ];
    const lvl = val.length === 0 ? levels[0] : levels[score];
    fill.style.width      = lvl.w;
    fill.style.background = lvl.color;
    label.textContent     = lvl.text;
    label.style.color     = val.length === 0 ? 'rgba(255,255,255,.4)' : lvl.color;
}

function checkMatch() {
    const pwd     = document.getElementById('regPwd').value;
    const confirm = document.getElementById('regPwdConfirm').value;
    const msg     = document.getElementById('matchMsg');
    if (!confirm) { msg.style.display = 'none'; return; }
    msg.style.display = 'block';
    if (pwd === confirm) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = '#86efac';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = '#fca5a5';
    }
}
</script>
@endpush
