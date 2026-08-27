<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#123f46">
        <title>{{ config('app.name', 'Farmacia Vital') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
        <style>
            :root { --ink: #123b55; --muted: #58727d; --mint: #d8eee4; --coral: #f2835d; --cream: #f6f2e8; --yellow: #d8e86e; --sky: #b9dfdf; --line: rgba(18, 59, 85, .16); }
            * { box-sizing: border-box; }
            body { margin: 0; color: var(--ink); background: var(--cream); font-family: 'DM Sans', sans-serif; }
            a { color: inherit; text-decoration: none; }
            .page { min-height: 100vh; overflow: hidden; background: radial-gradient(circle at 88% 7%, rgba(216, 232, 110, .5) 0, transparent 23%), radial-gradient(circle at 4% 84%, rgba(185, 223, 223, .7) 0, transparent 27%), linear-gradient(135deg, #f6f2e8 0%, #e6f1ed 100%); }
            .shell { width: min(1180px, calc(100% - 48px)); margin: auto; }
            .nav { display: flex; align-items: center; justify-content: space-between; padding: 28px 0; }
            .brand { display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
            .brand-mark { display: grid; place-items: center; width: 38px; height: 38px; color: var(--ink); background: var(--yellow); border-radius: 13px 13px 13px 4px; box-shadow: 0 8px 18px rgba(216, 232, 110, .3); }
            .brand-mark svg { width: 20px; }
            .nav-links { display: flex; align-items: center; gap: 28px; color: var(--muted); font-size: 13px; }
            .nav-links a { transition: color .2s ease; }
            .nav-links a:hover { color: var(--coral); }
            .nav-action { display: inline-flex; align-items: center; gap: 8px; padding: 11px 17px; color: white; background: var(--ink); border-radius: 999px; font-size: 13px; font-weight: 700; transition: transform .2s ease, background .2s ease; }
            .nav-action:hover { background: #1c5b62; transform: translateY(-2px); }
            .hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(420px, .9fr); gap: 64px; align-items: center; min-height: calc(100vh - 180px); padding: 30px 0 48px; }
            .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: var(--coral); font-size: 11px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
            .eyebrow::before { content: ''; width: 28px; height: 2px; background: currentColor; }
            h1 { max-width: 620px; margin: 20px 0; font-family: 'Playfair Display', serif; font-size: clamp(48px, 6vw, 80px); line-height: .98; letter-spacing: 0; }
            h1 em { color: var(--coral); font-style: normal; }
            .intro { max-width: 480px; margin: 0 0 30px; color: var(--muted); font-size: 17px; line-height: 1.7; }
            .hero-actions { display: flex; align-items: center; gap: 17px; }
            .primary { display: inline-flex; align-items: center; gap: 10px; padding: 15px 21px; color: white; background: var(--coral); border-radius: 999px; font-size: 14px; font-weight: 700; box-shadow: 0 12px 25px rgba(239, 118, 95, .22); transition: transform .2s ease, box-shadow .2s ease; }
            .primary:hover { transform: translateY(-3px); box-shadow: 0 16px 28px rgba(239, 118, 95, .3); }
            .primary svg { width: 17px; }
            .quiet-link { display: inline-flex; align-items: center; gap: 8px; color: var(--ink); font-size: 13px; font-weight: 700; }
            .quiet-link span { display: grid; place-items: center; width: 28px; height: 28px; border: 1px solid var(--line); border-radius: 50%; }
            .proof { display: flex; align-items: center; gap: 13px; margin-top: 48px; color: var(--muted); font-size: 12px; }
            .avatars { display: flex; }
            .avatar { display: grid; place-items: center; width: 29px; height: 29px; margin-left: -7px; color: white; border: 2px solid var(--cream); border-radius: 50%; font-size: 9px; font-weight: 700; }
            .avatar:first-child { margin-left: 0; background: #d78a66; } .avatar:nth-child(2) { background: #6e9b91; } .avatar:nth-child(3) { background: #c6a34b; }
            .visual { position: relative; min-height: 520px; }
            .visual::before { content: ''; position: absolute; inset: 10% 5% 0 9%; border-radius: 46% 54% 42% 58% / 44% 42% 58% 56%; background: var(--sky); transform: rotate(-8deg); }
            .photo { position: absolute; inset: 8% 9% 5% 14%; overflow: hidden; border: 10px solid rgba(255, 255, 255, .7); border-radius: 48% 15% 48% 15%; box-shadow: 20px 25px 55px rgba(16, 63, 61, .22); transform: rotate(3deg); animation: drift 7s ease-in-out infinite; }
            .photo img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.85); }
            .photo::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(18, 63, 70, .05), rgba(18, 63, 70, .38)); }
            .mini-photo { position: absolute; z-index: 2; width: 132px; height: 158px; overflow: hidden; border: 7px solid var(--cream); box-shadow: 0 15px 28px rgba(18, 59, 85, .2); animation: float 5s ease-in-out infinite; }
            .mini-photo img { width: 100%; height: 100%; object-fit: cover; }
            .mini-photo.one { top: 3%; left: 0; border-radius: 18px 18px 5px 18px; transform: rotate(-8deg); }
            .mini-photo.two { bottom: 9%; left: 4%; width: 112px; height: 126px; border-radius: 18px 5px 18px 18px; transform: rotate(7deg); animation-delay: 1.4s; }
            .status { position: absolute; z-index: 2; top: 14%; right: 1%; display: flex; align-items: center; gap: 9px; padding: 11px 14px; color: var(--ink); background: rgba(255, 255, 255, .88); border: 1px solid rgba(255,255,255,.7); border-radius: 14px; box-shadow: 0 12px 30px rgba(18, 63, 70, .12); font-size: 11px; font-weight: 700; backdrop-filter: blur(8px); }
            .pulse { width: 8px; height: 8px; background: #64b18c; border-radius: 50%; box-shadow: 0 0 0 5px rgba(100, 177, 140, .16); }
            .inventory { position: absolute; z-index: 3; right: 3%; bottom: 5%; width: 220px; padding: 18px; color: white; background: var(--ink); border-radius: 18px; box-shadow: 0 20px 34px rgba(16, 63, 61, .25); animation: float 5s ease-in-out infinite 1s; }
            .inventory small { color: #9fc4bd; font-size: 10px; letter-spacing: .1em; text-transform: uppercase; }
            .inventory strong { display: block; margin: 8px 0 14px; font-family: 'Playfair Display', serif; font-size: 27px; }
            .bar { height: 5px; overflow: hidden; background: rgba(255,255,255,.15); border-radius: 9px; } .bar i { display: block; width: 76%; height: 100%; background: var(--coral); border-radius: inherit; }
            .caption { position: absolute; bottom: 7%; left: 7%; z-index: 2; max-width: 150px; color: white; font-family: 'Playfair Display', serif; font-size: 19px; line-height: 1.15; }
            .footer-note { display: flex; align-items: center; gap: 10px; margin-top: 38px; color: var(--muted); font-size: 11px; }
            .footer-note::before { content: ''; width: 34px; height: 1px; background: var(--coral); }
            .services { display: grid; grid-template-columns: 1.2fr repeat(3, 1fr); gap: 12px; padding: 18px 0 30px; border-top: 1px solid var(--line); animation: reveal .8s ease both .2s; }
            .service-intro { padding-right: 24px; color: var(--muted); font-size: 12px; line-height: 1.45; }
            .service-intro strong { display: block; margin-bottom: 4px; color: var(--ink); font-family: 'Playfair Display', serif; font-size: 18px; }
            .service { display: flex; align-items: center; gap: 10px; padding: 10px 12px; background: rgba(255, 255, 255, .42); border: 1px solid rgba(255, 255, 255, .7); border-radius: 10px; color: var(--ink); font-size: 12px; font-weight: 700; }
            .service-icon { display: grid; place-items: center; width: 30px; height: 30px; flex: 0 0 auto; color: var(--ink); background: var(--yellow); border-radius: 9px; }
            .service-icon svg { width: 16px; height: 16px; }
            @keyframes reveal { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
            @keyframes drift { 0%, 100% { transform: rotate(3deg) translateY(0); } 50% { transform: rotate(1deg) translateY(-9px); } }
            @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
            @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; } }
            @media (max-width: 800px) { .shell { width: min(100% - 32px, 600px); } .nav-links { display: none; } .hero { display: flex; flex-direction: column; gap: 28px; align-items: stretch; min-height: auto; padding-top: 40px; } h1 { font-size: clamp(47px, 14vw, 70px); } .intro { font-size: 15px; } .visual { min-height: 430px; margin-top: 14px; } .status { top: 8%; right: 0; } .inventory { right: 0; bottom: 1%; } .caption { bottom: 8%; left: 7%; } .services { grid-template-columns: 1fr 1fr; } .service-intro { grid-column: 1 / -1; padding-right: 0; } .mini-photo.one { left: -4px; } }
            @media (max-width: 430px) { .shell { width: calc(100% - 28px); } .nav { padding-top: 20px; } .nav-action { padding: 10px 13px; } .hero-actions { align-items: flex-start; flex-direction: column; } .visual { min-height: 360px; } .photo { inset: 10% 8% 9% 12%; } .mini-photo { width: 94px; height: 112px; border-width: 5px; } .mini-photo.two { width: 84px; height: 94px; bottom: 9%; } .inventory { width: 190px; padding: 14px; } .inventory strong { font-size: 22px; } .services { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="shell">
                <header class="nav">
                    <a class="brand" href="{{ url('/') }}" aria-label="Farmacia Vital inicio">
                        <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
                        <span>Farmacia Vital</span>
                    </a>
                    <nav class="nav-links" aria-label="Navegación principal">
                        <a href="#servicios">Servicios</a><a href="#confianza">Nuestra promesa</a><a href="#contacto">Contacto</a>
                    </nav>
                    <a class="nav-action" href="{{ route('login') }}">Abrir sistema <span aria-hidden="true">&rarr;</span></a>
                </header>

                <main class="hero">
                    <section aria-labelledby="hero-title">
                        <div class="eyebrow">Cuidado que se siente</div>
                        <h1 id="hero-title">Tu salud, <em>bien acompañada.</em></h1>
                        <p class="intro">Una farmacia cercana, clara y humana. Gestiona tu inventario con precisión y dedica más tiempo a lo que realmente importa: cuidar.</p>
                        <div class="hero-actions">
                            <a class="primary" href="{{ route('login') }}">Entrar al sistema <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                            <a class="quiet-link" href="#servicios"><span aria-hidden="true">&#8595;</span> Descubrir más</a>
                        </div>
                        <div class="proof" id="confianza"><div class="avatars"><span class="avatar">AV</span><span class="avatar">LM</span><span class="avatar">CR</span></div><span>Una herramienta pensada para equipos que cuidan.</span></div>
                        <div class="footer-note" id="contacto">Gestión sencilla para un servicio extraordinario.</div>
                    </section>

                    <section class="visual" id="servicios" aria-label="Vista previa del inventario">
                        <div class="photo"><img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1000&q=85" alt="Frascos de medicamentos organizados en una farmacia"></div>
                        <div class="mini-photo one"><img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=400&q=85" alt="Profesional de salud en una farmacia"></div>
                        <div class="mini-photo two"><img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=400&q=85" alt="Productos de farmacia organizados"></div>
                        <div class="status"><span class="pulse"></span> Inventario actualizado</div>
                        <div class="caption">Todo en orden.<br>Todo a tu alcance.</div>
                        <div class="inventory"><small>Estado del inventario</small><strong>76% disponible</strong><div class="bar"><i></i></div></div>
                    </section>
                </main>

                <section class="services" aria-label="Servicios de Farmacia Vital">
                    <div class="service-intro"><strong>Una operación más tranquila.</strong>Las herramientas esenciales para que tu farmacia avance con claridad.</div>
                    <div class="service"><span class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h16"/><path d="m7 15 3-4 3 2 5-7"/></svg></span>Inventario claro</div>
                    <div class="service"><span class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2v20M18 2v20M6 5h12M6 19h12"/><path d="M3 8h3M18 8h3M3 16h3M18 16h3"/></svg></span>Stock al día</div>
                    <div class="service"><span class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8"/><path d="M8 8h8M8 12h4"/><circle cx="18" cy="17" r="3"/><path d="m20.2 19.2 1.3 1.3"/></svg></span>Decisiones rápidas</div>
                </section>
            </div>
        </div>
    </body>
</html>
