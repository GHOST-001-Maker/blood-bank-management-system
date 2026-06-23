<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — LifeBank Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        :root {
            --lb-red:        #C62828;
            --lb-red-dark:   #B71C1C;
            --lb-red-deep:   #7F0000;
            --lb-red-light:  #FFEBEE;
            --lb-gradient:   linear-gradient(135deg, #C62828 0%, #E53935 100%);
            --lb-sidebar-bg: #1A0A0A;
            --lb-sidebar-w:  248px;
        }
        body { background: #F0F2F5; margin: 0; color: #1C1C1E; }

        /* ── Sidebar ── */
        .lb-sidebar {
            width: var(--lb-sidebar-w);
            min-height: 100vh;
            background: var(--lb-sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }
        .lb-sidebar .brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .lb-sidebar .brand-name { font-size: 1.2rem; font-weight: 800; color: #fff; letter-spacing: -.3px; }
        .lb-sidebar .brand-sub  { font-size: .68rem; color: rgba(255,255,255,.4); font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
        .lb-sidebar .nav-section {
            font-size: .62rem; font-weight: 700; color: rgba(255,255,255,.3);
            text-transform: uppercase; letter-spacing: 1.5px;
            padding: 18px 20px 6px;
        }
        .lb-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,.6);
            font-weight: 500;
            font-size: .85rem;
            border-radius: 0;
            transition: all .15s;
            border-left: 3px solid transparent;
            margin: 1px 0;
        }
        .lb-sidebar .nav-link i { font-size: 1rem; width: 18px; flex-shrink: 0; }
        .lb-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.06); border-left-color: rgba(255,255,255,.3); }
        .lb-sidebar .nav-link.active { color: #fff; background: rgba(198,40,40,.25); border-left-color: var(--lb-red); font-weight: 600; }
        .lb-sidebar .nav-badge {
            margin-left: auto;
            background: var(--lb-red);
            color: #fff;
            border-radius: 10px;
            padding: 1px 7px;
            font-size: .65rem;
            font-weight: 700;
        }
        .lb-sidebar .sidebar-footer {
            margin-top: auto;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ── Main ── */
        .lb-main { margin-left: var(--lb-sidebar-w); padding: 20px; min-height: 100vh; }

        /* ── Topbar ── */
        .lb-topbar {
            background: #fff;
            border-radius: 8px;
            padding: 14px 20px;
            margin-bottom: 20px;
            border: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .lb-topbar h5 { font-weight: 700; margin: 0; color: #111; font-size: 1rem; }

        /* ── Cards ── */
        .rf-card, .lb-card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
            overflow: hidden;
        }

        /* ── Stat cards ── */
        .lb-stat-card {
            border-radius: 10px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .lb-stat-card::after {
            content: '';
            position: absolute;
            right: -12px; top: -12px;
            width: 70px; height: 70px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
        }
        .lb-stat-card .stat-num   { font-size: 2rem; font-weight: 800; line-height: 1; }
        .lb-stat-card .stat-label { font-size: .75rem; opacity: .85; margin-top: 4px; font-weight: 500; }
        .lb-stat-card .stat-icon  { font-size: 1.8rem; opacity: .25; position: absolute; right: 18px; bottom: 14px; }

        /* ── Blood badge ── */
        .blood-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--lb-gradient);
            color: #fff;
            font-weight: 800;
            font-size: .75rem;
            box-shadow: 0 2px 8px rgba(198,40,40,.3);
            flex-shrink: 0;
            letter-spacing: -.5px;
        }
        .blood-badge-sm { width: 28px; height: 28px; font-size: .62rem; }
        .blood-badge-lg { width: 56px; height: 56px; font-size: .95rem; }

        /* ── Avatar ── */
        .rf-avatar, .lb-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #FFEBEE;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--lb-red);
            font-weight: 700;
            font-size: .82rem;
            flex-shrink: 0;
        }

        /* ── Status ── */
        .status-pending  { background: #FFF8E1; color: #F57F17; border-radius: 4px; padding: 3px 10px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; display: inline-block; }
        .status-approved { background: #E8F5E9; color: #2E7D32; border-radius: 4px; padding: 3px 10px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; display: inline-block; }
        .status-fulfilled{ background: #E3F2FD; color: #1565C0; border-radius: 4px; padding: 3px 10px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; display: inline-block; }
        .status-rejected { background: #F5F5F5; color: #757575; border-radius: 4px; padding: 3px 10px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; display: inline-block; }

        /* ── Urgency ── */
        .urgency-critical { color: #B71C1C; font-weight: 700; font-size: .8rem; }
        .urgency-urgent   { color: #E65100; font-weight: 600; font-size: .8rem; }
        .urgency-normal   { color: #2E7D32; font-weight: 500; font-size: .8rem; }

        /* ── Buttons ── */
        .btn-rf, .btn-lb {
            background: var(--lb-gradient);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: .83rem;
            transition: all .2s;
            box-shadow: 0 2px 8px rgba(198,40,40,.25);
        }
        .btn-rf:hover, .btn-lb:hover { background: linear-gradient(135deg,#B71C1C,#C62828); color: #fff; transform: translateY(-1px); }
        .btn-rf-sm, .btn-lb-sm { padding: 5px 13px; font-size: .76rem; }
        .btn-rf-outline, .btn-lb-outline {
            background: transparent;
            color: var(--lb-red);
            border: 1.5px solid var(--lb-red);
            border-radius: 6px;
            padding: 6px 18px;
            font-weight: 600;
            font-size: .83rem;
            transition: all .2s;
        }
        .btn-rf-outline:hover, .btn-lb-outline:hover { background: var(--lb-red); color: #fff; }
        .btn-rf-outline-sm, .btn-lb-outline-sm { padding: 4px 11px; font-size: .76rem; }

        /* ── Table ── */
        .rf-table { border-collapse: collapse; width: 100%; }
        .rf-table thead th {
            background: #FAFAFA;
            color: #6B7280;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 11px 14px;
            border-bottom: 1px solid #E5E7EB;
            border-top: 1px solid #E5E7EB;
        }
        .rf-table tbody td { padding: 13px 14px; border-bottom: 1px solid #F3F4F6; font-size: .85rem; vertical-align: middle; }
        .rf-table tbody tr:hover td { background: #FAFAFA; }
        .rf-table tbody tr:last-child td { border-bottom: none; }

        /* ── Form ── */
        .rf-input, .lb-input {
            border: 1.5px solid #E5E7EB;
            border-radius: 6px;
            padding: 9px 13px;
            font-size: .85rem;
            background: #fff;
            transition: border-color .2s;
        }
        .rf-input:focus, .lb-input:focus { border-color: var(--lb-red); box-shadow: 0 0 0 3px rgba(198,40,40,.08); outline: none; }
        .rf-label, .lb-label { font-weight: 600; font-size: .8rem; color: #374151; margin-bottom: 5px; display: block; }

        /* ── Progress ── */
        .rf-progress, .lb-progress { height: 7px; border-radius: 4px; background: #F3F4F6; overflow: hidden; }
        .rf-progress-bar, .lb-progress-bar { height: 100%; border-radius: 4px; background: var(--lb-gradient); }

        /* ── Alerts ── */
        .rf-alert-success, .lb-alert-success { background: #E8F5E9; border-left: 4px solid #2E7D32; border-radius: 6px; color: #1B5E20; padding: 12px 16px; }
        .rf-alert-danger,  .lb-alert-danger  { background: #FFEBEE; border-left: 4px solid #C62828; border-radius: 6px; color: #7F0000; padding: 12px 16px; }
        .rf-alert-warning, .lb-alert-warning { background: #FFF8E1; border-left: 4px solid #F57F17; border-radius: 6px; color: #E65100; padding: 12px 16px; }
        .rf-alert-info,    .lb-alert-info    { background: #E3F2FD; border-left: 4px solid #1565C0; border-radius: 6px; color: #0D47A1; padding: 12px 16px; }

        /* ── Utility ── */
        .fw-500 { font-weight: 500; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .fw-800 { font-weight: 800; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="lb-sidebar">
        <div class="brand">
            <div class="d-flex align-items-center gap-2">
                <svg width="30" height="30" viewBox="0 0 24 24">
                    <path d="M12 2C12 2 4 9.5 4 14.5C4 18.64 7.58 22 12 22C16.42 22 20 18.64 20 14.5C20 9.5 12 2 12 2Z" fill="#C62828"/>
                    <path d="M12 9L12 17M9 13L15 13" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div>
                    <div class="brand-name">LifeBank</div>
                    <div class="brand-sub">Admin Console</div>
                </div>
            </div>
        </div>

        <nav class="flex-grow-1 pt-2">
            <div class="nav-section">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="nav-section">Operations</div>
            <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-pulse-fill"></i> Blood Requests
            </a>
            <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <i class="bi bi-droplet-fill"></i> Blood Inventory
            </a>

            <div class="nav-section">Administration</div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Users
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div style="width:34px;height:34px;border-radius:50%;background:var(--lb-red);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:.82rem;font-weight:600;color:#fff">{{ Auth::user()->name }}</div>
                    <div style="font-size:.68rem;color:rgba(255,255,255,.4)">Administrator</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-rf-outline w-100" style="font-size:.78rem;padding:7px;color:rgba(255,255,255,.6);border-color:rgba(255,255,255,.2)">
                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                </button>
            </form>
        </div>
    </div>

    <!-- Main content -->
    <div class="lb-main">
        <div class="lb-topbar">
            <div>
                <h5>@yield('page-title', 'Dashboard')</h5>
                <div style="font-size:.72rem;color:#9CA3AF;margin-top:1px">LifeBank Blood Center — Admin</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div style="text-align:right">
                    <div style="font-size:.82rem;font-weight:600;color:#374151">{{ now()->format('D, M d Y') }}</div>
                    <div style="font-size:.7rem;color:#9CA3AF">{{ now()->format('H:i') }}</div>
                </div>
                <div style="width:36px;height:36px;border-radius:50%;background:var(--lb-red);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="lb-alert-success d-flex align-items-center gap-2 mb-4 alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="lb-alert-danger d-flex align-items-center gap-2 mb-4 alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
