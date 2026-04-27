@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div class="auth-card">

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

    {{-- Heading --}}
    <div class="auth-heading">
        <h2>Welcome back 👋</h2>
        <p>Sign in to access your barangay portal</p>
    </div>

    {{-- Status alert --}}
    @if(session('status'))
    <div class="auth-alert auth-alert-success">
        <i class="bi bi-check-circle-fill"></i>{{ session('status') }}
    </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="auth-alert" style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#fca5a5">
        <i class="bi bi-exclamation-circle-fill"></i>{{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf

        {{-- Email --}}
        <div>
            <label class="form-label">Email Address</label>
            <div class="field-wrap">
                <i class="bi bi-envelope field-icon"></i>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required autofocus
                    placeholder="you@example.com">
            </div>
        </div>

        {{-- Password --}}
        <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
                <label class="form-label mb-0">Password</label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>
            <div class="field-wrap has-toggle">
                <i class="bi bi-lock field-icon"></i>
                <input type="password" name="password" id="loginPwd"
                    class="form-control @error('password') is-invalid @enderror"
                    required placeholder="Enter your password">
                <button type="button" class="pwd-toggle" onclick="togglePwd('loginPwd','eyeLogin')">
                    <i class="bi bi-eye" id="eyeLogin"></i>
                </button>
            </div>
        </div>

        {{-- Remember --}}
        <div class="d-flex align-items-center justify-content-between mb-3" style="margin-top:-.25rem">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label" for="remember">Keep me signed in</label>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
    </form>

    <div class="auth-divider">or</div>

    <div class="auth-footer">
        Don't have an account?
        <a href="{{ route('register') }}">Create one here</a>
    </div>


</div>
@endsection

@push('scripts')
<script>
function togglePwd(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'bi bi-eye';
    }
}
</script>
@endpush
