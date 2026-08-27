<x-app-layout>
    <style>
        .ops-page { --ops-ink: #123b55; --ops-muted: #63777c; --ops-paper: #f6f2e8; --ops-orange: #f2835d; --ops-lime: #d8e86e; --ops-cyan: #b9dfdf; min-height: calc(100vh - 9rem); background: radial-gradient(circle at 88% 4%, rgba(216,232,110,.34), transparent 23%), var(--ops-paper); color: var(--ops-ink); }
        .ops-wrap { width: min(1180px, calc(100% - 48px)); margin: auto; padding: 34px 0 60px; }
        .ops-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 25px; }
        .ops-kicker { margin: 0 0 7px; color: var(--ops-orange); font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .ops-heading h2 { margin: 0; font-family: Georgia, serif; font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1; letter-spacing: 0; }
        .ops-heading p { max-width: 370px; margin: 10px 0 0; color: var(--ops-muted); font-size: 14px; line-height: 1.5; }
        .ops-button { display: inline-flex; align-items: center; gap: 9px; padding: 13px 18px; border-radius: 999px; color: white; background: var(--ops-ink); font-size: 13px; font-weight: 700; transition: transform .2s, background .2s; }
        .ops-button:hover { color: white; background: #1e5872; transform: translateY(-2px); }
        .ops-button svg { width: 16px; }
        .ops-feature { position: relative; display: grid; grid-template-columns: 1.35fr .65fr; min-height: 205px; margin-bottom: 22px; overflow: hidden; border-radius: 20px; background: var(--ops-ink); box-shadow: 0 18px 35px rgba(18,59,85,.14); }
        .ops-feature-copy { position: relative; z-index: 1; padding: 29px 32px; }
        .ops-feature-copy small { color: var(--ops-lime); font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .ops-feature-copy h3 { max-width: 480px; margin: 13px 0 8px; color: white; font-family: Georgia, serif; font-size: clamp(23px, 3vw, 34px); line-height: 1.08; }
        .ops-feature-copy p { max-width: 440px; margin: 0; color: #c2d2d5; font-size: 13px; line-height: 1.5; }
        .ops-reference { display: inline-flex; align-items: center; gap: 7px; margin-top: 16px; color: var(--ops-lime); font-size: 11px; font-weight: 700; text-decoration: underline; }
        .ops-reference:hover { color: white; }
        .ops-feature-art { position: relative; min-height: 205px; overflow: hidden; }
        .ops-feature-art::before { content: ''; position: absolute; inset: -38px -55px -60px 22px; border: 1px solid rgba(216,232,110,.55); border-radius: 50%; box-shadow: 0 0 0 30px rgba(216,232,110,.07); }
        .ops-feature-art img { position: absolute; right: 26px; bottom: -42px; width: 175px; height: 215px; object-fit: cover; border: 7px solid var(--ops-paper); border-radius: 48% 10% 48% 10%; transform: rotate(7deg); animation: ops-float 5s ease-in-out infinite; }
        .ops-metrics { display: grid; grid-template-columns: repeat(4, 1fr); gap: 13px; margin-bottom: 28px; }
        .ops-metric { position: relative; overflow: hidden; min-height: 137px; padding: 19px; border: 1px solid rgba(18,59,85,.1); border-radius: 14px; background: rgba(255,255,255,.62); box-shadow: 0 7px 18px rgba(18,59,85,.05); }
        .ops-metric::after { content: ''; position: absolute; right: -25px; bottom: -28px; width: 92px; height: 92px; border-radius: 50%; background: var(--metric-color); opacity: .32; }
        .ops-metric:nth-child(1) { --metric-color: var(--ops-cyan); } .ops-metric:nth-child(2) { --metric-color: var(--ops-lime); } .ops-metric:nth-child(3) { --metric-color: #f6c778; } .ops-metric:nth-child(4) { --metric-color: #f3a18b; }
        .ops-metric-label { position: relative; z-index: 1; display: flex; align-items: center; gap: 8px; color: var(--ops-muted); font-size: 12px; font-weight: 700; }
        .ops-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--metric-color); box-shadow: 0 0 0 4px color-mix(in srgb, var(--metric-color) 35%, transparent); }
        .ops-metric-value { position: relative; z-index: 1; display: block; margin-top: 24px; font-family: Georgia, serif; font-size: 38px; line-height: 1; }
        .ops-metric-note { position: relative; z-index: 1; display: block; margin-top: 8px; color: var(--ops-muted); font-size: 11px; }
        .ops-sales { overflow: hidden; border: 1px solid rgba(18,59,85,.1); border-radius: 16px; background: rgba(255,255,255,.75); box-shadow: 0 7px 18px rgba(18,59,85,.05); }
        .ops-sales-head { display: flex; align-items: center; justify-content: space-between; padding: 19px 22px; border-bottom: 1px solid rgba(18,59,85,.1); }
        .ops-sales-head h3 { margin: 0; font-family: Georgia, serif; font-size: 22px; letter-spacing: 0; }
        .ops-sales-head span { color: var(--ops-orange); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .ops-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .ops-table th { padding: 13px 22px; color: var(--ops-muted); background: rgba(185,223,223,.18); font-size: 10px; letter-spacing: .1em; text-align: left; text-transform: uppercase; }
        .ops-table td { padding: 16px 22px; border-top: 1px solid rgba(18,59,85,.08); color: var(--ops-muted); }
        .ops-table td:first-child { color: var(--ops-ink); font-weight: 700; } .ops-table td:last-child, .ops-table th:last-child { text-align: right; }
        .ops-sale-number { display: inline-flex; align-items: center; gap: 8px; } .ops-sale-number::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--ops-orange); }
        .ops-empty { padding: 28px 22px !important; text-align: center !important; }
        @keyframes ops-float { 0%,100% { transform: rotate(7deg) translateY(0); } 50% { transform: rotate(4deg) translateY(-9px); } }
        @media (max-width: 800px) { .ops-wrap { width: min(100% - 32px, 620px); } .ops-heading { align-items: flex-start; flex-direction: column; } .ops-feature { grid-template-columns: 1fr; } .ops-feature-art { min-height: 125px; } .ops-feature-art img { right: 25px; bottom: -70px; width: 125px; height: 155px; } .ops-metrics { grid-template-columns: 1fr 1fr; } .ops-table th, .ops-table td { padding: 13px 12px; } }
        @media (max-width: 480px) { .ops-metrics { gap: 9px; } .ops-metric { min-height: 122px; padding: 14px; } .ops-metric-value { margin-top: 18px; font-size: 32px; } .ops-table { min-width: 560px; } .ops-sales { overflow-x: auto; } }
    </style>
    <x-slot name="header">
        <div></div>
    </x-slot>

    <div class="ops-page">
        <div class="ops-wrap">
            <div class="ops-heading">
                <div><p class="ops-kicker">Farmacia Vital / Panel central</p><h2>{{ __('Resumen operativo') }}</h2><p>Una mirada clara a lo que sucede hoy en tu farmacia.</p></div>
                <a href="{{ route('medicines.index') }}" class="ops-button">Ver inventario <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>

            <section class="ops-feature" aria-label="Estado de la farmacia">
                <div class="ops-feature-copy"><small>Control de inventario</small><h3>Cuida el inventario. El resto fluye.</h3><p>Revisa existencias, detecta alertas y toma decisiones con la información de tu farmacia en un solo lugar.</p><a class="ops-reference" href="https://cuenti.com/software-contable/software-para-droguerias-y-farmacias/control-de-inventario-en-farmacias/" target="_blank" rel="noopener noreferrer">Ver referencia sobre inventarios <span aria-hidden="true">&rarr;</span></a></div>
                <div class="ops-feature-art"><img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=500&q=85" alt="Productos de farmacia organizados"></div>
            </section>

            <div class="ops-metrics">
                @foreach ([
                    ['label' => 'Medicamentos', 'value' => $inventory['total']],
                    ['label' => 'Activos', 'value' => $inventory['active']],
                    ['label' => 'Stock bajo', 'value' => $inventory['low_stock']],
                    ['label' => 'Caducados', 'value' => $inventory['expired']],
                ] as $metric)
                    <article class="ops-metric">
                        <span class="ops-metric-label"><i class="ops-dot"></i>{{ __($metric['label']) }}</span>
                        <strong class="ops-metric-value">{{ $metric['value'] }}</strong>
                        <span class="ops-metric-note">Actualizado ahora</span>
                    </article>
                @endforeach
            </div>

            <section class="ops-sales">
                <div class="ops-sales-head"><h3>{{ __('Ventas recientes') }}</h3><span>Actividad reciente</span></div>
                <div class="overflow-x-auto">
                    <table class="ops-table">
                        <thead><tr><th>{{ __('Venta') }}</th><th>{{ __('Cliente') }}</th><th>{{ __('Responsable') }}</th><th>{{ __('Total') }}</th></tr></thead>
                        <tbody>
                            @forelse ($recentSales as $sale)
                                <tr><td><span class="ops-sale-number">{{ $sale->sale_number }}</span></td><td>{{ $sale->customer_name ?: __('Mostrador') }}</td><td>{{ $sale->user?->name ?: __('Sistema') }}</td><td><strong>${{ number_format((float) $sale->total, 2) }}</strong></td></tr>
                            @empty
                                <tr><td colspan="4" class="ops-empty">{{ __('Todavía no hay ventas registradas.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
