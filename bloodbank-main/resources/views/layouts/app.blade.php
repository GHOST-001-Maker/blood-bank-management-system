<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LifeBank') — LifeBank Blood Center</title>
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
            --lb-red-mid:    #EF9A9A;
            --lb-gradient:   linear-gradient(135deg, #C62828 0%, #E53935 100%);
            --lb-bg:         #F5F5F5;
            --lb-white:      #FFFFFF;
            --lb-text:       #1C1C1E;
            --lb-muted:      #6B7280;
            --lb-border:     #E5E7EB;
        }
        body { background: var(--lb-bg); min-height: 100vh; color: var(--lb-text); }

        /* ── Navbar ── */
        .lb-navbar {
            background: var(--lb-red-dark);
            padding: 0;
            box-shadow: 0 2px 12px rgba(0,0,0,.25);
        }
        .lb-navbar .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: #fff !important;
            letter-spacing: -.3px;
            padding: 14px 0;
        }
        .lb-navbar .nav-link { color: rgba(255,255,255,.8) !important; font-weight: 500; font-size: .9rem; padding: 14px 16px !important; transition: color .2s; }
        .lb-navbar .nav-link:hover { color: #fff !important; }
        .lb-navbar .navbar-toggler { border-color: rgba(255,255,255,.3); }
        .lb-navbar .navbar-toggler-icon { filter: invert(1); }

        /* ── Buttons ── */
        .btn-lb {
            background: var(--lb-gradient);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 24px;
            font-weight: 600;
            font-size: .9rem;
            transition: all .2s;
            box-shadow: 0 2px 8px rgba(198,40,40,.35);
        }
        .btn-lb:hover { background: linear-gradient(135deg,#B71C1C,#C62828); color: #fff; box-shadow: 0 4px 14px rgba(198,40,40,.45); transform: translateY(-1px); }
        .btn-lb-outline {
            background: transparent;
            color: var(--lb-red);
            border: 2px solid var(--lb-red);
            border-radius: 6px;
            padding: 8px 22px;
            font-weight: 600;
            font-size: .9rem;
            transition: all .2s;
        }
        .btn-lb-outline:hover { background: var(--lb-red); color: #fff; }
        .btn-lb-white {
            background: #fff;
            color: var(--lb-red-dark);
            border: none;
            border-radius: 6px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: .9rem;
            transition: all .2s;
        }
        .btn-lb-white:hover { background: #f5f5f5; color: var(--lb-red-dark); }
        .btn-sm-lb { padding: 6px 16px; font-size: .8rem; }

        /* ── Cards ── */
        .lb-card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid var(--lb-border);
            box-shadow: 0 1px 6px rgba(0,0,0,.06);
            overflow: hidden;
        }

        /* ── Blood type badge ── */
        .blood-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px; height: 42px;
            border-radius: 50%;
            background: var(--lb-gradient);
            color: #fff;
            font-weight: 800;
            font-size: .8rem;
            box-shadow: 0 2px 8px rgba(198,40,40,.3);
            flex-shrink: 0;
            letter-spacing: -.5px;
        }
        .blood-badge-sm { width: 30px; height: 30px; font-size: .65rem; }
        .blood-badge-lg { width: 58px; height: 58px; font-size: 1rem; }

        /* ── Avatar ── */
        .lb-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--lb-red-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--lb-red);
            font-weight: 700;
            font-size: .85rem;
            flex-shrink: 0;
        }

        /* ── Status badges ── */
        .status-pending  { background: #FFF8E1; color: #F57F17; border-radius: 4px; padding: 3px 10px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
        .status-approved { background: #E8F5E9; color: #2E7D32; border-radius: 4px; padding: 3px 10px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
        .status-fulfilled{ background: #E3F2FD; color: #1565C0; border-radius: 4px; padding: 3px 10px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
        .status-rejected { background: #FAFAFA; color: #9E9E9E; border-radius: 4px; padding: 3px 10px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }

        /* ── Urgency ── */
        .urgency-critical { color: #B71C1C; font-weight: 700; font-size: .82rem; }
        .urgency-urgent   { color: #E65100; font-weight: 600; font-size: .82rem; }
        .urgency-normal   { color: #2E7D32; font-weight: 500; font-size: .82rem; }

        /* ── Form controls ── */
        .lb-input {
            border: 1.5px solid var(--lb-border);
            border-radius: 6px;
            padding: 10px 14px;
            font-size: .9rem;
            transition: border-color .2s;
            background: #fff;
        }
        .lb-input:focus { border-color: var(--lb-red); box-shadow: 0 0 0 3px rgba(198,40,40,.1); outline: none; }
        .lb-label { font-weight: 600; font-size: .82rem; color: #374151; margin-bottom: 5px; display: block; }

        /* ── Progress ── */
        .lb-progress { height: 8px; border-radius: 4px; background: #F3F4F6; overflow: hidden; }
        .lb-progress-bar { height: 100%; border-radius: 4px; background: var(--lb-gradient); }

        /* ── Alerts ── */
        .lb-alert-success { background: #E8F5E9; border-left: 4px solid #2E7D32; border-radius: 6px; color: #1B5E20; padding: 12px 16px; }
        .lb-alert-danger  { background: #FFEBEE; border-left: 4px solid #C62828; border-radius: 6px; color: #7F0000; padding: 12px 16px; }
        .lb-alert-warning { background: #FFF8E1; border-left: 4px solid #F57F17; border-radius: 6px; color: #E65100; padding: 12px 16px; }
        .lb-alert-info    { background: #E3F2FD; border-left: 4px solid #1565C0; border-radius: 6px; color: #0D47A1; padding: 12px 16px; }

        /* ── Dropdown ── */
        .dropdown-menu { border: 1px solid var(--lb-border); border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,.12); }
        .dropdown-item { font-size: .88rem; padding: 9px 16px; }
        .dropdown-item:hover { background: var(--lb-red-light); color: var(--lb-red); }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--lb-red-mid); border-radius: 10px; }

        /* ── Utility ── */
        .fw-500 { font-weight: 500; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .fw-800 { font-weight: 800; }
        .text-red { color: var(--lb-red); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="lb-navbar navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <svg width="26" height="26" viewBox="0 0 24 24">
                    <path d="M12 2C12 2 4 9.5 4 14.5C4 18.64 7.58 22 12 22C16.42 22 20 18.64 20 14.5C20 9.5 12 2 12 2Z" fill="#fff"/>
                    <path d="M12 9L12 17M9 13L15 13" stroke="#C62828" stroke-width="2" stroke-linecap="round"/>
                </svg>
                LifeBank
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                <div class="lb-avatar" style="background:rgba(255,255,255,.2);color:#fff;width:32px;height:32px;font-size:.78rem">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                @elseif(Auth::user()->isDonor())
                                    <li><a class="dropdown-item" href="{{ route('donor.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('donor.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                @elseif(Auth::user()->isReceiver())
                                    <li><a class="dropdown-item" href="{{ route('receiver.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign In</a></li>
                        <li class="nav-item ms-2">
                            <a class="btn-lb-white btn-sm-lb" href="{{ route('register') }}" style="border-radius:6px;padding:8px 18px;font-weight:700;font-size:.85rem;text-decoration:none;color:#B71C1C">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-3">
            <div class="lb-alert-success d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="lb-alert-danger d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
