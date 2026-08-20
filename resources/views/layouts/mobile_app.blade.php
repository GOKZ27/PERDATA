<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">
    <title>@yield('title', 'PERDATA — Pendataan ISP')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        'primary-dark': '#1d4ed8',
                        'primary-light': '#3b82f6',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        * { -webkit-tap-highlight-color: transparent; }

        /* Blue gradient header */
        .mobile-header-bg {
            background: linear-gradient(145deg, #1d4ed8 0%, #2563eb 40%, #3b82f6 100%);
            position: relative;
        }
        .mobile-header-bg::after {
            content: '';
            position: absolute;
            bottom: -30px; left: 0; right: 0;
            height: 60px;
            background: linear-gradient(145deg, #1d4ed8 0%, #2563eb 40%, #3b82f6 100%);
            border-radius: 0 0 40px 40px;
        }

        /* Floating pill bottom nav */
        .bottom-bar {
            background: rgba(255, 255, 255, 0.95);
            -webkit-backdrop-filter: blur(20px);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.12), 0 1px 4px rgba(0,0,0,0.04);
        }

        /* Center action button */
        .center-action {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            box-shadow: 0 4px 15px rgba(37,99,235,0.45), 0 0 0 4px rgba(37,99,235,0.1);
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .center-action:active {
            transform: scale(0.92);
        }

        /* Bottom nav item */
        .bar-item { transition: color 0.2s ease; }
        .bar-item.active { color: #2563eb; }
        .bar-item .bar-dot {
            width: 4px; height: 4px; border-radius: 50%;
            background: #2563eb;
            transform: scale(0);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .bar-item.active .bar-dot { transform: scale(1); }

        /* Grid menu item press effect */
        .grid-menu-item:active {
            transform: scale(0.93);
            transition: transform 0.1s ease;
        }

        /* Smooth scroll */
        .scroll-area { -webkit-overflow-scrolling: touch; }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-slate-100 font-sans antialiased">

    {{-- Mobile wrapper (max-w-md centered) --}}
    <div class="max-w-md mx-auto h-full flex flex-col relative overflow-hidden bg-slate-100"
         x-data="mobileDashboard()" x-init="init()">

        {{-- ============================================================ --}}
        {{-- BLUE GRADIENT HEADER                                         --}}
        {{-- ============================================================ --}}
        <div class="mobile-header-bg pt-10 pb-20 px-5 relative z-10 flex-shrink-0">
            {{-- Greeting Row --}}
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-blue-100 text-xs font-medium">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <h1 class="text-white text-lg font-bold mt-0.5">Selamat Datang,</h1>
                    <p class="text-white/90 text-base font-semibold">Superadmin</p>
                </div>
                <div class="relative">
                    <div class="w-11 h-11 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border-2 border-white/40">
                        <span class="text-white text-sm font-bold">SA</span>
                    </div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-400 rounded-full border-2 border-blue-600"></div>
                </div>
            </div>
            {{-- Status Badge --}}
            <div class="flex items-center gap-1.5 mt-3 relative z-10">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-blue-100 text-[11px] font-medium">System Online</span>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- HERO CARD (Overlapping header)                               --}}
        {{-- ============================================================ --}}
        <div class="px-4 -mt-14 relative z-20 flex-shrink-0">
            @yield('hero')
        </div>

        {{-- ============================================================ --}}
        {{-- SCROLLABLE CONTENT                                           --}}
        {{-- ============================================================ --}}
        <main class="flex-1 overflow-y-auto scroll-area px-4 pt-4 pb-24">
            @yield('content')
        </main>

        {{-- ============================================================ --}}
        {{-- FLOATING BOTTOM NAVIGATION BAR                               --}}
        {{-- ============================================================ --}}
        <div class="fixed bottom-0 inset-x-0 z-50 flex justify-center px-4 pb-3 pointer-events-none">
            <div class="bottom-bar flex items-center justify-around px-2 py-1.5 w-full max-w-md pointer-events-auto">
                @foreach($bottomNav ?? [] as $i => $item)
                    @if($i === 2)
                        {{-- Center Action Button --}}
                        <button @click="{{ $centerAction ?? '' }}"
                                class="center-action -mt-7 w-14 h-14 rounded-full flex items-center justify-center text-white flex-shrink-0">
                            <span class="w-6 h-6">{!! $centerIcon !!}</span>
                        </button>
                    @endif
                    <button @click="{{ $item['action'] ?? '' }}"
                            class="bar-item flex flex-col items-center justify-center w-12 py-1 text-slate-400 {{ ($item['active'] ?? false) ? 'active' : '' }}"
                            :class="{ 'active': activeTab === '{{ $item['key'] ?? '' }}' }">
                        <span class="w-5 h-5">{!! $item['icon'] !!}</span>
                        <span class="text-[9px] font-medium mt-0.5">{{ $item['label'] }}</span>
                        <div class="bar-dot mt-0.5"></div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
