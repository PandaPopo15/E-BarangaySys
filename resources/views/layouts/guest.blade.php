<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Favicon --}}
    @php $__lp = $barangaySettings ?? \App\Models\LandingPage::settings(); $__fav = $__lp->favicon ? asset('storage/'.$__lp->favicon) : ($__lp->logo ? asset('storage/'.$__lp->logo) : null); @endphp
    @if($__fav)
    <link rel="icon" type="image/png" href="{{ $__fav }}">
    <link rel="shortcut icon" href="{{ $__fav }}">
    @else
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <title>@yield('title', 'E-Barangay') — E-Barangay Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0f172a;
            overflow-y: auto;
            position: relative;
        }

        /* ── Animated background ── */
        .bg-scene {
            position: fixed; inset: 0; z-index: 0;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 40%, #0c4a6e 100%);
            overflow: hidden;
        }
        .bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: .35; animation: drift 12s ease-in-out infinite alternate;
        }
        .bg-orb-1 { width: 600px; height: 600px; background: #3b82f6; top: -200px; left: -150px; animation-delay: 0s; }
        .bg-orb-2 { width: 500px; height: 500px; background: #8b5cf6; bottom: -150px; right: -100px; animation-delay: -4s; }
        .bg-orb-3 { width: 350px; height: 350px; background: #06b6d4; top: 40%; left: 40%; animation-delay: -8s; }
        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(40px, 30px) scale(1.08); }
        }

        /* ── Grid overlay ── */
        .bg-grid {
            position: fixed; inset: 0; z-index: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── Main wrapper ── */
        .auth-wrapper {
            position: relative; z-index: 10;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Card ── */
        .auth-card {
            width: 100%; max-width: 460px;
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 24px;
            padding: 2.5rem 2.5rem;
            box-shadow: 0 25px 50px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.05) inset;
        }

        /* ── Brand ── */
        .auth-brand {
            display: flex; flex-direction: column; align-items: center;
            margin-bottom: 2rem; text-align: center;
        }
        .auth-brand .logo-ring {
            width: 64px; height: 64px; border-radius: 18px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; color: #fff; margin-bottom: 1rem;
            box-shadow: 0 8px 24px rgba(59,130,246,.4);
            overflow: hidden;
        }
        .auth-brand .logo-ring img {
            width: 64px; height: 64px; object-fit: cover; display: block; border-radius: 18px;
        }
        .auth-brand h1 {
            font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: .25rem;
            letter-spacing: -.02em;
        }
        .auth-brand p { font-size: .82rem; color: rgba(255,255,255,.5); }

        /* ── Section heading ── */
        .auth-heading { margin-bottom: 1.75rem; }
        .auth-heading h2 { font-size: 1.25rem; font-weight: 700; color: #fff; margin-bottom: .25rem; }
        .auth-heading p { font-size: .82rem; color: rgba(255,255,255,.5); }

        /* ── Form labels ── */
        .form-label {
            font-size: .78rem; font-weight: 600;
            color: rgba(255,255,255,.7);
            text-transform: uppercase; letter-spacing: .06em;
            margin-bottom: .4rem;
        }

        /* ── Inputs ── */
        .field-wrap {
            position: relative; margin-bottom: 1.1rem;
        }
        .field-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,.35); font-size: .9rem; pointer-events: none;
            z-index: 2;
        }
        .field-wrap .form-control {
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            color: #fff;
            font-size: .88rem;
            padding: .7rem 1rem .7rem 2.6rem;
            transition: border-color .2s, background .2s, box-shadow .2s;
            width: 100%;
        }
        .field-wrap .form-control::placeholder { color: rgba(255,255,255,.25); }
        .field-wrap .form-control:focus {
            outline: none;
            background: rgba(255,255,255,.1);
            border-color: rgba(99,179,237,.6);
            box-shadow: 0 0 0 3px rgba(59,130,246,.2);
            color: #fff;
        }
        .field-wrap .form-control.is-invalid {
            border-color: rgba(239,68,68,.6);
            box-shadow: 0 0 0 3px rgba(239,68,68,.15);
        }
        .invalid-feedback { font-size: .76rem; color: #fca5a5; margin-top: .3rem; }

        /* ── Password toggle ── */
        .pwd-toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: rgba(255,255,255,.35);
            cursor: pointer; font-size: .9rem; z-index: 2; padding: 4px;
            transition: color .15s;
        }
        .pwd-toggle:hover { color: rgba(255,255,255,.7); }
        .field-wrap.has-toggle .form-control { padding-right: 2.6rem; }

        /* ── Forgot link ── */
        .forgot-link {
            font-size: .76rem; color: rgba(99,179,237,.8); font-weight: 500;
            text-decoration: none; transition: color .15s;
        }
        .forgot-link:hover { color: #93c5fd; }

        /* ── Remember me ── */
        .form-check-input {
            background-color: rgba(255,255,255,.1);
            border-color: rgba(255,255,255,.2);
            width: 15px; height: 15px;
        }
        .form-check-input:checked {
            background-color: #3b82f6; border-color: #3b82f6;
        }
        .form-check-label { font-size: .8rem; color: rgba(255,255,255,.6); }

        /* ── Submit button ── */
        .btn-submit {
            width: 100%; padding: .75rem;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            border: none; border-radius: 12px;
            color: #fff; font-size: .9rem; font-weight: 700;
            letter-spacing: .01em;
            cursor: pointer; transition: transform .15s, box-shadow .15s, opacity .15s;
            box-shadow: 0 4px 15px rgba(59,130,246,.4);
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            margin-top: .5rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59,130,246,.5);
            opacity: .95;
        }
        .btn-submit:active { transform: translateY(0); }

        /* ── Divider ── */
        .auth-divider {
            display: flex; align-items: center; gap: .75rem;
            margin: 1.25rem 0; color: rgba(255,255,255,.25); font-size: .75rem;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(255,255,255,.1);
        }

        /* ── Footer link ── */
        .auth-footer {
            text-align: center; margin-top: 1.25rem;
            font-size: .82rem; color: rgba(255,255,255,.45);
        }
        .auth-footer a {
            color: #93c5fd; font-weight: 600; text-decoration: none;
            transition: color .15s;
        }
        .auth-footer a:hover { color: #bfdbfe; }

        /* ── Alert ── */
        .auth-alert {
            border-radius: 10px; padding: .75rem 1rem;
            font-size: .82rem; margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: .6rem;
        }
        .auth-alert-success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.25); color: #86efac; }
        .auth-alert-info    { background: rgba(59,130,246,.12); border: 1px solid rgba(59,130,246,.25); color: #93c5fd; }

        /* ── Feature pills (register) ── */
        .feature-pills { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.5rem; }
        .feature-pill {
            display: flex; align-items: center; gap: .4rem;
            background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);
            border-radius: 20px; padding: .3rem .75rem;
            font-size: .74rem; color: rgba(255,255,255,.6);
        }
        .feature-pill i { color: #60a5fa; font-size: .8rem; }

        /* ── Password strength ── */
        .pwd-strength { margin-top: .4rem; }
        .pwd-strength-bar {
            height: 3px; border-radius: 2px; background: rgba(255,255,255,.1);
            overflow: hidden; margin-bottom: .25rem;
        }
        .pwd-strength-fill { height: 100%; border-radius: 2px; transition: width .3s, background .3s; width: 0; }
        .pwd-strength-label { font-size: .7rem; color: rgba(255,255,255,.4); }

        /* ── Select (address dropdowns) ── */
        .field-wrap select.form-control {
            appearance: none; -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='rgba(255,255,255,0.4)' d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 2.4rem;
            cursor: pointer;
        }
        .field-wrap select.form-control option {
            background: #1e293b; color: #fff;
        }
        .field-wrap select.form-control:disabled {
            opacity: .45; cursor: not-allowed;
        }
        .addr-loading { font-size: .72rem; color: rgba(255,255,255,.4); margin-top: -.6rem; margin-bottom: .6rem; display: none; }
        .addr-loading.show { display: block; }
        /* Birthdate + age row */
        .bdate-row { display: grid; grid-template-columns: 1fr 90px; gap: .6rem; }
    </style>
    @stack('styles')
</head>
<body>
<div class="bg-scene">
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
</div>
<div class="bg-grid"></div>

<div class="auth-wrapper">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
