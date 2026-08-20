<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PERDATA — Pendataan Karyawan & Operasional')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        accent: '#10b981',
                        sidebar: '#111827',
                        'sidebar-hover': '#1f2937',
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; overflow: hidden; }
        [x-cloak] { display: none !important; }

        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }

        .main-scroll::-webkit-scrollbar { width: 6px; }
        .main-scroll::-webkit-scrollbar-track { background: transparent; }
        .main-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        .nav-pill {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            color: #9ca3af;
            transition: all 0.2s ease;
            cursor: pointer;
            font-weight: 500;
        }
        .nav-pill:hover { background: #1f2937; color: #e5e7eb; }
        .nav-pill.active {
            background: #111827;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        .nav-pill .pill-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }
        .nav-pill.disabled {
            opacity: 0.4;
            pointer-events: none;
            cursor: default;
        }

        .dash-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        }
        .dash-card-hover {
            transition: transform 0.3s ease-out, box-shadow 0.3s ease-out;
        }
        .dash-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        }

        .data-row:hover { background: #f9fafb; }
        .data-row { transition: background 0.1s ease; }

        .tab-btn {
            padding: 0.625rem 1.25rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #6b7280;
            border-bottom: 2px solid transparent;
            transition: all 0.15s ease;
            cursor: pointer;
            white-space: nowrap;
        }
        .tab-btn:hover { color: #374155; }
        .tab-btn.active {
            color: #111827;
            border-bottom-color: #111827;
            font-weight: 600;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.175rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            background: #111827;
            color: white;
            border-radius: 0.625rem;
            font-size: 0.8125rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .btn-primary:hover { background: #1f2937; }

        .action-btn {
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .progress-bar {
            height: 8px;
            border-radius: 9999px;
            overflow: hidden;
            background: #e5e7eb;
        }
        .progress-bar-fill {
            height: 100%;
            border-radius: 9999px;
            transition: width 0.6s ease;
        }

        .mini-chart-bar {
            width: 6px;
            border-radius: 2px;
            transition: height 0.4s ease;
        }

        /* ===== Page Load Entry Animations ===== */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes fadeScaleIn {
            from { transform: translateY(40px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }
        .anim-slide-left {
            animation: slideInLeft 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-slide-down {
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-fade-scale {
            animation: fadeScaleIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-delay-1 { animation-delay: 0.2s; }
        .anim-delay-2 { animation-delay: 0.35s; }
        .anim-delay-3 { animation-delay: 0.5s; }
        .anim-delay-4 { animation-delay: 0.65s; }
        .anim-delay-5 { animation-delay: 0.8s; }
        .anim-delay-6 { animation-delay: 0.95s; }
        .anim-delay-7 { animation-delay: 1.1s; }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-[#f3f4f6] font-sans antialiased overflow-hidden">

    {{-- Desktop wrapper --}}
    <div class="hidden lg:flex h-full" x-data="{ activeTab: '{{ $defaultTab ?? 'dashboard' }}' }">

        {{-- ============================================================ --}}
        {{-- SIDEBAR                                                      --}}
        {{-- ============================================================ --}}
        <aside class="w-60 bg-white border-r border-gray-100 flex flex-col flex-shrink-0 h-full anim-slide-left">
            {{-- Brand --}}
            <div class="px-5 py-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-sm">PD</span>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900 tracking-tight">PERDATA</h1>
                        <p class="text-[11px] text-gray-400 font-medium">Pendataan ISP</p>
                    </div>
                </div>
            </div>

            {{-- Section Label --}}
            <div class="px-5 pt-2 pb-2">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400">Menu Utama</p>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 space-y-0.5">
                @foreach($sidebarMenu ?? [] as $item)
                    @if($item['divider'] ?? false)
                        <div class="border-t border-gray-100 my-2"></div>
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 px-3 pt-1 pb-1">Lainnya</p>
                    @else
                    @php $navKey = strtolower(explode(' ', $item['label'])[0]); $isDisabled = $item['disabled'] ?? false; @endphp
                    <button
                        @click="{{ $isDisabled ? '' : ($item['action'] ?? '') }}"
                        :class="$store.nav.current === '{{ $navKey }}' ? 'active' : ''"
                        class="nav-pill w-full {{ $isDisabled ? 'disabled' : '' }}">
                        <span class="pill-icon">{!! $item['icon'] !!}</span>
                        <span class="truncate">{{ $item['label'] }}</span>
                        @if($isDisabled)
                            <span class="ml-auto text-[9px] font-semibold text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded-full">Soon</span>
                        @endif
                    </button>
                    @endif
                @endforeach
            </nav>

            {{-- Sidebar Footer --}}
            <div class="px-4 py-4 border-t border-gray-100">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-9 h-9 bg-gray-900 rounded-full flex items-center justify-center text-white text-xs font-bold">SA</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">Superadmin</p>
                        <p class="text-[11px] text-gray-400">Administrator</p>
                    </div>
                    <button class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </div>
            </div>
        </aside>

        {{-- ============================================================ --}}
        {{-- MAIN CONTENT AREA                                            --}}
        {{-- ============================================================ --}}
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

            {{-- Top Navbar --}}
            <header class="bg-white border-b border-gray-100 flex-shrink-0 anim-slide-down">
                <div class="flex items-center justify-between px-6 py-3.5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">@yield('header-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" placeholder="Cari data..." class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-gray-200 focus:border-gray-300 outline-none w-56 transition">
                        </div>
                        <button class="relative p-2 rounded-xl hover:bg-gray-100 text-gray-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <div class="w-px h-6 bg-gray-200"></div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-gray-900 rounded-full flex items-center justify-center text-white text-xs font-bold">SA</div>
                            <div class="hidden xl:block">
                                <p class="text-sm font-semibold text-gray-900 leading-tight">Superadmin</p>
                                <p class="text-[11px] text-gray-400">admin@perdata.local</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto main-scroll p-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile layout (below lg) - redirected via route, this is fallback --}}
    <div class="flex flex-col h-full lg:hidden" x-data="{ activeTab: '{{ $defaultTab ?? 'karyawan' }}' }">
        <header class="bg-white border-b border-slate-200 shadow-sm flex-shrink-0 safe-area-top">
            <div class="flex items-center justify-between px-4 py-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center font-bold text-xs text-white">PD</div>
                    <div>
                        <h1 class="text-sm font-bold text-slate-800 leading-tight">PERDATA</h1>
                        <p class="text-[10px] text-slate-400 leading-tight">Pendataan ISP</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] text-slate-400">{{ now()->format('d M Y') }}</span>
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-[10px] font-bold">SA</div>
                </div>
            </div>
        </header>
        <main class="flex-1 overflow-y-auto p-3 pb-20">
            @yield('content')
        </main>
        <nav class="bottom-nav fixed bottom-0 inset-x-0 flex-shrink-0 safe-area-bottom z-40 shadow-[0_-2px_20px_rgba(0,0,0,0.06)]">
            <div class="flex items-stretch relative">
                @foreach($mobileNav ?? [] as $item)
                    @php $navKey = strtolower(explode(' ', $item['label'])[0]); @endphp
                    <button @click="{{ $item['action'] ?? '' }}"
                            class="bottom-nav-item flex-1 flex flex-col items-center justify-center pt-2 pb-1.5 gap-0.5 {{ $navKey === 'dashboard' ? 'active' : '' }}"
                            :class="{ 'active': $store.nav.current === '{{ $navKey }}' }">
                        <div class="nav-dot"></div>
                        <div class="nav-pill"></div>
                        <span class="nav-icon w-6 h-6 relative z-10">{!! $item['icon'] !!}</span>
                        <span class="nav-label text-[10px] leading-tight relative z-10">{{ $item['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </nav>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('nav', { current: '{{ $defaultTab ?? "dashboard" }}', go(tab) { this.current = tab; } });
        });
    </script>

    @stack('scripts')
</body>
</html>
