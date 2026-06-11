<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk — Support Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy:    #0f172a;
            --navy-2:  #1e293b;
            --slate:   #334155;
            --muted:   #64748b;
            --border:  #e2e8f0;
            --bg:      #f8fafc;
            --white:   #ffffff;
            --accent:  #3b82f6;
            --accent-d:#2563eb;
            --green:   #10b981;
            --amber:   #f59e0b;
            --red:     #ef4444;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--navy);
            line-height: 1.6;
        }

        /* ─── NAVBAR ─────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-brand img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .nav-brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .btn-ghost {
            background: transparent;
            color: var(--slate);
        }
        .btn-ghost:hover {
            background: var(--border);
            color: var(--navy);
        }

        .btn-outline {
            background: transparent;
            color: var(--accent);
            border: 1.5px solid var(--accent);
        }
        .btn-outline:hover {
            background: var(--accent);
            color: var(--white);
        }

        .btn-primary {
            background: var(--accent);
            color: var(--white);
            box-shadow: 0 1px 3px rgba(59,130,246,0.3);
        }
        .btn-primary:hover {
            background: var(--accent-d);
            box-shadow: 0 4px 12px rgba(59,130,246,0.35);
            transform: translateY(-1px);
        }

        .btn-lg {
            padding: 14px 32px;
            font-size: 15px;
            border-radius: 10px;
        }

        /* ─── HERO ───────────────────────────────── */
        .hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 32px 80px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: var(--accent);
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .hero-eyebrow-dot {
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: 52px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--navy);
            margin-bottom: 20px;
        }

        .hero-title span {
            color: var(--accent);
        }

        .hero-subtitle {
            font-size: 17px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 480px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero-visual {
            display: flex;
            justify-content: center;
        }

        /* ticket mock card */
        .mock-card {
            width: 100%;
            max-width: 420px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(15,23,42,0.1);
            overflow: hidden;
        }

        .mock-header {
            background: var(--navy);
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mock-header-title {
            font-family: 'Syne', sans-serif;
            color: var(--white);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .mock-dots {
            display: flex;
            gap: 6px;
        }

        .mock-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .mock-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .mock-ticket {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .mock-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .mock-ticket-content {
            flex: 1;
            min-width: 0;
        }

        .mock-ticket-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .mock-ticket-sub {
            font-size: 11px;
            color: var(--muted);
        }

        .mock-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .badge-open    { background: #dcfce7; color: #166534; }
        .badge-progress{ background: #fef3c7; color: #92400e; }
        .badge-solved  { background: #dbeafe; color: #1d4ed8; }

        /* ─── STATS BAR ──────────────────────────── */
        .stats-bar {
            background: var(--navy);
            padding: 36px 32px;
        }

        .stats-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }

        .stat-item {
            padding: 10px;
        }

        .stat-number {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 500;
        }

        /* ─── FEATURES ───────────────────────────── */
        .section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 90px 32px;
        }

        .section-tag {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 38px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .section-sub {
            font-size: 16px;
            color: var(--muted);
            max-width: 520px;
            line-height: 1.7;
            margin-bottom: 56px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .feature-card:hover {
            box-shadow: 0 12px 32px rgba(15,23,42,0.08);
            transform: translateY(-3px);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .feature-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .feature-desc {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.65;
        }

        /* ─── HOW IT WORKS ───────────────────────── */
        .steps-bg {
            background: var(--white);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
        }

        .step-item {
            padding: 48px 36px;
            border-right: 1px solid var(--border);
            position: relative;
        }

        .step-item:last-child {
            border-right: none;
        }

        .step-number {
            font-family: 'Syne', sans-serif;
            font-size: 56px;
            font-weight: 800;
            color: #e2e8f0;
            line-height: 1;
            margin-bottom: 16px;
        }

        .step-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .step-desc {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.65;
        }

        /* ─── CTA ────────────────────────────────── */
        .cta-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 90px 32px;
            text-align: center;
        }

        .cta-box {
            background: var(--navy);
            border-radius: 24px;
            padding: 72px 48px;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(59,130,246,0.25) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-box::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-title {
            font-family: 'Syne', sans-serif;
            font-size: 42px;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .cta-sub {
            font-size: 16px;
            color: #94a3b8;
            margin-bottom: 36px;
            position: relative;
            z-index: 1;
        }

        .cta-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .btn-white {
            background: var(--white);
            color: var(--navy);
        }
        .btn-white:hover {
            background: #f1f5f9;
            transform: translateY(-1px);
        }

        .btn-navy-outline {
            background: transparent;
            color: var(--white);
            border: 1.5px solid rgba(255,255,255,0.3);
        }
        .btn-navy-outline:hover {
            border-color: rgba(255,255,255,0.7);
            background: rgba(255,255,255,0.08);
        }

        /* ─── FOOTER ─────────────────────────────── */
        footer {
            background: var(--navy);
            border-top: 1px solid #1e293b;
            padding: 32px;
            text-align: center;
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-brand {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--white);
            letter-spacing: 1px;
        }

        .footer-copy {
            font-size: 13px;
            color: #475569;
        }

        /* ─── RESPONSIVE ─────────────────────────── */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 60px 24px 40px;
                gap: 40px;
                text-align: center;
            }

            .hero-title { font-size: 38px; }

            .hero-subtitle { max-width: 100%; }

            .hero-actions { justify-content: center; }

            .hero-eyebrow { margin: 0 auto 24px; }

            .hero-visual { display: none; }

            .stats-inner { grid-template-columns: repeat(2, 1fr); }

            .features-grid { grid-template-columns: 1fr; }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .step-item {
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .step-item:last-child { border-bottom: none; }

            .section { padding: 60px 24px; }

            .section-title { font-size: 28px; }

            .cta-box { padding: 48px 24px; }

            .cta-title { font-size: 30px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="nav-inner">
            <a href="/" class="nav-brand">
                <img src="{{ asset('img/logo.png') }}" alt="HelpDesk Logo">
                <span class="nav-brand-name">HELPDESK</span>
            </a>
            <nav class="nav-links">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Log In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <main>
        <div class="hero">
            <div class="hero-content">
                <div class="hero-eyebrow">
                    <span class="hero-eyebrow-dot"></span>
                    Support made simple
                </div>
                <h1 class="hero-title">
                    Resolve issues <span>faster</span> with smart ticketing
                </h1>
                <p class="hero-subtitle">
                    HelpDesk gives your team a single place to track, prioritize, and resolve support requests — from first contact to final resolution.
                </p>
                <div class="hero-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create Free Account</a>
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-lg">Sign In</a>
                    @endauth
                </div>
            </div>

            <div class="hero-visual">
                <div class="mock-card">
                    <div class="mock-header">
                        <span class="mock-header-title">HELPDESK</span>
                        <div class="mock-dots">
                            <div class="mock-dot" style="background:#ef4444;"></div>
                            <div class="mock-dot" style="background:#f59e0b;"></div>
                            <div class="mock-dot" style="background:#10b981;"></div>
                        </div>
                    </div>
                    <div class="mock-body">
                        <div class="mock-ticket">
                            <div class="mock-icon" style="background:#eff6ff;">🖥️</div>
                            <div class="mock-ticket-content">
                                <div class="mock-ticket-title">VPN not connecting after update</div>
                                <div class="mock-ticket-sub">Infrastructure · High priority</div>
                            </div>
                            <span class="mock-badge badge-progress">In Progress</span>
                        </div>
                        <div class="mock-ticket">
                            <div class="mock-icon" style="background:#f0fdf4;">🔑</div>
                            <div class="mock-ticket-content">
                                <div class="mock-ticket-title">Password reset not working</div>
                                <div class="mock-ticket-sub">Access · Medium priority</div>
                            </div>
                            <span class="mock-badge badge-open">Open</span>
                        </div>
                        <div class="mock-ticket">
                            <div class="mock-icon" style="background:#fefce8;">🖨️</div>
                            <div class="mock-ticket-content">
                                <div class="mock-ticket-title">Printer offline on 3rd floor</div>
                                <div class="mock-ticket-sub">Hardware · Low priority</div>
                            </div>
                            <span class="mock-badge badge-solved">Solved</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS BAR -->
        <div class="stats-bar">
            <div class="stats-inner">
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Resolution Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">&lt; 2h</div>
                    <div class="stat-label">Average Response Time</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9★</div>
                    <div class="stat-label">User Satisfaction</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Availability</div>
                </div>
            </div>
        </div>

        <!-- FEATURES -->
        <div class="section">
            <p class="section-tag">Why HelpDesk</p>
            <h2 class="section-title">Everything your support team needs</h2>
            <p class="section-sub">Built for IT departments and support teams who need clarity, speed, and accountability in every ticket.</p>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#eff6ff;">🎫</div>
                    <div class="feature-title">Smart Ticket Tracking</div>
                    <p class="feature-desc">Create, assign, and monitor support requests with real-time status updates and priority management.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f0fdf4;">💬</div>
                    <div class="feature-title">Threaded Replies</div>
                    <p class="feature-desc">Keep all communication in one place. Staff and users stay in sync with a clear reply history on every ticket.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fefce8;">🏷️</div>
                    <div class="feature-title">Category Management</div>
                    <p class="feature-desc">Organize tickets by category so the right team handles the right issues — automatically and efficiently.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fdf2f8;">👥</div>
                    <div class="feature-title">Role-Based Access</div>
                    <p class="feature-desc">Granular permissions for Admins, Staff, and Users. Everyone sees exactly what they need, nothing more.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fff7ed;">📊</div>
                    <div class="feature-title">Status Overview</div>
                    <p class="feature-desc">Instantly see open, in-progress, solved, and closed tickets across your entire organization.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#f0f9ff;">🔒</div>
                    <div class="feature-title">Secure by Default</div>
                    <p class="feature-desc">Authentication, email verification, and permission-based routing keep your support portal protected.</p>
                </div>
            </div>
        </div>

        <!-- HOW IT WORKS -->
        <div class="steps-bg">
            <div class="section">
                <p class="section-tag">How it works</p>
                <h2 class="section-title">Three steps to resolved</h2>
                <p class="section-sub">From submission to solution in a clear, structured flow.</p>
            </div>
            <div style="max-width:1200px;margin:0 auto 90px;padding:0 32px;">
                <div class="steps-grid">
                    <div class="step-item">
                        <div class="step-number">01</div>
                        <div class="step-title">Submit a Request</div>
                        <p class="step-desc">Users fill out a simple form describing their issue, selecting a category and priority level. That's it.</p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">02</div>
                        <div class="step-title">Staff Reviews & Replies</div>
                        <p class="step-desc">Support staff review incoming tickets, ask follow-up questions, and post replies to keep users informed.</p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">03</div>
                        <div class="step-title">Issue Resolved & Closed</div>
                        <p class="step-desc">Once solved, the ticket is marked closed. Users can re-open or submit new requests anytime.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="cta-section">
            <div class="cta-box">
                <h2 class="cta-title">Ready to streamline your support?</h2>
                <p class="cta-sub">Join your team on HelpDesk and start resolving issues faster today.</p>
                <div class="cta-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-white btn-lg">Open Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-white btn-lg">Create an Account</a>
                        <a href="{{ route('login') }}" class="btn btn-navy-outline btn-lg">Sign In</a>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <span class="footer-brand">HELPDESK</span>
            <span class="footer-copy">© {{ date('Y') }} HelpDesk Support Portal. All rights reserved.</span>
        </div>
    </footer>

</body>
</html>
