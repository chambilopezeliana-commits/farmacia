<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Farmacia Vital') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="antialiased">
        <style>
            :root { --navy0: #050e18; --navy1: #0a1f31; --orange: #f2835d; --lime: #d9f99d; --mint: #34d399; --cyan: #22d3ee; --muted: #93a8b7; --text: #e6f0f5; }
            * { box-sizing: border-box; }
            body { margin: 0; color: var(--text); background: var(--navy0); font-family: 'DM Sans', sans-serif; }
            .login-page { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(420px, .95fr); min-height: 100vh; overflow: hidden; position: relative; background: radial-gradient(1200px 600px at 85% -5%, rgba(34,211,238,.16), transparent 55%), radial-gradient(900px 500px at -10% 18%, rgba(52,211,153,.16), transparent 55%), linear-gradient(160deg, var(--navy0), var(--navy1) 60%, #071726); }
            .login-page::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,.05) 1px, transparent 1px); background-size: 27px 27px; mask-image: radial-gradient(circle at 30% 20%, #000 0%, transparent 70%); pointer-events: none; }
            .login-art { position: relative; z-index: 1; min-height: 100vh; overflow: hidden; padding: 42px 7vw; }
            .login-art::before { content: ''; position: absolute; width: 560px; height: 560px; right: -190px; bottom: -210px; border: 1px solid rgba(217,249,157,.4); border-radius: 50%; box-shadow: 0 0 0 48px rgba(217,249,157,.05), 0 0 0 96px rgba(217,249,157,.03); animation: spin 32s linear infinite; }
            @keyframes spin { to { transform: rotate(360deg); } }
            .login-brand { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 11px; color: #fff; font-size: 14px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
            .login-brand-mark { display: grid; place-items: center; width: 38px; height: 38px; color: var(--navy0); background: linear-gradient(140deg, var(--lime), var(--mint)); border-radius: 13px 13px 13px 4px; font-size: 23px; }
            .art-copy { position: relative; z-index: 1; max-width: 520px; margin-top: 19vh; animation: rise .8s ease both; }
            .art-copy small { color: var(--cyan); font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
            .art-copy h1 { margin: 20px 0 18px; font-family: 'Playfair Display', serif; font-size: clamp(48px, 6vw, 82px); line-height: .98; letter-spacing: 0; }
            .art-copy h1 em { font-style: normal; background: linear-gradient(92deg, var(--lime), var(--cyan)); -webkit-background-clip: text; background-clip: text; color: transparent; }
            .art-copy p { max-width: 400px; color: #b9cdd9; font-size: 16px; line-height: 1.65; }
            .art-image { position: absolute; z-index: 1; right: 8%; bottom: 7%; width: 230px; height: 270px; overflow: hidden; border: 6px solid rgba(255,255,255,.14); border-radius: 52% 12% 52% 12%; transform: rotate(7deg); box-shadow: 0 24px 44px rgba(0,0,0,.45); animation: drift 6s ease-in-out infinite; }
            .art-image img { width: 100%; height: 100%; object-fit: cover; }
            .art-badge { position: absolute; z-index: 2; right: 30%; bottom: 16%; padding: 12px 15px; color: #04121d; background: linear-gradient(92deg, var(--lime), var(--mint)); border-radius: 12px; font-size: 11px; font-weight: 700; transform: rotate(-5deg); box-shadow: 0 10px 22px rgba(52,211,153,.3); animation: float 4s ease-in-out infinite; }
            .login-panel { position: relative; z-index: 1; display: grid; place-items: center; padding: 42px 7vw; }
            .login-card { width: min(100%, 410px); padding: 38px 36px; border: 1px solid rgba(255,255,255,.12); border-radius: 22px; background: linear-gradient(150deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); backdrop-filter: blur(10px); box-shadow: 0 22px 50px rgba(0,0,0,.35); animation: rise .8s ease both .12s; }
            .login-card h2 { margin: 0 0 8px; font-family: 'Playfair Display', serif; font-size: 34px; letter-spacing: 0; }
            .login-card .lead { margin: 0 0 28px; color: var(--muted); font-size: 14px; }
            .login-card label { display: block; margin-bottom: 8px; color: #dbe9f2; font-size: 12px; font-weight: 700; }
            .login-card input[type=text], .login-card input[type=password] { width: 100%; padding: 14px 15px; border: 1px solid rgba(255,255,255,.16); border-radius: 11px; outline: none; background: rgba(255,255,255,.06); color: var(--text); font: inherit; transition: border-color .2s, box-shadow .2s; }
            .login-card input:focus { border-color: var(--cyan); box-shadow: 0 0 0 4px rgba(34,211,238,.16); background: rgba(255,255,255,.09); }
            .login-card .field { margin-top: 18px; }
            .login-card .field-error { margin-top: 6px; color: #f87171; font-size: 12px; }
            .login-card .remember { display: flex; align-items: center; gap: 8px; margin-top: 18px; color: var(--muted); font-size: 12px; }
            .login-card .remember input { accent-color: var(--mint); }
            .login-card .submit-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-top: 28px; }
            .login-card .submit { padding: 14px 21px; border: 0; border-radius: 999px; color: #04121d; background: linear-gradient(92deg, var(--lime), var(--mint)); cursor: pointer; font: inherit; font-size: 13px; font-weight: 800; box-shadow: 0 12px 24px rgba(52,211,153,.28); transition: transform .2s, box-shadow .2s; }
            .login-card .submit:hover { filter: brightness(1.05); transform: translateY(-2px); box-shadow: 0 8px 0 0 rgba(217,249,157,.16), 0 16px 32px rgba(52,211,153,.4); }
            .login-card .forgot { color: var(--muted); font-size: 12px; text-decoration: underline; }
            .login-back { display: inline-block; margin-top: 28px; color: var(--muted); font-size: 12px; }
            .login-back:hover, .login-card .forgot:hover { color: var(--cyan); }
            .login-card .quick-users { margin-top: 28px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.12); }
            .login-card .quick-users p { margin: 0 0 14px; color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
            .login-card .quick-users form { margin-bottom: 10px; }
            .login-card .quick-users button { width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,.14); border-radius: 11px; background: rgba(255,255,255,.05); color: var(--text); text-align: left; cursor: pointer; font: inherit; font-size: 13px; transition: border-color .2s, transform .2s, background .2s; }
            .login-card .quick-users button:hover { border-color: var(--cyan); background: rgba(34,211,238,.08); transform: translateY(-1px); }
            .login-card .quick-users button b { display: block; font-size: 14px; }
            .login-card .quick-users button small { display: block; margin-top: 2px; color: var(--muted); }
            @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
            @keyframes drift { 0%,100% { transform: rotate(7deg) translateY(0); } 50% { transform: rotate(4deg) translateY(-10px); } }
            @keyframes float { 0%,100% { transform: rotate(-5deg) translateY(0); } 50% { transform: rotate(-5deg) translateY(-8px); } }
            @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; } }
            @media (max-width: 800px) { .login-page { display: block; } .login-art { min-height: 330px; padding: 24px 28px; } .art-copy { margin-top: 55px; } .art-copy h1 { font-size: clamp(42px, 12vw, 64px); max-width: 440px; } .art-copy p { display: none; } .art-image { right: 7%; bottom: -74px; width: 140px; height: 170px; border-width: 5px; } .art-badge { right: 23%; bottom: 17px; } .login-panel { min-height: calc(100vh - 330px); padding: 45px 28px; } .login-card { padding: 28px 22px; } }
        </style>
        <div class="login-page">
            <section class="login-art" aria-label="Farmacia Vital">
                <a class="login-brand" href="{{ url('/') }}"><span class="login-brand-mark">+</span><span>Farmacia Vital</span></a>
                <div class="art-copy"><small>Tu espacio de confianza</small><h1>Bienvenido a una gestión <em>más humana.</em></h1><p>Todo lo que tu farmacia necesita, reunido en un lugar simple, claro y listo para ayudarte.</p></div>
                <div class="art-image"><img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=600&q=85" alt="Medicamentos organizados en una farmacia"></div>
                <div class="art-badge">Cuidado + precisión</div>
            </section>
            <section class="login-panel"><div class="login-card">{{ $slot }}</div></section>
        </div>
    </body>
</html>