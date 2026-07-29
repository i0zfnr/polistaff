<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'PoliBest' }}</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#38BDF8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sky-primary: #38BDF8;
            --sky-primary-dark: #0284C7;
            --sky-secondary: #E0F2FE;
            --sky-bg: #F8FAFC;
            --sky-text: #334155;
            --sky-muted: #64748B;
            --sky-border: #E2E8F0;
        }

        body {
            background: var(--sky-bg);
            color: var(--sky-text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        a { color: var(--sky-primary-dark); text-decoration: none; }
        a:hover { color: #0369A1; }

        .brand {
            color: var(--sky-primary-dark);
            font-weight: 800;
            letter-spacing: .03em;
        }

        .app-shell { min-height: 100vh; }

        .mobile-overlay {
            background: rgba(15, 23, 42, .52);
            bottom: 0;
            display: none;
            left: 0;
            position: fixed;
            right: 0;
            top: 0;
            z-index: 1025;
        }

        .mobile-menu-btn,
        .sidebar-close {
            align-items: center;
            background: #fff;
            border: 1px solid var(--sky-border);
            border-radius: .95rem;
            color: var(--sky-text);
            display: none;
            font-size: 1.35rem;
            font-weight: 800;
            height: 44px;
            justify-content: center;
            width: 44px;
        }

        .sidebar {
            background: #fff;
            border-right: 1px solid var(--sky-border);
            bottom: 0;
            left: 0;
            overflow-y: auto;
            position: fixed;
            top: 0;
            width: 270px;
            z-index: 1030;
        }

        .sidebar-brand {
            align-items: center;
            border-bottom: 1px solid var(--sky-border);
            display: flex;
            gap: .75rem;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
        }

        .sidebar-brand-main {
            align-items: center;
            display: flex;
            gap: .75rem;
        }

        .brand-mark {
            align-items: center;
            background: linear-gradient(135deg, var(--sky-primary), #7DD3FC);
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgba(56, 189, 248, .28);
            color: #fff;
            display: inline-flex;
            font-weight: 800;
            height: 42px;
            justify-content: center;
            width: 42px;
        }

        .sidebar .nav-link {
            align-items: center;
            border-radius: .85rem;
            color: var(--sky-muted);
            display: flex;
            font-weight: 600;
            gap: .75rem;
            margin: .15rem 1rem;
            padding: .75rem 1rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--sky-secondary);
            color: var(--sky-primary-dark);
        }

        .sidebar-section {
            color: #94A3B8;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .08em;
            padding: 1.25rem 1.5rem .4rem;
            text-transform: uppercase;
        }

        .main-panel {
            margin-left: 270px;
            min-height: 100vh;
        }

        .topbar {
            align-items: center;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, .86);
            border-bottom: 1px solid var(--sky-border);
            display: flex;
            justify-content: space-between;
            min-height: 74px;
            padding: 1rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .content-wrap { padding: 1.75rem; }

        .page-kicker {
            color: var(--sky-muted);
            font-size: .9rem;
            margin: 0;
        }

        .card {
            border: 1px solid var(--sky-border);
            border-radius: 1.1rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .05);
        }

        .card-body { padding: 1.35rem; }

        .stat-card {
            background:
                linear-gradient(135deg, rgba(224, 242, 254, .88), rgba(255, 255, 255, .96)),
                #fff;
            overflow: hidden;
            position: relative;
        }

        .stat-card::after {
            background: rgba(56, 189, 248, .18);
            border-radius: 999px;
            content: "";
            height: 96px;
            position: absolute;
            right: -24px;
            top: -24px;
            width: 96px;
        }

        .stat-label {
            color: var(--sky-muted);
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .stat-value {
            color: #0F172A;
            font-size: clamp(1.6rem, 3vw, 2.3rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .soft-panel-title {
            align-items: center;
            color: #0F172A;
            display: flex;
            font-weight: 800;
            gap: .55rem;
        }

        .soft-panel-title::before {
            background: var(--sky-primary);
            border-radius: 999px;
            content: "";
            display: inline-block;
            height: .7rem;
            width: .7rem;
        }

        .table { color: var(--sky-text); min-width: 720px; }
        .table th { color: var(--sky-muted); font-size: .78rem; letter-spacing: .04em; text-transform: uppercase; }
        .table td, .table th { border-color: var(--sky-border); padding: .95rem 1rem; }

        .form-control,
        .form-select {
            border-color: var(--sky-border);
            border-radius: .8rem;
            color: var(--sky-text);
            padding: .65rem .85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--sky-primary);
            box-shadow: 0 0 0 .25rem rgba(56, 189, 248, .18);
        }

        .btn { border-radius: .8rem; font-weight: 700; padding: .6rem 1rem; }
        .btn-danger,
        .btn-primary {
            background: var(--sky-primary);
            border-color: var(--sky-primary);
            color: #fff;
        }

        .btn-danger:hover,
        .btn-primary:hover {
            background: var(--sky-primary-dark);
            border-color: var(--sky-primary-dark);
            color: #fff;
        }

        .btn-outline-danger,
        .btn-outline-primary {
            border-color: var(--sky-primary);
            color: var(--sky-primary-dark);
        }

        .btn-outline-danger:hover,
        .btn-outline-primary:hover {
            background: var(--sky-secondary);
            border-color: var(--sky-primary);
            color: var(--sky-primary-dark);
        }

        .badge.bg-danger,
        .badge.bg-secondary {
            background: var(--sky-secondary) !important;
            color: var(--sky-primary-dark);
        }

        .alert-success {
            background: var(--sky-secondary);
            border-color: #BAE6FD;
            color: #075985;
        }

        .auth-shell {
            align-items: center;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, .22), transparent 34rem),
                linear-gradient(180deg, #fff 0%, var(--sky-bg) 100%);
            display: flex;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        @media (max-width: 991.98px) {
            body.sidebar-open { overflow: hidden; }

            body.sidebar-open .mobile-overlay { display: block; }

            .mobile-menu-btn,
            .sidebar-close { display: inline-flex; }

            .sidebar {
                background: rgba(255, 255, 255, .94);
                border-right: 1px solid rgba(148, 163, 184, .3);
                box-shadow: 28px 0 60px rgba(15, 23, 42, .22);
                max-width: calc(100vw - 42px);
                position: fixed;
                transform: translateX(-105%);
                transition: transform .22s ease;
                width: 285px;
            }

            body.sidebar-open .sidebar { transform: translateX(0); }

            .main-panel { margin-left: 0; }
            .topbar {
                border-radius: 0 0 1.25rem 1.25rem;
                gap: .75rem;
                min-height: 78px;
                padding: .85rem 1rem;
                position: sticky;
            }

            .topbar-title { flex: 1; min-width: 0; }
            .topbar-title h1 { font-size: 1.05rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .page-kicker { font-size: .75rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .topbar-actions { gap: .4rem !important; }
            .topbar-actions .btn { padding: .48rem .65rem; }
            .topbar-actions .profile-name { max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .content-wrap { padding: 1rem .85rem 1.5rem; }
            .card { border-radius: 1rem; }
            .card-body { padding: 1rem; }
            .stat-value { font-size: 1.65rem; }
            .table-responsive { border-radius: .95rem; }
            .auth-shell { align-items: flex-start; padding-top: 1.25rem; }
        }

        @media (max-width: 575.98px) {
            .content-wrap .d-flex.justify-content-between {
                align-items: stretch !important;
                flex-direction: column;
            }

            .content-wrap .d-flex.gap-2 {
                width: 100%;
            }

            .content-wrap .d-flex.gap-2 > .btn,
            .content-wrap .d-flex.gap-2 > form,
            .content-wrap .d-flex.gap-2 > form > .btn {
                flex: 1;
                width: 100%;
            }

            .row.g-3,
            .row.g-4 { --bs-gutter-y: .85rem; }

            .btn { min-height: 42px; }
        }

        @media print {
            .no-print, .sidebar, .topbar { display: none !important; }
            body { background: white; }
            .main-panel { margin-left: 0; }
            .content-wrap { padding: 0; }
            .card { box-shadow: none; border: 0; }
        }
    </style>
</head>
<body>
@auth
    <div class="app-shell">
        <div class="mobile-overlay no-print" data-sidebar-close></div>
        <aside class="sidebar no-print">
            <a class="sidebar-brand" href="{{ route('dashboard') }}">
                <span class="sidebar-brand-main">
                    <span class="brand-mark">PB</span>
                    <span>
                        <span class="brand d-block">POLIBEST</span>
                        <span class="small text-muted">Kelab Staf Portal</span>
                    </span>
                </span>
                <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close menu">×</button>
            </a>
            <div class="sidebar-section">Menu Utama</div>
            <nav class="nav flex-column pb-3">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}">Aktiviti</a>
                <a class="nav-link {{ request()->routeIs('attendance.scan') ? 'active' : '' }}" href="{{ route('attendance.scan') }}">Imbas QR</a>
                <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">Bayaran Yuran</a>
                <a class="nav-link {{ request()->routeIs('claims.*') ? 'active' : '' }}" href="{{ route('claims.index') }}">Tuntutan</a>
                <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">Dokumen</a>
                <a class="nav-link {{ request()->routeIs('feedback.*') ? 'active' : '' }}" href="{{ route('feedback.create') }}">Maklum Balas</a>
                <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">Notifikasi</a>

                @if(auth()->user()->hasRole('treasurer','chairman','admin'))
                    <div class="sidebar-section">Pengurusan</div>
                    <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Kewangan</a>
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.financial') }}">Laporan</a>
                    <a class="nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}" href="{{ route('attendance.index') }}">Laporan Kehadiran</a>
                @endif

                @if(auth()->user()->hasRole('admin'))
                    <div class="sidebar-section">Admin</div>
                    <a class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}" href="{{ route('admin.index') }}">Admin System</a>
                    <a class="nav-link {{ request()->routeIs('admin.audit') ? 'active' : '' }}" href="{{ route('admin.audit') }}">Audit Trail</a>
                    <a class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}" href="{{ route('admin.members.pending') }}">Kelulusan Ahli</a>
                    <a class="nav-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}" href="{{ route('admin.feedback.index') }}">Senarai Feedback</a>
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">Settings</a>
                @endif
            </nav>
        </aside>

        <div class="main-panel">
            <header class="topbar no-print">
                <button class="mobile-menu-btn" type="button" data-sidebar-open aria-label="Open menu">☰</button>
                <div class="topbar-title">
                    <h1 class="h4 mb-1">{{ $title ?? 'PoliBest Dashboard' }}</h1>
                    <p class="page-kicker">Friendly, clean staff management system</p>
                </div>
                <div class="topbar-actions d-flex gap-2 align-items-center">
                    @php($unreadNotifications = auth()->user()->portalNotifications()->where('is_read', false)->latest()->limit(5)->get())
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Notifikasi
                            @if($unreadNotifications->count() > 0)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotifications->count() }}</span>@endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-2" style="min-width: 280px;">
                            @forelse($unreadNotifications as $notification)
                                <a class="dropdown-item rounded" href="{{ $notification->link ?? route('notifications.index') }}"><strong>{{ $notification->title }}</strong><div class="small text-muted text-wrap">{{ $notification->message }}</div></a>
                            @empty
                                <span class="dropdown-item text-muted">Tiada notifikasi baharu.</span>
                            @endforelse
                            <div><a class="dropdown-item text-center small" href="{{ route('notifications.index') }}">Lihat semua</a></div>
                        </div>
                    </div>
                    <a class="btn btn-sm btn-outline-secondary profile-name" href="{{ route('profile.show') }}">{{ auth()->user()->name }}</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-danger">Log Keluar</button></form>
                </div>
            </header>
            <main class="content-wrap">
                @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger"><strong>Sila semak input.</strong></div>@endif
                @yield('content')
            </main>
        </div>
    </div>
@else
    <main class="auth-shell">
        <div class="container">
            <div class="text-center mb-4">
                <div class="brand-mark mx-auto mb-3">PB</div>
                <h1 class="brand h3 mb-1">POLIBEST</h1>
                <p class="text-muted mb-0">Sistem Pengurusan Kelab Staf</p>
            </div>
            @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger"><strong>Sila semak input.</strong></div>@endif
            @yield('content')
        </div>
    </main>
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-sidebar-open]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.add('sidebar-open'));
    });
    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    });
    document.querySelectorAll('.sidebar .nav-link').forEach((link) => {
        link.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    });
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/service-worker.js').catch(() => {});
    }
</script>
@stack('scripts')
</body>
</html>
