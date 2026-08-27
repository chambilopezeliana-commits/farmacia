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
            :root { --navy: #123b55; --orange: #f2835d; --lime: #d8e86e; --paper: #f6f2e8; --muted: #63777c; }
            * { box-sizing: border-box; }
            body { margin: 0; color: var(--navy); background: var(--paper); font-family: 'DM Sans', sans-serif; }
            .login-page { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(420px, .95fr); min-height: 100vh; overflow: hidden; background: radial-gradient(circle at 15% 12%, rgba(216,232,110,.45), transparent 28%), var(--paper); }
            .login-art { position: relative; min-height: 100vh; overflow: hidden; padding: 42px 7vw; background: var(--navy); color: white; }
            .login-art::before { content: ''; position: absolute; width: 520px; height: 520px; right: -170px; bottom: -190px; border: 1px solid rgba(216,232,110,.45); border-radius: 50%; box-shadow: 0 0 0 48px rgba(216,232,110,.06), 0 0 0 96px rgba(216,232,110,.04); }
            .login-brand { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 11px; color: white; font-size: 14px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
            .login-brand-mark { display: grid; place-items: center; width: 38px; height: 38px; color: var(--navy); background: var(--lime); border-radius: 13px 13px 13px 4px; font-size: 23px; }
            .art-copy { position: relative; z-index: 1; max-width: 510px; margin-top: 19vh; animation: rise .8s ease both; }
            .art-copy small { color: var(--lime); font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
            .art-copy h1 { margin: 20px 0 18px; font-family: 'Playfair Display', serif; font-size: clamp(48px, 6vw, 82px); line-height: .98; letter-spacing: 0; }
            .art-copy h1 em { color: var(--orange); font-style: normal; }
            .art-copy p { max-width: 390px; color: #b9cacc; font-size: 16px; line-height: 1.65; }
            .art-image { position: absolute; z-index: 1; right: 8%; bottom: 7%; width: 220px; height: 260px; overflow: hidden; border: 8px solid var(--paper); border-radius: 52% 12% 52% 12%; transform: rotate(7deg); box-shadow: 0 20px 36px rgba(0,0,0,.25); animation: drift 6s ease-in-out infinite; }
            .art-image img { width: 100%; height: 100%; object-fit: cover; }
            .art-badge { position: absolute; z-index: 2; right: 30%; bottom: 16%; padding: 12px 15px; color: var(--navy); background: var(--lime); border-radius: 12px; font-size: 11px; font-weight: 700; transform: rotate(-5deg); animation: float 4s ease-in-out infinite; }
            .login-panel { display: grid; place-items: center; padding: 42px 7vw; background: rgba(255,255,255,.48); }
            .login-card { width: min(100%, 410px); animation: rise .8s ease both .12s; }
            .login-card h2 { margin: 0 0 8px; font-family: 'Playfair Display', serif; font-size: 38px; letter-spacing: 0; }
            .login-card .lead { margin: 0 0 30px; color: var(--muted); font-size: 14px; }
            .login-card label { display: block; margin-bottom: 8px; color: var(--navy); font-size: 12px; font-weight: 700; }
            .login-card input[type=text], .login-card input[type=password] { width: 100%; padding: 14px 15px; border: 1px solid rgba(18,59,85,.18); border-radius: 10px; outline: none; background: rgba(255,255,255,.8); color: var(--navy); font: inherit; transition: border-color .2s, box-shadow .2s; }
            .login-card input:focus { border-color: var(--orange); box-shadow: 0 0 0 4px rgba(242,131,93,.14); }
            .login-card .field { margin-top: 18px; }
            .login-card .field-error { margin-top: 6px; color: #c3483d; font-size: 12px; }
            .login-card .remember { display: flex; align-items: center; gap: 8px; margin-top: 18px; color: var(--muted); font-size: 12px; }
            .login-card .remember input { accent-color: var(--orange); }
            .login-card .submit-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-top: 28px; }
            .login-card .submit { padding: 14px 21px; border: 0; border-radius: 999px; color: white; background: var(--orange); cursor: pointer; font: inherit; font-size: 13px; font-weight: 700; box-shadow: 0 10px 20px rgba(242,131,93,.25); transition: transform .2s, background .2s; }
            .login-card .submit:hover { background: #df674d; transform: translateY(-2px); }
            .login-card .forgot { color: var(--muted); font-size: 12px; text-decoration: underline; }
            .login-back { display: inline-block; margin-top: 28px; color: var(--muted); font-size: 12px; }
            .login-back:hover, .login-card .forgot:hover { color: var(--orange); }
            @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
            @keyframes drift { 0%,100% { transform: rotate(7deg) translateY(0); } 50% { transform: rotate(4deg) translateY(-10px); } }
            @keyframes float { 0%,100% { transform: rotate(-5deg) translateY(0); } 50% { transform: rotate(-5deg) translateY(-8px); } }
            @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; } }
            @media (max-width: 800px) { .login-page { display: block; } .login-art { min-height: 330px; padding: 24px 28px; } .art-copy { margin-top: 55px; } .art-copy h1 { font-size: clamp(42px, 12vw, 64px); max-width: 440px; } .art-copy p { display: none; } .art-image { right: 7%; bottom: -74px; width: 140px; height: 170px; border-width: 5px; } .art-badge { right: 23%; bottom: 17px; } .login-panel { min-height: calc(100vh - 330px); padding: 45px 28px; } }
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
