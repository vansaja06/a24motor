<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>A24 MOTOCARE • Premium Booking Bengkel</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        /* ============================================================ */
        /* ROOT VARIABLES - Ultra Premium */
        /* ============================================================ */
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

        /* ============================================================ */
        /* GLOBAL RESET */
        /* ============================================================ */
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

        /* ============================================================ */
        /* ANIMATED GRID BACKGROUND */
        /* ============================================================ */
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

        /* ============================================================ */
        /* FLOATING PARTICLES */
        /* ============================================================ */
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

        /* ============================================================ */
        /* NAVBAR - Ultra Glass */
        /* ============================================================ */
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
            0%,
            100% {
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
            0%,
            100% {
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

        .navbar-app .nav-link:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        .navbar-app .nav-link:hover {
            color: var(--text-white);
            background: rgba(168, 85, 247, 0.03);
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

        .btn-outline-purple::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .btn-outline-purple:hover {
            border-color: var(--primary-400);
            color: var(--text-white);
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.05);
        }

        .btn-outline-purple:hover::before {
            opacity: 0.04;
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

        .btn-solid-purple::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-accent);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .btn-solid-purple:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.25);
            color: #fff;
        }

        .btn-solid-purple:hover::before {
            opacity: 0.15;
        }

        .btn-solid-purple span,
        .btn-solid-purple i {
            position: relative;
            z-index: 1;
        }

        /* ============================================================ */
        /* HERO SECTION - Cinematic */
        /* ============================================================ */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 140px 0 80px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        /* Glow Orbs - Cinematic Lighting */
        .hero .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(150px);
            pointer-events: none;
            z-index: 0;
        }

        .hero .orb--1 {
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.08), transparent);
            top: -40%;
            right: -20%;
            animation: orbFloat1 16s ease-in-out infinite;
        }

        .hero .orb--2 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.05), transparent);
            bottom: -30%;
            left: -20%;
            animation: orbFloat2 18s ease-in-out infinite reverse;
        }

        .hero .orb--3 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.03), transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 22s ease-in-out infinite;
        }

        @keyframes orbFloat1 {
            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(60px, -60px) scale(1.05);
            }
        }

        @keyframes orbFloat2 {
            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(-50px, 50px) scale(1.08);
            }
        }

        @keyframes orbFloat3 {
            0%,
            100% {
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                transform: translate(-50%, -50%) scale(1.4);
            }
        }

        /* Hero Badge - Premium */
        .hero .badge-premium {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(168, 85, 247, 0.04);
            border: 1px solid rgba(168, 85, 247, 0.06);
            padding: 8px 24px 8px 16px;
            border-radius: var(--radius-full);
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--primary-300);
            letter-spacing: 0.5px;
            margin-bottom: 32px;
            backdrop-filter: blur(10px);
            transition: var(--transition-smooth);
        }

        .hero .badge-premium:hover {
            border-color: rgba(168, 85, 247, 0.12);
            background: rgba(168, 85, 247, 0.06);
            transform: translateY(-2px);
        }

        .hero .badge-premium .dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: dotPulse 2.2s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);
        }

        @keyframes dotPulse {
            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.2;
                transform: scale(0.6);
            }
        }

        /* Hero Title - Cinematic */
        .hero h1 {
            font-size: 5rem;
            font-weight: 900;
            line-height: 1.02;
            letter-spacing: -3px;
            margin-bottom: 24px;
        }

        .hero h1 .gradient-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 300% 300%;
            animation: auroraShift 8s ease-in-out infinite;
            display: inline-block;
        }

        /* Typing Animation - Enhanced */
        .typing-wrapper {
            display: inline-flex;
            align-items: center;
            position: relative;
        }

        .typing-wrapper::before {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-aurora);
            border-radius: var(--radius-full);
            opacity: 0.15;
            filter: blur(4px);
        }

        .typing-text {
            display: inline-block;
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 300% 300%;
            animation: auroraShift 8s ease-in-out infinite;
            min-width: 200px;
            font-size: inherit;
            font-weight: 900;
        }

        .typing-cursor {
            display: inline-block;
            width: 4px;
            height: 0.85em;
            background: var(--gradient-accent);
            margin-left: 6px;
            animation: cursorBlink 0.7s step-end infinite;
            vertical-align: text-bottom;
            border-radius: 2px;
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.20);
        }

        @keyframes cursorBlink {
            0%,
            100% {
                opacity: 1;
            }
            50% {
                opacity: 0;
            }
        }

        /* Hero Subtitle */
        .hero .subtitle {
            font-size: 1.1rem;
            color: var(--text-gray);
            line-height: 2;
            max-width: 480px;
            font-weight: 300;
            margin-bottom: 40px;
        }

        .hero .subtitle strong {
            color: var(--text-white);
            font-weight: 500;
        }

        /* Hero Buttons - Premium */
        .hero .actions {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 52px;
        }

        .btn-hero-primary {
            background: var(--gradient-primary);
            color: #fff;
            padding: 18px 48px;
            border: none;
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--glow-purple);
            transition: var(--transition-bounce);
            position: relative;
            overflow: hidden;
        }

        .btn-hero-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-aurora);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .btn-hero-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), transparent);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .btn-hero-primary:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 0 100px rgba(124, 58, 237, 0.35);
            color: #fff;
        }

        .btn-hero-primary:hover::before {
            opacity: 0.1;
        }

        .btn-hero-primary:hover::after {
            opacity: 1;
        }

        .btn-hero-primary i,
        .btn-hero-primary span {
            position: relative;
            z-index: 1;
        }

        .btn-hero-primary .arrow-icon {
            transition: var(--transition-smooth);
        }

        .btn-hero-primary:hover .arrow-icon {
            transform: translateX(4px);
        }

        .btn-hero-outline {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-white);
            padding: 18px 48px;
            border: 1.5px solid rgba(168, 85, 247, 0.08);
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 14px;
            transition: var(--transition-bounce);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .btn-hero-outline::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .btn-hero-outline:hover {
            background: rgba(168, 85, 247, 0.04);
            border-color: var(--primary-400);
            color: var(--text-white);
            transform: translateY(-4px);
            box-shadow: 0 0 60px rgba(168, 85, 247, 0.04);
        }

        .btn-hero-outline:hover::before {
            opacity: 0.03;
        }

        .btn-hero-outline i,
        .btn-hero-outline span {
            position: relative;
            z-index: 1;
        }

        /* Hero Stats - Enhanced */
        .hero .stats {
            display: flex;
            gap: 64px;
        }

        .hero .stats .stat-item {
            position: relative;
            padding: 4px 0;
        }

        .hero .stats .stat-item::after {
            content: '';
            position: absolute;
            right: -32px;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 40px;
            background: var(--dark-border);
        }

        .hero .stats .stat-item:last-child::after {
            display: none;
        }

        .hero .stats .number {
            font-family: 'Orbitron', monospace;
            font-size: 2.4rem;
            font-weight: 800;
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            line-height: 1;
            letter-spacing: -1px;
        }

        .hero .stats .number .plus-sign {
            font-size: 1.4rem;
            -webkit-text-fill-color: var(--primary-400);
        }

        .hero .stats .label {
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 400;
            margin-top: 4px;
            letter-spacing: 0.5px;
        }

        /* ============================================================ */
        /* ORBIT - 3D Holographic Style */
        /* ============================================================ */
        .orbit-wrapper {
            position: relative;
            width: 520px;
            height: 520px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Holographic Rings */
        .orbit-wrapper .ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(168, 85, 247, 0.02);
            pointer-events: none;
        }

        .orbit-wrapper .ring--1 {
            inset: 15px;
            animation: ringSpin 30s linear infinite;
            border-color: rgba(168, 85, 247, 0.03);
        }

        .orbit-wrapper .ring--2 {
            inset: 45px;
            animation: ringSpin 40s linear infinite reverse;
            border-color: rgba(236, 72, 153, 0.02);
            border-style: dashed;
        }

        .orbit-wrapper .ring--3 {
            inset: 75px;
            animation: ringSpin 50s linear infinite;
            border-color: rgba(6, 182, 212, 0.02);
            border-width: 2px;
        }

        @keyframes ringSpin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Center Logo - Premium 3D */
        .orbit-center {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--glow-purple), inset 0 0 80px rgba(255, 255, 255, 0.02);
            animation: centerFloat 6s ease-in-out infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        .orbit-center::before {
            content: '';
            position: absolute;
            inset: -30px;
            border-radius: 50%;
            background: var(--gradient-aurora);
            filter: blur(60px);
            opacity: 0.15;
            animation: centerPulse 5s ease-in-out infinite;
        }

        @keyframes centerPulse {
            0%,
            100% {
                transform: scale(1);
                opacity: 0.15;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }
        }

        .orbit-center::after {
            content: '';
            position: absolute;
            inset: 4px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.02);
            background: rgba(0, 0, 0, 0.02);
        }

        .orbit-center img {
            width: 65%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 40px rgba(255, 255, 255, 0.05));
            position: relative;
            z-index: 1;
        }

        @keyframes centerFloat {
            0%,
            100% {
                transform: translate(-50%, -50%) translateY(0);
                box-shadow: var(--glow-purple);
            }
            50% {
                transform: translate(-50%, -50%) translateY(-16px);
                box-shadow: 0 0 120px rgba(124, 58, 237, 0.25);
            }
        }

        /* Orbit Items - Holographic Glass */
        .orbit-item {
            position: absolute;
            background: rgba(10, 10, 15, 0.7);
            backdrop-filter: blur(24px) saturate(1.6);
            -webkit-backdrop-filter: blur(24px) saturate(1.6);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-md);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card), 0 0 40px rgba(0, 0, 0, 0.20);
            min-width: 155px;
            transition: var(--transition-bounce);
            z-index: 3;
            cursor: default;
        }

        .orbit-item::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: var(--radius-md);
            background: var(--gradient-aurora);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .orbit-item:hover::before {
            opacity: 0.03;
        }

        .orbit-item:hover {
            border-color: var(--dark-border-hover);
            transform: scale(1.1) !important;
            box-shadow: var(--shadow-elevated), 0 0 80px rgba(168, 85, 247, 0.04);
            background: rgba(18, 18, 26, 0.85);
        }

        .orbit-item .icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            background: rgba(168, 85, 247, 0.04);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-400);
            font-size: 0.95rem;
            transition: var(--transition-smooth);
            position: relative;
            z-index: 1;
        }

        .orbit-item:hover .icon {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.15);
            transform: rotate(-5deg) scale(1.05);
        }

        .orbit-item .text {
            position: relative;
            z-index: 1;
        }

        .orbit-item .text small {
            display: block;
            color: var(--text-muted);
            font-size: 0.45rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 700;
        }

        .orbit-item .text strong {
            color: var(--text-white);
            font-size: 0.8rem;
            font-weight: 700;
        }

        /* Orbit Item Positions */
        .orbit-item.pos-1 {
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            animation: floatDown1 5s ease-in-out infinite;
        }
        .orbit-item.pos-2 {
            top: 8%;
            right: -25px;
            transform: translateX(25%);
            animation: floatRight1 5.5s ease-in-out infinite 0.8s;
        }
        .orbit-item.pos-3 {
            bottom: 8%;
            right: -25px;
            transform: translateX(25%);
            animation: floatRight2 6s ease-in-out infinite 1.6s;
        }
        .orbit-item.pos-4 {
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            animation: floatUp1 5.5s ease-in-out infinite 2.4s;
        }
        .orbit-item.pos-5 {
            bottom: 8%;
            left: -25px;
            transform: translateX(-25%);
            animation: floatLeft1 6s ease-in-out infinite 3.2s;
        }
        .orbit-item.pos-6 {
            top: 8%;
            left: -25px;
            transform: translateX(-25%);
            animation: floatLeft2 5.5s ease-in-out infinite 4s;
        }

        @keyframes floatDown1 {
            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }
            50% {
                transform: translateX(-50%) translateY(14px);
            }
        }
        @keyframes floatUp1 {
            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }
            50% {
                transform: translateX(-50%) translateY(-14px);
            }
        }
        @keyframes floatRight1 {
            0%,
            100% {
                transform: translateX(25%) translateY(0);
            }
            50% {
                transform: translateX(25%) translateY(-14px);
            }
        }
        @keyframes floatRight2 {
            0%,
            100% {
                transform: translateX(25%) translateY(0);
            }
            50% {
                transform: translateX(25%) translateY(14px);
            }
        }
        @keyframes floatLeft1 {
            0%,
            100% {
                transform: translateX(-25%) translateY(0);
            }
            50% {
                transform: translateX(-25%) translateY(14px);
            }
        }
        @keyframes floatLeft2 {
            0%,
            100% {
                transform: translateX(-25%) translateY(0);
            }
            50% {
                transform: translateX(-25%) translateY(-14px);
            }
        }

        /* ============================================================ */
        /* FEATURES SECTION - Premium Cards */
        /* ============================================================ */
        .features-section {
            padding: 120px 0;
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            position: relative;
            z-index: 1;
        }

        .features-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--gradient-aurora);
            opacity: 0.05;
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
            transition: var(--transition-smooth);
        }

        .section-tag:hover {
            background: rgba(168, 85, 247, 0.06);
            border-color: rgba(168, 85, 247, 0.08);
            transform: translateY(-2px);
        }

        .section-title {
            font-size: 3.2rem;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 10px;
        }

        .section-title .gradient-text {
            background: var(--gradient-aurora);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 300% 300%;
            animation: auroraShift 8s ease-in-out infinite;
        }

        .section-sub {
            color: var(--text-muted);
            font-size: 1.05rem;
            font-weight: 300;
            max-width: 500px;
            margin: 0 auto;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 60px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-xl);
            padding: 40px 36px;
            transition: var(--transition-bounce);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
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

        .feature-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-aurora);
            opacity: 0;
            transition: var(--transition-smooth);
            pointer-events: none;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover::after {
            opacity: 0.01;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            border-color: var(--dark-border-hover);
            box-shadow: var(--shadow-elevated), var(--shadow-glow);
            background: rgba(255, 255, 255, 0.02);
        }

        .feature-card .icon {
            width: 60px;
            height: 60px;
            background: rgba(168, 85, 247, 0.03);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--primary-400);
            margin-bottom: 20px;
            transition: var(--transition-smooth);
            position: relative;
            z-index: 1;
        }

        .feature-card:hover .icon {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.12);
            transform: rotate(-6deg) scale(1.05);
        }

        .feature-card .card-number {
            position: absolute;
            top: 20px;
            right: 24px;
            font-family: 'Orbitron', monospace;
            font-size: 2.4rem;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.02);
            transition: var(--transition-smooth);
        }

        .feature-card:hover .card-number {
            color: rgba(168, 85, 247, 0.04);
            transform: scale(1.1);
        }

        .feature-card h5 {
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 10px;
            color: var(--text-white);
            position: relative;
            z-index: 1;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.85rem;
            line-height: 1.8;
            font-weight: 300;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        /* ============================================================ */
        /* CTA SECTION - Premium Gradient Box */
        /* ============================================================ */
        .cta {
            padding: 120px 0;
            background: var(--dark-bg);
            position: relative;
            z-index: 1;
        }

        .cta-box {
            background: var(--gradient-primary);
            border-radius: var(--radius-2xl);
            padding: 72px 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--glow-purple), inset 0 1px 0 rgba(255, 255, 255, 0.02);
        }

        .cta-box .glow-sphere {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .cta-box .glow-sphere--1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03), transparent);
            top: -60%;
            right: -20%;
            animation: orbFloat1 20s ease-in-out infinite;
        }

        .cta-box .glow-sphere--2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 0, 0, 0.05), transparent);
            bottom: -60%;
            left: -20%;
            animation: orbFloat2 18s ease-in-out infinite reverse;
        }

        .cta-box .glow-sphere--3 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.02), transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 25s ease-in-out infinite;
        }

        .cta-box h2 {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1.5px;
            position: relative;
            z-index: 1;
            margin-bottom: 8px;
        }

        .cta-box p {
            opacity: 0.75;
            font-weight: 300;
            margin-bottom: 32px;
            position: relative;
            z-index: 1;
            font-size: 1.05rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta-white {
            background: #fff;
            color: var(--primary-800);
            padding: 18px 56px;
            border: none;
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 14px;
            transition: var(--transition-bounce);
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .btn-cta-white:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 16px 60px rgba(0, 0, 0, 0.12);
            color: var(--primary-800);
        }

        .btn-cta-white .arrow-icon {
            transition: var(--transition-smooth);
        }

        .btn-cta-white:hover .arrow-icon {
            transform: translateX(4px);
        }

        /* ============================================================ */
        /* FOOTER - Premium */
        /* ============================================================ */
        .footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            padding: 56px 0;
            position: relative;
            z-index: 1;
        }

        .footer .brand {
            font-family: 'Orbitron', monospace;
            font-size: 1.2rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer .brand img {
            height: 38px;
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

        .footer a {
            color: var(--text-muted);
            transition: var(--transition-smooth);
            font-size: 0.85rem;
        }

        .footer a:hover {
            color: var(--primary-400);
        }

        .footer-social {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(168, 85, 247, 0.02);
            border: 1px solid var(--dark-border);
            transition: var(--transition-bounce);
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .footer-social a::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: var(--transition-smooth);
        }

        .footer-social a:hover {
            border-color: transparent;
            color: #fff;
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 0 60px rgba(124, 58, 237, 0.08);
        }

        .footer-social a:hover::before {
            opacity: 1;
        }

        .footer-social a i {
            position: relative;
            z-index: 1;
        }

        .footer-divider {
            height: 1px;
            background: var(--dark-border);
            margin: 24px 0;
        }

        /* ============================================================ */
        /* RESPONSIVE - Ultra Premium */
        /* ============================================================ */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3.8rem;
            }
            .orbit-wrapper {
                width: 440px;
                height: 440px;
            }
            .orbit-center {
                width: 140px;
                height: 140px;
            }
            .orbit-item {
                padding: 12px 18px;
                min-width: 125px;
            }
            .orbit-item .text strong {
                font-size: 0.7rem;
            }
            .section-title {
                font-size: 2.8rem;
            }
            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .cta-box {
                padding: 56px 48px;
            }
            .cta-box h2 {
                font-size: 2.4rem;
            }
            .typing-text {
                min-width: 160px;
            }
            .hero .stats {
                gap: 40px;
            }
            .hero .stats .stat-item::after {
                right: -20px;
            }
            .hero .stats .number {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .navbar-app .nav-link {
                padding: 6px 14px;
                font-size: 0.8rem;
            }
            .btn-outline-purple,
            .btn-solid-purple {
                padding: 6px 18px;
                font-size: 0.8rem;
            }
            .hero h1 {
                font-size: 2.8rem;
                letter-spacing: -1.5px;
            }
            .hero .subtitle {
                font-size: 0.95rem;
            }
            .hero .stats {
                gap: 28px;
                flex-wrap: wrap;
            }
            .hero .stats .number {
                font-size: 1.8rem;
            }
            .hero .stats .stat-item::after {
                display: none;
            }
            .orbit-wrapper {
                width: 360px;
                height: 360px;
            }
            .orbit-center {
                width: 110px;
                height: 110px;
            }
            .orbit-item {
                padding: 10px 14px;
                min-width: 95px;
                gap: 10px;
            }
            .orbit-item .icon {
                width: 32px;
                height: 32px;
                min-width: 32px;
                font-size: 0.75rem;
            }
            .orbit-item .text strong {
                font-size: 0.6rem;
            }
            .orbit-item .text small {
                font-size: 0.4rem;
                letter-spacing: 0.8px;
            }
            .typing-text {
                min-width: 120px;
                font-size: 2.2rem;
            }
            .navbar-app .brand .logo-wrapper {
                width: 36px;
                height: 36px;
            }
            .navbar-app .brand img {
                height: 32px;
            }
            .section-title {
                font-size: 2.2rem;
            }
            .feature-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .cta-box {
                padding: 40px 28px;
            }
            .cta-box h2 {
                font-size: 1.8rem;
            }
            .btn-hero-primary,
            .btn-hero-outline {
                padding: 14px 32px;
                font-size: 0.85rem;
            }
            .feature-card {
                padding: 32px 28px;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 120px 0 40px;
            }
            .hero h1 {
                font-size: 2.2rem;
                letter-spacing: -1px;
            }
            .hero .actions {
                flex-direction: column;
                align-items: stretch;
            }
            .hero .actions .btn-hero-primary,
            .hero .actions .btn-hero-outline {
                justify-content: center;
            }
            .orbit-wrapper {
                width: 300px;
                height: 300px;
            }
            .orbit-center {
                width: 90px;
                height: 90px;
            }
            .orbit-center img {
                width: 55%;
            }
            .orbit-item {
                padding: 8px 12px;
                min-width: 75px;
                gap: 8px;
                border-radius: var(--radius-sm);
            }
            .orbit-item .icon {
                width: 26px;
                height: 26px;
                min-width: 26px;
                font-size: 0.6rem;
                border-radius: 6px;
            }
            .orbit-item .text strong {
                font-size: 0.5rem;
            }
            .orbit-item .text small {
                font-size: 0.35rem;
                letter-spacing: 0.5px;
            }
            .typing-text {
                min-width: 100px;
                font-size: 1.8rem;
            }
            .typing-cursor {
                height: 0.7em;
            }
            .navbar-app .brand img {
                height: 28px;
            }
            .section-title {
                font-size: 1.8rem;
                letter-spacing: -1px;
            }
            .section-sub {
                font-size: 0.9rem;
            }
            .cta-box {
                padding: 32px 20px;
                border-radius: var(--radius-xl);
            }
            .cta-box h2 {
                font-size: 1.5rem;
            }
            .cta-box p {
                font-size: 0.9rem;
            }
            .btn-cta-white {
                padding: 14px 32px;
                font-size: 0.85rem;
            }
            .hero .badge-premium {
                font-size: 0.6rem;
                padding: 4px 16px 4px 12px;
                gap: 8px;
            }
            .hero .stats .number {
                font-size: 1.5rem;
            }
            .hero .stats .label {
                font-size: 0.65rem;
            }
            .hero .stats {
                gap: 20px;
            }
            .footer .brand img {
                height: 28px;
            }
            .footer-social a {
                width: 36px;
                height: 36px;
                font-size: 0.8rem;
            }
            .orbit-wrapper .ring {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================ -->
    <!-- BACKGROUND: GRID + PARTICLES -->
    <!-- ============================================================ -->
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
                        <a href="#features" class="nav-link">Fitur</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link">
                                <i class="fas fa-home me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-outline-purple">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn-outline-purple">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn-solid-purple">
                                <i class="fas fa-user-plus me-1"></i><span>Daftar</span>
                            </a>
                        </li>
                    @endauth
                </ul>

                <button class="btn d-lg-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                    <i class="fas fa-bars fs-4"></i>
                </button>

            </div>

            <div class="collapse d-lg-none mt-3" id="mobileNav">
                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a href="#features" class="nav-link px-0">Fitur</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link px-0">
                                <i class="fas fa-home me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-outline-purple w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn-outline-purple d-block text-center">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn-solid-purple d-block text-center">
                                <i class="fas fa-user-plus me-1"></i><span>Daftar</span>
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================================ -->
    <!-- HERO - Cinematic Section -->
    <!-- ============================================================ -->
    <section class="hero">
        <!-- Cinematic Orbs -->
        <div class="orb orb--1"></div>
        <div class="orb orb--2"></div>
        <div class="orb orb--3"></div>

        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center gy-5">

                <!-- Left: Content -->
                <div class="col-lg-6">
                    <div class="badge-premium">
                        <span class="dot"></span>
                        <span>#1 Booking Bengkel Online • 500+ Servis</span>
                        <i class="fas fa-chevron-right ms-1" style="font-size:0.6rem;opacity:0.5;"></i>
                    </div>
                    <h1>
                        Booking Servis<br>
                        <span class="gradient-text">Kendaraan</span><br>
                        <span class="typing-wrapper">
                            <span class="typing-text" id="typingText">Jadi Mudah</span>
                            <span class="typing-cursor"></span>
                        </span>
                    </h1>
                    <p class="subtitle">
                        Platform booking bengkel modern dengan transparansi penuh.
                        Pantau <strong>progress</strong>, konsultasi, dan estimasi biaya <strong>real‑time</strong>.
                    </p>
                    <div class="actions">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                <i class="fas fa-home"></i>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-hero-primary">
                                <i class="fas fa-rocket"></i>
                                <span>Mulai Sekarang</span>
                                <i class="fas fa-arrow-right arrow-icon"></i>
                            </a>
                            <a href="#features" class="btn-hero-outline">
                                <i class="fas fa-arrow-down"></i>
                                <span>Lihat Fitur</span>
                            </a>
                        @endauth
                    </div>
                    <div class="stats">
                        <div class="stat-item">
                            <span class="number">500<span class="plus-sign">+</span></span>
                            <span class="label">Booking Selesai</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">98<span class="plus-sign">%</span></span>
                            <span class="label">Kepuasan</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">4.9</span>
                            <span class="label">Rating</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Orbit -->
                <div class="col-lg-6">
                    <div class="orbit-wrapper">

                        <!-- Holographic Rings -->
                        <div class="ring ring--1"></div>
                        <div class="ring ring--2"></div>
                        <div class="ring ring--3"></div>

                        <!-- Center Logo -->
                        <div class="orbit-center">
                            <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                        </div>

                        <!-- 6 Orbit Items -->
                        <div class="orbit-item pos-1">
                            <div class="icon"><i class="fas fa-calendar-check"></i></div>
                            <div class="text">
                                <small>Booking</small>
                                <strong>Mudah &amp; Cepat</strong>
                            </div>
                        </div>

                        <div class="orbit-item pos-2">
                            <div class="icon"><i class="fas fa-chart-line"></i></div>
                            <div class="text">
                                <small>Progress</small>
                                <strong>Real‑time</strong>
                            </div>
                        </div>

                        <div class="orbit-item pos-3">
                            <div class="icon"><i class="fas fa-headset"></i></div>
                            <div class="text">
                                <small>Konsultasi</small>
                                <strong>Service Advisor</strong>
                            </div>
                        </div>

                        <div class="orbit-item pos-4">
                            <div class="icon"><i class="fas fa-wallet"></i></div>
                            <div class="text">
                                <small>Biaya</small>
                                <strong>Estimasi</strong>
                            </div>
                        </div>

                        <div class="orbit-item pos-5">
                            <div class="icon"><i class="fas fa-bell"></i></div>
                            <div class="text">
                                <small>Notifikasi</small>
                                <strong>Reminder</strong>
                            </div>
                        </div>

                        <div class="orbit-item pos-6">
                            <div class="icon"><i class="fas fa-star"></i></div>
                            <div class="text">
                                <small>Ulasan</small>
                                <strong>Rating</strong>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FEATURES SECTION -->
    <!-- ============================================================ -->
    <section class="features-section" id="features">
        <div class="container">

            <div class="text-center">
                <span class="section-tag">✦ Fitur Unggulan</span>
                <h2 class="section-title">
                    Layanan <span class="gradient-text">Premium</span>
                </h2>
                <p class="section-sub">Kemudahan booking servis dengan fitur canggih</p>
            </div>

            <div class="feature-grid">
                <div class="feature-card">
                    <span class="card-number">01</span>
                    <div class="icon"><i class="fas fa-calendar-plus"></i></div>
                    <h5>Booking Online</h5>
                    <p>Reservasi servis tanpa antri. Pilih tanggal dan jam sesuai keinginan.</p>
                </div>
                <div class="feature-card">
                    <span class="card-number">02</span>
                    <div class="icon"><i class="fas fa-route"></i></div>
                    <h5>Progress Servis</h5>
                    <p>Pantau setiap tahapan servis secara transparan dan real‑time.</p>
                </div>
                <div class="feature-card">
                    <span class="card-number">03</span>
                    <div class="icon"><i class="fas fa-comments"></i></div>
                    <h5>Service Advisor</h5>
                    <p>Konsultasi langsung dengan admin profesional untuk solusi terbaik.</p>
                </div>
                <div class="feature-card">
                    <span class="card-number">04</span>
                    <div class="icon"><i class="fas fa-wallet"></i></div>
                    <h5>Estimasi Biaya</h5>
                    <p>Dapatkan perkiraan biaya servis tanpa biaya tersembunyi.</p>
                </div>
                <div class="feature-card">
                    <span class="card-number">05</span>
                    <div class="icon"><i class="fas fa-bell"></i></div>
                    <h5>Reminder Servis</h5>
                    <p>Notifikasi pengingat servis berkala agar kendaraan selalu prima.</p>
                </div>
                <div class="feature-card">
                    <span class="card-number">06</span>
                    <div class="icon"><i class="fas fa-star"></i></div>
                    <h5>Rating &amp; Ulasan</h5>
                    <p>Berikan penilaian dan bantu kami tingkatkan kualitas layanan.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================================ -->
    <!-- CTA SECTION -->
    <!-- ============================================================ -->
    <section class="cta">
        <div class="container">
            <div class="cta-box">
                <div class="glow-sphere glow-sphere--1"></div>
                <div class="glow-sphere glow-sphere--2"></div>
                <div class="glow-sphere glow-sphere--3"></div>
                <h2>Siap Booking Servis?</h2>
                <p>Daftar sekarang dan nikmati kemudahan booking bengkel online.</p>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-cta-white">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-cta-white">
                        <i class="fas fa-user-plus"></i>
                        <span>Daftar Gratis</span>
                        <i class="fas fa-arrow-right arrow-icon"></i>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FOOTER -->
    <!-- ============================================================ -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-4">
                    <div class="brand">
                        <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE">
                        <span class="brand-text">A24</span>
                    </div>
                    <p class="text-muted mt-2 mb-0">Solusi digital booking bengkel terpercaya.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <p class="text-muted mb-0">&copy; 2024 A24 MOTOCARE</p>
                </div>
            </div>
            <div class="footer-divider"></div>
            <div class="text-center">
                <p class="text-muted" style="font-size:0.7rem;letter-spacing:0.5px;">
                    <i class="fas fa-shield-alt me-1"></i> Protected &bull; Premium Service
                </p>
            </div>
        </div>
    </footer>

    <!-- ============================================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================================ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
    <script>
        // ============================================================
        // 1. NAVBAR SCROLL
        // ============================================================
        const navbar = document.getElementById('navbarApp');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ============================================================
        // 2. TYPING ANIMATION - Enhanced
        // ============================================================
        const words = [
            'Jadi Mudah',
            'Tanpa Antri',
            'Transparan',
            'Terpercaya',
            'Cepat & Tepat',
            'Modern'
        ];

        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingElement = document.getElementById('typingText');
        const typingSpeed = 70;
        const deletingSpeed = 35;
        const pauseTime = 2200;

        function typeEffect() {
            const currentWord = words[wordIndex];

            if (isDeleting) {
                typingElement.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentWord.length) {
                setTimeout(() => {
                    isDeleting = true;
                    typeEffect();
                }, pauseTime);
                return;
            }

            if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                setTimeout(typeEffect, 250);
                return;
            }

            const speed = isDeleting ? deletingSpeed : typingSpeed;
            setTimeout(typeEffect, speed);
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(typeEffect, 500);
        });

        // ============================================================
        // 3. PARTICLES - Enhanced
        // ============================================================
        function createParticles() {
            const container = document.getElementById('particles');
            const count = 35;

            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                const size = 3 + Math.random() * 10;
                const left = Math.random() * 100;
                const duration = 25 + Math.random() * 45;
                const delay = Math.random() * 35;

                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = left + '%';
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = delay + 's';

                // Random color variation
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

        // ============================================================
        // 4. SMOOTH SCROLL FOR NAV LINKS
        // ============================================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>
</html>