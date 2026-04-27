<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->barangay_name }} – E-Barangay</title>
    {{-- Favicon --}}
    @php $__fav = $page->favicon ? asset('storage/'.$page->favicon) : ($page->logo ? asset('storage/'.$page->logo) : null); @endphp
    @if($__fav)
    <link rel="icon" type="image/png" href="{{ $__fav }}">
    <link rel="shortcut icon" href="{{ $__fav }}">
    @else
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary:  {{ $page->theme_primary ?? '#166534' }};
            --accent:   {{ $page->theme_accent  ?? '#ca8a04' }};
            --primary-dark: color-mix(in srgb, var(--primary) 80%, black);
        }
        * { scroll-behavior: smooth; }
        .hero {
            background:
                @if($page->hero_image)
                linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
                url('{{ asset('storage/'.$page->hero_image) }}') center/cover no-repeat;
                @else
                linear-gradient(135deg, var(--primary) 0%, color-mix(in srgb, var(--primary) 70%, black) 100%);
                @endif
            min-height: 100vh;
        }
        /* Navbar */
        .nav-link { color: #374151; transition: color .2s; }
        .nav-link:hover { color: var(--primary); }
        .btn-primary-theme {
            background: var(--primary); color: #fff;
            padding: .4rem 1.25rem; border-radius: .5rem;
            font-size: .875rem; font-weight: 600;
            transition: background .2s, box-shadow .2s;
            text-decoration: none; display: inline-block;
        }
        .btn-primary-theme:hover { background: color-mix(in srgb, var(--primary) 85%, black); box-shadow: 0 4px 14px rgba(0,0,0,.2); color:#fff; }
        .btn-outline-theme {
            border: 2px solid var(--primary); color: var(--primary);
            padding: .35rem 1.25rem; border-radius: .5rem;
            font-size: .875rem; font-weight: 600;
            transition: background .2s; background: transparent;
            text-decoration: none; display: inline-block;
        }
        .btn-outline-theme:hover { background: color-mix(in srgb, var(--primary) 10%, white); }
        /* Accent badge */
        .accent-badge { background: color-mix(in srgb, var(--accent) 15%, white); color: color-mix(in srgb, var(--accent) 80%, black); }
        /* Feature icon bg */
        .icon-bg { background: color-mix(in srgb, var(--primary) 12%, white); }
        .icon-color { color: var(--primary); }
        /* Section heading accent line */
        .section-title::after {
            content: ''; display: block; width: 56px; height: 4px; border-radius: 2px;
            background: var(--accent); margin: .6rem auto 0;
        }
        /* Stats band */
        .stats-band { background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black)); }
        /* Card hover */
        .card-hover { transition: transform .3s, box-shadow .3s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.12); }
        /* Officials cards */
        .officials-section {
            background: linear-gradient(160deg, #0f172a 0%, #1e293b 60%, color-mix(in srgb, var(--primary) 40%, #0f172a) 100%);
            position: relative; overflow: hidden;
        }
        .officials-section::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 20% 50%, color-mix(in srgb, var(--primary) 15%, transparent) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, color-mix(in srgb, var(--accent) 10%, transparent) 0%, transparent 50%);
            pointer-events: none;
        }
        /* Captain featured card */
        .captain-featured {
            background: linear-gradient(135deg, rgba(255,255,255,.07), rgba(255,255,255,.03));
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 24px;
            backdrop-filter: blur(12px);
            padding: 40px 32px 32px;
            text-align: center;
            position: relative;
            transition: transform .3s, box-shadow .3s;
            max-width: 280px;
        }
        .captain-featured:hover { transform: translateY(-6px); box-shadow: 0 24px 60px rgba(0,0,0,.4); }
        .captain-featured::before {
            content: '';
            position: absolute; top: 0; left: 50%; transform: translateX(-50%);
            width: 60%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            border-radius: 0 0 4px 4px;
        }
        .captain-photo-wrap {
            position: relative; display: inline-block; margin-bottom: 20px;
        }
        .captain-photo {
            width: 120px; height: 120px; border-radius: 50%; object-fit: cover;
            border: 3px solid var(--accent);
            box-shadow: 0 0 0 6px rgba(255,255,255,.06), 0 8px 32px rgba(0,0,0,.4);
        }
        .captain-photo-placeholder {
            width: 120px; height: 120px; border-radius: 50%;
            border: 3px solid var(--accent);
            background: rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 6px rgba(255,255,255,.06);
        }
        .captain-crown {
            position: absolute; bottom: 4px; right: 4px;
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, black));
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.4);
            border: 2px solid #0f172a;
        }
        .captain-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, #b45309, #d97706, #fbbf24, #d97706, #b45309);
            background-size: 200% auto;
            color: #fff;
            font-size: .72rem; font-weight: 800;
            padding: 6px 20px;
            border-radius: 30px;
            text-transform: uppercase; letter-spacing: .12em;
            margin-bottom: 14px;
            box-shadow: 0 0 0 3px rgba(251,191,36,.2), 0 6px 20px rgba(180,83,9,.5);
            animation: shimmer 2.5s linear infinite;
            position: relative; overflow: hidden;
        }
        .captain-badge::before {
            content: '';
            position: absolute; top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
            animation: badgeShine 2.5s linear infinite;
        }
        @keyframes badgeShine {
            0%   { left: -100%; }
            100% { left: 200%; }
        }
        @keyframes shimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        .captain-badge-star {
            display: inline-flex; align-items: center; justify-content: center;
            width: 18px; height: 18px; border-radius: 50%;
            background: rgba(255,255,255,.25);
            font-size: .65rem; flex-shrink: 0;
        }
        .captain-name {
            font-size: 1.1rem; font-weight: 800; color: #fff;
            line-height: 1.3; margin-bottom: 4px;
        }
        .captain-position {
            font-size: .8rem; color: rgba(255,255,255,.55); font-weight: 500;
        }
        /* Regular official card */
        .off-card {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px;
            padding: 24px 16px 20px;
            text-align: center;
            transition: transform .3s, background .3s, border-color .3s, box-shadow .3s;
            position: relative; overflow: hidden;
        }
        .off-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,.09);
            border-color: rgba(255,255,255,.18);
            box-shadow: 0 16px 40px rgba(0,0,0,.35);
        }
        .off-card::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            opacity: 0; transition: opacity .3s;
        }
        .off-card:hover::after { opacity: 1; }
        .off-photo {
            width: 80px; height: 80px; border-radius: 50%; object-fit: cover;
            border: 2px solid rgba(255,255,255,.15);
            margin: 0 auto 14px;
            display: block;
            box-shadow: 0 4px 16px rgba(0,0,0,.3);
        }
        .off-photo-placeholder {
            width: 80px; height: 80px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.07);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .off-name {
            font-size: .85rem; font-weight: 700; color: #f1f5f9;
            line-height: 1.3; margin-bottom: 4px;
        }
        .off-position {
            font-size: .72rem; color: rgba(255,255,255,.45); font-weight: 500;
        }
        .off-line {
            width: 24px; height: 2px; border-radius: 1px;
            background: var(--primary); margin: 8px auto 0; opacity: .7;
        }
        /* Chatbot */
        #chatbot-btn {
            position: fixed; bottom: 28px; right: 28px; z-index: 1050;
            width: 58px; height: 58px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black));
            border: none; color: #fff; font-size: 1.5rem;
            box-shadow: 0 6px 24px rgba(0,0,0,.3);
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: transform .2s, box-shadow .2s;
        }
        #chatbot-btn:hover { transform: scale(1.08); box-shadow: 0 10px 30px rgba(0,0,0,.35); }
        #chatbot-btn .badge-dot {
            position: absolute; top: 6px; right: 6px;
            width: 11px; height: 11px; border-radius: 50%;
            background: var(--accent); border: 2px solid #fff;
        }
        #chatbot-window {
            position: fixed; bottom: 100px; right: 28px; z-index: 1050;
            width: 360px; max-width: calc(100vw - 40px);
            background: #fff; border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            display: flex; flex-direction: column;
            overflow: hidden; transition: opacity .25s, transform .25s;
            opacity: 0; transform: translateY(16px) scale(.97); pointer-events: none;
            max-height: 520px;
        }
        #chatbot-window.open { opacity: 1; transform: translateY(0) scale(1); pointer-events: all; }
        .cb-header {
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black));
            color: #fff; padding: 14px 18px;
            display: flex; align-items: center; gap: 10px;
        }
        .cb-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
            flex-shrink: 0;
        }
        .cb-header-info { flex: 1; }
        .cb-header-info strong { display: block; font-size: .9rem; }
        .cb-header-info span { font-size: .72rem; opacity: .8; }
        .cb-close { background: none; border: none; color: rgba(255,255,255,.7); font-size: 1.1rem; cursor: pointer; padding: 2px 4px; transition: color .15s; }
        .cb-close:hover { color: #fff; }
        .cb-messages { flex: 1; overflow-y: auto; padding: 14px 14px 6px; display: flex; flex-direction: column; gap: 10px; scroll-behavior: smooth; }
        .cb-messages::-webkit-scrollbar { width: 4px; }
        .cb-messages::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }
        .cb-msg { display: flex; gap: 8px; align-items: flex-end; }
        .cb-msg.user { flex-direction: row-reverse; }
        .cb-bubble { max-width: 78%; padding: 9px 13px; border-radius: 16px; font-size: .83rem; line-height: 1.5; word-break: break-word; }
        .cb-msg.bot  .cb-bubble { background: #f1f5f9; color: #1e293b; border-bottom-left-radius: 4px; }
        .cb-msg.user .cb-bubble { background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black)); color: #fff; border-bottom-right-radius: 4px; }
        .cb-msg-icon { width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: .8rem; }
        .cb-msg.bot  .cb-msg-icon { background: color-mix(in srgb, var(--primary) 12%, white); color: var(--primary); }
        .cb-msg.user .cb-msg-icon { background: color-mix(in srgb, var(--accent) 15%, white); color: var(--accent); }
        .cb-typing { display: flex; gap: 4px; align-items: center; padding: 10px 13px; }
        .cb-typing span { width: 7px; height: 7px; border-radius: 50%; background: #94a3b8; animation: cbBounce 1.2s infinite; }
        .cb-typing span:nth-child(2) { animation-delay: .2s; }
        .cb-typing span:nth-child(3) { animation-delay: .4s; }
        @keyframes cbBounce { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-6px); } }
        .cb-suggestions { padding: 6px 14px 10px; display: flex; flex-wrap: wrap; gap: 6px; }
        .cb-chip { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 20px; font-size: .74rem; color: #475569; padding: 4px 10px; cursor: pointer; transition: background .15s, color .15s; white-space: nowrap; }
        .cb-chip:hover { background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary); border-color: color-mix(in srgb, var(--primary) 30%, white); }
        .cb-input-row { padding: 10px 12px 14px; display: flex; gap: 8px; align-items: center; border-top: 1px solid #f1f5f9; }
        .cb-input-row input { flex: 1; border: 1px solid #e2e8f0; border-radius: 24px; padding: 8px 14px; font-size: .84rem; outline: none; transition: border-color .2s; }
        .cb-input-row input:focus { border-color: color-mix(in srgb, var(--primary) 50%, white); }
        .cb-send { width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0; background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black)); border: none; color: #fff; font-size: .9rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform .15s, opacity .15s; }
        .cb-send:hover { transform: scale(1.08); }
        .cb-send:disabled { opacity: .5; cursor: not-allowed; transform: none; }
    </style>
</head>
<body class="bg-white">
    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    @if($page->logo)
                    <img src="{{ asset('storage/'.$page->logo) }}"
                         alt="{{ $page->barangay_name }}"
                         class="h-10 w-10 object-contain rounded-full"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline'">
                    <i class="bi bi-building icon-color text-2xl" style="display:none"></i>
                    @else
                    <i class="bi bi-building icon-color text-2xl"></i>
                    @endif
                    <span class="font-bold text-lg text-gray-900">{{ $page->barangay_name }}</span>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#about" class="nav-link">About</a>
                    @if(count($page->highlights ?? []))<a href="#services" class="nav-link">Services</a>@endif
                    @if($officials->count())<a href="#officials" class="nav-link">Officials</a>@endif
                    @if(count($page->gallery ?? []))<a href="#gallery" class="nav-link">Gallery</a>@endif
                    @if($announcements->count())<a href="#announcements" class="nav-link">Announcements</a>@endif
                    <a href="#feedback" class="nav-link">Feedback</a>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                    <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('resident.dashboard') }}" class="btn-primary-theme">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" class="btn-outline-theme">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary-theme">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <div class="hero flex items-center justify-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <p class="text-sm font-semibold uppercase tracking-wider opacity-90 mb-2">
                        {{ $page->municipality }}, {{ $page->province }}
                        @if($page->region) · {{ $page->region }}@endif
                    </p>
                    <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">{{ $page->hero_title }}</h1>
                    @if($page->hero_subtitle)
                    <p class="text-lg opacity-90 mb-8 max-w-lg">{{ $page->hero_subtitle }}</p>
                    @endif
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" style="background:var(--accent);color:#1a1a1a" class="hover:opacity-90 px-8 py-3 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2">
                            <i class="bi bi-person-plus"></i>Get Started
                        </a>
                        <a href="{{ route('login') }}" class="border-2 border-white text-white hover:bg-white px-8 py-3 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2" style="--tw-hover-text:var(--primary)">
                            <i class="bi bi-box-arrow-in-right"></i>Sign In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Section --}}
    @if($page->stat_residents || $page->stat_households || $page->stat_years || $page->stat_officials)
    <section class="py-16 stats-band text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @if($page->stat_residents)
                <div class="stat-card bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold mb-2">{{ number_format($page->stat_residents) }}</div>
                    <div class="text-sm opacity-90"><i class="bi bi-people me-1"></i>Residents</div>
                </div>
                @endif
                @if($page->stat_households)
                <div class="stat-card bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold mb-2">{{ number_format($page->stat_households) }}</div>
                    <div class="text-sm opacity-90"><i class="bi bi-house me-1"></i>Households</div>
                </div>
                @endif
                @if($page->stat_years)
                <div class="stat-card bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold mb-2">{{ $page->stat_years }}</div>
                    <div class="text-sm opacity-90"><i class="bi bi-calendar me-1"></i>Years of Service</div>
                </div>
                @endif
                @if($page->stat_officials)
                <div class="stat-card bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold mb-2">{{ $page->stat_officials }}</div>
                    <div class="text-sm opacity-90"><i class="bi bi-person-badge me-1"></i>Officials</div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- About Section --}}
    @if($page->about || $page->tagline)
    <section class="py-20 bg-gray-50" id="about">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            @if($page->tagline)<p class="text-sm font-semibold uppercase tracking-wider mb-2 icon-color">{{ $page->tagline }}</p>@endif
            <h2 class="text-4xl font-bold text-gray-900 mb-6 section-title">About {{ $page->barangay_name }}</h2>
            @if($page->about)<p class="text-lg text-gray-600 leading-relaxed">{{ $page->about }}</p>@endif
        </div>
    </section>
    @endif

    {{-- Services Section --}}
    @if(count($page->highlights ?? []))
    <section class="py-20 bg-white" id="services">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 section-title">What We Offer</h2>
                <p class="text-lg text-gray-600">Services available to all residents</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($page->highlights as $h)
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="w-14 h-14 icon-bg rounded-lg flex items-center justify-center mb-4 mx-auto">
                        <i class="bi {{ $h['icon'] ?? 'bi-star' }} icon-color text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2 text-center">{{ $h['title'] ?? '' }}</h3>
                    <p class="text-gray-600 text-sm text-center">{{ $h['description'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Announcements Section --}}
    @if($announcements->count())
    <section class="py-20 bg-gray-50" id="announcements">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 section-title">Latest Announcements</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($announcements as $ann)
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <span class="inline-block accent-badge text-xs font-semibold px-3 py-1 rounded-full mb-3">{{ $ann->created_at->format('M d, Y') }}</span>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $ann->title }}</h3>
                    <p class="text-gray-600 text-sm">{{ Str::limit($ann->content, 120) }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Officials Section --}}
    @if($officials->count())
    <section class="officials-section py-24" id="officials">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="position:relative;z-index:1">

            {{-- Heading --}}
            <div class="text-center mb-16">
                <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color:var(--accent);letter-spacing:.18em">
                    <i class="bi bi-person-badge me-2"></i>Public Servants
                </p>
                <h2 class="text-4xl font-bold text-white mb-4">Barangay Officials</h2>
                <p class="text-base" style="color:rgba(255,255,255,.5)">Dedicated leaders serving our community</p>
                <div style="width:48px;height:3px;border-radius:2px;background:var(--accent);margin:16px auto 0"></div>
            </div>

            @php
                $captain = $officials->firstWhere('is_captain', true);

                // Position hierarchy for sorting
                $hierarchy = [
                    'Punong Barangay'      => 1,
                    'Barangay Secretary'   => 2,
                    'Barangay Treasurer'   => 3,
                    'Barangay Kagawad'     => 4,
                    'SK Chairperson'       => 5,
                    'Lupon Tagapamayapa'   => 6,
                    'BCPC Chairperson'     => 7,
                    'GAD Focal Person'     => 8,
                    'Barangay Tanod Chief' => 9,
                    'Barangay Tanod'       => 10,
                ];

                $rest = $officials
                    ->where('is_captain', false)
                    ->sortBy(fn($o) => [
                        $hierarchy[$o->position] ?? 99,
                        $o->sort_order,
                        $o->id
                    ])
                    ->values();

                // Group by position for row labeling
                $grouped = $rest->groupBy('position');
            @endphp

            {{-- Captain featured --}}
            @if($captain)
            <div class="flex justify-center mb-14">
                <div class="captain-featured">
                    <div class="captain-photo-wrap">
                        @if($captain->photo)
                        <img src="{{ asset('storage/'.$captain->photo) }}"
                            class="captain-photo" alt="{{ $captain->full_name }}"
                            onerror="this.outerHTML='<div class=captain-photo-placeholder><i class=bi\ bi-person style=font-size:3rem;color:rgba(255,255,255,.3)></i></div>'">
                        @else
                        <div class="captain-photo-placeholder">
                            <i class="bi bi-person" style="font-size:3rem;color:rgba(255,255,255,.3)"></i>
                        </div>
                        @endif
                        <div class="captain-crown"><i class="bi bi-star-fill" style="font-size:.7rem"></i></div>
                    </div>
                    <div class="captain-badge">
                        <span class="captain-badge-star"><i class="bi bi-star-fill"></i></span>
                        Punong Barangay
                        <span class="captain-badge-star"><i class="bi bi-star-fill"></i></span>
                    </div>
                    <div class="captain-name">{{ $captain->full_name }}</div>
                    <div class="captain-position">{{ $captain->position }}</div>
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px;margin-top:12px">
                        <div style="flex:1;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.15))"></div>
                        <i class="bi bi-shield-fill-check" style="color:var(--accent);font-size:.75rem;opacity:.7"></i>
                        <div style="flex:1;height:1px;background:linear-gradient(90deg,rgba(255,255,255,.15),transparent)"></div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Rest grouped by position --}}
            @if($rest->count())
                @foreach($grouped as $positionLabel => $group)
                {{-- Position group label --}}
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;{{ !$loop->first ? 'margin-top:40px;' : '' }}">
                    <div style="flex:1;height:1px;background:rgba(255,255,255,.08)"></div>
                    <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.35);white-space:nowrap">
                        {{ $positionLabel }}
                    </span>
                    <div style="flex:1;height:1px;background:rgba(255,255,255,.08)"></div>
                </div>

                {{-- Cards for this group, centered --}}
                <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:20px;">
                    @foreach($group as $official)
                    <div class="off-card" style="width:160px;flex-shrink:0">
                        @if($official->photo)
                        <img src="{{ asset('storage/'.$official->photo) }}"
                            class="off-photo" alt="{{ $official->full_name }}"
                            onerror="this.outerHTML='<div class=off-photo-placeholder><i class=bi\ bi-person style=font-size:2rem;color:rgba(255,255,255,.3)></i></div>'">
                        @else
                        <div class="off-photo-placeholder">
                            <i class="bi bi-person" style="font-size:2rem;color:rgba(255,255,255,.3)"></i>
                        </div>
                        @endif
                        <div class="off-name">{{ $official->full_name }}</div>
                        <div class="off-position">{{ $official->position }}</div>
                        <div class="off-line"></div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            @endif

        </div>
    </section>
    @endif

    {{-- Gallery Section --}}
    @if(count($page->gallery ?? []))
    <section class="py-20 bg-gray-50" id="gallery">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 section-title">Photo Gallery</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($page->gallery as $item)
                <div class="relative overflow-hidden rounded-xl shadow-md h-64 group">
                    <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $item['caption'] ?? '' }}">
                    @if(!empty($item['caption']))
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                        <p class="text-white text-sm font-semibold">{{ $item['caption'] }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Contact Section --}}
    @if($page->contact_email || $page->contact_phone || $page->address || $page->facebook_url)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 section-title">Contact Us</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @if($page->address)
                <div class="text-center">
                    <div class="w-12 h-12 icon-bg rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-geo-alt icon-color text-xl"></i>
                    </div>
                    <p class="text-gray-600 text-sm">{{ $page->address }}</p>
                </div>
                @endif
                @if($page->contact_phone)
                <div class="text-center">
                    <div class="w-12 h-12 icon-bg rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-telephone icon-color text-xl"></i>
                    </div>
                    <p class="text-gray-600 text-sm">{{ $page->contact_phone }}</p>
                </div>
                @endif
                @if($page->contact_email)
                <div class="text-center">
                    <div class="w-12 h-12 icon-bg rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-envelope icon-color text-xl"></i>
                    </div>
                    <a href="mailto:{{ $page->contact_email }}" class="text-gray-600 text-sm transition-colors icon-color">{{ $page->contact_email }}</a>
                </div>
                @endif
                @if($page->facebook_url)
                <div class="text-center">
                    <div class="w-12 h-12 icon-bg rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-facebook icon-color text-xl"></i>
                    </div>
                    <a href="{{ $page->facebook_url }}" target="_blank" class="text-gray-600 text-sm transition-colors icon-color">Facebook Page</a>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- Feedback & Suggestions Section --}}
    <section class="py-20 bg-gray-50" id="feedback">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 section-title">Feedback & Suggestions</h2>
                <p class="text-lg text-gray-600">Help us improve our services. Your voice matters.</p>
            </div>

            @if(session('feedback_success'))
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;color:#166534;font-size:.9rem">
                <i class="bi bi-check-circle-fill" style="font-size:1.2rem;flex-shrink:0"></i>
                <span>{{ session('feedback_success') }}</span>
            </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg p-8">
                {{-- Type toggle --}}
                <div class="flex gap-3 mb-6">
                    @foreach([['feedback','bi-chat-heart-fill','#059669','Feedback'],['suggestion','bi-lightbulb-fill','#7c3aed','Suggestion']] as [$val,$ico,$clr,$lbl])
                    <label class="flex-1" style="cursor:pointer">
                        <input type="radio" name="_fb_type" value="{{ $val }}" class="d-none fb-type-radio"
                            {{ old('type','feedback')===$val ? 'checked' : '' }}>
                        <div class="fb-type-card text-center p-3 rounded-xl border-2 transition-all"
                            style="border-color:#e5e7eb;transition:all .15s">
                            <i class="bi {{ $ico }}" style="font-size:1.4rem;color:{{ $clr }}"></i>
                            <div style="font-size:.85rem;font-weight:700;color:#1e293b;margin-top:4px">{{ $lbl }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('feedback.store') }}">
                    @csrf
                    <input type="hidden" name="type" id="fbTypeInput" value="{{ old('type','feedback') }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Your Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400"
                                placeholder="Juan dela Cruz" required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400"
                                placeholder="you@example.com" required>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Subject <span class="text-red-500">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400"
                            placeholder="Brief description" required>
                        @error('subject')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="5"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400 resize-none"
                            placeholder="Share your feedback or suggestion in detail..." required>{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary-theme w-full py-3 text-center" style="display:block;border:none;cursor:pointer">
                        <i class="bi bi-send me-2"></i>Submit
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm opacity-75">
                © {{ now()->year }} {{ $page->barangay_name }}, {{ $page->municipality }}, {{ $page->province }}. All rights reserved.
            </p>
        </div>
    </footer>

    <button id="chatbot-btn" onclick="toggleChat()" title="Chat with us">
        <i class="bi bi-chat-dots-fill" id="chatbot-btn-icon"></i>
        <span class="badge-dot"></span>
    </button>

    <div id="chatbot-window">
        <div class="cb-header">
            <div class="cb-avatar"><i class="bi bi-robot"></i></div>
            <div class="cb-header-info">
                <strong>Barangay Assistant</strong>
                <span>&#x1F7E2; Online &middot; AI-powered</span>
            </div>
            <button class="cb-close" onclick="toggleChat()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="cb-messages" id="cbMessages">
            <div class="cb-msg bot">
                <div class="cb-msg-icon"><i class="bi bi-robot"></i></div>
                <div class="cb-bubble">
                    &#x1F44B; Hello! I'm your <strong>E-Barangay Assistant</strong>.<br>
                    I can help with document requests, appointments, registration, and more. How can I assist you today?
                </div>
            </div>
        </div>
        <div class="cb-suggestions" id="cbSuggestions">
            <button class="cb-chip" onclick="sendChip(this)">How to register?</button>
            <button class="cb-chip" onclick="sendChip(this)">Request a document</button>
            <button class="cb-chip" onclick="sendChip(this)">Book an appointment</button>
            <button class="cb-chip" onclick="sendChip(this)">Contact information</button>
        </div>
        <div class="cb-input-row">
            <input type="text" id="cbInput" placeholder="Type your message…" onkeydown="if(event.key==='Enter')sendMessage()">
            <button class="cb-send" id="cbSend" onclick="sendMessage()">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>

    <script>
    const CHATBOT_URL = '{{ route('chatbot.reply') }}';
    const CSRF_TOKEN  = '{{ csrf_token() }}';
    let chatOpen = false;

    function toggleChat() {
        chatOpen = !chatOpen;
        document.getElementById('chatbot-window').classList.toggle('open', chatOpen);
        const ico = document.getElementById('chatbot-btn-icon');
        ico.className = chatOpen ? 'bi bi-x-lg' : 'bi bi-chat-dots-fill';
        if (chatOpen) document.getElementById('cbInput').focus();
    }

    function sendChip(btn) {
        document.getElementById('cbSuggestions').style.display = 'none';
        sendMessage(btn.textContent.trim());
    }

    async function sendMessage(text) {
        const input = document.getElementById('cbInput');
        const msg   = (text ?? input.value).trim();
        if (!msg) return;
        input.value = '';
        appendMessage('user', msg);
        const send = document.getElementById('cbSend');
        send.disabled = true; input.disabled = true;
        const typingId = appendTyping();
        try {
            const res  = await fetch(CHATBOT_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                body: JSON.stringify({ message: msg }),
            });
            const data = await res.json();
            removeTyping(typingId);
            appendMessage('bot', data.reply ?? 'Sorry, I could not process your request.');
        } catch(e) {
            removeTyping(typingId);
            appendMessage('bot', 'Connection error. Please try again.');
        } finally {
            send.disabled = false; input.disabled = false; input.focus();
        }
    }

    function appendMessage(role, text) {
        const container = document.getElementById('cbMessages');
        const div = document.createElement('div');
        div.className = 'cb-msg ' + role;
        const html = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
        const icon = '<div class="cb-msg-icon"><i class="bi bi-' + (role === 'bot' ? 'robot' : 'person-fill') + '"></i></div>';
        div.innerHTML = (role === 'bot' ? icon : '') + '<div class="cb-bubble">' + html + '</div>' + (role === 'user' ? icon : '');
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    function appendTyping() {
        const container = document.getElementById('cbMessages');
        const id  = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.className = 'cb-msg bot'; div.id = id;
        div.innerHTML = '<div class="cb-msg-icon"><i class="bi bi-robot"></i></div><div class="cb-bubble cb-typing"><span></span><span></span><span></span></div>';
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
        return id;
    }

    function removeTyping(id) { document.getElementById(id)?.remove(); }

    // Feedback type toggle
    document.querySelectorAll('.fb-type-radio').forEach(r => {
        const apply = () => {
            document.querySelectorAll('.fb-type-card').forEach(c => {
                c.style.borderColor = '#e5e7eb'; c.style.background = '#fff';
            });
            if (r.checked) {
                const colors = { feedback: '#059669', suggestion: '#7c3aed' };
                r.nextElementSibling.style.borderColor = colors[r.value] || '#1a56db';
                r.nextElementSibling.style.background  = '#f9fafb';
                document.getElementById('fbTypeInput').value = r.value;
            }
        };
        r.addEventListener('change', apply);
        if (r.checked) apply();
    });
    </script>
</body>
</html>
