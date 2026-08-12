<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>A24 MOTOCARE • Dashboard</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        :root {
            --primary-50: #faf5ff;
            --primary-100: #f3e8ff;
            --primary-200: #e9d5ff;
            --primary-300: #d8b4fe;
            --primary-400: #c084fc;
            --primary-500: #a855f7;
            --primary-600: #9333ea;
            --primary-700: #7e22ce;
            --primary-800: #6b21a8;
            --primary-900: #581c87;
            --primary-950: #3b0764;

            --secondary-500: #ec4899;
            --secondary-600: #db2777;
            --tertiary-500: #06b6d4;
            --tertiary-600: #0891b2;

            --dark-bg: #050508;
            --dark-card: #0a0a0f;
            --dark-card-hover: #12121a;
            --dark-elevated: #0f0f18;
            --dark-border: rgba(255, 255, 255, 0.03);
            --dark-border-hover: rgba(168, 85, 247, 0.12);

            --text-white: #ffffff;
            --text-gray: #9ca3af;
            --text-muted: #6b7280;
            --text-light: #e5e7eb;

            --gradient-primary: linear-gradient(135deg, #7c3aed 0%, #6d28d9 40%, #4c1d95 100%);
            --gradient-accent: linear-gradient(135deg, #7c3aed 0%, #a855f7 35%, #ec4899 70%, #f43f5e 100%);
            --gradient-aurora: linear-gradient(135deg, #7c3aed 0%, #a855f7 20%, #ec4899 40%, #f43f5e 60%, #a855f7 80%, #7c3aed 100%);
            --gradient-ocean: linear-gradient(135deg, #06b6d4 0%, #3b82f6 50%, #7c3aed 100%);
            --gradient-sunset: linear-gradient(135deg, #f43f5e 0%, #ec4899 50%, #a855f7 100%);

            --glow-purple: 0 0 100px rgba(124, 58, 237, 0.15);
            --glow-pink: 0 0 100px rgba(236, 72, 153, 0.10);
            --glow-cyan: 0 0 100px rgba(6, 182, 212, 0.08);
            --glow-soft: 0 8px 40px rgba(0, 0, 0, 0.30);

            --shadow-card: 0 4px 24px rgba(0, 0, 0, 0.40);
            --shadow-elevated: 0 16px 64px rgba(0, 0, 0, 0.50);
            --shadow-glow: 0 0 80px rgba(124, 58, 237, 0.06);

            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
            --radius-2xl: 40px;
            --radius-full: 9999px;

            --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --transition-bounce: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            --transition-elastic: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: var(--radius-full);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--dark-bg);
            color: var(--text-white);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .bg-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(rgba(168, 85, 247, 0.01) 1px, transparent 1px),
                linear-gradient(90deg, rgba(168, 85, 247, 0.01) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, var(--primary-500), transparent);
            opacity: 0;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) rotate(0deg) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 0.15;
            }
            90% {
                opacity: 0.15;
            }
            100% {
                transform: translateY(-10vh) rotate(720deg) scale(1);
                opacity: 0;
            }
        }

        .navbar-app {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            padding: 16px 0;
            background: rgba(5, 5, 8, 0.5);
            backdrop-filter: blur(40px) saturate(1.8);
            -webkit-backdrop-filter: blur(40px) saturate(1.8);
            border-bottom: 1px solid var(--dark-border);
            transition: var(--transition-smooth);
        }

        .navbar-app.scrolled {
            background: rgba(5, 5, 8, 0.92);
            border-bottom-color: rgba(168, 85, 247, 0.06);
            box-shadow: 0 4px 60px rgba(0, 0, 0, 0.60);
        }

        .navbar-app .brand {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-app .brand .logo-wrapper {
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-app .brand .logo-wrapper::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: var(--gradient-accent);
            opacity: 0.15;
            filter: blur(12px);
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.15;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }
        }

        .navbar-app .brand img {
            height: 40px;
            width: auto;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 0 20px rgba(124, 58, 237, 0.15));
            transition: var(--transition-smooth);
        }

        .navbar-app .brand:hover img {
            filter: drop-shadow(0 0 40px rgba(124, 58, 237, 0.30));
            transform: scale(1.05) rotate(-2deg);
        }

        .navbar-app .brand .brand-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 300% 300%;
            animation: auroraShift 6s ease-in-out infinite;
            font-size: 1.2rem;
        }

        @keyframes auroraShift {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .navbar-app .nav-link {
            color: var(--text-gray);
            font-weight: 500;
            font-size: 0.85rem;
            padding: 8px 20px;
            border-radius: var(--radius-full);
            transition: var(--transition-smooth);
            position: relative;
        }

        .navbar-app .nav-link.active,
        .navbar-app .nav-link:hover {
            color: var(--text-white);
            background: rgba(168, 85, 247, 0.03);
        }

        .navbar-app .nav-link.active::after,
        .navbar-app .nav-link::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 50%;
            height: 2px;
            background: var(--gradient-accent);
            border-radius: var(--radius-full);
            transition: var(--transition-smooth);
        }

        .navbar-app .nav-link.active::after {
            transform: translateX(-50%) scaleX(1);
        }

        .btn-outline-purple {
            background: transparent;
            border: 1.5px solid rgba(168, 85, 247, 0.12);
            color: var(--text-white);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 28px;
            border-radius: var(--radius-full);
            transition: var(--transition-smooth);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-purple:hover {
            border-color: var(--primary-400);
            color: var(--text-white);
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.05);
        }

        .btn-solid-purple {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 28px;
            border-radius: var(--radius-full);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.08);
            transition: var(--transition-smooth);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-solid-purple:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.25);
            color: #fff;
        }

        .btn-solid-purple span,
        .btn-solid-purple i {
            position: relative;
            z-index: 1;
        }

        .dashboard {
            min-height: 100vh;
            padding: 140px 0 80px;
            position: relative;
            z-index: 1;
        }

        .welcome-card {
            background: var(--gradient-primary);
            border-radius: var(--radius-2xl);
            padding: 48px 56px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--glow-purple), inset 0 1px 0 rgba(255, 255, 255, 0.02);
        }

        .welcome-card .glow-sphere {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-card .glow-sphere--1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03), transparent);
            top: -60%;
            right: -20%;
            animation: orbFloat1 20s ease-in-out infinite;
        }

        .welcome-card .glow-sphere--2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 0, 0, 0.05), transparent);
            bottom: -60%;
            left: -20%;
            animation: orbFloat2 18s ease-in-out infinite reverse;
        }

        @keyframes orbFloat1 {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(60px, -60px) scale(1.05);
            }
        }

        @keyframes orbFloat2 {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(-50px, 50px) scale(1.08);
            }
        }

        .welcome-card h2 {
            font-size: 2.4rem;
            font-weight: 800;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
            margin-bottom: 8px;
        }

        .welcome-card p {
            opacity: 0.8;
            font-weight: 300;
            position: relative;
            z-index: 1;
            margin: 0;
        }

        .section-tag {
            display: inline-block;
            background: rgba(168, 85, 247, 0.03);
            border: 1px solid rgba(168, 85, 247, 0.04);
            padding: 8px 28px;
            border-radius: var(--radius-full);
            font-size: 0.6rem;
            font-weight: 700;
            color: var(--primary-400);
            text-transform: uppercase;
            letter-spacing: 2.5px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-xl);
            padding: 32px 28px;
            transition: var(--transition-bounce);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gradient-aurora);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
            background: rgba(255, 255, 255, 0.02);
        }

        .stat-card .icon {
            width: 48px;
            height: 48px;
            background: rgba(168, 85, 247, 0.03);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--primary-400);
            margin-bottom: 16px;
            transition: var(--transition-smooth);
        }

        .stat-card:hover .icon {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.12);
            transform: rotate(-6deg) scale(1.05);
        }

        .stat-card h5 {
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .stat-card .number {
            font-family: 'Orbitron', monospace;
            font-size: 2.2rem;
            font-weight: 800;
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .stat-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
            height: 100%;
        }
        .stat-card-link:hover .stat-card {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
            background: rgba(255, 255, 255, 0.02);
        }
        .stat-card-link:hover .stat-card::before {
            opacity: 1;
        }
        .stat-card-link:hover .stat-card .icon {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.12);
            transform: rotate(-6deg) scale(1.05);
        }

        .action-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-lg);
            padding: 28px 24px;
            text-align: center;
            transition: var(--transition-bounce);
            display: block;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .action-card:hover {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
        }

        .action-card:hover::before {
            opacity: 0.03;
        }

        .action-card .icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 14px;
            background: rgba(168, 85, 247, 0.04);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--primary-400);
            transition: var(--transition-smooth);
            position: relative;
            z-index: 1;
        }

        .action-card:hover .icon {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.15);
            transform: rotate(-5deg) scale(1.05);
        }

        .action-card span {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text-light);
            position: relative;
            z-index: 1;
        }

        .action-card small {
            display: block;
            color: var(--text-muted);
            font-size: 0.7rem;
            margin-top: 4px;
            position: relative;
            z-index: 1;
        }

        .footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            padding: 40px 0;
            position: relative;
            z-index: 1;
        }

        .footer .brand {
            font-family: 'Orbitron', monospace;
            font-size: 1.1rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer .brand img {
            height: 34px;
            width: auto;
        }

        .footer .brand .brand-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .footer .text-muted {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .dashboard {
                padding: 120px 0 60px;
            }
            .welcome-card {
                padding: 32px 24px;
            }
            .welcome-card h2 {
                font-size: 1.7rem;
            }
            .navbar-app .brand .logo-wrapper {
                width: 36px;
                height: 36px;
            }
            .navbar-app .brand img {
                height: 32px;
            }
            .stat-card .number {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>

    <div class="bg-grid"></div>
    <div class="particles-container" id="particles"></div>

    <!-- ============================================================ -->
    <!-- NAVBAR -->
    <!-- ============================================================ -->
    <nav class="navbar-app" id="navbarApp">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">

                <a href="/" class="brand">
                    <div class="logo-wrapper">
                        <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                    </div>
                    <span class="brand-text d-none d-sm-inline">A24</span>
                </a>

                <ul class="nav d-none d-lg-flex align-items-center gap-1">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link active">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vehicles.index') }}" class="nav-link">
                            <i class="fas fa-motorcycle me-1"></i>Kendaraan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('booking.create') }}" class="nav-link">
                            <i class="fas fa-calendar-plus me-1"></i>Booking
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('consultations.index') }}" class="nav-link">
                            <i class="fas fa-comments me-1"></i>Konsultasi
                        </a>
                    </li>
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="fas fa-shield-halved me-1"></i>Admin Panel
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-outline-purple">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>

                <button class="btn d-lg-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                    <i class="fas fa-bars fs-4"></i>
                </button>

            </div>

            <div class="collapse d-lg-none mt-3" id="mobileNav">
                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link px-0 active">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vehicles.index') }}" class="nav-link px-0">
                            <i class="fas fa-motorcycle me-1"></i>Kendaraan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('booking.create') }}" class="nav-link px-0">
                            <i class="fas fa-calendar-plus me-1"></i>Booking
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('consultations.index') }}" class="nav-link px-0">
                            <i class="fas fa-comments me-1"></i>Konsultasi
                        </a>
                    </li>
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link px-0">
                                <i class="fas fa-shield-halved me-1"></i>Admin Panel
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-outline-purple w-100 text-start">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================================ -->
    <!-- DASHBOARD CONTENT -->
    <!-- ============================================================ -->
    <section class="dashboard">
        <div class="container position-relative" style="z-index:2;">

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Welcome Card -->
            <div class="welcome-card mb-5">
                <div class="glow-sphere glow-sphere--1"></div>
                <div class="glow-sphere glow-sphere--2"></div>
                <h2><i class="fas fa-hand-peace me-2"></i>Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p>Kelola booking dan konsultasi servis kendaraan Anda dengan mudah.</p>
            </div>

            <!-- Stats -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold mb-0">Ringkasan Aktivitas</h4>
                <span class="section-tag mb-0">✦ Statistik</span>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('booking.history') }}" class="stat-card-link">
                        <div class="stat-card">
                            <div class="icon"><i class="fas fa-calendar-check"></i></div>
                            <h5>Total Booking</h5>
                            <div class="number">{{ $total_bookings }}</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('booking.history') }}" class="stat-card-link">
                        <div class="stat-card">
                            <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                            <h5>Pending</h5>
                            <div class="number">{{ $pending_bookings }}</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('booking.history') }}" class="stat-card-link">
                        <div class="stat-card">
                            <div class="icon"><i class="fas fa-check-double"></i></div>
                            <h5>Selesai</h5>
                            <div class="number">{{ $completed_bookings }}</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('vehicles.index') }}" class="stat-card-link">
                        <div class="stat-card">
                            <div class="icon"><i class="fas fa-motorcycle"></i></div>
                            <h5>Kendaraan</h5>
                            <div class="number">{{ $vehicles_count }}</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold mb-0">Aksi Cepat</h4>
                <span class="section-tag mb-0">✦ Menu</span>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('booking.create') }}" class="action-card">
                        <div class="icon"><i class="fas fa-calendar-plus"></i></div>
                        <span>Booking Servis</span>
                        <small>Buat booking baru</small>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('vehicles.index') }}" class="action-card">
                        <div class="icon"><i class="fas fa-motorcycle"></i></div>
                        <span>Data Kendaraan</span>
                        <small>Kelola kendaraan</small>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('consultations.index') }}" class="action-card">
                        <div class="icon"><i class="fas fa-comments"></i></div>
                        <span>Konsultasi</span>
                        <small>Tanya service advisor</small>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('booking.history') }}" class="action-card">
                        <div class="icon"><i class="fas fa-clock-rotate-left"></i></div>
                        <span>Riwayat Booking</span>
                        <small>Lihat histori servis</small>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FOOTER -->
    <!-- ============================================================ -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="brand">
                        <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                        <span class="brand-text">A24 MOTOCARE</span>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">&copy; {{ date('Y') }} A24 MOTOCARE &bull; Premium Service</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================================ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
    <script>
        const navbar = document.getElementById('navbarApp');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        function createParticles() {
            const container = document.getElementById('particles');
            const count = 25;
            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                const size = 3 + Math.random() * 8;
                const left = Math.random() * 100;
                const duration = 25 + Math.random() * 45;
                const delay = Math.random() * 35;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = left + '%';
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = delay + 's';
                const colors = [
                    'rgba(168,85,247,0.15)',
                    'rgba(236,72,153,0.10)',
                    'rgba(6,182,212,0.08)',
                    'rgba(255,255,255,0.04)'
                ];
                particle.style.background = 'radial-gradient(circle, ' + colors[Math.floor(Math.random() * colors
                    .length)] + ', transparent)';
                container.appendChild(particle);
            }
        }
        document.addEventListener('DOMContentLoaded', createParticles);
    </script>

</body>
</html>
