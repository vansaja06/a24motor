@props(['header' => null])

@php
    $menus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-solid fa-gauge-high', 'pattern' => 'admin.dashboard'],
        ['label' => 'Booking', 'route' => 'admin.bookings.index', 'icon' => 'fa-solid fa-calendar-check', 'pattern' => 'admin.bookings.*'],
        ['label' => 'Konsultasi', 'route' => 'admin.consultations.index', 'icon' => 'fa-solid fa-comments', 'pattern' => 'admin.consultations.*'],
        ['label' => 'Antrean', 'route' => 'admin.queues.index', 'icon' => 'fa-solid fa-list-ol', 'pattern' => 'admin.queues.*'],
        ['label' => 'Layanan', 'route' => 'admin.services.index', 'icon' => 'fa-solid fa-screwdriver-wrench', 'pattern' => 'admin.services.*'],
        ['label' => 'Promosi', 'route' => 'admin.promotions.index', 'icon' => 'fa-solid fa-tags', 'pattern' => 'admin.promotions.*'],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'fa-solid fa-users', 'pattern' => 'admin.users.*'],
        ['label' => 'Laporan', 'route' => 'admin.reports.index', 'icon' => 'fa-solid fa-chart-line', 'pattern' => 'admin.reports.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'A24 MOTOCARE') }} • Admin</title>

        <!-- Fonts & Icons (same as landing page) -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')

        <style>
            /* ============================================================ */
            /* ROOT VARIABLES - Match A24 Landing Theme */
            /* ============================================================ */
            :root {
                --primary-50:#faf5ff; --primary-100:#f3e8ff; --primary-200:#e9d5ff;
                --primary-300:#d8b4fe; --primary-400:#c084fc; --primary-500:#a855f7;
                --primary-600:#9333ea; --primary-700:#7e22ce; --primary-800:#6b21a8;
                --primary-900:#581c87; --primary-950:#3b0764;
                --secondary-500:#ec4899; --secondary-600:#db2777;
                --tertiary-500:#06b6d4; --tertiary-600:#0891b2;
                --dark-bg:#050508;
                --dark-card:#0a0a0f;
                --dark-card-hover:#12121a;
                --dark-elevated:#0f0f18;
                --dark-border:rgba(255,255,255,0.05);
                --dark-border-hover:rgba(168,85,247,0.16);
                --text-white:#ffffff;
                --text-gray:#9ca3af;
                --text-muted:#6b7280;
                --text-light:#e5e7eb;
                --gradient-primary:linear-gradient(135deg,#7c3aed 0%,#6d28d9 40%,#4c1d95 100%);
                --gradient-accent:linear-gradient(135deg,#7c3aed 0%,#a855f7 35%,#ec4899 70%,#f43f5e 100%);
                --gradient-aurora:linear-gradient(135deg,#7c3aed 0%,#a855f7 20%,#ec4899 40%,#f43f5e 60%,#a855f7 80%,#7c3aed 100%);
                --gradient-ocean:linear-gradient(135deg,#06b6d4 0%,#3b82f6 50%,#7c3aed 100%);
                --gradient-sunset:linear-gradient(135deg,#f43f5e 0%,#ec4899 50%,#a855f7 100%);
                --glow-purple:0 0 100px rgba(124,58,237,0.15);
                --shadow-card:0 4px 24px rgba(0,0,0,0.40);
                --shadow-elevated:0 16px 64px rgba(0,0,0,0.50);
                --radius-sm:8px; --radius-md:16px; --radius-lg:24px; --radius-xl:32px; --radius-2xl:40px;
                --radius-full:9999px;
                --transition-smooth:all 0.4s cubic-bezier(0.25,0.46,0.45,0.94);
                --transition-bounce:all 0.6s cubic-bezier(0.34,1.56,0.64,1);
            }

            * { scrollbar-width:thin; scrollbar-color:var(--primary-700) var(--dark-bg); }
            ::-webkit-scrollbar { width:6px; height:6px; }
            ::-webkit-scrollbar-track { background:var(--dark-bg); }
            ::-webkit-scrollbar-thumb { background:var(--gradient-primary); border-radius:var(--radius-full); }

            html { scroll-behavior:smooth; }

            body {
                font-family:'Inter',-apple-system,sans-serif;
                background:var(--dark-bg);
                color:var(--text-white);
                -webkit-font-smoothing:antialiased;
                overflow-x:hidden;
            }
            body::before {
                content:'';
                position:fixed; top:0; left:0; right:0; height:2px;
                background:var(--gradient-aurora);
                background-size:300% 300%;
                animation:auroraShift 8s ease-in-out infinite;
                z-index:2000; opacity:.8;
            }
            a { text-decoration:none; color:inherit; }

            /* ---- Animated grid + particles background ---- */
            .bg-grid {
                position:fixed; inset:0; pointer-events:none; z-index:0;
                background-image:linear-gradient(rgba(168,85,247,.015) 1px,transparent 1px),
                                 linear-gradient(90deg,rgba(168,85,247,.015) 1px,transparent 1px);
                background-size:60px 60px;
            }
            .particles-container { position:fixed; inset:0; pointer-events:none; z-index:0; overflow:hidden; }
            .particle {
                position:absolute; border-radius:50%;
                background:radial-gradient(circle,rgba(168,85,247,.5),transparent);
                opacity:0; animation:particleFloat linear infinite;
            }
            @keyframes particleFloat {
                0% { transform:translateY(100vh) scale(0); opacity:0; }
                10% { opacity:.12; }
                90% { opacity:.12; }
                100% { transform:translateY(-10vh) scale(1); opacity:0; }
            }
            @keyframes auroraShift {
                0%,100% { background-position:0% 50%; }
                50% { background-position:100% 50%; }
            }
            @keyframes fadeUp {
                from { opacity:0; transform:translateY(14px); }
                to { opacity:1; transform:translateY(0); }
            }

            /* ---- Glass / panels ---- */
            .glass {
                background:rgba(255,255,255,.02);
                border:1px solid var(--dark-border);
                backdrop-filter:blur(24px) saturate(1.4);
                -webkit-backdrop-filter:blur(24px) saturate(1.4);
            }
            .panel {
                background:rgba(255,255,255,.02);
                border:1px solid var(--dark-border);
                border-radius:var(--radius-lg);
                backdrop-filter:blur(24px) saturate(1.4);
                -webkit-backdrop-filter:blur(24px) saturate(1.4);
                transition:var(--transition-smooth);
                position:relative;
                overflow:hidden;
            }
            .panel::before {
                content:''; position:absolute; top:0; left:0; right:0; height:2px;
                background:var(--gradient-aurora); opacity:0; transition:var(--transition-smooth);
            }
            .panel:hover { border-color:var(--dark-border-hover); transform:translateY(-3px); box-shadow:var(--shadow-elevated); }
            .panel:hover::before { opacity:1; }
            .panel:active { transform:translateY(-1px); }
            .panel-p { padding:28px; }
            .panel-flush { padding:0; }

            .panel-title {
                font-weight:700; color:var(--text-white); font-size:1.05rem;
                display:flex; align-items:center; gap:10px;
            }
            .panel-title i { color:var(--primary-400); }

            .grad-text {
                background:var(--gradient-aurora);
                -webkit-background-clip:text; -webkit-text-fill-color:transparent;
                background-clip:text;
                background-size:300% 300%;
                animation:auroraShift 8s ease-in-out infinite;
            }
            .grad-orbitron { font-family:'Orbitron',monospace; font-weight:900; }

            /* ---- Tables ---- */
            .table-app { width:100%; border-collapse:collapse; font-size:.875rem; }
            .table-app thead th {
                text-transform:uppercase; font-size:.62rem; letter-spacing:1.2px;
                color:var(--text-muted); font-weight:700;
                padding:16px 24px; text-align:left;
                border-bottom:1px solid var(--dark-border);
                white-space:nowrap;
            }
            .table-app tbody td { padding:16px 24px; color:var(--text-gray); border-bottom:1px solid rgba(255,255,255,.03); vertical-align:middle; }
            .table-app tbody tr { transition:var(--transition-smooth); }
            .table-app tbody tr:hover {
                background:rgba(168,85,247,.04);
                box-shadow:inset 3px 0 0 var(--primary-500);
            }
            .table-app tbody tr:last-child td { border-bottom:none; }
            .table-app tbody td a { transition:var(--transition-smooth); }

            /* ---- Text helpers ---- */
            .text-main { color:var(--text-white); }
            .text-sub { color:var(--text-gray); }
            .text-dim { color:var(--text-muted); }

            /* ---- Form controls ---- */
            .form-label, .label-app { display:block; font-size:.8rem; font-weight:600; color:var(--text-gray); margin-bottom:8px; }
            .input-app {
                width:100%; background:rgba(255,255,255,.03);
                border:1px solid var(--dark-border); border-radius:14px;
                padding:11px 16px; color:var(--text-white); font-size:.875rem;
                transition:var(--transition-smooth); outline:none;
            }
            .input-app:focus { border-color:rgba(168,85,247,.45); box-shadow:0 0 0 4px rgba(124,58,237,.08); background:rgba(255,255,255,.04); }
            .input-app::placeholder { color:#52525b; }
            select.input-app { appearance:none; background-image:url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3e%3cpath d='M6 9l6 6 6-6'/%3e%3c/svg%3e"); background-repeat:no-repeat; background-position:right 14px center; background-size:14px; padding-right:40px; cursor:pointer; }
            select.input-app option { background:var(--dark-card); color:var(--text-white); }
            .checkbox-app {
                width:18px; height:18px; border-radius:6px; cursor:pointer;
                accent-color:var(--primary-600); background:rgba(255,255,255,.03);
            }

            /* ---- Buttons ---- */
            .btn {
                display:inline-flex; align-items:center; gap:9px; justify-content:center;
                border:none; cursor:pointer; border-radius:var(--radius-full);
                padding:11px 24px; font-size:.85rem; font-weight:700; color:var(--text-white);
                transition:var(--transition-bounce); position:relative; overflow:hidden; white-space:nowrap;
            }
            .btn i { position:relative; z-index:1; }
            .btn-grad { background:var(--gradient-primary); box-shadow:0 0 34px rgba(124,58,237,.18); }
            .btn-grad::after { content:''; position:absolute; inset:0; background:var(--gradient-aurora); opacity:0; transition:var(--transition-smooth); }
            .btn-grad:hover { transform:translateY(-2px) scale(1.02); box-shadow:0 0 60px rgba(124,58,237,.35); }
            .btn-grad:hover::after { opacity:.12; }
            .btn-ghost { background:rgba(255,255,255,.03); border:1px solid var(--dark-border); color:var(--text-gray); }
            .btn-ghost:hover { color:var(--text-white); border-color:rgba(168,85,247,.3); background:rgba(168,85,247,.05); transform:translateY(-2px); }
            .btn-success { background:rgba(16,185,129,.12); color:#34d399; }
            .btn-success:hover { background:rgba(16,185,129,.2); transform:translateY(-2px); box-shadow:0 0 30px rgba(16,185,129,.15); }
            .btn-danger { background:rgba(239,68,68,.12); color:#f87171; }
            .btn-danger:hover { background:rgba(239,68,68,.22); transform:translateY(-2px); box-shadow:0 0 30px rgba(239,68,68,.15); }
            .btn-warn { background:rgba(245,158,11,.12); color:#fbbf24; }
            .btn-warn:hover { background:rgba(245,158,11,.22); }
            .btn-blue { background:rgba(59,130,246,.12); color:#60a5fa; }
            .btn-blue:hover { background:rgba(59,130,246,.22); transform:translateY(-2px); box-shadow:0 0 30px rgba(59,130,246,.15); }
            .btn-green { background:rgba(16,185,129,.12); color:#34d399; }
            .btn-green:hover { background:rgba(16,185,129,.22); transform:translateY(-2px); box-shadow:0 0 30px rgba(16,185,129,.15); }
            .btn-red { background:rgba(239,68,68,.12); color:#f87171; }
            .btn-red:hover { background:rgba(239,68,68,.22); transform:translateY(-2px); box-shadow:0 0 30px rgba(239,68,68,.15); }
            .btn-sm { padding:7px 16px; font-size:.72rem; border-radius:12px; }
            .btn-xs { padding:5px 12px; font-size:.68rem; border-radius:10px; gap:6px; }

            .icon-btn {
                width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center;
                border-radius:12px; font-size:.9rem; transition:var(--transition-smooth);
                background:rgba(255,255,255,.03); border:1px solid var(--dark-border); color:var(--text-gray);
            }
            .icon-btn:hover { color:var(--text-white); border-color:var(--dark-border-hover); background:rgba(168,85,247,.06); transform:translateY(-2px); }
            .icon-btn.danger:hover { color:#f87171; border-color:rgba(239,68,68,.3); }
            .icon-btn.warn:hover { color:#fbbf24; border-color:rgba(245,158,11,.3); }
            .icon-btn.info:hover { color:#60a5fa; border-color:rgba(59,130,246,.3); }
            .icon-btn.success:hover { color:#34d399; border-color:rgba(16,185,129,.3); }

            /* ---- Badges ---- */
            .badge {
                display:inline-flex; align-items:center; gap:6px;
                padding:4px 12px; border-radius:var(--radius-full);
                font-size:.64rem; font-weight:700; letter-spacing:.3px;
                transition:var(--transition-smooth);
            }
            .badge:hover { transform:translateY(-2px) scale(1.05); box-shadow:0 0 20px rgba(168,85,247,.12); }
            .badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
            .b-pending { background:rgba(245,158,11,.12); color:#fbbf24; }
            .b-confirmed { background:rgba(59,130,246,.12); color:#60a5fa; }
            .b-progress { background:rgba(139,92,246,.16); color:#a78bfa; }
            .b-completed { background:rgba(16,185,129,.12); color:#34d399; }
            .b-rejected { background:rgba(239,68,68,.12); color:#f87171; }
            .b-cancelled { background:rgba(107,114,128,.14); color:#9ca3af; }
            .b-active { background:rgba(16,185,129,.12); color:#34d399; }
            .b-inactive { background:rgba(107,114,128,.14); color:#9ca3af; }
            .b-open { background:rgba(16,185,129,.12); color:#34d399; }
            .b-waiting { background:rgba(245,158,11,.12); color:#fbbf24; }
            .b-closed { background:rgba(107,114,128,.14); color:#9ca3af; }
            .b-called { background:rgba(59,130,246,.12); color:#60a5fa; }
            .b-served { background:rgba(16,185,129,.12); color:#34d399; }
            .b-skipped { background:rgba(239,68,68,.12); color:#f87171; }
            .b-purple { background:rgba(168,85,247,.12); color:#c084fc; }

            /* ---- Avatar ---- */
            .avatar {
                width:38px; height:38px; border-radius:50%; flex-shrink:0;
                background:var(--gradient-primary); color:#fff;
                display:inline-flex; align-items:center; justify-content:center;
                font-weight:800; font-size:.8rem; text-transform:uppercase;
                box-shadow:0 0 20px rgba(124,58,237,.2);
                transition:var(--transition-smooth);
            }
            .avatar:hover { transform:scale(1.08) rotate(-4deg); box-shadow:0 0 30px rgba(124,58,237,.4); }
            .avatar-lg { width:84px; height:84px; font-size:1.9rem; }

            /* ---- Misc ---- */
            .empty { text-align:center; padding:48px 20px; color:var(--text-muted); }
            .empty i { font-size:2.2rem; color:rgba(255,255,255,.06); margin-bottom:14px; display:block; }
            .link-app { color:var(--primary-400); font-weight:600; transition:var(--transition-smooth); display:inline-flex; align-items:center; gap:6px; }
            .link-app:hover { color:var(--text-white); }
            .link-app i { transition:var(--transition-smooth); }
            .link-app:hover i { transform:translateX(3px); }
            .divider { height:1px; background:var(--dark-border); border:none; }
            .list-item { transition:var(--transition-smooth); }
            .list-item:hover {
                border-color:var(--dark-border-hover) !important;
                background:rgba(168,85,247,.04);
                transform:translateX(4px);
                box-shadow:var(--shadow-glow);
            }
            .flash {
                display:flex; align-items:center; gap:12px; padding:14px 20px;
                border-radius:16px; font-size:.85rem; font-weight:500; margin-bottom:24px;
                border:1px solid; backdrop-filter:blur(16px);
            }
            .flash-success { background:rgba(16,185,129,.08); border-color:rgba(16,185,129,.2); color:#6ee7b7; }
            .flash-error { background:rgba(239,68,68,.08); border-color:rgba(239,68,68,.2); color:#fca5a5; }

            /* ---- Stat cards (dashboard) ---- */
            .stat-card {
                position:relative; overflow:hidden; padding:22px;
                border-radius:var(--radius-lg); border:1px solid var(--dark-border);
                background:rgba(255,255,255,.02); backdrop-filter:blur(24px);
                transition:var(--transition-bounce);
                animation:fadeUp .6s ease both;
            }
            .stat-card::before {
                content:''; position:absolute; width:180px; height:180px; border-radius:50%;
                background:var(--gradient-aurora); filter:blur(70px); opacity:.12;
                top:-60px; right:-40px; transition:var(--transition-smooth);
            }
            .stat-card:hover { transform:translateY(-6px); border-color:var(--dark-border-hover); box-shadow:var(--shadow-elevated); }
            .stat-card:hover::before { opacity:.2; }
            .stat-number { font-family:'Orbitron',monospace; font-size:1.55rem; font-weight:800; letter-spacing:-1px; }

            /* ---- Pagination (dark) ---- */
            nav[role="navigation"] > div { color:var(--text-gray); }
            .pagination .page-link {
                background:rgba(255,255,255,.03) !important; color:var(--text-gray) !important;
                border-color:var(--dark-border) !important; border-radius:10px !important;
                margin:0 3px; transition:var(--transition-smooth);
            }
            .pagination .page-link:hover { color:var(--text-white) !important; border-color:rgba(168,85,247,.3) !important; background:rgba(168,85,247,.08) !important; }
            .pagination .active .page-link { background:var(--gradient-primary) !important; color:#fff !important; border-color:transparent !important; box-shadow:0 0 24px rgba(124,58,237,.3); }
            .pagination .disabled .page-link { opacity:.35; background:transparent !important; }

            /* ---- Sidebar ---- */
            .side-link {
                display:flex; align-items:center; gap:14px; padding:12px 20px;
                border-radius:var(--radius-full); font-size:.86rem; font-weight:600;
                color:var(--text-gray); transition:var(--transition-smooth); position:relative;
            }
            .side-link i { width:20px; text-align:center; font-size:.95rem; }
            .side-link:hover { color:var(--text-white); background:rgba(255,255,255,.03); transform:translateX(4px); }
            .side-link.active {
                color:#fff; background:var(--gradient-primary);
                box-shadow:0 0 30px rgba(124,58,237,.3), inset 0 1px 0 rgba(255,255,255,.06);
            }
            .side-link.active::after {
                content:''; position:absolute; left:-14px; top:50%; transform:translateY(-50%);
                width:4px; height:22px; border-radius:var(--radius-full); background:var(--gradient-accent);
                box-shadow:0 0 16px rgba(236,72,153,.6);
            }

            .side-section-label {
                font-size:.6rem; text-transform:uppercase; letter-spacing:2px;
                color:var(--text-muted); font-weight:700; padding:0 20px; margin:20px 0 10px;
            }

            /* Hide Alpine elements before init */
            [x-cloak] { display:none !important; }

            /* Responsive helper */
            @media (max-width:640px) {
                .panel-p { padding:20px; }
                .table-app thead th, .table-app tbody td { padding:12px 16px; }
            }
        </style>
    </head>

    <body x-data="{ sidebarOpen: false }">
        <!-- Background: grid + particles (match landing) -->
        <div class="bg-grid"></div>
        <div class="particles-container" id="adminParticles"></div>

        <div class="min-h-screen flex relative z-10">

            <!-- ======= SIDEBAR (Desktop) ======= -->
            <aside class="hidden md:flex flex-col w-[270px] shrink-0 min-h-screen sticky top-0 px-4 py-6 glass border-r border-r-gray-100/5 z-20">
                <!-- Brand -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 mb-8">
                    <div class="relative w-11 h-11 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full" style="background:var(--gradient-accent);opacity:.18;filter:blur(12px);animation:logoPulse 3s ease-in-out infinite;"></div>
                        <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE" class="relative z-10 h-10 w-auto" style="filter:drop-shadow(0 0 18px rgba(124,58,237,.3));">
                    </div>
                    <div>
                        <p class="grad-orbitron grad-text text-lg leading-none">A24</p>
                        <p class="text-[10px] text-purple-400 font-bold uppercase tracking-[0.2em] mt-1">Admin Panel</p>
                    </div>
                </a>

                <style>@keyframes logoPulse{0%,100%{transform:scale(1);opacity:.18}50%{transform:scale(1.25);opacity:.4}}</style>

                <!-- Menu -->
                <nav class="flex-1 space-y-1.5 overflow-y-auto pr-1">
                    <p class="side-section-label">Menu Utama</p>
                    @foreach(array_slice($menus, 0, 4) as $menu)
                        <a href="{{ route($menu['route']) }}" class="side-link {{ request()->routeIs($menu['pattern']) ? 'active' : '' }}">
                            <i class="{{ $menu['icon'] }}"></i>{{ $menu['label'] }}
                        </a>
                    @endforeach
                    <p class="side-section-label">Kelola</p>
                    @foreach(array_slice($menus, 4) as $menu)
                        <a href="{{ route($menu['route']) }}" class="side-link {{ request()->routeIs($menu['pattern']) ? 'active' : '' }}">
                            <i class="{{ $menu['icon'] }}"></i>{{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Footer -->
                <div class="mt-6 space-y-1.5 pt-5 border-t border-gray-100/5">
                    <a href="{{ route('dashboard') }}" class="side-link">
                        <i class="fa-solid fa-store"></i>Panel User
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="side-link w-full text-left hover:!bg-red-500/10 hover:!text-red-400">
                            <i class="fa-solid fa-right-from-bracket"></i>Log Out
                        </button>
                    </form>
                </div>
            </aside>

            <!-- ======= SIDEBAR MOBILE (Off-canvas) ======= -->
            <template x-teleport="body">
                <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-[1500] md:hidden">
                    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="sidebarOpen = false"></div>
                    <aside class="absolute left-0 top-0 bottom-0 w-72 bg-[#08080d] border-r border-white/5 flex flex-col px-4 py-6">
                        <div class="flex items-center justify-between mb-8">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                                <img src="{{ asset('images/logo-a24motor.png') }}" alt="A24 MOTOCARE" class="h-10 w-auto">
                                <div>
                                    <p class="grad-orbitron grad-text text-lg leading-none">A24</p>
                                    <p class="text-[10px] text-purple-400 font-bold uppercase tracking-[0.2em] mt-1">Admin Panel</p>
                                </div>
                            </a>
                            <button @click="sidebarOpen = false" class="text-gray-400 hover:text-white p-2">
                                <i class="fa-solid fa-xmark text-xl"></i>
                            </button>
                        </div>
                        <nav class="flex-1 space-y-1.5 overflow-y-auto">
                            @foreach($menus as $menu)
                                <a href="{{ route($menu['route']) }}" @click="sidebarOpen = false" class="side-link {{ request()->routeIs($menu['pattern']) ? 'active' : '' }}">
                                    <i class="{{ $menu['icon'] }}"></i>{{ $menu['label'] }}
                                </a>
                            @endforeach
                        </nav>
                        <div class="mt-6 space-y-1.5 pt-5 border-t border-white/5">
                            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="side-link">
                                <i class="fa-solid fa-store"></i>Panel User
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="side-link w-full text-left hover:!bg-red-500/10 hover:!text-red-400">
                                    <i class="fa-solid fa-right-from-bracket"></i>Log Out
                                </button>
                            </form>
                        </div>
                    </aside>
                </div>
            </template>

            <!-- ======= MAIN ======= -->
            <div class="flex-1 flex flex-col min-w-0">

                <!-- Topbar -->
                <header class="glass sticky top-0 z-[100] px-4 sm:px-8 py-3 flex items-center justify-between gap-4 border-b border-b-white/5">
                    <div class="flex items-center gap-3 min-w-0">
                        <button @click="sidebarOpen = true" class="md:hidden w-10 h-10 flex items-center justify-center rounded-full glass text-gray-300">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        @if($header)
                            <div class="text-base sm:text-lg font-bold text-white leading-tight truncate">{{ $header }}</div>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold" style="background:rgba(168,85,247,.1);color:#c084fc;border:1px solid rgba(168,85,247,.15);">
                            <i class="fa-solid fa-user-shield"></i>
                            {{ Auth::user()->name }}
                        </span>
                        <a href="{{ route('profile.edit') }}" class="icon-btn" title="Profil">
                            <i class="fa-solid fa-gear"></i>
                        </a>
                    </div>
                </header>

                <!-- Content -->
                <main class="flex-1 px-4 sm:px-8 py-8 max-w-[1400px] w-full mx-auto">
                    @if(session('success'))
                        <div class="flash flash-success">
                            <i class="fa-solid fa-circle-check"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flash flash-error">
                            <i class="fa-solid fa-triangle-exclamation"></i>{{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="flash flash-error">
                            <i class="fa-solid fa-triangle-exclamation"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
        @stack('scripts')

        <script>
            (function () {
                const container = document.getElementById('adminParticles');
                if (!container) return;
                for (let i = 0; i < 30; i++) {
                    const p = document.createElement('div');
                    p.classList.add('particle');
                    const size = 3 + Math.random() * 9;
                    const colors = ['rgba(168,85,247,.5)','rgba(236,72,153,.35)','rgba(6,182,212,.3)'];
                    p.style.width = size + 'px';
                    p.style.height = size + 'px';
                    p.style.left = Math.random() * 100 + '%';
                    p.style.animationDuration = (22 + Math.random() * 40) + 's';
                    p.style.animationDelay = (Math.random() * 30) + 's';
                    p.style.background = 'radial-gradient(circle,' + colors[Math.floor(Math.random()*colors.length)] + ',transparent)';
                    container.appendChild(p);
                }
            })();
        </script>
    </body>
</html>
