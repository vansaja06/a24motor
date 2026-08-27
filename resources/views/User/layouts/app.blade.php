<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ isset($pageTitle) ? $pageTitle . ' • ' : '' }}A24 MOTOCARE</title>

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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--dark-bg); }
        ::-webkit-scrollbar-thumb { background: var(--gradient-primary); border-radius: var(--radius-full); }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--dark-bg);
            color: var(--text-white);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }

        .bg-grid {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(168, 85, 247, 0.01) 1px, transparent 1px),
                linear-gradient(90deg, rgba(168, 85, 247, 0.01) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .particles-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0; overflow: hidden;
        }

        .particle {
            position: absolute; border-radius: 50%;
            background: radial-gradient(circle, var(--primary-500), transparent);
            opacity: 0; animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) rotate(0deg) scale(0); opacity: 0; }
            10% { opacity: 0.15; }
            90% { opacity: 0.15; }
            100% { transform: translateY(-10vh) rotate(720deg) scale(1); opacity: 0; }
        }

        /* ============ NAVBAR ============ */
        .navbar-app {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1050;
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
            font-weight: 900; font-size: 1.4rem;
            display: flex; align-items: center; gap: 12px;
        }
        .navbar-app .brand .logo-wrapper {
            position: relative; width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
        }
        .navbar-app .brand .logo-wrapper::before {
            content: '';
            position: absolute; inset: -4px; border-radius: 50%;
            background: var(--gradient-accent); opacity: 0.15; filter: blur(12px);
            animation: logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.2); opacity: 0.3; }
        }
        .navbar-app .brand img {
            height: 40px; width: auto; position: relative; z-index: 1;
            filter: drop-shadow(0 0 20px rgba(124, 58, 237, 0.15));
            transition: var(--transition-smooth);
        }
        .navbar-app .brand:hover img {
            filter: drop-shadow(0 0 40px rgba(124, 58, 237, 0.30));
            transform: scale(1.05) rotate(-2deg);
        }
        .navbar-app .brand .brand-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; background-size: 300% 300%;
            animation: auroraShift 6s ease-in-out infinite;
            font-size: 1.2rem;
        }
        @keyframes auroraShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .navbar-app .nav-link {
            color: var(--text-gray); font-weight: 500; font-size: 0.85rem;
            padding: 8px 20px; border-radius: var(--radius-full);
            transition: var(--transition-smooth); position: relative;
        }
        .navbar-app .nav-link.active,
        .navbar-app .nav-link:hover { color: var(--text-white); background: rgba(168, 85, 247, 0.03); }
        .navbar-app .nav-link.active::after {
            content: '';
            position: absolute; bottom: 4px; left: 50%;
            transform: translateX(-50%) scaleX(1);
            width: 50%; height: 2px;
            background: var(--gradient-accent); border-radius: var(--radius-full);
        }
        .btn-outline-purple {
            background: transparent;
            border: 1.5px solid rgba(168, 85, 247, 0.12);
            color: var(--text-white); font-weight: 600; font-size: 0.85rem;
            padding: 8px 28px; border-radius: var(--radius-full);
            transition: var(--transition-smooth); cursor: pointer;
        }
        .btn-outline-purple:hover {
            border-color: var(--primary-400); color: var(--text-white);
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.05);
        }
        .btn-outline-purple:active { transform: translateY(0) scale(0.97); }
        .btn-solid-purple {
            background: var(--gradient-primary); border: none; color: #fff;
            font-weight: 600; font-size: 0.85rem; padding: 8px 28px;
            border-radius: var(--radius-full);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.08);
            transition: var(--transition-smooth); cursor: pointer;
        }
        .btn-solid-purple:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.25); color: #fff;
        }
        .btn-solid-purple:active { transform: translateY(0) scale(0.97); }

        /* ============ PAGE SHELL ============ */
        .page-shell { min-height: 100vh; padding: 150px 0 80px; position: relative; z-index: 1; }

        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 16px; margin-bottom: 36px;
        }
        .page-title {
            font-size: 1.55rem; font-weight: 800; letter-spacing: -0.5px;
            display: flex; align-items: center; gap: 16px;
        }
        .page-title .title-icon {
            width: 52px; height: 52px; flex: 0 0 52px;
            border-radius: 18px; background: var(--gradient-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.25);
            transition: var(--transition-bounce);
        }
        .page-title:hover .title-icon {
            transform: rotate(-6deg) scale(1.06);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.4);
        }
        .page-title small {
            display: block; font-size: .78rem; font-weight: 500;
            color: var(--text-muted); letter-spacing: 0;
        }
        .section-tag {
            display: inline-block;
            background: rgba(168, 85, 247, 0.03);
            border: 1px solid rgba(168, 85, 247, 0.04);
            padding: 8px 28px; border-radius: var(--radius-full);
            font-size: 0.6rem; font-weight: 700; color: var(--primary-400);
            text-transform: uppercase; letter-spacing: 2.5px; margin-bottom: 20px;
            transition: var(--transition-smooth);
        }
        .section-tag:hover {
            background: rgba(168, 85, 247, 0.07);
            border-color: rgba(168, 85, 247, 0.12);
            transform: translateY(-2px);
        }

        /* ============ CARDS ============ */
        .glass-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-xl);
            padding: 32px;
            position: relative; overflow: hidden;
            transition: var(--transition-bounce);
        }
        .glass-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: var(--gradient-aurora); opacity: 0;
            transition: var(--transition-smooth);
        }
        .glass-card:hover::before { opacity: 1; }
        .glass-card:hover {
            transform: translateY(-6px);
            border-color: var(--dark-border-hover);
            background: rgba(255, 255, 255, 0.02);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
        }
        .glass-card:active { transform: translateY(-2px); }
        .glass-card h4.card-title {
            font-weight: 700; font-size: 1.05rem; margin-bottom: 4px;
        }
        .glass-card .card-sub {
            color: var(--text-muted); font-size: .82rem; margin-bottom: 24px;
        }

        /* ============ BUTTONS ============ */
        .btn-theme {
            background: var(--gradient-primary); border: none; color: #fff;
            font-weight: 600; font-size: .85rem; padding: 10px 26px;
            border-radius: var(--radius-full);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.08);
            transition: var(--transition-smooth); cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-theme:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.25); color: #fff;
        }
        .btn-theme:active { transform: translateY(0) scale(0.97); }
        .btn-ghost {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--dark-border); color: var(--text-light);
            font-weight: 600; font-size: .85rem; padding: 10px 26px;
            border-radius: var(--radius-full); transition: var(--transition-smooth);
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-ghost:hover {
            border-color: var(--primary-400); color: #fff;
            transform: translateY(-2px);
        }
        .btn-ghost:active { transform: translateY(0) scale(0.97); }
        .btn-danger-theme {
            background: rgba(244, 63, 94, 0.08);
            border: 1px solid rgba(244, 63, 94, 0.2); color: #f87171;
            font-weight: 600; font-size: .85rem; padding: 10px 26px;
            border-radius: var(--radius-full); transition: var(--transition-smooth);
        }
        .btn-danger-theme:hover {
            background: rgba(244, 63, 94, 0.15); color: #fff; transform: translateY(-2px);
        }
        .btn-danger-theme:active { transform: translateY(0) scale(0.97); }

        /* ============ FORMS ============ */
        .form-label {
            color: var(--text-light); font-weight: 600;
            font-size: .82rem; margin-bottom: 8px;
        }
        .form-label .req { color: #f87171; }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: var(--text-white);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            font-size: .9rem;
            transition: var(--transition-smooth);
        }
        .form-control:hover, .form-select:hover { border-color: rgba(168, 85, 247, 0.25); }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.03);
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.12);
            color: #fff;
        }
        .form-control::placeholder { color: var(--text-muted); }
        .form-select option { background: #0a0a0f; color: #fff; }
        .form-control:disabled { opacity: .5; }
        .form-hint { color: var(--text-muted); font-size: .75rem; margin-top: 6px; }
        .form-textarea { min-height: 130px; resize: vertical; }
        input[type="date"].form-control::-webkit-calendar-picker-indicator,
        input[type="time"].form-control::-webkit-calendar-picker-indicator { filter: invert(0.7); cursor: pointer; }
        .form-check-input {
            background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.15);
            cursor: pointer; transition: var(--transition-smooth);
        }
        .form-check-input:hover { border-color: var(--primary-400); }
        .form-check-input:checked { background-color: var(--primary-600); border-color: var(--primary-600); }

        /* ============ BADGES ============ */
        .badge-status {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 6px 14px; border-radius: var(--radius-full);
            font-size: .7rem; font-weight: 700; letter-spacing: .4px;
            text-transform: uppercase;
            transition: var(--transition-smooth);
        }
        .badge-status:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 24px rgba(168, 85, 247, 0.14);
        }
        .badge-status .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-pending    { background: rgba(234, 179, 8, .08);  color: #fbbf24; border: 1px solid rgba(234, 179, 8, .15); }
        .badge-confirmed  { background: rgba(59, 130, 246, .08);  color: #60a5fa; border: 1px solid rgba(59, 130, 246, .15); }
        .badge-in-progress, .badge-in_progress{ background: rgba(168, 85, 247, .10);  color: #c084fc; border: 1px solid rgba(168, 85, 247, .18); }
        .badge-completed  { background: rgba(34, 197, 94, .08);   color: #4ade80; border: 1px solid rgba(34, 197, 94, .15); }
        .badge-rejected   { background: rgba(244, 63, 94, .08);   color: #f87171; border: 1px solid rgba(244, 63, 94, .15); }
        .badge-open       { background: rgba(34, 197, 94, .08);   color: #4ade80; border: 1px solid rgba(34, 197, 94, .15); }
        .badge-waiting    { background: rgba(234, 179, 8, .08);   color: #fbbf24; border: 1px solid rgba(234, 179, 8, .15); }
        .badge-closed     { background: rgba(156, 163, 175, .08); color: #9ca3af; border: 1px solid rgba(156, 163, 175, .15); }

        /* ============ TABLE ============ */
        .theme-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .theme-table thead th {
            background: rgba(168, 85, 247, 0.02);
            color: var(--text-muted); font-size: .68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            padding: 14px 16px; border-bottom: 1px solid rgba(168, 85, 247, 0.06);
            white-space: nowrap;
        }
        .theme-table tbody td {
            padding: 16px; font-size: .88rem; color: var(--text-light);
            border-bottom: 1px solid var(--dark-border);
            vertical-align: middle;
        }
        .theme-table tbody tr { transition: var(--transition-smooth); }
        .theme-table tbody tr:hover {
            background: rgba(168, 85, 247, 0.03);
            box-shadow: inset 3px 0 0 var(--primary-500);
        }
        .theme-table tbody tr:last-child td { border-bottom: none; }
        .theme-table .cell-label { color: var(--text-muted); font-size: .78rem; }
        .theme-table td, .theme-table th { overflow-wrap: break-word; }
        .theme-table a { transition: var(--transition-smooth); }
        .theme-table a:hover { color: var(--primary-400); }

        /* ============ ALERT ============ */
        .alert-theme {
            background: rgba(34, 197, 94, 0.05);
            border: 1px solid rgba(34, 197, 94, 0.12);
            color: #4ade80; border-radius: var(--radius-md);
            padding: 14px 20px; font-size: .88rem; margin-bottom: 28px;
            display: flex; align-items: center; gap: 10px;
            animation: fadeUp .5s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ============ EMPTY STATE ============ */
        .empty-state { text-align: center; padding: 64px 24px; }
        .empty-state .empty-icon {
            width: 100px; height: 100px; margin: 0 auto 22px;
            border-radius: 32px;
            background: rgba(168, 85, 247, 0.05);
            border: 1px solid rgba(168, 85, 247, 0.08);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.3rem; color: var(--primary-400);
            transition: var(--transition-bounce);
        }
        .empty-state:hover .empty-icon {
            transform: scale(1.05) rotate(-3deg);
            border-color: rgba(168, 85, 247, 0.22);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.12);
        }
        .empty-state h5 { font-weight: 700; margin-bottom: 6px; }
        .empty-state p { color: var(--text-muted); font-size: .9rem; max-width: 420px; margin: 0 auto 22px; }

        /* ============ PAGINATION ============ */
        .pagination { gap: 6px; margin-bottom: 0; }
        .pagination .page-link {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--dark-border);
            color: var(--text-gray);
            border-radius: 12px !important;
            min-width: 40px; text-align: center; font-size: .85rem;
            transition: var(--transition-smooth);
        }
        .pagination .page-link:hover {
            border-color: var(--primary-400); color: #fff; background: rgba(168,85,247,0.06);
        }
        .pagination .page-item.active .page-link {
            background: var(--gradient-primary); color: #fff;
            border-color: transparent;
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.25);
        }
        .pagination .page-item.disabled .page-link {
            background: transparent; opacity: .3; color: var(--text-muted);
        }

        /* ============ WELCOME / STAT / ACTION (DASHBOARD) ============ */
        .welcome-card {
            background: var(--gradient-primary);
            border-radius: var(--radius-2xl);
            padding: 48px 56px;
            position: relative; overflow: hidden;
            box-shadow: var(--glow-purple), inset 0 1px 0 rgba(255, 255, 255, 0.02);
        }
        .welcome-card .glow-sphere { position: absolute; border-radius: 50%; pointer-events: none; }
        .welcome-card .glow-sphere--1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03), transparent);
            top: -60%; right: -20%; animation: orbFloat1 20s ease-in-out infinite;
        }
        .welcome-card .glow-sphere--2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(0, 0, 0, 0.05), transparent);
            bottom: -60%; left: -20%;
            animation: orbFloat2 18s ease-in-out infinite reverse;
        }
        @keyframes orbFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(60px, -60px) scale(1.05); }
        }
        @keyframes orbFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-50px, 50px) scale(1.08); }
        }
        .welcome-card h2 {
            font-size: 2.4rem; font-weight: 800; letter-spacing: -1px;
            position: relative; z-index: 1; margin-bottom: 8px;
        }
        .welcome-card p { opacity: 0.8; font-weight: 300; position: relative; z-index: 1; margin: 0; }

        .stat-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-xl);
            padding: 32px 28px;
            transition: var(--transition-bounce);
            position: relative; overflow: hidden; height: 100%;
        }
        .stat-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: var(--gradient-aurora); opacity: 0;
            transition: var(--transition-smooth);
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
            background: rgba(255, 255, 255, 0.02);
        }
        .stat-card .icon {
            width: 48px; height: 48px;
            background: rgba(168, 85, 247, 0.03);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: var(--primary-400);
            margin-bottom: 16px; transition: var(--transition-smooth);
        }
        .stat-card:hover .icon {
            background: var(--gradient-primary); color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.12);
            transform: rotate(-6deg) scale(1.05);
        }
        .stat-card h5 {
            color: var(--text-muted); font-size: 0.75rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;
        }
        .stat-card .number {
            font-family: 'Orbitron', monospace; font-size: 2.2rem; font-weight: 800;
            background: var(--gradient-aurora);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; line-height: 1;
        }
        .stat-card-link { display: block; text-decoration: none; color: inherit; height: 100%; }
        .stat-card-link:hover .stat-card {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
            background: rgba(255, 255, 255, 0.02);
        }
        .stat-card-link:hover .stat-card::before { opacity: 1; }
        .stat-card-link:hover .stat-card .icon {
            background: var(--gradient-primary); color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.12);
            transform: rotate(-6deg) scale(1.05);
        }

        .action-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-lg);
            padding: 28px 24px; text-align: center;
            transition: var(--transition-bounce);
            display: block; height: 100%;
            position: relative; overflow: hidden;
        }
        .action-card::before {
            content: '';
            position: absolute; inset: 0;
            background: var(--gradient-primary); opacity: 0;
            transition: var(--transition-smooth);
        }
        .action-card:hover {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
        }
        .action-card:hover::before { opacity: 0.03; }
        .action-card .icon {
            width: 56px; height: 56px; margin: 0 auto 14px;
            background: rgba(168, 85, 247, 0.04);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: var(--primary-400);
            transition: var(--transition-smooth); position: relative; z-index: 1;
        }
        .action-card:hover .icon {
            background: var(--gradient-primary); color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.15);
            transform: rotate(-5deg) scale(1.05);
        }
        .action-card span {
            font-weight: 700; font-size: 0.9rem; color: var(--text-light);
            position: relative; z-index: 1;
        }
        .action-card small {
            display: block; color: var(--text-muted); font-size: 0.7rem;
            margin-top: 4px; position: relative; z-index: 1;
        }

        /* ============ CHAT ============ */
        .chat-box {
            display: flex; flex-direction: column; gap: 16px;
            max-height: 460px; overflow-y: auto; padding: 8px 4px 16px;
        }
        .chat-bubble {
            max-width: min(78%, 520px);
            padding: 14px 18px; border-radius: 20px;
            font-size: .9rem; line-height: 1.55;
            overflow-wrap: anywhere;
            transition: var(--transition-smooth);
        }
        .chat-bubble:hover { transform: translateY(-2px); }
        .chat-mine {
            align-self: flex-end; background: var(--gradient-primary); color: #fff;
            border-bottom-right-radius: 6px;
        }
        .chat-theirs {
            align-self: flex-start; background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--dark-border); color: var(--text-light);
            border-bottom-left-radius: 6px;
        }
        .chat-meta { font-size: .68rem; opacity: .65; margin-top: 6px; display: flex; gap: 6px; }
        .chat-avatar {
            width: 36px; height: 36px; border-radius: 50%; flex: 0 0 36px;
            background: var(--gradient-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem; font-weight: 700; color: #fff;
            transition: var(--transition-bounce);
        }
        .chat-avatar:hover {
            transform: scale(1.1) rotate(-4deg);
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.4);
        }

        /* ============ TIMELINE ============ */
        .timeline { position: relative; padding-left: 34px; }
        .timeline::before {
            content: '';
            position: absolute; left: 8px; top: 8px; bottom: 8px; width: 2px;
            background: linear-gradient(180deg, var(--primary-500), rgba(168, 85, 247, 0.05));
            border-radius: 2px;
        }
        .timeline-item { position: relative; padding-bottom: 32px; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-item .tl-dot {
            position: absolute; left: -34px; top: 4px;
            width: 18px; height: 18px; border-radius: 50%;
            background: var(--gradient-primary);
            border: 3px solid var(--dark-bg);
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
            transition: var(--transition-smooth);
        }
        .timeline-item:hover .tl-dot {
            transform: scale(1.2);
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.7);
        }
        .timeline-item h6 { font-weight: 700; font-size: .92rem; margin-bottom: 2px; }
        .timeline-item .tl-time { color: var(--text-muted); font-size: .75rem; margin-bottom: 6px; }
        .timeline-item p { color: var(--text-light); font-size: .86rem; margin: 0; }

        /* ============ VEHICLE CARD ============ */
        .vehicle-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-lg);
            padding: 28px;
            transition: var(--transition-bounce); height: 100%;
            position: relative; overflow: hidden;
        }
        .vehicle-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: var(--gradient-ocean); opacity: 0;
            transition: var(--transition-smooth);
        }
        .vehicle-card:hover {
            transform: translateY(-8px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
        }
        .vehicle-card:hover::before { opacity: 1; }
        .vehicle-card .vc-icon {
            width: 56px; height: 56px; border-radius: 18px;
            background: var(--gradient-ocean);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff; margin-bottom: 18px;
            box-shadow: 0 0 30px rgba(6, 182, 212, 0.2);
        }
        .vehicle-card h5 { font-weight: 700; font-size: 1.05rem; margin-bottom: 2px; }
        .vehicle-card .vc-plate {
            display: inline-block; margin-top: 6px;
            font-family: 'Orbitron', monospace; font-size: .8rem; font-weight: 800;
            color: var(--primary-300); letter-spacing: 1px;
            transition: var(--transition-smooth);
        }
        .vehicle-card:hover .vc-plate {
            color: var(--primary-200);
            text-shadow: 0 0 20px rgba(168, 85, 247, 0.4);
        }
        .vehicle-card .vc-spec {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
            margin-top: 18px; padding-top: 18px;
            border-top: 1px solid var(--dark-border);
        }
        .vehicle-card .vc-spec .spec-label { color: var(--text-muted); font-size: .68rem; text-transform: uppercase; letter-spacing: .6px; }
        .vehicle-card .vc-spec .spec-value { font-weight: 600; font-size: .88rem; margin-top: 2px; }
        .vehicle-card .vc-actions {
            display: flex; justify-content: flex-end; gap: 10px;
            margin-top: 18px; padding-top: 16px;
            border-top: 1px solid var(--dark-border);
        }
        .vc-action-btn {
            width: 38px; height: 38px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; transition: var(--transition-smooth);
            border: 1px solid transparent;
        }
        .vc-action-btn.edit { background: rgba(59, 130, 246, 0.06); color: #60a5fa; border-color: rgba(59, 130, 246, 0.12); }
        .vc-action-btn.edit:hover { background: rgba(59, 130, 246, 0.15); transform: translateY(-2px); }
        .vc-action-btn.trash { background: rgba(244, 63, 94, 0.06); color: #f87171; border-color: rgba(244, 63, 94, 0.12); }
        .vc-action-btn.trash:hover { background: rgba(244, 63, 94, 0.15); transform: translateY(-2px); }

        /* ============ MISC ============ */
        .back-link { color: var(--text-gray); font-size: .85rem; font-weight: 500; transition: var(--transition-smooth); display: inline-flex; align-items: center; gap: 6px; }
        .back-link:hover { color: var(--primary-400); }
        .back-link i { transition: var(--transition-smooth); }
        .back-link:hover i { transform: translateX(4px); }
        .text-gradient {
            background: var(--gradient-aurora);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .mono { font-family: 'Orbitron', monospace; }
        .booking-id {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: 'Orbitron', monospace; font-size: .78rem; font-weight: 800;
            color: var(--primary-300); letter-spacing: 1px;
            transition: var(--transition-smooth);
        }
        .booking-id:hover {
            color: var(--primary-200);
            text-shadow: 0 0 20px rgba(168, 85, 247, 0.4);
        }
        .booking-id::before {
            content: '\f0c3'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
            color: var(--primary-500);
        }
        .section-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; }
        .section-head h4 { font-weight: 700; font-size: 1.1rem; margin: 0; }

        .img-hover {
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: var(--transition-bounce);
        }
        .img-hover:hover {
            transform: scale(1.02);
            box-shadow: var(--shadow-elevated), 0 0 60px rgba(124, 58, 237, 0.12);
        }

        .footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            padding: 40px 0; position: relative; z-index: 1;
        }
        .footer .brand {
            font-family: 'Orbitron', monospace; font-size: 1.1rem;
            font-weight: 900; display: flex; align-items: center; gap: 12px;
        }
        .footer .brand img { height: 34px; width: auto; }
        .footer .brand .brand-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .footer .text-muted { color: var(--text-muted); font-size: 0.85rem; }

        /* ============ MOBILE NAV PANEL ============ */
        .mobile-nav-panel {
            background: rgba(8, 8, 14, 0.96);
            backdrop-filter: blur(28px) saturate(1.6);
            -webkit-backdrop-filter: blur(28px) saturate(1.6);
            border: 1px solid rgba(168, 85, 247, 0.10);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.65), var(--shadow-glow);
            max-height: calc(100vh - 110px);
            overflow-y: auto;
        }
        .mobile-nav-panel .nav-link {
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .mobile-nav-panel .nav-link:hover,
        .mobile-nav-panel .nav-link.active {
            background: rgba(168, 85, 247, 0.06);
        }

        @media (max-width: 768px) {
            .page-shell { padding: 120px 0 60px; }
            .welcome-card { padding: 32px 24px; }
            .welcome-card h2 { font-size: 1.7rem; }
            .navbar-app .brand .logo-wrapper { width: 36px; height: 36px; }
            .navbar-app .brand img { height: 32px; }
            .stat-card .number { font-size: 1.7rem; }
            .glass-card { padding: 24px 20px; }
            .page-title { font-size: 1.3rem; }
        }

        @media (max-width: 480px) {
            .navbar-app { padding: 12px 0; }
            .page-shell { padding: 100px 0 48px; }
            .page-title { font-size: 1.1rem; gap: 12px; }
            .page-title .title-icon { width: 44px; height: 44px; flex-basis: 44px; font-size: 1.05rem; }
            .stat-card { padding: 24px 20px; }
            .stat-card .number { font-size: 1.45rem; }
            .action-card { padding: 22px 14px; }
            .vehicle-card { padding: 22px 18px; }
            .chat-bubble { max-width: 90%; }
            .section-tag { font-size: .55rem; letter-spacing: 1.6px; }
        }
    </style>
</head>
<body>

    @php
        $routeName = request()->route() ? request()->route()->getName() : '';
        $nav = function ($key) use ($routeName) {
            if ($key === 'dashboard') return $routeName === 'dashboard' ? 'active' : '';
            if ($key === 'vehicles') return str_starts_with($routeName, 'vehicles') ? 'active' : '';
            if ($key === 'booking') return str_contains($routeName, 'booking') ? 'active' : '';
            if ($key === 'consultations') return str_starts_with($routeName, 'consultations') ? 'active' : '';
            return '';
        };
    @endphp

    <div class="bg-grid"></div>
    <div class="particles-container" id="particles"></div>

    <!-- NAVBAR -->
    <nav class="navbar-app" id="navbarApp">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="brand">
                    <div class="logo-wrapper">
                        <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                    </div>
                    <span class="brand-text d-none d-sm-inline">A24</span>
                </a>

                <ul class="nav d-none d-lg-flex align-items-center gap-1">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ $nav('dashboard') }}">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vehicles.index') }}" class="nav-link {{ $nav('vehicles') }}">
                            <i class="fas fa-motorcycle me-1"></i>Kendaraan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('booking.create') }}" class="nav-link {{ $nav('booking') }}">
                            <i class="fas fa-calendar-plus me-1"></i>Booking
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('consultations.index') }}" class="nav-link {{ $nav('consultations') }}">
                            <i class="fas fa-comments me-1"></i>Konsultasi
                        </a>
                    </li>
                    @if(Auth::check() && Auth::user()->isAdmin())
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
                <div class="mobile-nav-panel">
                    <ul class="nav flex-column gap-1">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ $nav('dashboard') }}">
                                <i class="fas fa-home"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('vehicles.index') }}" class="nav-link {{ $nav('vehicles') }}">
                                <i class="fas fa-motorcycle"></i>Kendaraan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('booking.create') }}" class="nav-link {{ $nav('booking') }}">
                                <i class="fas fa-calendar-plus"></i>Booking
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('consultations.index') }}" class="nav-link {{ $nav('consultations') }}">
                                <i class="fas fa-comments"></i>Konsultasi
                            </a>
                        </li>
                        @if(Auth::check() && Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                    <i class="fas fa-shield-halved"></i>Admin Panel
                                </a>
                            </li>
                        @endif
                    </ul>
                    <hr class="my-3" style="border-color:var(--dark-border);opacity:1;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-outline-purple w-100 text-center">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="page-shell">
        <div class="container position-relative" style="z-index: 2;">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
    <script>
        const navbar = document.getElementById('navbarApp');
        window.addEventListener('scroll', function () {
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
                particle.style.background = 'radial-gradient(circle, ' + colors[Math.floor(Math.random() * colors.length)] + ', transparent)';
                container.appendChild(particle);
            }
        }
        document.addEventListener('DOMContentLoaded', createParticles);
    </script>
</body>
</html>
