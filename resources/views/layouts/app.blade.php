<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Salon') }} - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #0f766e;
            --primary-light: #ccfbf1;
            --accent: #134e4a;
        }
        body { background-color: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background-color: var(--primary-dark);
            width: 230px;
            position: fixed;
            top: 0; left: 0;
        }
        .sidebar .brand {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            padding: 1.3rem 1.2rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            letter-spacing: .3px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: .6rem 1.2rem;
            border-radius: 8px;
            margin: 2px 8px;
            font-size: .92rem;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.12); color: #fff; }
        .sidebar .nav-link.active { background: rgba(255,255,255,0.2); color: #fff; font-weight: 600; }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 2rem;
            margin-left: 230px;
            position: sticky;
            top: 0; z-index: 100;
        }

        /* Main */
        .main-content { margin-left: 230px; padding: 1.8rem 2rem; }

        /* Cards */
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); border-radius: 10px; }
        .card-header { border-bottom: 1px solid #f1f5f9; }

        /* Stat cards */
        .stat-card { background: #fff; border-radius: 10px; padding: 1.3rem 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-value { font-size: 1.7rem; font-weight: 700; color: #1e293b; }
        .stat-card .stat-label { font-size: .8rem; color: #64748b; }

        /* Buttons */
        .btn-primary { background-color: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background-color: var(--primary); border-color: var(--primary); }

        /* Table */
        .table thead th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #64748b; }
        .table-hover tbody tr:hover { background-color: #f8fafc; }

        /* Badges */
        .badge { font-weight: 500; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-scissors me-2"></i>Salon Manager</div>
    <nav class="nav flex-column mt-2">
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="{{ route('services.index') }}"
           class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <i class="bi bi-stars me-2"></i>Services
        </a>
        <a href="{{ route('appointments.index') }}"
           class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check me-2"></i>Appointments
        </a>
        <a href="{{ route('payments.index') }}"
           class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card me-2"></i>Payments
        </a>
    </nav>
    <div class="mt-auto p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i>Logout
            </button>
        </form>
    </div>
</div>

{{-- Topbar --}}
<div class="topbar d-flex align-items-center justify-content-between">
    <h6 class="mb-0 text-muted">@yield('title', 'Dashboard')</h6>
    <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}</span>
</div>

{{-- Main --}}
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
