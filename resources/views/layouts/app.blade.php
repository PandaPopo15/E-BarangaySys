<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Favicon --}}
    @php $__favicon = $barangaySettings->favicon ? asset('storage/'.$barangaySettings->favicon) : ($barangaySettings->logo ? asset('storage/'.$barangaySettings->logo) : null); @endphp
    @if($__favicon)
    <link rel="icon" type="image/png" href="{{ $__favicon }}">
    <link rel="shortcut icon" href="{{ $__favicon }}">
    @else
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    {{-- Apply dark mode before render to prevent flash --}}
    <script>if(localStorage.getItem('theme')==='dark')document.getElementById('htmlRoot').classList.add('dark');</script>
    <title>@yield('title', 'E-Barangay') — E-Barangay Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:          #0f2d5e;
            --navy-mid:      #1a3f7a;
            --navy-light:    #1e4d96;
            --blue:          #1a56db;
            --blue-light:    #eff6ff;
            --blue-mid:      #dbeafe;
            --accent:        #f59e0b;
            --sidebar-w:     268px;
            --topbar-h:      64px;
            --radius:        12px;
            --radius-sm:     8px;
            --shadow-sm:     0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow:        0 4px 12px rgba(0,0,0,.07);
            --shadow-md:     0 8px 24px rgba(0,0,0,.1);
            --border:        #e8edf5;
            --text:          #0f172a;
            --text-muted:    #64748b;
            --bg:            #f0f4fa;
            --surface:       #ffffff;
            --surface-2:     #f8fafc;
            --card-bg:       #ffffff;
            --topbar-bg:     #ffffff;
            --input-bg:      #f8fafc;
            --modal-bg:      #ffffff;
        }
        html.dark {
            --border:        #2a3347;
            --text:          #e2e8f0;
            --text-muted:    #94a3b8;
            --bg:            #0f172a;
            --surface:       #1e293b;
            --surface-2:     #162032;
            --card-bg:       #1e293b;
            --topbar-bg:     #1e293b;
            --input-bg:      #162032;
            --modal-bg:      #1e293b;
            --blue-light:    rgba(26,86,219,.15);
            --blue-mid:      rgba(26,86,219,.25);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: .875rem;
            line-height: 1.6;
        }

        /* ════════════════════════════════
           SIDEBAR
        ════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--navy);
            position: fixed; top: 0; left: 0; z-index: 1040;
            display: flex; flex-direction: column;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            box-shadow: 4px 0 20px rgba(0,0,0,.18);
        }

        /* Top accent stripe */
        .sidebar::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), #f97316, var(--blue));
        }

        .sidebar-brand {
            padding: 1.1rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: .85rem;
            min-height: var(--topbar-h);
        }
        .brand-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--blue), #6366f1);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(26,86,219,.4);
        }
        .brand-text strong { color: #fff; font-size: .92rem; font-weight: 700; display: block; letter-spacing: -.01em; }
        .brand-text span   { color: rgba(255,255,255,.45); font-size: .7rem; font-weight: 400; }

        /* Nav scroll area */
        .sidebar-nav { flex: 1; overflow-y: auto; padding: .75rem 0 .5rem; }
        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 3px; }

        .nav-group-label {
            color: rgba(255,255,255,.3); font-size: .65rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .12em;
            padding: .85rem 1.35rem .3rem;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .52rem 1rem .52rem 1.1rem;
            border-radius: 9px;
            margin: 1px .7rem;
            font-size: .83rem; font-weight: 500;
            display: flex; align-items: center; gap: .65rem;
            transition: background .15s, color .15s, transform .1s;
            position: relative; text-decoration: none;
        }
        .sidebar .nav-link i { font-size: .95rem; flex-shrink: 0; width: 18px; text-align: center; opacity: .8; }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.09);
            color: #fff;
            transform: translateX(2px);
        }
        .sidebar .nav-link:hover i { opacity: 1; }
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(26,86,219,.55), rgba(26,86,219,.25));
            color: #fff; font-weight: 600;
            border-left: 3px solid var(--accent);
            padding-left: calc(1.1rem - 3px);
        }
        .sidebar .nav-link.active i { opacity: 1; }
        .sidebar .nav-link .nav-badge {
            margin-left: auto;
            background: #ef4444; color: #fff;
            font-size: .62rem; font-weight: 700;
            padding: .15rem .42rem; border-radius: 20px;
            line-height: 1.4;
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: .85rem 1.1rem;
            border-top: 1px solid rgba(255,255,255,.08);
            background: rgba(0,0,0,.15);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: .7rem;
        }
        .sidebar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--blue), #6366f1);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .8rem; font-weight: 700; flex-shrink: 0;
        }
        .sidebar-user-name  { color: #fff; font-size: .8rem; font-weight: 600; line-height: 1.3; }
        .sidebar-user-role  { color: rgba(255,255,255,.45); font-size: .68rem; }
        .sidebar-logout {
            margin-left: auto;
            background: none; border: none;
            color: rgba(255,255,255,.35); font-size: .95rem;
            cursor: pointer; padding: 4px 6px; border-radius: 6px;
            transition: color .15s, background .15s;
        }
        .sidebar-logout:hover { color: #fca5a5; background: rgba(239,68,68,.15); }

        /* ════════════════════════════════
           MAIN WRAPPER
        ════════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ════════════════════════════════
           TOPBAR
        ════════════════════════════════ */
        .topbar {
            height: var(--topbar-h);
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
            box-shadow: var(--shadow-sm);
        }
        .topbar-left { display: flex; align-items: center; gap: .85rem; }
        .topbar-right { display: flex; align-items: center; gap: .5rem; }

        .topbar-hamburger {
            width: 38px; height: 38px; border-radius: var(--radius-sm);
            border: 1px solid var(--border); background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); cursor: pointer; transition: all .15s;
        }
        .topbar-hamburger:hover { background: var(--blue-light); color: var(--blue); border-color: var(--blue-mid); }

        .topbar-page-title {
            font-weight: 700; font-size: 1rem; color: var(--text);
            letter-spacing: -.01em;
        }
        .topbar-breadcrumb {
            font-size: .73rem; color: var(--text-muted);
            display: flex; align-items: center; gap: .3rem; margin-top: 1px;
        }
        .topbar-breadcrumb i { font-size: .6rem; }

        .topbar-icon-btn {
            width: 38px; height: 38px; border-radius: var(--radius-sm);
            border: 1px solid var(--border); background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); cursor: pointer; transition: all .15s;
            text-decoration: none; position: relative;
        }
        .topbar-icon-btn:hover { background: var(--blue-light); color: var(--blue); border-color: var(--blue-mid); }
        .topbar-icon-btn .dot {
            position: absolute; top: 7px; right: 7px;
            width: 8px; height: 8px; border-radius: 50%;
            background: #ef4444; border: 2px solid #fff;
        }

        .topbar-user {
            display: flex; align-items: center; gap: .55rem;
            padding: .35rem .8rem .35rem .45rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border); background: var(--surface-2);
            cursor: pointer; transition: all .15s;
        }
        .topbar-user:hover { background: var(--blue-light); border-color: var(--blue-mid); }
        .topbar-user-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff; font-size: .75rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .topbar-user-name { font-size: .82rem; font-weight: 600; color: var(--text); }
        .topbar-user-role { font-size: .68rem; color: var(--text-muted); line-height: 1; }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: .4rem;
            min-width: 210px;
            background: var(--modal-bg);
        }
        .dropdown-item {
            border-radius: var(--radius-sm);
            font-size: .83rem; padding: .5rem .75rem;
            color: var(--text);
            display: flex; align-items: center; gap: .55rem;
            background: transparent;
        }
        .dropdown-item:hover { background: var(--blue-light); color: var(--blue); }
        .dropdown-item.text-danger:hover { background: rgba(239,68,68,.1); color: #dc2626; }
        .dropdown-divider { border-color: var(--border); margin: .3rem 0; }

        /* ════════════════════════════════
           PAGE CONTENT
        ════════════════════════════════ */
        .page-content { padding: 1.75rem; flex: 1; }

        /* Page header */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;
        }
        .page-header-title { font-size: 1.15rem; font-weight: 800; color: var(--text); letter-spacing: -.02em; margin-bottom: .15rem; }
        .page-header-sub   { font-size: .78rem; color: var(--text-muted); }

        /* ════════════════════════════════
           CARDS
        ════════════════════════════════ */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            background: var(--card-bg);
        }
        .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.35rem;
            border-radius: var(--radius) var(--radius) 0 0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-weight: 700; font-size: .9rem; color: var(--text); margin: 0; }
        .card-body  { padding: 1.35rem; }

        /* ════════════════════════════════
           STAT CARDS
        ════════════════════════════════ */
        .stat-card {
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--card-bg);
            padding: 1.25rem;
            transition: transform .2s, box-shadow .2s;
            position: relative; overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 3px;
            background: var(--stat-color, var(--blue));
            opacity: .6;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; margin-bottom: .85rem;
        }
        .stat-value { font-size: 1.75rem; font-weight: 800; color: var(--text); line-height: 1; letter-spacing: -.03em; }
        .stat-label { font-size: .76rem; color: var(--text-muted); margin-top: .3rem; font-weight: 500; }

        /* ════════════════════════════════
           STATUS BADGES
        ════════════════════════════════ */
        .status-badge {
            font-size: .7rem; font-weight: 600;
            padding: .28rem .65rem; border-radius: 20px;
            display: inline-flex; align-items: center; gap: .3rem;
        }
        .status-badge::before {
            content: ''; width: 5px; height: 5px; border-radius: 50%;
            background: currentColor; flex-shrink: 0;
        }
        .badge-pending    { background: #fef9c3; color: #92400e; border: 1px solid #fde68a; }
        .badge-approved   { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-rejected   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-released   { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .badge-processing { background: #f3e8ff; color: #6b21a8; border: 1px solid #e9d5ff; }

        /* ════════════════════════════════
           TABLES
        ════════════════════════════════ */
        .table {
            --bs-table-hover-bg: var(--surface-2);
            --bs-table-border-color: var(--border);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text);
        }
        .table thead th {
            font-size: .68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em;
            color: var(--text-muted);
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
            padding: .75rem 1rem;
            white-space: nowrap;
        }
        .table tbody td {
            font-size: .84rem; vertical-align: middle;
            padding: .75rem 1rem;
            border-color: var(--border);
            color: var(--text);
        }
        .table tbody tr:last-child td { border-bottom: none; }

        /* Avatar initials */
        .avatar-initials {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--blue-light);
            color: var(--blue); font-size: .78rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* ════════════════════════════════
           ALERTS
        ════════════════════════════════ */
        .alert {
            border-radius: var(--radius-sm); border: none;
            font-size: .84rem; padding: .85rem 1.1rem;
            display: flex; align-items: flex-start; gap: .6rem;
        }
        .alert-success { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }
        .alert-warning { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }
        .alert-info    { background: #eff6ff; color: #1e40af; border-left: 4px solid #3b82f6; }

        /* ════════════════════════════════
           BUTTONS
        ════════════════════════════════ */
        .btn { border-radius: var(--radius-sm); font-size: .84rem; font-weight: 500; transition: all .15s; }
        .btn-primary { background: var(--blue); border-color: var(--blue); }
        .btn-primary:hover { background: var(--navy-light); border-color: var(--navy-light); box-shadow: 0 4px 12px rgba(26,86,219,.3); }
        .btn-sm { font-size: .78rem; padding: .32rem .7rem; }
        .btn-ghost {
            background: var(--surface-2); border: 1px solid var(--border);
            color: var(--text-muted);
        }
        .btn-ghost:hover { background: var(--blue-light); color: var(--blue); border-color: var(--blue-mid); }

        /* ════════════════════════════════
           FORM CONTROLS
        ════════════════════════════════ */
        .form-control, .form-select {
            border-color: var(--border); border-radius: var(--radius-sm);
            font-size: .84rem; color: var(--text);
            background-color: var(--input-bg);
        }
        .form-control:focus, .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(59,130,246,.12);
            background-color: var(--input-bg);
            color: var(--text);
        }
        .input-group-text {
            background: var(--surface-2); border-color: var(--border);
            color: var(--text-muted);
        }
        /* Dark mode Bootstrap modal override */
        html.dark .modal-content {
            background: var(--modal-bg);
            border-color: var(--border);
            color: var(--text);
        }
        html.dark .modal-header,
        html.dark .modal-footer {
            border-color: var(--border);
        }
        html.dark .btn-close { filter: invert(1); }
        html.dark .table { color: var(--text); }
        html.dark .form-control,
        html.dark .form-select {
            background-color: var(--input-bg);
            color: var(--text);
            border-color: var(--border);
        }
        html.dark .form-control::placeholder { color: var(--text-muted); }
        html.dark code { background: rgba(26,86,219,.2); color: #93c5fd; }

        /* ════════════════════════════════
           DARK MODE — global overrides
           Catches hardcoded inline colors
        ════════════════════════════════ */
        html.dark body { color: var(--text); background: var(--bg); }

        /* All text inside page content */
        html.dark .page-content,
        html.dark .page-content h1,
        html.dark .page-content h2,
        html.dark .page-content h3,
        html.dark .page-content h4,
        html.dark .page-content h5,
        html.dark .page-content h6,
        html.dark .page-content p,
        html.dark .page-content span:not(.badge):not(.status-badge):not(.nav-badge),
        html.dark .page-content div,
        html.dark .page-content label,
        html.dark .page-content td,
        html.dark .page-content th,
        html.dark .page-content li,
        html.dark .page-content small { color: var(--text); }

        /* Muted / secondary text — common inline colors */
        html.dark .text-muted,
        html.dark .text-secondary,
        html.dark [style*="color:#64748b"],
        html.dark [style*="color:#94a3b8"],
        html.dark [style*="color:#6b7280"],
        html.dark [style*="color:#9ca3af"],
        html.dark [style*="color:#718096"] { color: var(--text-muted) !important; }

        /* Dark text — common inline colors used throughout views */
        html.dark [style*="color:#1e293b"],
        html.dark [style*="color:#0f172a"],
        html.dark [style*="color:#111827"],
        html.dark [style*="color:#1f2937"],
        html.dark [style*="color:#374151"],
        html.dark [style*="color:#4b5563"],
        html.dark [style*="color:#334155"] { color: var(--text) !important; }

        /* Gray text */
        html.dark .text-gray-900,
        html.dark .text-gray-800,
        html.dark .text-gray-700 { color: var(--text) !important; }
        html.dark .text-gray-600,
        html.dark .text-gray-500 { color: var(--text-muted) !important; }

        /* Bootstrap text utilities */
        html.dark .text-dark { color: var(--text) !important; }

        /* White backgrounds used as card-like surfaces */
        html.dark [style*="background:#fff"],
        html.dark [style*="background: #fff"],
        html.dark [style*="background-color:#fff"],
        html.dark [style*="background:#ffffff"],
        html.dark [style*="background-color:#ffffff"] { background: var(--card-bg) !important; }

        html.dark [style*="background:#f8fafc"],
        html.dark [style*="background:#f1f5f9"],
        html.dark [style*="background:#f0f4fa"],
        html.dark [style*="background:#f9fafb"] { background: var(--surface-2) !important; }

        /* Border colors */
        html.dark [style*="border-color:#e2e8f0"],
        html.dark [style*="border-color:#e8edf5"],
        html.dark [style*="border:1px solid #e2e8f0"],
        html.dark [style*="border: 1px solid #e2e8f0"] { border-color: var(--border) !important; }

        /* fw-bold / fw-semibold headings inside cards */
        html.dark .fw-bold,
        html.dark .fw-semibold { color: var(--text); }

        /* Modal body text */
        html.dark .modal-body,
        html.dark .modal-body label,
        html.dark .modal-body p,
        html.dark .modal-body span,
        html.dark .modal-body div { color: var(--text); }
        html.dark .modal-title { color: var(--text); }
        html.dark .modal-header .d-flex span,
        html.dark .modal-header h6 { color: var(--text); }

        /* Alerts dark */
        html.dark .alert-success { background: rgba(34,197,94,.1);  color: #86efac; border-left-color: #22c55e; }
        html.dark .alert-danger  { background: rgba(239,68,68,.1);  color: #fca5a5; border-left-color: #ef4444; }
        html.dark .alert-warning { background: rgba(245,158,11,.1); color: #fcd34d; border-left-color: #f59e0b; }
        html.dark .alert-info    { background: rgba(59,130,246,.1); color: #93c5fd; border-left-color: #3b82f6; }

        /* border-bottom inline on card rows */
        html.dark [style*="border-color:#f8fafc"] { border-color: var(--border) !important; }

        /* Inline background on service/feature cards */
        html.dark [style*="background:#fff"][onmouseover] { background: var(--card-bg) !important; }
        html.dark [style*="border-color:#e2e8f0"] { border-color: var(--border) !important; }

        /* Select / option dark */
        html.dark select option { background: var(--surface); color: var(--text); }

        /* Tab nav */
        html.dark .nav-tabs { border-color: var(--border); }
        html.dark .nav-tabs .nav-link { color: var(--text-muted); }
        html.dark .nav-tabs .nav-link.active { color: var(--text); background: var(--card-bg); border-color: var(--border) var(--border) var(--card-bg); }
        html.dark .nav-tabs .nav-link:hover { color: var(--text); border-color: var(--border); }
        html.dark .tab-content { color: var(--text); }

        /* Input group text */
        html.dark .input-group-text { background: var(--surface-2); border-color: var(--border); color: var(--text-muted); }

        /* Inline style font-size spans that carry dark text color only */
        html.dark .card-body span[style*="color:#1e293b"],
        html.dark .card-body span[style*="color:#0f172a"],
        html.dark .card-body div[style*="color:#1e293b"],
        html.dark .card-body div[style*="color:#0f172a"],
        html.dark .card-body p[style*="color:#1e293b"],
        html.dark .card-body p[style*="color:#0f172a"] { color: var(--text) !important; }

        /* ════════════════════════════════
           TOAST NOTIFICATIONS
        ════════════════════════════════ */
        .toast-container {
            position: fixed; top: 1.25rem; right: 1.25rem;
            z-index: 9999; display: flex; flex-direction: column; gap: .6rem;
            pointer-events: none;
        }
        .app-toast {
            pointer-events: all;
            min-width: 300px; max-width: 420px;
            padding: .85rem 1.1rem;
            border-radius: var(--radius-sm);
            display: flex; align-items: flex-start; gap: .65rem;
            font-size: .84rem; font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,.14);
            animation: toastIn .25s ease;
            transition: opacity .4s ease, transform .4s ease;
        }
        .app-toast.hiding { opacity: 0; transform: translateX(24px); }
        .app-toast-success { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }
        .app-toast-error   { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }
        .app-toast-warning { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }
        .app-toast-info    { background: #eff6ff; color: #1e40af; border-left: 4px solid #3b82f6; }
        html.dark .app-toast-success { background: rgba(34,197,94,.12);  color: #86efac; }
        html.dark .app-toast-error   { background: rgba(239,68,68,.12);  color: #fca5a5; }
        html.dark .app-toast-warning { background: rgba(245,158,11,.12); color: #fcd34d; }
        html.dark .app-toast-info    { background: rgba(59,130,246,.12); color: #93c5fd; }
        .app-toast-close {
            margin-left: auto; flex-shrink: 0;
            background: none; border: none; cursor: pointer;
            color: currentColor; opacity: .5; font-size: .85rem; padding: 0 2px;
            line-height: 1;
        }
        .app-toast-close:hover { opacity: 1; }
        .app-toast-progress {
            position: absolute; bottom: 0; left: 0;
            height: 3px; border-radius: 0 0 0 var(--radius-sm);
            background: currentColor; opacity: .35;
            animation: toastProgress 4.5s linear forwards;
        }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(24px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes toastProgress {
            from { width: 100%; }
            to   { width: 0%; }
        }
        .pagination { gap: 3px; }
        .page-link {
            border-radius: var(--radius-sm) !important;
            border-color: var(--border); color: var(--text-muted);
            font-size: .8rem; padding: .35rem .65rem;
        }
        .page-link:hover { background: var(--blue-light); color: var(--blue); border-color: var(--blue-mid); }
        .page-item.active .page-link { background: var(--blue); border-color: var(--blue); }

        /* ════════════════════════════════
           SIDEBAR OVERLAY (mobile)
        ════════════════════════════════ */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 1039;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show { display: block; }

        /* ════════════════════════════════
           RESPONSIVE
        ════════════════════════════════ */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
        }

        /* ════════════════════════════════
           MISC UTILITIES
        ════════════════════════════════ */
        code {
            background: var(--blue-light); color: var(--blue);
            padding: .15rem .45rem; border-radius: 5px;
            font-size: .78rem; font-weight: 600;
        }
        .card-footer {
            background: var(--surface-2); border-top: 1px solid var(--border);
            border-radius: 0 0 var(--radius) var(--radius);
            padding: .75rem 1.35rem;
        }
        .empty-state {
            padding: 3.5rem 1rem; text-align: center; color: var(--text-muted);
        }
        .empty-state i { font-size: 2.5rem; opacity: .2; display: block; margin-bottom: .75rem; }
        .empty-state p { font-size: .84rem; margin: 0; }
    </style>
    @stack('styles')
</head>
<body>
@auth
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- ── Sidebar ── --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            @if(!empty($barangaySettings->logo))
            <div class="brand-icon" style="background:none;padding:0;overflow:hidden">
                <img src="{{ asset('storage/' . $barangaySettings->logo) }}"
                     alt="{{ $barangaySettings->barangay_name }}"
                     style="width:40px;height:40px;border-radius:10px;object-fit:cover;display:block"
                     onerror="this.parentElement.innerHTML='<i class=bi\ bi-building-fill style=font-size:1.15rem></i>'">
            </div>
            @else
            <div class="brand-icon"><i class="bi bi-building-fill"></i></div>
            @endif
            <div class="brand-text">
                <strong>{{ $barangaySettings->barangay_name ?? 'E-Barangay' }}</strong>
                <span>Digital Services Portal</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            @if(auth()->user()->isStaff())
                @include('components.sidebar-admin')
            @else
                @include('components.sidebar-resident')
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar" style="padding:0;overflow:hidden">
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="avatar"
                         style="width:34px;height:34px;border-radius:50%;object-fit:cover;display:block">
                </div>
                <div style="min-width:0;flex:1">
                    <div class="sidebar-user-name text-truncate">{{ Str::limit(auth()->user()->name, 18) }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->role?->display_name ?? 'Resident' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout" title="Sign Out">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Main wrapper ── --}}
    <div class="main-wrap">

        {{-- ── Topbar ── --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-hamburger d-lg-none" onclick="openSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <div class="topbar-page-title">@yield('title', 'Dashboard')</div>
                    <div class="topbar-breadcrumb">
                        <span>E-Barangay</span>
                        <i class="bi bi-chevron-right"></i>
                        <span>@yield('title', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <button class="topbar-icon-btn" id="themeToggle" title="Toggle dark mode" onclick="toggleTheme()">
                    <i class="bi bi-moon-fill" id="themeIcon"></i>
                </button>

                <a href="{{ route('home') }}" target="_blank" class="topbar-icon-btn" title="View Public Site">
                    <i class="bi bi-globe2"></i>
                </a>

                @php $unread = auth()->user()->receivedMessages()->whereNull('read_at')->count(); @endphp
                <a href="{{ auth()->user()->isStaff() ? route('admin.messages.index') : route('resident.messages.index') }}"
                   class="topbar-icon-btn" title="Messages">
                    <i class="bi bi-envelope"></i>
                    @if($unread > 0)<span class="dot"></span>@endif
                </a>

                <div class="dropdown">
                    <div class="topbar-user" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="topbar-user-avatar" style="padding:0;overflow:hidden">
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="avatar"
                             style="width:30px;height:30px;border-radius:50%;object-fit:cover;display:block">
                    </div>
                        <div class="d-none d-sm-block">
                            <div class="topbar-user-name">{{ Str::limit(auth()->user()->name, 16) }}</div>
                            <div class="topbar-user-role">{{ auth()->user()->role?->display_name ?? 'Resident' }}</div>
                        </div>
                        <i class="bi bi-chevron-down d-none d-sm-block" style="font-size:.6rem;color:#94a3b8;margin-left:.2rem"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end mt-1">
                        <li class="px-3 py-2">
                            <div style="font-weight:600;font-size:.85rem">{{ auth()->user()->name }}</div>
                            <div style="font-size:.73rem;color:var(--text-muted)">{{ auth()->user()->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- ── Toast container ── --}}
        <div class="toast-container" id="toastContainer"></div>

        {{-- ── Page content ── --}}
        <main class="page-content">
            @yield('content')
        </main>
    </div>

@else
    @yield('content')
@endauth

{{-- ── Resident Chatbot Bubble ── --}}
@auth
@if(!auth()->user()->isStaff())
<style>
#chatbot-bubble {
    position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9998;
}
#chatbot-toggle {
    width: 52px; height: 52px; border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #1a56db);
    border: none; color: #fff; font-size: 1.3rem;
    box-shadow: 0 6px 20px rgba(99,102,241,.45);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: transform .2s, box-shadow .2s;
}
#chatbot-toggle:hover { transform: scale(1.08); box-shadow: 0 8px 28px rgba(99,102,241,.55); }
#chatbot-window {
    display: none;
    position: fixed; bottom: 5.5rem; right: 1.5rem;
    width: 340px; max-height: 480px;
    background: var(--card-bg); border: 1px solid var(--border);
    border-radius: 16px; box-shadow: 0 12px 40px rgba(0,0,0,.18);
    flex-direction: column; z-index: 9997; overflow: hidden;
}
#chatbot-window.open { display: flex; }
#chatbot-header {
    background: linear-gradient(135deg, #6366f1, #1a56db);
    padding: .75rem 1rem;
    display: flex; align-items: center; gap: .6rem;
}
#chatbot-header span { color: #fff; font-weight: 700; font-size: .88rem; flex: 1; }
#chatbot-close { background: none; border: none; color: rgba(255,255,255,.7); font-size: 1rem; cursor: pointer; padding: 0; line-height: 1; }
#chatbot-close:hover { color: #fff; }
#chatbot-messages {
    flex: 1; overflow-y: auto; padding: .85rem;
    display: flex; flex-direction: column; gap: .55rem;
    font-size: .83rem;
}
#chatbot-messages::-webkit-scrollbar { width: 3px; }
#chatbot-messages::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
.cb-msg { max-width: 82%; padding: .5rem .75rem; border-radius: 12px; line-height: 1.5; word-break: break-word; }
.cb-msg.bot { background: var(--surface-2); color: var(--text); border-bottom-left-radius: 4px; align-self: flex-start; }
.cb-msg.user { background: linear-gradient(135deg,#6366f1,#1a56db); color: #fff; border-bottom-right-radius: 4px; align-self: flex-end; }
.cb-typing { display: flex; gap: 4px; align-items: center; padding: .5rem .75rem; background: var(--surface-2); border-radius: 12px; border-bottom-left-radius: 4px; align-self: flex-start; }
.cb-typing span { width: 6px; height: 6px; border-radius: 50%; background: var(--text-muted); animation: cbDot 1.2s infinite; }
.cb-typing span:nth-child(2) { animation-delay: .2s; }
.cb-typing span:nth-child(3) { animation-delay: .4s; }
@keyframes cbDot { 0%,80%,100%{transform:scale(.7);opacity:.4} 40%{transform:scale(1);opacity:1} }
#chatbot-form { display: flex; gap: .5rem; padding: .65rem .85rem; border-top: 1px solid var(--border); background: var(--card-bg); }
#chatbot-input {
    flex: 1; border: 1px solid var(--border); border-radius: 20px;
    padding: .42rem .9rem; font-size: .82rem;
    background: var(--input-bg); color: var(--text); outline: none;
}
#chatbot-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.12); }
#chatbot-send {
    width: 34px; height: 34px; border-radius: 50%;
    background: linear-gradient(135deg,#6366f1,#1a56db);
    border: none; color: #fff; font-size: .85rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0; transition: opacity .15s;
}
#chatbot-send:disabled { opacity: .5; cursor: not-allowed; }
</style>

<div id="chatbot-bubble">
    <button id="chatbot-toggle" onclick="toggleChatbot()" title="Ask the Barangay Assistant">
        <i class="bi bi-stars" id="chatbot-icon"></i>
    </button>
</div>

<div id="chatbot-window">
    <div id="chatbot-header">
        <div style="width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi bi-stars" style="font-size:.8rem"></i>
        </div>
        <span>Barangay Assistant</span>
        <button id="chatbot-close" onclick="toggleChatbot()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div id="chatbot-messages">
        <div class="cb-msg bot">👋 Hi! I'm your barangay assistant. I can:<br>• 📋 <b>Track your requests</b> & show their status<br>• 📅 Check your <b>appointments</b><br>• ❓ Answer <b>FAQs</b> about services & fees<br><br>What do you need help with?</div>
    </div>
    <form id="chatbot-form" onsubmit="sendChatMessage(event)">
        <input id="chatbot-input" type="text" placeholder="Type a message..." autocomplete="off" maxlength="500">
        <button id="chatbot-send" type="submit"><i class="bi bi-send-fill"></i></button>
    </form>
</div>

<script>
function toggleChatbot() {
    const win  = document.getElementById('chatbot-window');
    const icon = document.getElementById('chatbot-icon');
    const open = win.classList.toggle('open');
    icon.className = open ? 'bi bi-x-lg' : 'bi bi-stars';
    if (open) document.getElementById('chatbot-input').focus();
}

async function sendChatMessage(e) {
    e.preventDefault();
    const input  = document.getElementById('chatbot-input');
    const send   = document.getElementById('chatbot-send');
    const msgs   = document.getElementById('chatbot-messages');
    const text   = input.value.trim();
    if (!text) return;

    // User bubble
    msgs.innerHTML += `<div class="cb-msg user">${escHtml(text)}</div>`;
    input.value = '';
    send.disabled = true;
    scrollChat();

    // Typing indicator
    const typing = document.createElement('div');
    typing.className = 'cb-typing';
    typing.innerHTML = '<span></span><span></span><span></span>';
    msgs.appendChild(typing);
    scrollChat();

    try {
        const res  = await fetch('{{ route('chatbot.reply') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ message: text }),
        });
        const data = await res.json();
        typing.remove();
        msgs.innerHTML += `<div class="cb-msg bot">${escHtml(data.reply ?? 'Sorry, I could not process that.')}</div>`;
    } catch {
        typing.remove();
        msgs.innerHTML += `<div class="cb-msg bot">⚠️ Something went wrong. Please try again.</div>`;
    } finally {
        send.disabled = false;
        scrollChat();
        input.focus();
    }
}

function scrollChat() {
    const msgs = document.getElementById('chatbot-messages');
    msgs.scrollTop = msgs.scrollHeight;
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>
@endif
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}
function toggleTheme() {
    const html = document.getElementById('htmlRoot');
    const dark = html.classList.toggle('dark');
    localStorage.setItem('theme', dark ? 'dark' : 'light');
    updateThemeIcon(dark);
}
function updateThemeIcon(dark) {
    const icon = document.getElementById('themeIcon');
    if (!icon) return;
    icon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
}

// ── Toast system ─────────────────────────────────────────
const TOAST_ICONS = {
    success: 'bi-check-circle-fill',
    error:   'bi-exclamation-circle-fill',
    warning: 'bi-exclamation-triangle-fill',
    info:    'bi-info-circle-fill',
};

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `app-toast app-toast-${type}`;
    toast.style.position = 'relative'; toast.style.overflow = 'hidden';
    toast.innerHTML = `
        <i class="bi ${TOAST_ICONS[type] ?? TOAST_ICONS.info}" style="flex-shrink:0;margin-top:1px"></i>
        <div style="flex:1;min-width:0">${message}</div>
        <button class="app-toast-close" onclick="dismissToast(this.closest('.app-toast'))">
            <i class="bi bi-x-lg"></i>
        </button>
        <div class="app-toast-progress"></div>
    `;
    container.appendChild(toast);

    // Auto-dismiss after 4.5 s
    const timer = setTimeout(() => dismissToast(toast), 4500);
    toast._timer = timer;
}

function dismissToast(toast) {
    if (!toast) return;
    clearTimeout(toast._timer);
    toast.classList.add('hiding');
    setTimeout(() => toast.remove(), 420);
}

// Sync icon on load + fire session toasts
document.addEventListener('DOMContentLoaded', function() {
    updateThemeIcon(document.getElementById('htmlRoot').classList.contains('dark'));

    @if(session('success'))
    showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
    showToast(@json(session('error')), 'error');
    @endif
    @if(session('warning'))
    showToast(@json(session('warning')), 'warning');
    @endif
    @if(session('info'))
    showToast(@json(session('info')), 'info');
    @endif
});
</script>
@stack('scripts')
</body>
</html>
