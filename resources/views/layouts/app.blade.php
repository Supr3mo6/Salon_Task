<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Salon') }} - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1a1a2e;
            --sidebar-hover: #16213e;
            --sidebar-active: #e91e8c;
            --sidebar-width: 240px;
            --topbar-height: 64px;
            --primary: #e91e8c;
            --primary-dark: #c2185b;
            --primary-light: #fce4ec;
            --bg: #f5f6fa;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #94a3b8;
            --border: #e8ecf0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 200;
            box-shadow: 4px 0 20px rgba(0,0,0,.15);
        }

        .sidebar-brand {
            padding: 1.5rem 1.4rem 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-brand .brand-logo {
            width: 38px; height: 38px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }
        .sidebar-brand .brand-sub {
            font-size: .7rem;
            color: rgba(255,255,255,.4);
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .sidebar-nav { padding: 1rem .75rem; flex: 1; }

        .nav-section-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: .5rem .75rem .3rem;
            margin-top: .5rem;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: rgba(255,255,255,.55);
            padding: .65rem .85rem;
            border-radius: 10px;
            margin-bottom: 2px;
            font-size: .875rem;
            font-weight: 500;
            transition: all .2s ease;
            text-decoration: none;
        }
        .sidebar .nav-link .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            background: rgba(255,255,255,.05);
            transition: all .2s ease;
            flex-shrink: 0;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.07);
        }
        .sidebar .nav-link:hover .nav-icon {
            background: rgba(255,255,255,.12);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(233,30,140,.15);
        }
        .sidebar .nav-link.active .nav-icon {
            background: var(--primary);
            color: #fff;
        }

        .sidebar-footer {
            padding: 1rem .75rem 1.2rem;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-footer .user-info {
            display: flex; align-items: center; gap: .75rem;
            padding: .5rem .75rem;
            border-radius: 10px;
            background: rgba(255,255,255,.05);
            margin-bottom: .75rem;
        }
        .sidebar-footer .user-avatar {
            width: 34px; height: 34px;
            background: var(--primary);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; color: #fff; font-weight: 600;
            flex-shrink: 0;
        }
        .sidebar-footer .user-name {
            font-size: .82rem; font-weight: 600; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .sidebar-footer .user-role {
            font-size: .7rem; color: rgba(255,255,255,.35);
        }
        .btn-logout {
            width: 100%;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.6);
            border-radius: 8px;
            padding: .45rem;
            font-size: .82rem;
            transition: all .2s;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: rgba(233,30,140,.2);
            border-color: var(--primary);
            color: #fff;
        }

        /* ── Topbar ── */
        .topbar {
            height: var(--topbar-height);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            margin-left: var(--sidebar-width);
            position: sticky;
            top: 0; z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
        }
        .topbar .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-main);
        }
        .topbar .topbar-right {
            display: flex; align-items: center; gap: 1rem;
        }
        .topbar .topbar-badge {
            width: 36px; height: 36px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-size: 1rem;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem 2.2rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ── Cards ── */
        .card {
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
            background: var(--card-bg);
        }
        .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            border-radius: 14px 14px 0 0 !important;
            padding: 1rem 1.4rem;
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.4rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,.08);
        }
        .stat-card .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
        }
        .stat-card .stat-label {
            font-size: .78rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        /* ── Buttons ── */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .btn { border-radius: 8px; font-weight: 500; }

        /* ── Table ── */
        .table {
            font-size: .875rem;
        }
        .table thead th {
            font-size: .72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--text-muted);
            background: #fafbfc;
            border-bottom: 1px solid var(--border);
            padding: .85rem 1rem;
        }
        .table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }
        .table-hover tbody tr:hover {
            background-color: #fafbff;
        }

        /* ── Badges ── */
        .badge {
            font-weight: 500;
            font-size: .75rem;
            padding: .35em .7em;
            border-radius: 6px;
        }

        /* ── Form Controls ── */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border);
            font-size: .875rem;
            padding: .55rem .85rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(233,30,140,.1);
        }
        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: .4rem;
        }

        /* ── Alerts ── */
        .alert {
            border-radius: 10px;
            border: none;
            font-size: .875rem;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e;
        }
        .alert-danger {
            background: #fff1f2;
            color: #9f1239;
            border-left: 4px solid #f43f5e;
        }

        /* ── Pagination ── */
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            border: 1px solid var(--border);
            color: var(--primary);
            font-size: .82rem;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <div class="brand-logo"><i class="bi bi-scissors"></i></div>
        <div>
            <div class="brand-name">Salon Manager</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-grid-1x2"></i></span>
            Dashboard
        </a>
        <a href="{{ route('services.index') }}"
           class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-stars"></i></span>
            Services
        </a>
        <a href="{{ route('appointments.index') }}"
           class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calendar-check"></i></span>
            Appointments
        </a>
        <a href="{{ route('payments.index') }}"
           class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-credit-card"></i></span>
            Payments
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left me-1"></i>Sign Out
            </button>
        </form>
    </div>
</div>

{{-- Topbar --}}
<div class="topbar">
    <div class="page-title">
        <i class="bi bi-chevron-right me-1 text-muted" style="font-size:.75rem;"></i>
        @yield('title', 'Dashboard')
    </div>
    <div class="topbar-right">
        <div class="topbar-badge">
            <i class="bi bi-bell"></i>
        </div>
        <div class="topbar-badge">
            <i class="bi bi-person"></i>
        </div>
    </div>
</div>

{{-- Main --}}
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
