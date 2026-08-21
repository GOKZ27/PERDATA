<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — PERDATA</title>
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
                        'primary-light': '#3b82f6',
                        cyan-glow: '#22d3ee',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        * { -webkit-tap-highlight-color: transparent; }

        body {
            background:
                radial-gradient(ellipse 80% 50% at 20% -10%, rgba(37, 99, 235, 0.25), transparent),
                radial-gradient(ellipse 60% 40% at 90% 110%, rgba(34, 211, 238, 0.12), transparent),
                #040918;
        }

        /* ===== Aurora blobs ===== */
        .aurora { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
        .blob {
            position: absolute;
            border-radius: 9999px;
            filter: blur(90px);
            opacity: 0.5;
            will-change: transform;
        }
        .blob-1 {
            width: 480px; height: 480px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.55), transparent 70%);
            top: -160px; left: -120px;
            animation: drift1 22s ease-in-out infinite alternate;
        }
        .blob-2 {
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.35), transparent 70%);
            bottom: -140px; right: -100px;
            animation: drift2 26s ease-in-out infinite alternate;
        }
        .blob-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.30), transparent 70%);
            top: 45%; left: 60%;
            animation: drift3 19s ease-in-out infinite alternate;
        }
        @keyframes drift1 {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(120px, 80px) scale(1.15); }
        }
        @keyframes drift2 {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(-100px, -70px) scale(1.2); }
        }
        @keyframes drift3 {
            from { transform: translate(0, 0); }
            to   { transform: translate(-140px, 60px); }
        }

        /* ===== Dot grid overlay ===== */
        .dot-grid {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: radial-gradient(rgba(148, 163, 184, 0.14) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: radial-gradient(ellipse 75% 65% at 50% 45%, black 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 75% 65% at 50% 45%, black 30%, transparent 100%);
            animation: gridDrift 60s linear infinite;
        }
        @keyframes gridDrift {
            from { background-position: 0 0; }
            to   { background-position: 28px 56px; }
        }

        #network { position: fixed; inset: 0; z-index: 1; pointer-events: none; }

        /* ===== Card entrance ===== */
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(36px) scale(0.96); filter: blur(6px); }
            to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
        .card-in { animation: cardIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) both; }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .rise { opacity: 0; animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .d-1 { animation-delay: 0.35s; }
        .d-2 { animation-delay: 0.48s; }
        .d-3 { animation-delay: 0.61s; }
        .d-4 { animation-delay: 0.74s; }
        .d-5 { animation-delay: 0.87s; }
        .d-6 { animation-delay: 1.00s; }

        /* ===== Glass card ===== */
        .glass-card {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.09), rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow:
                0 30px 60px -15px rgba(0, 0, 0, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.10);
        }

        /* ===== Logo halo pulse ===== */
        @keyframes haloPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.45), 0 0 24px rgba(37, 99, 235, 0.5); }
            50%      { box-shadow: 0 0 0 12px rgba(59, 130, 246, 0), 0 0 44px rgba(34, 211, 238, 0.65); }
        }
        .logo-halo { animation: haloPulse 2.8s ease-in-out infinite; }

        /* ===== Inputs ===== */
        .field {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.85rem;
            font-size: 0.9rem;
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 0.9rem;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }
        .field::placeholder { color: rgba(148, 163, 184, 0.55); }
        .field:focus {
            border-color: rgba(34, 211, 238, 0.65);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(34, 211, 238, 0.12), 0 0 22px rgba(34, 211, 238, 0.15);
        }
        .field-icon {
            position: absolute; left: 0.95rem; top: 50%; transform: translateY(-50%);
            width: 1.15rem; height: 1.15rem; color: #64748b;
            transition: color 0.25s ease; pointer-events: none;
        }
        .field-wrap:focus-within .field-icon { color: #22d3ee; }

        /* ===== Submit button shine sweep ===== */
        .btn-submit {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #0891b2 100%);
            transition: transform 0.2s ease, box-shadow 0.3s ease, filter 0.2s ease;
            box-shadow: 0 10px 26px -8px rgba(37, 99, 235, 0.65);
        }
        .btn-submit::before {
            content: '';
            position: absolute; top: 0; left: -80%;
            width: 55%; height: 100%;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            transition: left 0.6s ease;
        }
        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 34px -8px rgba(37, 99, 235, 0.8), 0 0 24px rgba(34, 211, 238, 0.25);
            filter: brightness(1.06);
        }
        .btn-submit:hover:not(:disabled)::before { left: 130%; }
        .btn-submit:active:not(:disabled) { transform: translateY(0) scale(0.985); }
        .btn-submit:disabled { opacity: 0.75; cursor: wait; }

        /* ===== Error shake ===== */
        @keyframes shakeX {
            10%, 90% { transform: translateX(-1px); }
            20%, 80% { transform: translateX(2px); }
            30%, 50%, 70% { transform: translateX(-4px); }
            40%, 60% { transform: translateX(4px); }
        }
        .shake { animation: shakeX 0.55s cubic-bezier(0.36, 0.07, 0.19, 0.97) both; }

        /* ===== Demo chip ===== */
        .demo-chip {
            border: 1px dashed rgba(34, 211, 238, 0.35);
            transition: all 0.25s ease;
            cursor: pointer;
        }
        .demo-chip:hover {
            border-color: rgba(34, 211, 238, 0.7);
            background: rgba(34, 211, 238, 0.07);
            transform: translateY(-1px);
        }

        /* ===== Spinner ===== */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            width: 1.1rem; height: 1.1rem;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: white;
            border-radius: 9999px;
            animation: spin 0.7s linear infinite;
        }

        /* ===== Checkbox ===== */
        .cbx { accent-color: #22d3ee; }

        @media (prefers-reduced-motion: reduce) {
            .blob, .dot-grid, .logo-halo, .card-in, .rise { animation: none !important; opacity: 1 !important; }
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-slate-200 min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-hidden relative">

    {{-- Background layers --}}
    <div class="aurora" aria-hidden="true">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>
    <div class="dot-grid" aria-hidden="true"></div>
    <canvas id="network" aria-hidden="true"></canvas>

    {{-- Card --}}
    <div class="relative z-10 w-full max-w-md" x-data="loginForm()">
        <div class="glass-card rounded-3xl p-8 sm:p-10 card-in">

            {{-- Logo --}}
            <div class="flex justify-center rise d-1">
                <div class="logo-halo w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 via-blue-500 to-cyan-500 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                    </svg>
                </div>
            </div>

            {{-- Heading --}}
            <div class="text-center mt-6 rise d-2">
                <h1 class="text-2xl sm:text-[1.7rem] font-bold text-white tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-sm text-slate-400 mt-1.5">Masuk ke dashboard <span class="text-slate-300 font-semibold">PERDATA</span> — Pendataan ISP</p>
            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="mt-6 shake rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 flex items-start gap-2.5" role="alert">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="text-sm text-red-300">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4" @submit="loading = true">
                @csrf

                <div class="rise d-3">
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">Email</label>
                    <div class="field-wrap relative">
                        <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9h4m-4-9h.01"/>
                        </svg>
                        <input id="email" name="email" type="email" x-model="email" required autofocus autocomplete="username"
                               placeholder="nama@perdata.id" class="field">
                    </div>
                </div>

                <div class="rise d-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Password</label>
                        <span x-show="caps" x-cloak x-transition.opacity class="text-[11px] font-medium text-amber-400 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m-6.428 6.428l11.856-11.856M3 21h18a2 2 0 002-2V5a2 2 0 00-2-2H3a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Caps Lock aktif
                        </span>
                    </div>
                    <div class="field-wrap relative">
                        <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input id="password" name="password" :type="show ? 'text' : 'password'" x-model="password"
                               required autocomplete="current-password" placeholder="••••••••"
                               class="field pr-12"
                               @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                               @blur="caps = false">
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg text-slate-500 hover:text-cyan-300 transition-colors"
                                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" tabindex="-1">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between rise d-5">
                    <label class="flex items-center gap-2 cursor-pointer select-none group">
                        <input type="checkbox" name="ingat" value="1" class="cbx w-4 h-4 rounded border-slate-600 bg-white/5 cursor-pointer">
                        <span class="text-xs text-slate-400 group-hover:text-slate-300 transition-colors">Ingat saya</span>
                    </label>
                    <span class="text-xs text-slate-500">Lupa password?</span>
                </div>

                <div class="pt-1 rise d-6">
                    <button type="submit" :disabled="loading"
                            class="btn-submit w-full py-3 rounded-xl text-white text-sm font-bold tracking-wide flex items-center justify-center gap-2.5">
                        <span x-show="loading" x-cloak class="spinner"></span>
                        <span x-text="loading ? 'Memeriksa...' : 'Masuk ke Dashboard'"></span>
                        <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Demo credentials --}}
            <div class="mt-6 rise d-6">
                <button type="button" @click="isiDemo()"
                        class="demo-chip w-full rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 text-[11px] text-slate-400 hover:text-cyan-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Akun demo: <span class="font-semibold text-slate-300">admin@perdata.id / admin123</span> — klik untuk isi otomatis
                </button>
            </div>
        </div>

        <p class="text-center text-[11px] text-slate-600 mt-6">&copy; {{ date('Y') }} PERDATA — Sistem Pendataan ISP</p>
    </div>

    <script>
        function loginForm() {
            return {
                email: '{{ old('email') }}',
                password: '',
                show: false,
                loading: false,
                caps: false,
                isiDemo() {
                    this.email = 'admin@perdata.id';
                    this.password = 'admin123';
                    this.$root.querySelector('#password').focus();
                },
            };
        }

        // ===== Jaringan fiber-optik interaktif =====
        (() => {
            const canvas = document.getElementById('network');
            const ctx = canvas.getContext('2d');
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const mouse = { x: -9999, y: -9999 };
            let W, H, pts = [];

            const resize = () => {
                W = canvas.width = window.innerWidth;
                H = canvas.height = window.innerHeight;
                const n = Math.min(95, Math.floor((W * H) / 16000));
                pts = Array.from({ length: n }, () => ({
                    x: Math.random() * W,
                    y: Math.random() * H,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    r: Math.random() * 1.7 + 0.7,
                }));
            };

            const LINK = 135;

            const draw = () => {
                ctx.clearRect(0, 0, W, H);

                for (const p of pts) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x <= 0 || p.x >= W) p.vx *= -1;
                    if (p.y <= 0 || p.y >= H) p.vy *= -1;
                }

                // Garis antar node
                for (let i = 0; i < pts.length; i++) {
                    for (let j = i + 1; j < pts.length; j++) {
                        const dx = pts[i].x - pts[j].x;
                        const dy = pts[i].y - pts[j].y;
                        const d = Math.hypot(dx, dy);
                        if (d < LINK) {
                            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - d / LINK) * 0.28})`;
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(pts[i].x, pts[i].y);
                            ctx.lineTo(pts[j].x, pts[j].y);
                            ctx.stroke();
                        }
                    }
                }

                // Garis dari kursor + tolakan lembut
                for (const p of pts) {
                    const dx = p.x - mouse.x;
                    const dy = p.y - mouse.y;
                    const d = Math.hypot(dx, dy);
                    if (d < 190) {
                        ctx.strokeStyle = `rgba(34, 211, 238, ${(1 - d / 190) * 0.45})`;
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                        if (d < 110 && d > 0.001) {
                            p.x += (dx / d) * 0.55;
                            p.y += (dy / d) * 0.55;
                        }
                    }
                }

                // Node
                for (const p of pts) {
                    ctx.fillStyle = 'rgba(125, 211, 252, 0.75)';
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            };

            const loop = () => {
                draw();
                requestAnimationFrame(loop);
            };

            window.addEventListener('resize', resize);
            window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });
            window.addEventListener('mouseout', () => { mouse.x = -9999; mouse.y = -9999; });

            resize();
            if (reduced) { draw(); } else { loop(); }
        })();
    </script>
</body>
</html>
