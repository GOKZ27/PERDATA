{{-- ============================================================ --}}
{{-- EFEK HIDUP GLOBAL: ripple klik, animasi masuk, scroll reveal --}}
{{-- ============================================================ --}}
<style>
    /* ===== Ripple saat klik ===== */
    .fx-ripple {
        position: absolute;
        border-radius: 9999px;
        background: currentColor;
        opacity: 0.22;
        transform: scale(0);
        animation: fxRipple 0.65s ease-out forwards;
        pointer-events: none;
    }
    @keyframes fxRipple {
        to { transform: scale(1); opacity: 0; }
    }

    /* ===== Animasi masuk konten halaman (saat refresh) ===== */
    @keyframes fxPageIn {
        from { opacity: 0; transform: translateY(18px); filter: blur(4px); }
        to   { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    .fx-page-in { animation: fxPageIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both; }

    /* ===== Pop-in elemen (stagger) ===== */
    @keyframes fxIn {
        from { opacity: 0; transform: translateY(22px) scale(0.96); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .fx-in { animation: fxIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }

    /* ===== Header turun dari atas ===== */
    @keyframes fxSlideDown {
        from { opacity: 0; transform: translateY(-100%); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fx-slide-down { animation: fxSlideDown 0.7s cubic-bezier(0.16, 1, 0.3, 1) both; }

    /* ===== Bottom bar naik dari bawah ===== */
    @keyframes fxSlideUp {
        from { opacity: 0; transform: translateY(130%); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fx-slide-up { animation: fxSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both; animation-delay: 0.4s; }

    /* ===== Kartu hero naik ===== */
    @keyframes fxRise {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fx-rise { animation: fxRise 0.75s cubic-bezier(0.16, 1, 0.3, 1) both; animation-delay: 0.15s; }

    /* ===== Scroll reveal ===== */
    .fx-scroll {
        opacity: 0;
        transform: translateY(26px);
        transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .fx-scroll.fx-revealed { opacity: 1; transform: none; }

    @media (prefers-reduced-motion: reduce) {
        .fx-ripple, .fx-page-in, .fx-in, .fx-slide-down, .fx-slide-up, .fx-rise { animation: none !important; }
        .fx-scroll { opacity: 1 !important; transform: none !important; transition: none !important; }
    }
</style>
<script>
    (() => {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // ===== Ripple di semua tombol / elemen yang bisa diklik =====
        if (!reduced) {
            document.addEventListener('click', (e) => {
                const target = e.target.closest(
                    'button, .nav-pill, .tab-btn, .grid-menu-item, .bar-item, .center-action, .data-row'
                );
                if (!target || target.disabled || target.classList.contains('disabled')) return;

                const rect = target.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height) * 2.2;
                const ripple = document.createElement('span');
                ripple.className = 'fx-ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                if (getComputedStyle(target).position === 'static') target.style.position = 'relative';
                target.style.overflow = 'hidden';
                target.appendChild(ripple);
                setTimeout(() => ripple.remove(), 700);
            }, true);
        }

        // ===== Stagger + scroll reveal (setelah Alpine selesai render) =====
        const mulaiEfek = () => {
            // Anak-anak dari .fx-stagger muncul berurutan
            document.querySelectorAll('.fx-stagger').forEach((group) => {
                Array.from(group.children).forEach((child, i) => {
                    child.classList.add('fx-in');
                    child.style.animationDelay = Math.min(i * 60, 480) + 'ms';
                });
            });

            // Elemen .fx-scroll muncul saat disorot ke layar
            if (reduced || !('IntersectionObserver' in window)) {
                document.querySelectorAll('.fx-scroll').forEach((el) => el.classList.add('fx-revealed'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fx-revealed');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.06, rootMargin: '0px 0px -5% 0px' });
            document.querySelectorAll('.fx-scroll:not(.fx-revealed)').forEach((el) => io.observe(el));
        };

        document.addEventListener('alpine:initialized', mulaiEfek, { once: true });

        // ===== Angka berjalan: elemen .num di-tween saat nilainya berubah =====
        const formatAngka = n => n.toLocaleString('id-ID');
        const animasiAngka = (el) => {
            const teks = el.textContent;
            const cocok = teks.match(/-?[\d][\d.]*/);
            if (!cocok) return;
            const target = parseInt(cocok[0].replace(/\./g, ''), 10) || 0;
            const asal = parseInt(el.dataset.numPrev || '0', 10) || 0;
            el.dataset.numPrev = String(target);
            if (asal === target) return;
            const sufiks = teks.slice(teks.indexOf(cocok[0]) + cocok[0].length);
            const durasi = 700, mulai = performance.now();
            const langkah = (kini) => {
                const p = Math.min(1, (kini - mulai) / durasi);
                const nilai = Math.round(asal + (target - asal) * (1 - Math.pow(1 - p, 3)));
                el.textContent = formatAngka(nilai) + sufiks;
                if (p < 1) requestAnimationFrame(langkah);
            };
            requestAnimationFrame(langkah);
        };

        // ===== Kartu miring mengikuti kursor (.tilt) =====
        const pasangTilt = () => {
            if (reduced || !window.matchMedia('(pointer: fine)').matches) return;
            document.querySelectorAll('.tilt').forEach((kartu) => {
                kartu.addEventListener('mousemove', (e) => {
                    const r = kartu.getBoundingClientRect();
                    const rx = ((e.clientY - r.top) / r.height - 0.5) * -5;
                    const ry = ((e.clientX - r.left) / r.width - 0.5) * 5;
                    kartu.style.transition = 'transform 0.08s linear';
                    kartu.style.transform = `perspective(950px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-3px)`;
                });
                kartu.addEventListener('mouseleave', () => {
                    kartu.style.transition = 'transform 0.45s cubic-bezier(0.16, 1, 0.3, 1)';
                    kartu.style.transform = '';
                });
            });
        };

        document.addEventListener('alpine:initialized', () => {
            pasangTilt();

            const pengamat = new MutationObserver((muts) => {
                muts.forEach((m) => {
                    const el = m.target instanceof Element ? m.target : m.target.parentElement;
                    if (el && el.classList.contains('num')) animasiAngka(el);
                });
            });
            document.querySelectorAll('.num').forEach((el) => {
                pengamat.observe(el, { childList: true, characterData: true, subtree: true });
                animasiAngka(el); // animasi pertama saat halaman dibuka
            });
        }, { once: true });
    })();
</script>
