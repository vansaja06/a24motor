<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'A24 MOTOCARE') }} • {{ $__env->yieldContent('pageTitle') ?: 'Autentikasi' }}</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary-400: #c084fc;
                --primary-500: #a855f7;
                --primary-600: #9333ea;
                --primary-800: #6b21a8;
                --dark-bg: #050508;
                --dark-card: #0a0a0f;
                --dark-border: rgba(255, 255, 255, 0.05);
                --text-white: #ffffff;
                --text-gray: #9ca3af;
                --text-muted: #6b7280;
                --gradient-primary: linear-gradient(135deg, #7c3aed 0%, #6d28d9 40%, #4c1d95 100%);
                --gradient-accent: linear-gradient(135deg, #7c3aed 0%, #a855f7 35%, #ec4899 70%, #f43f5e 100%);
                --glow-purple: 0 0 100px rgba(124, 58, 237, 0.15);
                --radius-md: 16px;
                --radius-lg: 24px;
                --radius-full: 9999px;
                --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                --transition-bounce: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            }

            * { margin: 0; padding: 0; box-sizing: border-box; }

            body {
                font-family: 'Inter', -apple-system, sans-serif;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 40px 20px;
                background: var(--dark-bg);
                color: var(--text-white);
                -webkit-font-smoothing: antialiased;
                position: relative;
                overflow-x: hidden;
            }

            .bg-grid {
                position: fixed; inset: 0; pointer-events: none; z-index: 0;
                background-image:
                    linear-gradient(rgba(168, 85, 247, 0.015) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(168, 85, 247, 0.015) 1px, transparent 1px);
                background-size: 60px 60px;
            }

            .orb {
                position: fixed; border-radius: 50%; filter: blur(140px); pointer-events: none; z-index: 0;
            }
            .orb--1 { width: 600px; height: 600px; background: rgba(124, 58, 237, 0.08); top: -30%; right: -15%; animation: orbFloat1 18s ease-in-out infinite; }
            .orb--2 { width: 450px; height: 450px; background: rgba(236, 72, 153, 0.05); bottom: -25%; left: -15%; animation: orbFloat2 20s ease-in-out infinite reverse; }

            @keyframes orbFloat1 {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(50px, -50px) scale(1.05); }
            }
            @keyframes orbFloat2 {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(-40px, 40px) scale(1.08); }
            }

            a { text-decoration: none; color: inherit; }

            .auth-card {
                position: relative; z-index: 1;
                width: 100%; max-width: 440px;
                background: rgba(10, 10, 15, 0.72);
                backdrop-filter: blur(40px) saturate(1.6);
                -webkit-backdrop-filter: blur(40px) saturate(1.6);
                border: 1px solid var(--dark-border);
                border-radius: var(--radius-lg);
                padding: 40px;
                box-shadow: 0 24px 80px rgba(0, 0, 0, 0.55), var(--glow-purple);
                animation: fadeUp .6s ease both;
                overflow: hidden;
            }
            .auth-card::before {
                content: '';
                position: absolute; top: 0; left: 0; right: 0; height: 2px;
                background: var(--gradient-accent); opacity: .9;
            }

            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(24px) scale(.98); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }

            .auth-logo {
                text-align: center; margin-bottom: 28px;
                display: flex; flex-direction: column; align-items: center;
            }
            .auth-logo img { height: 64px; width: auto; margin-bottom: 14px; filter: drop-shadow(0 0 30px rgba(124, 58, 237, 0.3)); }
            .auth-logo h1 {
                font-family: 'Orbitron', monospace; font-size: 1.35rem; font-weight: 900; letter-spacing: 1px;
                background: var(--gradient-accent);
                -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            }
            .auth-logo p { color: var(--text-muted); font-size: .85rem; margin: 4px 0 0; }

            .auth-hint { color: var(--text-gray); font-size: .88rem; line-height: 1.7; margin-bottom: 22px; }

            .auth-status {
                background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.18);
                color: #4ade80; border-radius: var(--radius-md);
                padding: 12px 16px; font-size: .85rem; margin-bottom: 18px;
            }

            .form-group { margin-bottom: 18px; }

            .form-label {
                display: block; font-size: .78rem; font-weight: 600; color: var(--text-gray);
                margin-bottom: 8px;
            }

            .input-wrap { position: relative; }
            .input-wrap i {
                position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
                color: var(--text-muted); font-size: .9rem; transition: var(--transition-smooth); z-index: 2;
            }
            .input-wrap .input-field { padding-left: 46px; }

            .input-field {
                width: 100%;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.06);
                border-radius: var(--radius-md);
                padding: 13px 16px;
                color: var(--text-white);
                font-size: .9rem;
                transition: var(--transition-smooth);
                outline: none;
            }
            .input-field::placeholder { color: var(--text-muted); }
            .input-field:hover { border-color: rgba(168, 85, 247, 0.3); }
            .input-field:focus {
                border-color: var(--primary-500);
                box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.12);
                background: rgba(255, 255, 255, 0.04);
            }
            .input-field:focus ~ i,
            .input-field:focus + i { color: var(--primary-400); }
            .input-field.has-error { border-color: rgba(244, 63, 94, 0.5); }

            .input-error { color: #f87171; font-size: .76rem; margin-top: 6px; display: block; }

            .btn-primary {
                display: inline-flex; align-items: center; justify-content: center; gap: 10px;
                background: var(--gradient-primary); color: #fff;
                border: none; border-radius: var(--radius-full);
                padding: 13px 28px; font-size: .88rem; font-weight: 700;
                box-shadow: 0 0 40px rgba(124, 58, 237, 0.2);
                transition: var(--transition-bounce); cursor: pointer;
            }
            .btn-primary:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 0 70px rgba(124, 58, 237, 0.4); }
            .btn-primary:active { transform: translateY(0) scale(0.97); }
            .btn-primary.btn-block { width: 100%; }

            .btn-link {
                display: inline-flex; align-items: center; gap: 6px;
                background: none; border: none; cursor: pointer;
                color: var(--text-gray); font-size: .85rem; transition: var(--transition-smooth);
            }
            .btn-link:hover { color: var(--primary-400); }

            .auth-footer {
                text-align: center; margin-top: 24px; padding-top: 20px;
                border-top: 1px solid var(--dark-border);
            }
            .auth-footer p { color: var(--text-gray); font-size: .85rem; margin: 0; }
            .auth-footer a { color: var(--primary-400); font-weight: 600; transition: var(--transition-smooth); }
            .auth-footer a:hover { color: var(--text-white); }

            @media (max-width: 576px) {
                .auth-card { padding: 28px 22px; }
            }
        </style>
    </head>
    <body>
        <div class="bg-grid"></div>
        <div class="orb orb--1"></div>
        <div class="orb orb--2"></div>

        <div class="auth-card">
            <div class="auth-logo">
                <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                <h1>A24 MOTOCARE</h1>
                <p>Aman, Nyaman, Terpercaya</p>
            </div>

            {{ $slot }}
        </div>
    </body>
</html>
