<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'A24 MOTOCARE')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7C3AED;
            --primary-light: #A78BFA;
            --primary-gradient-2: linear-gradient(135deg, #7C3AED 0%, #EC4899 50%, #8B5CF6 100%);
            --primary-glow: 0 0 80px rgba(124, 58, 237, 0.3);
            --dark: #0A0A0A;
            --text-gray: #9CA3AF;
        }

        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--dark);
            position: relative;
        }

        /* ============ BACKGROUND EFFECTS ============ */
        .bg-effects {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .bg-effects .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            animation: orbFloat 10s ease-in-out infinite;
        }

        .bg-effects .orb-1 { width: 500px; height: 500px; background: rgba(124, 58, 237, 0.08); top: -20%; right: -10%; }
        .bg-effects .orb-2 { width: 400px; height: 400px; background: rgba(236, 72, 153, 0.05); bottom: -20%; left: -10%; animation-delay: 2s; }
        .bg-effects .orb-3 { width: 300px; height: 300px; background: rgba(139, 92, 246, 0.04); top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: 4s; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        #particles-js {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .cursor-glow {
            position: fixed;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
            transform: translate(-50%, -50%);
        }

        /* ============ AUTH CARD ============ */
        .auth-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }

        .auth-card {
            background: rgba(18, 18, 18, 0.85);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(124, 58, 237, 0.12);
            border-radius: 24px;
            padding: 40px 40px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), var(--primary-glow);
            position: relative;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--primary-gradient-2);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ============ BACK LINK ============ */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-gray);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 24px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-back:hover { color: var(--primary-light); }

        /* ============ LOGO ============ */
        .auth-logo { text-align: center; margin-bottom: 28px; }

        .auth-logo .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: var(--primary-gradient-2);
            border-radius: 18px;
            margin-bottom: 14px;
            box-shadow: var(--primary-glow);
        }

        .auth-logo .icon-wrapper i { font-size: 1.8rem; color: white; }

        .auth-logo h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            font-weight: 900;
            background: var(--primary-gradient-2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .auth-logo p {
            color: var(--text-gray);
            font-size: 0.85rem;
            font-weight: 300;
            margin-bottom: 0;
        }

        /* ============ FORM ============ */
        .form-group { margin-bottom: 20px; position: relative; }

        .form-group .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            font-size: 1rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .form-group .form-control {
            background: rgba(255, 255, 255, 0.04);
            border: 2px solid rgba(124, 58, 237, 0.08);
            border-radius: 14px;
            padding: 14px 16px 14px 48px;
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            height: 54px;
        }

        .form-group .form-control:focus {
            background: rgba(255, 255, 255, 0.06);
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.1);
            outline: none;
        }

        .form-group .form-control::placeholder { color: rgba(156, 163, 175, 0.5); font-weight: 300; }

        .form-group .form-control:focus ~ .input-icon,
        .form-group .form-control:focus + .input-icon { color: var(--primary-light); }

        .form-group .form-control.is-invalid { border-color: #EF4444; }
        .form-group .form-control.is-invalid + .input-icon { color: #EF4444; }

        .form-group .invalid-feedback { color: #EF4444; font-size: 0.8rem; margin-top: 6px; font-weight: 400; }

        /* ============ BUTTON ============ */
        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--primary-gradient-2);
            color: white;
            font-size: 1rem;
            font-weight: 700;
            transition: all 0.4s ease;
            box-shadow: var(--primary-glow);
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 0 80px rgba(124, 58, 237, 0.5);
        }

        .btn-login:active { transform: scale(0.98); }

        .btn-login i { font-size: 1.1rem; }

        /* ============ ALERT ============ */
        .alert-custom {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.15);
            border-radius: 12px;
            padding: 12px 16px;
            color: #F87171;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-custom i { font-size: 1rem; }

        .alert-success-custom {
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.15);
            color: #34D399;
        }

        .auth-info {
            text-align: center;
            color: var(--text-gray);
            font-size: 0.9rem;
            font-weight: 300;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        /* ============ BOTTOM LINK ============ */
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(124, 58, 237, 0.06);
        }

        .auth-footer p { color: var(--text-gray); font-size: 0.9rem; font-weight: 300; margin-bottom: 0; }

        .auth-footer a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .auth-footer a:hover { color: white; }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 576px) {
            .auth-card { padding: 32px 24px; }
            .auth-logo h1 { font-size: 1.2rem; }
            .auth-logo .icon-wrapper { width: 56px; height: 56px; }
            .auth-logo .icon-wrapper i { font-size: 1.6rem; }
        }
    </style>
</head>
<body>

<!-- ============ BACKGROUND EFFECTS ============ -->
<div class="bg-effects">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<div id="particles-js"></div>
<div class="cursor-glow" id="cursorGlow"></div>

<!-- ============ CARD ============ -->
<div class="auth-wrapper">
    <div class="auth-card">

        <a href="{{ route('login') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>

        <div class="auth-logo">
            <div class="icon-wrapper"><i class="fas fa-motorcycle"></i></div>
            <h1>A24 MOTOCARE</h1>
            <p>@yield('subtitle', 'Aman, Nyaman, Terpercaya')</p>
        </div>

        @yield('card')

    </div>
</div>

<!-- ============ SCRIPTS ============ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<script>
    particlesJS('particles-js', {
        particles: {
            number: { value: 60, density: { enable: true, value_area: 800 } },
            color: { value: '#7C3AED' },
            shape: { type: 'circle' },
            opacity: { value: 0.2, random: true, anim: { enable: true, speed: 1, opacity_min: 0.05, sync: false } },
            size: { value: 3, random: true, anim: { enable: true, speed: 2, size_min: 0.1, sync: false } },
            line_linked: { enable: true, distance: 150, color: '#7C3AED', opacity: 0.08, width: 1 },
            move: { enable: true, speed: 1.5, direction: 'none', random: true, straight: false, out_mode: 'out', bounce: false }
        },
        interactivity: {
            detect_on: 'canvas',
            events: { onhover: { enable: true, mode: 'repulse' }, onclick: { enable: true, mode: 'push' }, resize: true },
            modes: { repulse: { distance: 80, duration: 0.4 }, push: { particles_nb: 3 } }
        },
        retina_detect: true
    });

    document.addEventListener('mousemove', function(e) {
        const glow = document.getElementById('cursorGlow');
        glow.style.left = e.clientX + 'px';
        glow.style.top = e.clientY + 'px';
    });
</script>

</body>
</html>
