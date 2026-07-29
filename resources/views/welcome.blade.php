<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PoliBest Staff Portal</title>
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
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, .28), transparent 28rem),
                radial-gradient(circle at bottom right, rgba(125, 211, 252, .22), transparent 30rem),
                var(--sky-bg);
            color: var(--sky-text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }

        .brand-mark {
            align-items: center;
            background: linear-gradient(135deg, var(--sky-primary), #7DD3FC);
            border-radius: 1rem;
            box-shadow: 0 18px 38px rgba(56, 189, 248, .3);
            color: #fff;
            display: inline-flex;
            font-weight: 900;
            height: 48px;
            justify-content: center;
            width: 48px;
        }

        .brand { color: var(--sky-primary-dark); font-weight: 900; letter-spacing: .04em; }
        .hero-shell { min-height: 100vh; padding: 1.25rem; }
        .nav-pill, .hero-card, .feature-card { background: rgba(255, 255, 255, .86); border: 1px solid var(--sky-border); box-shadow: 0 18px 45px rgba(15, 23, 42, .06); }
        .nav-pill { backdrop-filter: blur(14px); border-radius: 1.25rem; padding: .75rem 1rem; }
        .hero-card { border-radius: 2rem; overflow: hidden; }
        .hero-content { padding: clamp(2rem, 5vw, 4.5rem); }
        .hero-title { color: #0F172A; font-size: clamp(2.3rem, 6vw, 5rem); font-weight: 900; letter-spacing: -.06em; line-height: .95; }
        .hero-copy { color: var(--sky-muted); font-size: clamp(1rem, 2vw, 1.2rem); max-width: 42rem; }
        .hero-visual { background: linear-gradient(150deg, var(--sky-secondary), #fff); min-height: 100%; padding: 2rem; }
        .feature-card { border-radius: 1.25rem; padding: 1.25rem; }
        .feature-icon { background: var(--sky-secondary); border-radius: .9rem; color: var(--sky-primary-dark); display: inline-flex; font-weight: 900; height: 40px; justify-content: center; align-items: center; width: 40px; }
        .btn { border-radius: .95rem; font-weight: 800; padding: .75rem 1.2rem; }
        .btn-primary { background: var(--sky-primary); border-color: var(--sky-primary); }
        .btn-primary:hover { background: var(--sky-primary-dark); border-color: var(--sky-primary-dark); }
        .btn-outline-primary { border-color: var(--sky-primary); color: var(--sky-primary-dark); }
        .btn-outline-primary:hover { background: var(--sky-secondary); border-color: var(--sky-primary); color: var(--sky-primary-dark); }
        .mock-panel { background: #fff; border: 1px solid var(--sky-border); border-radius: 1.5rem; box-shadow: 0 24px 60px rgba(2, 132, 199, .16); padding: 1.25rem; }
        .mock-line { background: var(--sky-secondary); border-radius: 999px; height: .75rem; }
        .stat-bubble { background: linear-gradient(135deg, var(--sky-primary), #7DD3FC); border-radius: 1.3rem; color: #fff; padding: 1rem; }

        @media (max-width: 767.98px) {
            .hero-shell { padding: .85rem; }
            .nav-pill { border-radius: 1rem; }
            .hero-card { border-radius: 1.25rem; }
            .hero-content { padding: 1.35rem; }
            .hero-visual { padding: 1.2rem; }
        }
    </style>
</head>
<body>
<main class="hero-shell d-flex flex-column">
    <nav class="nav-pill container d-flex justify-content-between align-items-center mb-4">
        <a class="d-flex align-items-center gap-3 text-decoration-none" href="{{ url('/') }}">
            <span class="brand-mark">PB</span>
            <span><span class="brand d-block">POLIBEST</span><span class="small text-muted">Kelab Staf Portal</span></span>
        </a>
        <div class="d-flex gap-2">
            @auth
                <a class="btn btn-sm btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Login</a>
                <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <section class="container hero-card flex-grow-1">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-7">
                <div class="hero-content h-100 d-flex flex-column justify-content-center">
                    <p class="text-uppercase fw-bold mb-3" style="color: var(--sky-primary-dark); letter-spacing: .12em;">Staff Club Management System</p>
                    <h1 class="hero-title mb-4">Manage staff club work without messy manual tracking.</h1>
                    <p class="hero-copy mb-4">PoliBest brings memberships, fees, payment proof, claims, activities, QR attendance, feedback, notifications, reports, and audit logs into one clean portal.</p>
                    <div class="d-flex gap-2 flex-wrap mb-4">
                        @auth
                            <a class="btn btn-primary" href="{{ route('dashboard') }}">Go To Dashboard</a>
                        @else
                            <a class="btn btn-primary" href="{{ route('login') }}">Login To Portal</a>
                            <a class="btn btn-outline-primary" href="{{ route('register') }}">Create Account</a>
                        @endauth
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-4"><div class="feature-card h-100"><span class="feature-icon mb-3">QR</span><strong class="d-block">QR Attendance</strong><span class="small text-muted">Fast activity check-in.</span></div></div>
                        <div class="col-sm-4"><div class="feature-card h-100"><span class="feature-icon mb-3">RM</span><strong class="d-block">Fee Tracking</strong><span class="small text-muted">Bills, payments, receipts.</span></div></div>
                        <div class="col-sm-4"><div class="feature-card h-100"><span class="feature-icon mb-3">OK</span><strong class="d-block">Approvals</strong><span class="small text-muted">Controlled review workflow.</span></div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual h-100 d-flex align-items-center">
                    <div class="mock-panel w-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div><strong>Portal Overview</strong><div class="small text-muted">Live operational snapshot</div></div>
                            <span class="badge rounded-pill text-bg-info">Online</span>
                        </div>
                        <div class="stat-bubble mb-3"><div class="small opacity-75">Outstanding fee automation</div><div class="h2 fw-bold mb-0">Reduced errors</div></div>
                        <div class="row g-3 mb-3">
                            <div class="col-6"><div class="feature-card"><div class="small text-muted">Payments</div><div class="h4 mb-0">Proof Review</div></div></div>
                            <div class="col-6"><div class="feature-card"><div class="small text-muted">Activities</div><div class="h4 mb-0">QR Ready</div></div></div>
                        </div>
                        <div class="d-grid gap-2">
                            <div class="mock-line" style="width: 92%"></div>
                            <div class="mock-line" style="width: 76%"></div>
                            <div class="mock-line" style="width: 84%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
