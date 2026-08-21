<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PERDATA — Pendataan Karyawan & Operasional')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: '#2563eb',
                        accent: '#10b981',
                        sidebar: '#0b1220',
                        'sidebar-hover': '#16203a',
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; overflow: hidden; }
        [x-cloak] { display: none !important; }
        ::selection { background: rgba(37, 99, 235, 0.18); }

        /* ===== Latar hidup: gradasi lembut biru-violet ===== */
        body {
            background:
                radial-gradient(ellipse 70% 50% at 10% -10%, rgba(37, 99, 235, 0.09), transparent),
                radial-gradient(ellipse 55% 45% at 96% 6%, rgba(124, 58, 237, 0.08), transparent),
                radial-gradient(ellipse 65% 45% at 50% 118%, rgba(14, 165, 233, 0.09), transparent),
                #f2f5fa;
        }

        /* ===== Orb ambient yang mengapung pelan ===== */
        .ambient { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .orb { position: absolute; border-radius: 9999px; filter: blur(85px); opacity: 0.32; will-change: transform; }
        .orb-a { width: 440px; height: 440px; background: #3b82f6; top: -150px; left: -130px; animation: orbA 28s ease-in-out infinite alternate; }
        .orb-b { width: 380px; height: 380px; background: #8b5cf6; top: 32%; right: -160px; animation: orbB 34s ease-in-out infinite alternate; }
        .orb-c { width: 330px; height: 330px; background: #22d3ee; bottom: -140px; left: 36%; animation: orbC 25s ease-in-out infinite alternate; }
        @keyframes orbA { to { transform: translate(110px, 90px) scale(1.15); } }
        @keyframes orbB { to { transform: translate(-120px, -80px) scale(1.18); } }
        @keyframes orbC { to { transform: translate(-90px, -110px) scale(1.1); } }

        /* ===== Angka berjalan ===== */
        .num { font-variant-numeric: tabular-nums; }

        /* ===== Baris tabel masuk berurutan ===== */
        .row-in { animation: rowIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) both; }
        @keyframes rowIn {
            from { opacity: 0; transform: translateY(9px); }
            to   { opacity: 1; transform: none; }
        }

        /* ===== Scrollbar ===== */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #33415580; border-radius: 4px; }

        .main-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .main-scroll::-webkit-scrollbar-track { background: transparent; }
        .main-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .main-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ===== Sidebar gelap bergradasi ===== */
        .sidebar-shell {
            background: linear-gradient(180deg, #0b1220 0%, #101a30 55%, #0c1425 100%);
            box-shadow: inset -1px 0 0 rgba(148, 163, 184, 0.08);
        }
        .nav-pill {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            color: #94a3b8;
            transition: all 0.2s ease;
            cursor: pointer;
            font-weight: 500;
            position: relative;
        }
        .nav-pill:hover { background: rgba(148, 163, 184, 0.08); color: #e2e8f0; }
        .nav-pill.active {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.95), rgba(79, 70, 229, 0.95));
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.65);
        }
        .nav-pill.active::before {
            content: '';
            position: absolute;
            left: -0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 55%;
            border-radius: 9999px;
            background: linear-gradient(180deg, #60a5fa, #22d3ee);
            box-shadow: 0 0 10px rgba(96, 165, 250, 0.8);
        }
        .nav-pill .pill-icon { width: 20px; height: 20px; flex-shrink: 0; }
        .nav-pill.disabled { opacity: 0.4; pointer-events: none; cursor: default; }

        /* Logo halo seperti halaman login */
        @keyframes haloPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.40), 0 0 18px rgba(37, 99, 235, 0.45); }
            50%      { box-shadow: 0 0 0 9px rgba(59, 130, 246, 0), 0 0 32px rgba(34, 211, 238, 0.55); }
        }
        .logo-halo { animation: haloPulse 3s ease-in-out infinite; }

        /* ===== Kartu dashboard ===== */
        .dash-card {
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 1.1rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 10px 28px -14px rgba(16, 24, 40, 0.10);
        }
        .dash-card-hover { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease-out, border-color 0.3s ease-out; }
        .dash-card-hover:hover {
            transform: translateY(-4px);
            border-color: rgba(147, 197, 253, 0.65);
            box-shadow: 0 24px 44px -16px rgba(37, 99, 235, 0.18), 0 8px 16px -10px rgba(16, 24, 40, 0.08);
        }

        .data-row { transition: background 0.15s ease; }
        .data-row:hover { background: #f0f6ff; }

        /* ===== Tab pil (segmented control) ===== */
        .tab-btn {
            padding: 0.5rem 1.1rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #64748b;
            border-radius: 9999px;
            transition: all 0.2s ease;
            cursor: pointer;
            white-space: nowrap;
        }
        .tab-btn:hover { color: #0f172a; background: rgba(15, 23, 42, 0.05); }
        .tab-btn.active {
            color: #ffffff;
            background: linear-gradient(135deg, #1d4ed8, #4f46e5);
            font-weight: 600;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.55);
        }

        /* ===== Badge dengan titik status ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 9999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }

        /* ===== Tombol ===== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.55rem 1.1rem;
            background: linear-gradient(135deg, #1d4ed8, #4f46e5);
            color: white;
            border-radius: 0.7rem;
            font-size: 0.8125rem;
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.5);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            filter: brightness(1.07);
            box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.6);
        }
        .btn-primary:active { transform: translateY(0) scale(0.98); }

        .action-btn {
            padding: 0.3rem 0.6rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        /* ===== Progress bar ===== */
        .progress-bar {
            height: 9px;
            border-radius: 9999px;
            overflow: hidden;
            background: #e8edf5;
        }
        .progress-bar-fill {
            height: 100%;
            border-radius: 9999px;
            transition: width 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }
        .progress-bar-fill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg, transparent 30%, rgba(255, 255, 255, 0.45) 50%, transparent 70%);
            transform: translateX(-100%);
            animation: shimmer 2.6s ease-in-out infinite;
        }
        @keyframes shimmer { 60%, 100% { transform: translateX(100%); } }

        /* ===== Mini chart ===== */
        .mini-chart-bar {
            width: 8px;
            border-radius: 9999px;
            background: linear-gradient(180deg, #34d399, #059669);
            transition: height 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* ===== Titik notifikasi berdenyut ===== */
        @keyframes pulseRing {
            0%   { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.55); }
            70%  { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .notif-dot { animation: pulseRing 2s infinite; }

        /* ===== Page Load Entry Animations ===== */
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }
        @keyframes fadeScaleIn {
            from { transform: translateY(40px) scale(0.95); opacity: 0; }
            to   { transform: translateY(0) scale(1); opacity: 1; }
        }
        .anim-slide-down { animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .anim-fade-scale { animation: fadeScaleIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .anim-delay-1 { animation-delay: 0.2s; }
        .anim-delay-2 { animation-delay: 0.35s; }
        .anim-delay-3 { animation-delay: 0.5s; }
        .anim-delay-4 { animation-delay: 0.65s; }
        .anim-delay-5 { animation-delay: 0.8s; }
        .anim-delay-6 { animation-delay: 0.95s; }
        .anim-delay-7 { animation-delay: 1.1s; }

        @media (prefers-reduced-motion: reduce) {
            .logo-halo, .notif-dot, .anim-slide-down, .anim-fade-scale, .orb, .row-in { animation: none !important; }
            .progress-bar-fill::after { animation: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="h-full font-sans antialiased overflow-hidden">

    {{-- Orb ambient di latar --}}
    <div class="ambient" aria-hidden="true">
        <div class="orb orb-a"></div>
        <div class="orb orb-b"></div>
        <div class="orb orb-c"></div>
    </div>

    {{-- App wrapper (sidebar off-canvas di layar kecil) --}}
    <div class="relative flex h-full" x-data="{ sidebarOpen: false }">

        {{-- Backdrop sidebar (mobile/tablet) --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>

        {{-- ============================================================ --}}
        {{-- SIDEBAR                                                      --}}
        {{-- ============================================================ --}}
        <aside class="sidebar-shell fixed inset-y-0 left-0 z-40 w-64 flex flex-col flex-shrink-0 h-full transform transition-transform duration-300 ease-out lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'">
            {{-- Garis gradien di puncak sidebar --}}
            <div class="h-[3px] w-full bg-gradient-to-r from-blue-500 via-cyan-400 to-indigo-500 flex-shrink-0"></div>
            {{-- Brand --}}
            <div class="px-5 pt-6 pb-5">
                <div class="flex items-center gap-3">
                    <div class="logo-halo w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 via-blue-500 to-cyan-400 flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-sm tracking-tight">PD</span>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-white tracking-tight">PERDATA</h1>
                        <p class="text-[11px] text-slate-400 font-medium">Pendataan ISP</p>
                    </div>
                </div>
            </div>

            {{-- Section Label --}}
            <div class="px-6 pt-2 pb-2">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Menu Utama</p>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto sidebar-scroll px-4 space-y-1">
                @foreach($sidebarMenu ?? [] as $item)
                    @if($item['divider'] ?? false)
                        <div class="border-t border-white/10 my-3"></div>
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500 px-3 pt-1 pb-1">Lainnya</p>
                    @else
                    @php $navKey = strtolower(explode(' ', $item['label'])[0]); $isDisabled = $item['disabled'] ?? false; @endphp
                    <button
                        @click="{{ $isDisabled ? '' : ($item['action'] ?? '') }}; sidebarOpen = false"
                        :class="$store.nav.current === '{{ $navKey }}' ? 'active' : ''"
                        class="nav-pill w-full {{ $isDisabled ? 'disabled' : '' }}">
                        <span class="pill-icon">{!! $item['icon'] !!}</span>
                        <span class="truncate">{{ $item['label'] }}</span>
                        @if($isDisabled)
                            <span class="ml-auto text-[9px] font-semibold text-slate-400 bg-white/10 px-1.5 py-0.5 rounded-full">Soon</span>
                        @endif
                    </button>
                    @endif
                @endforeach
            </nav>

            {{-- Sidebar Footer --}}
            <div class="px-4 py-4 border-t border-white/10">
                @php
                    $user = auth()->user();
                    $inisial = collect(explode(' ', trim($user?->name ?? 'U')))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="flex items-center gap-3 px-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold ring-2 ring-white/10">{{ $inisial }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ $user?->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ $user?->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Keluar dari aplikasi?')">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="p-1.5 rounded-lg hover:bg-red-500/15 text-slate-400 hover:text-red-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ============================================================ --}}
        {{-- MAIN CONTENT AREA                                            --}}
        {{-- ============================================================ --}}
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

            {{-- Top Navbar --}}
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/70 flex-shrink-0 anim-slide-down">
                <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <button @click="sidebarOpen = true" title="Menu"
                                class="lg:hidden p-2 -ml-1 rounded-xl hover:bg-slate-100 text-slate-600 transition-colors flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('header-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
                        {{-- Jam live --}}
                        <div class="hidden lg:flex flex-col items-end leading-tight mr-1" x-data="clock()" x-init="start()">
                            <span class="text-sm font-bold text-slate-800 tabular-nums" x-text="waktu"></span>
                            <span class="text-[10px] text-slate-400 capitalize" x-text="tanggal"></span>
                        </div>
                        <div class="relative hidden md:block">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" placeholder="Cari data..." class="pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50/80 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-300 outline-none w-56 transition">
                        </div>
                        <button class="relative p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span class="notif-dot absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <div class="w-px h-6 bg-slate-200 hidden sm:block"></div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold ring-2 ring-blue-100">{{ $inisial }}</div>
                            <div class="hidden xl:block">
                                <p class="text-sm font-semibold text-slate-900 leading-tight">{{ $user?->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $user?->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto main-scroll p-4 sm:p-6">
                <div class="fx-page-in">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('nav', { current: '{{ $defaultTab ?? "dashboard" }}', go(tab) { this.current = tab; } });
        });

        function clock() {
            return {
                waktu: '',
                tanggal: '',
                start() {
                    const perbarui = () => {
                        const n = new Date();
                        this.waktu = n.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':') + ' WIB';
                        this.tanggal = n.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
                    };
                    perbarui();
                    setInterval(perbarui, 1000);
                },
            };
        }
    </script>

    @stack('scripts')

    @include('layouts._fx')
</body>
</html>
