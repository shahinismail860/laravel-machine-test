<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TaskAI') }} — @yield('title', 'Dashboard')</title>
    <meta name="description" content="AI-powered task management system built with Laravel, Repository Pattern, and AI integration.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-primary: #111827;
            --bg-secondary: #1f2937;
            --bg-card: #ffffff;
            --text-primary: #111827;
            --text-muted: #6b7280;
            --accent-blue: #4f7bff;
            --accent-blue-dark: #3b63e8;
            --priority-high: #ef4444;
            --priority-medium: #f97316;
            --priority-low: #6b7280;
            --status-inprogress: #4f7bff;
            --border: #e5e7eb;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
            gap: 24px;
            padding: 24px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ─── Main Content ─── */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .btn-primary {
            background: var(--accent-blue);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover { background: var(--accent-blue-dark); transform: translateY(-1px); }

        .btn-secondary {
            background: #f3f4f6;
            color: var(--text-primary);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }
        .btn-secondary:hover { background: #e5e7eb; }

        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-danger:hover { background: #fecaca; }

        /* ─── Filter Bar ─── */
        .filter-bar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .filter-bar input,
        .filter-bar select {
            background: #1e2a3a;
            border: 1px solid #2d3d52;
            border-radius: 10px;
            color: #d1d5db;
            padding: 10px 16px;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        .filter-bar input { min-width: 220px; }
        .filter-bar input:focus,
        .filter-bar select:focus { border-color: var(--accent-blue); }
        .filter-bar input::placeholder { color: #6b7280; }

        .filter-label {
            color: #9ca3af;
            font-size: 0.8rem;
            margin-top: 6px;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            width: var(--sidebar-width);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .sidebar-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
        }

        .sidebar-user {
            padding: 20px;
        }

        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f7bff 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: white;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        .sidebar-nav {
            border-top: 1px solid #f3f4f6;
        }

        .nav-group-label {
            padding: 14px 20px 4px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
        }

        .nav-item {
            display: block;
            padding: 11px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
            text-decoration: none;
            transition: background 0.15s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover { background: #f9fafb; }

        .nav-item.active {
            background: #eff6ff;
            border-left-color: var(--accent-blue);
            color: var(--accent-blue);
            font-weight: 600;
        }

        .nav-item-sub {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-left: 4px;
        }

        .nav-item-logout {
            color: #ef4444;
        }

        /* ─── Metrics Widget ─── */
        .metrics-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
        }

        .metrics-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 16px;
        }

        .metrics-circles {
            display: flex;
            justify-content: space-around;
            margin-bottom: 8px;
        }

        .metric-circle {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .metric-donut {
            position: relative;
            width: 60px;
            height: 60px;
        }

        .metric-donut svg {
            transform: rotate(-90deg);
        }

        .metric-donut .track { fill: none; stroke: #f3f4f6; stroke-width: 6; }
        .metric-donut .progress { fill: none; stroke-width: 6; stroke-linecap: round; transition: stroke-dashoffset 0.6s ease; }

        .metric-donut-label {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .metric-label {
            font-size: 0.65rem;
            color: #9ca3af;
            text-align: center;
        }

        .chart-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 16px 0 10px;
        }

        /* ─── Flash Messages ─── */
        .flash-success, .flash-error {
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .flash-success { background: #d1fae5; color: #065f46; }
        .flash-error { background: #fee2e2; color: #991b1b; }

        /* ─── Card ─── */
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #f3f4f6;
        }

        /* ─── Priority Badges ─── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .badge-high { background: #fee2e2; color: #dc2626; }
        .badge-medium { background: #fff7ed; color: #ea580c; }
        .badge-low { background: #f3f4f6; color: #6b7280; }
        .badge-pending { background: #fef9c3; color: #854d0e; }
        .badge-in-progress { background: #eff6ff; color: #1d4ed8; }
        .badge-completed { background: #d1fae5; color: #065f46; }

        /* ─── Status Dot ─── */
        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-dot::before {
            content: '';
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .status-dot.in-progress::before { background: var(--accent-blue); }
        .status-dot.pending::before { background: #f59e0b; }
        .status-dot.completed::before { background: #10b981; }

        @media (max-width: 900px) {
            .app-wrapper { flex-direction: column-reverse; }
            .sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; }
            .sidebar-card { flex: 1 1 280px; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- ─── Main Content ─── -->
        <div class="main-content">
            @if(session('success'))
                <div class="flash-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-error">❌ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>

        <!-- ─── Right Sidebar ─── -->
        <aside class="sidebar">
            <!-- User Profile + Nav -->
            <div class="sidebar-card">
                <div class="sidebar-user">
                    <div class="sidebar-user-info">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <div class="nav-group-label">Navigation</div>
                    <a href="{{ route('tasks.index') }}"
                       class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        Tasks
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('tasks.create') }}"
                           class="nav-item" style="padding-left:30px; font-size:0.82rem; color:#6b7280;">
                            + New Task
                        </a>
                        <a href="{{ route('profile.edit') }}" class="nav-item">
                            Users <span class="nav-item-sub">(Admin only)</span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-item nav-item-logout"
                            style="width:100%; text-align:left; background:none; border:none; cursor:pointer; font-family:inherit; font-size:0.9rem; font-weight:500;">
                            Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Analytics Widget -->
            @isset($metrics)
            <div class="metrics-card">
                <div class="metrics-title">Monthly Task Completion</div>
                <div class="metrics-circles">
                    <!-- Total Tasks Donut -->
                    <div class="metric-circle">
                        <div class="metric-donut">
                            <svg viewBox="0 0 60 60" width="60" height="60">
                                <circle class="track" cx="30" cy="30" r="24"/>
                                <circle class="progress" cx="30" cy="30" r="24"
                                    stroke="#4f7bff"
                                    stroke-dasharray="{{ $metrics['total'] > 0 ? 150 : 0 }} 150"/>
                            </svg>
                            <div class="metric-donut-label">{{ $metrics['total'] }}</div>
                        </div>
                        <div class="metric-label">Total Tasks</div>
                    </div>
                    <!-- Completed Donut -->
                    <div class="metric-circle">
                        <div class="metric-donut">
                            <svg viewBox="0 0 60 60" width="60" height="60">
                                <circle class="track" cx="30" cy="30" r="24"/>
                                <circle class="progress" cx="30" cy="30" r="24"
                                    stroke="#10b981"
                                    stroke-dasharray="{{ $metrics['total'] > 0 ? round(($metrics['completed'] / $metrics['total']) * 150) : 0 }} 150"/>
                            </svg>
                            <div class="metric-donut-label">{{ $metrics['completed'] }}</div>
                        </div>
                        <div class="metric-label">Completed</div>
                    </div>
                    <!-- Pending Donut -->
                    <div class="metric-circle">
                        <div class="metric-donut">
                            <svg viewBox="0 0 60 60" width="60" height="60">
                                <circle class="track" cx="30" cy="30" r="24"/>
                                <circle class="progress" cx="30" cy="30" r="24"
                                    stroke="#f59e0b"
                                    stroke-dasharray="{{ $metrics['total'] > 0 ? round(($metrics['pending'] / $metrics['total']) * 150) : 0 }} 150"/>
                            </svg>
                            <div class="metric-donut-label">{{ $metrics['pending'] }}</div>
                        </div>
                        <div class="metric-label">Pending</div>
                    </div>
                </div>

                <div class="chart-title">Monthly Task Completion</div>
                <canvas id="sidebarChart" height="120"></canvas>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('sidebarChart');
                        if (ctx) {
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: @json(array_keys($metrics['monthly_completion'])),
                                    datasets: [{
                                        data: @json(array_values($metrics['monthly_completion'])),
                                        backgroundColor: '#4f7bff',
                                        borderRadius: 6,
                                        borderSkipped: false,
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: { legend: { display: false } },
                                    scales: {
                                        y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af', font: { size: 10 } } },
                                        x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 10 } } }
                                    }
                                }
                            });
                        }
                    });
                </script>
            </div>
            @endisset

            @yield('sidebar-extra')
        </aside>
    </div>
</body>
</html>
