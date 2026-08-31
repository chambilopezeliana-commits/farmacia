<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050e18">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('site.tagline') }}">
    <title>{{ $title ?? config('site.brand').' | '.config('site.tagline') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --ink: #04121d;
            --ink-soft: #0a1f31;
            --navy0: #050e18;
            --navy1: #0a1f31;
            --coral: #22d3ee;
            --coral-soft: #7dd3fc;
            --lime: #d9f99d;
            --mint: #34d399;
            --sky: #22d3ee;
            --cream: #eef5f9;
            --muted: #b3c6d3;
            --glass: linear-gradient(150deg, rgba(255,255,255,.07), rgba(255,255,255,.02));
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; color: var(--cream); background: radial-gradient(1200px 600px at 85% -8%, rgba(34,211,238,.13), transparent 55%), radial-gradient(900px 520px at -8% 18%, rgba(52,211,153,.13), transparent 55%), linear-gradient(160deg, var(--navy0), var(--navy1) 60%, #071726); -webkit-font-smoothing: antialiased; }
        [x-cloak] { display: none !important; }
        .font-display { font-family: 'Playfair Display', serif; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: var(--coral); font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .eyebrow::before { content: ''; width: 28px; height: 2px; background: currentColor; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 13px 20px; border-radius: 999px; font-size: 14px; font-weight: 700; transition: transform .2s ease, box-shadow .2s ease, background .2s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-coral { color: #04121d; background: linear-gradient(92deg, var(--lime), var(--mint)); box-shadow: 0 12px 25px rgba(52,211,153,.28); }
        .btn-coral:hover { box-shadow: 0 16px 30px rgba(52,211,153,.4); }
        .btn-ink { color: #fff; background: rgba(255,255,255,.09); border: 1px solid rgba(255,255,255,.16); }
        .btn-ink:hover { background: rgba(255,255,255,.16); border-color: rgba(34,211,238,.6); }
        .btn-ghost { color: var(--cream); background: transparent; border: 1px solid rgba(255,255,255,.22); }
        .btn-ghost:hover { border-color: var(--coral); color: var(--coral); }
        .btn-white { color: var(--ink-soft); background: #fff; }
        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: none; }
        .card-soft { background: var(--glass); border: 1px solid rgba(255,255,255,.1); box-shadow: 0 12px 30px rgba(3,10,16,.4); backdrop-filter: blur(8px); }
        .glass { background: rgba(5,14,24,.8); border: 1px solid rgba(255,255,255,.14); backdrop-filter: blur(10px); }
        .prose-site h2 { margin: 28px 0 10px; font-family: 'Playfair Display', serif; font-size: 26px; }
        .prose-site p { color: var(--muted); line-height: 1.75; margin: 12px 0; }
        .accordion-enter { animation: fadeSlide .3s ease; }
        .nav-scrolled { background: rgba(5,14,24,.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,.08); }
        @keyframes fadeSlide { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }

        /* --- Reasignación de colores claros heredados al tema oscuro --- */
        .text-\[\#58727d\] { color: var(--muted) !important; }
        .text-\[\#123b55\] { color: var(--cream) !important; }
        .text-\[\#f2835d\] { color: var(--coral) !important; }
        .text-\[\#9fc4bd\], .text-\[\#9db8c0\], .text-\[\#c2d2d5\] { color: #b9cdd9 !important; }
        .hover\:text-\[\#f2835d\]:hover { color: var(--coral) !important; }
        .group:hover .group-hover\:text-\[\#f2835d\] { color: var(--coral) !important; }
        .hover\:border-\[\#f2835d\]:hover { border-color: var(--coral) !important; }
        .hover\:bg-\[\#f2835d\]:hover { background: var(--coral) !important; }
        .border-\[\#123b55\]\/10, .border-\[\#123b55\]\/20 { border-color: rgba(255,255,255,.08) !important; }
        .border-\[\#123b55\]\/15, .border-\[\#123b55\]\/25 { border-color: rgba(255,255,255,.14) !important; }
        .bg-\[\#fbfaf6\], .bg-\[\#f6f2e8\] { background: rgba(255,255,255,.04) !important; }
        .bg-\[\#b9dfdf\] { background: rgba(255,255,255,.05) !important; }
        .bg-\[\#b9dfdf\]\/30, .bg-\[\#b9dfdf\]\/40 { background: rgba(217,249,157,.10) !important; }
        .bg-\[\#b9dfdf\]\/60 { background: rgba(34,211,238,.22) !important; }
        .bg-\[\#d8eee4\] { background: rgba(52,211,153,.14) !important; }
        .bg-\[\#123b55\] { background: linear-gradient(150deg, #0d2b42, #123b55) !important; }
        .bg-\[\#123b55\]\/20 { background: rgba(34,211,238,.18) !important; }
        .from-\[\#123b55\] { --tw-gradient-from: #07203a !important; }
        .to-\[\#1d5b6e\] { --tw-gradient-to: #062b3d !important; }
        .shadow-\[\#123b55\], .shadow-\[\#123b55\]\/25 { box-shadow: 0 24px 50px rgba(3,10,16,.5) !important; }
        .ring-\[\#f2835d\], .focus-visible\:ring-\[\#f2835d\] { --tw-ring-color: rgba(34,211,238,.5) !important; }
        .bg-\[\#d8e86e\] { background: var(--lime) !important; }
        .text-\[\#d8e86e\] { color: var(--lime) !important; }
        .bg-\[\#0f2f42\] { background: #04101c !important; }
    </style>
</head>
<body class="antialiased">

    @include('marketing.partials.header')

    <main>
        {{ $slot }}
    </main>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition.opacity class="fixed bottom-5 right-5 z-[60] flex max-w-sm items-center gap-3 rounded-xl bg-[#123b55] px-5 py-4 text-white shadow-2xl">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#d8e86e]"><svg viewBox="0 0 24 24" fill="none" stroke="#123b55" stroke-width="3" stroke-linecap="round" class="h-4 w-4"><path d="m5 13 4 4L19 7"/></svg></span>
            <p class="text-[13px] font-semibold">{{ session('success') }}</p>
            <button @click="show = false" class="ml-2 text-[#9fc4bd] hover:text-white" aria-label="Cerrar">&times;</button>
        </div>
    @endif

    @include('marketing.partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

            document.querySelectorAll('[data-counter]').forEach((el) => {
                const target = parseInt(el.dataset.counter, 10);
                const suffix = el.dataset.suffix ?? '';
                if (isNaN(target)) return;
                const run = () => {
                    const dur = 1400;
                    const start = performance.now();
                    const tick = (now) => {
                        const p = Math.min((now - start) / dur, 1);
                        const val = Math.floor(target * (1 - Math.pow(1 - p, 3)));
                        el.textContent = val.toLocaleString('es') + suffix;
                        if (p < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                };
                const io = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) { run(); io.disconnect(); }
                }, { threshold: 0.4 });
                io.observe(el);
            });

            const nav = document.getElementById('site-nav');
            if (nav) {
                const onScroll = () => nav.classList.toggle('nav-scrolled', window.scrollY > 20);
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }
        });
    </script>
</body>
</html>