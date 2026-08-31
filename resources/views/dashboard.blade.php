<x-app-layout>
    <style>
        .dash-page { --dash-bg0: #050e18; --dash-bg1: #0a1f31; --dash-lime: #d9f99d; --dash-mint: #34d399; --dash-cyan: #22d3ee; --dash-amber: #fbbf24; --dash-rose: #fb7185; --dash-muted: #b3c6d3; position: relative; min-height: calc(100vh - 4rem); overflow: hidden; background: radial-gradient(1200px 600px at 85% -5%, var(--dash-cyan), transparent 55%), radial-gradient(900px 500px at -10% 15%, var(--dash-mint), transparent 55%), linear-gradient(160deg, var(--dash-bg0), var(--dash-bg1) 60%, #071726); color: #edf5f9; }
        .dash-page::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,.055) 1px, transparent 1px); background-size: 26px 26px; mask-image: radial-gradient(circle at 30% 20%, #000 0%, transparent 70%); pointer-events: none; }
        .dash-blob { position: absolute; border-radius: 9999px; filter: blur(70px); opacity: .45; animation: dash-drift 16s ease-in-out infinite; pointer-events: none; }
        .dash-blob.b1 { width: 420px; height: 420px; top: -120px; right: -60px; background: var(--dash-cyan); }
        .dash-blob.b2 { width: 360px; height: 360px; bottom: -110px; left: -80px; background: var(--dash-mint); animation-delay: -6s; }
        .dash-blob.b3 { width: 220px; height: 220px; top: 25%; left: 38%; background: var(--dash-amber); opacity: .25; animation-delay: -10s; }
        @keyframes dash-drift { 0%,100% { transform: translate(0,0) scale(1); } 33% { transform: translate(34px,-26px) scale(1.08); } 66% { transform: translate(-22px,22px) scale(.95); } }
        .dash-wrap { position: relative; z-index: 1; width: min(1180px, calc(100% - 48px)); margin: auto; padding: 34px 0 64px; }
        .dash-top { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
        .dash-kicker { display: inline-flex; align-items: center; gap: 8px; margin: 0 0 8px; color: var(--dash-cyan); font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; }
        .dash-kicker i { width: 8px; height: 8px; border-radius: 50%; background: var(--dash-mint); box-shadow: 0 0 12px var(--dash-mint); animation: dash-ping 2.4s ease-in-out infinite; }
        @keyframes dash-ping { 0%,100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.5); opacity: .55; } }
        .dash-top h2 { margin: 0; font-size: clamp(30px, 4.4vw, 52px); line-height: 1; letter-spacing: -.02em; }
        .dash-grad { background: linear-gradient(92deg, #ffffff, var(--dash-lime) 45%, var(--dash-cyan)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .dash-top p { max-width: 460px; margin: 9px 0 0; color: var(--dash-muted); font-size: 14px; line-height: 1.5; }
        .dash-now { text-align: right; font-size: 12px; line-height: 1.7; color: var(--dash-muted); }
        .dash-now strong { display: block; color: #f4fafc; font-size: 15px; }
        .dash-cta { display: inline-flex; align-items: center; gap: 10px; padding: 14px 20px; border-radius: 999px; color: #04121d; background: linear-gradient(92deg, var(--dash-lime), var(--dash-mint)); font-size: 13px; font-weight: 800; box-shadow: 0 0 0 0 rgba(217,249,157,.5), 0 12px 28px rgba(52,211,153,.28); transition: transform .18s, box-shadow .18s; }
        .dash-cta:hover { color: #04121d; transform: translateY(-2px); box-shadow: 0 0 0 6px rgba(217,249,157,.16), 0 16px 34px rgba(52,211,153,.4); }
        .dash-cta svg { width: 16px; }
        .dash-hero { position: relative; display: grid; grid-template-columns: 1.25fr .75fr; gap: 20px; margin-bottom: 22px; overflow: hidden; border-radius: 24px; background: linear-gradient(135deg, rgba(255,255,255,.09), rgba(255,255,255,.03)); border: 1px solid rgba(255,255,255,.12); box-shadow: 0 22px 48px rgba(0,0,0,.35); backdrop-filter: blur(10px); }
        .dash-hero-copy { position: relative; padding: 32px 34px; }
        .dash-hero-copy small { color: var(--dash-amber); font-size: 11px; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; }
        .dash-hero-copy h3 { max-width: 540px; margin: 14px 0 10px; font-size: clamp(24px, 3.2vw, 38px); line-height: 1.08; letter-spacing: -.01em; }
        .dash-hero-copy h3 em { font-style: normal; color: var(--dash-lime); }
        .dash-hero-copy p { max-width: 520px; margin: 0 0 20px; color: #cfdee8; font-size: 14px; line-height: 1.55; }
        .dash-hero-chips { display: flex; flex-wrap: wrap; gap: 9px; }
        .dash-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 13px; border-radius: 999px; color: #cfe3ee; border: 1px solid rgba(255,255,255,.16); background: rgba(255,255,255,.06); font-size: 12px; font-weight: 600; transition: transform .15s, border-color .15s, background .15s; }
        .dash-chip:hover { transform: translateY(-2px); border-color: var(--dash-cyan); background: rgba(34,211,238,.12); }
        .dash-chip svg { width: 13px; color: var(--dash-cyan); }
        .dash-hero-art { position: relative; min-height: 260px; }
        .dash-hero-art::before { content: ''; position: absolute; inset: 26px 26px 26px -30px; border: 1px dashed rgba(217,249,157,.4); border-radius: 50%; animation: dash-spin 28s linear infinite; }
        @keyframes dash-spin { to { transform: rotate(360deg); } }
        .dash-hero-art img { position: absolute; right: 24px; bottom: 0; width: 250px; height: 270px; object-fit: cover; border-radius: 38% 14% 38% 14%; border: 6px solid rgba(255,255,255,.14); box-shadow: 0 24px 44px rgba(0,0,0,.45); transform: rotate(4deg); animation: dash-float 6s ease-in-out infinite; }
        @keyframes dash-float { 0%,100% { transform: rotate(4deg) translateY(0); } 50% { transform: rotate(1deg) translateY(-14px); } }
        .dash-glass { overflow: hidden; border-radius: 18px; border: 1px solid rgba(255,255,255,.12); background: linear-gradient(150deg, rgba(255,255,255,.075), rgba(255,255,255,.02)); backdrop-filter: blur(9px); box-shadow: 0 14px 34px rgba(0,0,0,.28); }
        .dash-metrics { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        .dash-metric { position: relative; overflow: hidden; padding: 20px; border-radius: 18px; border: 1px solid rgba(255,255,255,.12); background: linear-gradient(150deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); box-shadow: 0 14px 30px rgba(0,0,0,.25); transition: transform .18s, border-color .18s; }
        .dash-metric:hover { transform: translateY(-4px); border-color: var(--mc); }
        .dash-metric-icon { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 13px; color: #04121d; background: linear-gradient(140deg, var(--mc), #ffffff); box-shadow: 0 8px 18px color-mix(in srgb, var(--mc) 45%, transparent); }
        .dash-metric-icon svg { width: 20px; }
        .dash-metric-label { display: block; margin-top: 14px; color: var(--dash-muted); font-size: 12px; font-weight: 700; }
        .dash-metric-value { display: block; margin-top: 5px; font-size: 34px; line-height: 1; font-weight: 800; letter-spacing: -.02em; }
        .dash-metric-note { display: block; margin-top: 7px; color: var(--dash-muted); font-size: 11px; }
        .dash-section-head { display: flex; align-items: center; justify-content: space-between; margin: 4px 2px 12px; }
        .dash-section-head h3 { margin: 0; font-size: 16px; font-weight: 800; letter-spacing: .01em; }
        .dash-section-head span { color: var(--dash-muted); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .dash-quick { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .dash-quick a { display: flex; align-items: center; gap: 12px; padding: 15px 17px; border-radius: 16px; border: 1px solid rgba(255,255,255,.12); background: linear-gradient(150deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); color: #e8f1f6; font-size: 13px; font-weight: 700; transition: transform .16s, border-color .16s, background .16s; }
        .dash-quick a:hover { transform: translateY(-3px); border-color: var(--qc); background: rgba(255,255,255,.12); }
        .dash-quick a svg { width: 17px; color: var(--qc); }
        .dash-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .dash-table th { padding: 13px 20px; color: var(--dash-muted); font-size: 10px; letter-spacing: .1em; text-align: left; text-transform: uppercase; }
        .dash-table td { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.08); color: #d2e0e9; }
        .dash-table td:first-child { color: #f8fbfd; font-weight: 700; } .dash-table td:last-child, .dash-table th:last-child { text-align: right; }
        .dash-table a { color: var(--dash-lime); text-decoration: none; font-weight: 700; }
        .dash-table a:hover { text-decoration: underline; }
        .dash-status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .dash-empty { padding: 30px 20px !important; text-align: center !important; color: var(--dash-muted) !important; }
        .dash-reveal { opacity: 0; transform: translateY(16px); transition: opacity .6s ease, transform .6s ease; }
        .dash-reveal.is-in { opacity: 1; transform: translateY(0); }
        @media (max-width: 900px) { .dash-top { flex-direction: column; align-items: flex-start; } .dash-now { text-align: left; } .dash-hero { grid-template-columns: 1fr; } .dash-hero-art { min-height: 150px; } .dash-hero-art img { right: 20px; width: 150px; height: 165px; } .dash-metrics { grid-template-columns: 1fr 1fr; } .dash-quick { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 480px) { .dash-wrap { width: min(100% - 26px, 1180px); } .dash-metrics { gap: 10px; } .dash-metric { padding: 15px; } .dash-table { min-width: 540px; } }
        [x-cloak] { display: none !important; }
    </style>

    <x-slot name="header">
        <div></div>
    </x-slot>

    <div class="dash-page">
        <i class="dash-blob b1"></i>
        <i class="dash-blob b2"></i>
        <i class="dash-blob b3"></i>

        <div class="dash-wrap" x-data="panelVivo()">
            <div class="dash-top dash-reveal">
                <div>
                    <p class="dash-kicker"><i></i>{{ config('app.name') }} · Panel central</p>
                    <h2><span class="dash-grad" x-text="`${greeting}, ${userName}!`"></span></h2>
                    <p>{{ $isAdmin ? 'Una mirada clara a tus ventas y al estado de tu inventario. Todo bajo control desde un solo lugar.' : 'Registra ventas y consulta el pulso de tu jornada.' }}</p>
                </div>
                <div class="dash-now">
                    <strong x-text="today"></strong>
                    <span x-text="clock"></span>
                </div>
            </div>

            <section class="dash-hero dash-reveal">
                <div class="dash-hero-copy">
                    <small>{{ $isAdmin ? 'Punto de venta' : 'Tu jornada' }}</small>
                    <h3>Vende rápido. <em>El inventario se actualiza solo.</em></h3>
                    <p>{{ $isAdmin ? 'Registra la venta, descuenta el stock con política FEFO y emite el recibo, todo en un solo lugar. Mientras tanto, el sistema vigila vencimientos y stock bajo por ti.' : 'Añade los productos, elige el cliente y registra. El stock se descuenta automáticamente.' }}</p>
                    <div class="dash-hero-chips">
                        <span class="dash-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"/></svg> Descuento FEFO automático</span>
                        <span class="dash-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Control de vencimientos</span>
                        <span class="dash-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Stock actualizado en tiempo real</span>
                    </div>
                </div>
                <div class="dash-hero-art">
                    <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=600&q=85" alt="Medicamentos y farmacia">
                </div>
            </section>

            <div class="dash-metrics dash-reveal">
                @foreach ([
                    ['label' => 'Ventas hoy', 'value' => $metrics['sales_today'], 'icon' => 'cart', 'color' => '#22d3ee'],
                    ['label' => 'Ingresos hoy', 'value' => null, 'raw' => $metrics['revenue_today'], 'format' => 'currency', 'icon' => 'cash', 'color' => '#fbbf24'],
                    ['label' => 'Ticket promedio', 'value' => null, 'raw' => $metrics['average_ticket'], 'format' => 'currency', 'icon' => 'ticket', 'color' => '#d9f99d'],
                    ['label' => 'Medicamentos', 'value' => $metrics['total_medicines'], 'icon' => 'pill', 'color' => '#34d399'],
                ] as $metric)
                    <article class="dash-metric" style="--mc: {{ $metric['color'] }}">
                        <span class="dash-metric-icon">
                            @if ($metric['icon'] === 'cart')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            @elseif ($metric['icon'] === 'cash')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                            @elseif ($metric['icon'] === 'ticket')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4H4a2 2 0 0 0-2 2v5a1 1 0 0 1 1 1 0 0 1 1 1v5a2 2 0 0 0 2 2h10"/><path d="M14 20l8-8-8-8v16z"/><path d="M11 20l8-8"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 20h3"/><path d="M12 15v5"/><path d="M7 3h10l1 14a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4L7 3z"/><path d="M9.5 6h.01M14.5 6h.01"/></svg>
                            @endif
                        </span>
                        <span class="dash-metric-label">{{ $metric['label'] }}</span>
                        @if (!empty($metric['raw']))
                            <strong class="dash-metric-value" data-count data-target="{{ $metric['raw'] }}" data-format="{{ $metric['format'] ?? '' }}">0</strong>
                        @else
                            <strong class="dash-metric-value" data-count data-target="{{ $metric['value'] }}" data-format="">0</strong>
                        @endif
                        <span class="dash-metric-note">{{ $metric['label'] === 'Medicamentos' ? 'En el catálogo activo' : 'Hoy' }}</span>
                    </article>
                @endforeach
            </div>

            @if ($isAdmin)
                <div x-data="{ editing: false }" class="dash-reveal">
                    <div class="dash-section-head">
                        <h3>Accesos rápidos</h3>
                        <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition" :class="editing ? 'bg-white text-slate-900' : 'bg-white/10 text-[#d9f99d] hover:bg-white/20'" style="cursor:pointer">
                            <svg x-show="!editing" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <svg x-show="editing" x-cloak class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span x-text="editing ? 'Cancelar' : 'Personalizar'"></span>
                        </button>
                    </div>

                    {{-- Atajos activos --}}
                    @if (count($quickAccess) > 0)
                        <div class="dash-quick">
                            @foreach ($quickAccess as $item)
                                <a href="{{ route($item['route']) }}" style="--qc: {{ $item['color'] }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['svg'] !!}</svg>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="m-0" style="color:var(--dash-muted); font-size:14px">Aún no tienes accesos rápidos. Pulsa «Personalizar» para añadir los que más uses.</p>
                    @endif

                    {{-- Panel de edición --}}
                    <form method="POST" action="{{ route('dashboard.quick-access') }}" x-show="editing" x-cloak x-transition class="mt-4 rounded-2xl border" style="border-color:rgba(255,255,255,.14); background:rgba(255,255,255,.05); backdrop-filter:blur(8px); padding:20px">
                        @csrf
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider" style="color:var(--dash-muted)">Selecciona los módulos que quieres ver</p>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($catalog as $key => $item)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border px-3 py-2.5 text-sm font-medium transition hover:bg-white/5" style="border-color:rgba(255,255,255,.14); color:#e6f0f5">
                                    <input type="checkbox" name="quick_access[]" value="{{ $key }}" @checked(in_array($key, $activeKeys, true)) class="h-4 w-4 rounded border-white/30 bg-transparent accent-[#34d399]">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg" style="color:{{ $item['color'] }}; background:color-mix(in srgb, {{ $item['color'] }} 18%, transparent)">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['svg'] !!}</svg>
                                    </span>
                                    {{ $item['label'] }}
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <button type="submit" class="rounded-full px-5 py-2 text-xs font-extrabold" style="background:linear-gradient(92deg, var(--dash-lime), var(--dash-mint)); color:#04121d">Guardar accesos</button>
                            @if (session('status') === 'quick-access-updated')
                                <span class="text-xs font-semibold" style="color:var(--dash-mint)">¡Cambios guardados!</span>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="dash-metrics dash-reveal" style="grid-template-columns: repeat(3, 1fr);">
                    @foreach ([
                        ['label' => 'Medicamentos activos', 'value' => $inventory['active'], 'color' => '#34d399'],
                        ['label' => 'Stock bajo', 'value' => $inventory['low_stock'], 'color' => '#fbbf24'],
                        ['label' => 'Caducados', 'value' => $inventory['expired'], 'color' => '#fb7185'],
                    ] as $metric)
                        <article class="dash-metric" style="--mc: {{ $metric['color'] }}">
                            <span class="dash-metric-label" style="display:block">{{ $metric['label'] }}</span>
                            <strong class="dash-metric-value" data-count data-target="{{ $metric['value'] }}" data-format="">0</strong>
                            <span class="dash-metric-note">Inventario en tiempo real</span>
                        </article>
                    @endforeach
                </div>
            @endif

            <section class="dash-glass dash-reveal">
                <div class="dash-section-head" style="padding:0 20px; margin:18px 0;">
                    <h3>Ventas recientes</h3>
                    <a href="{{ route('ventas.index') }}" style="color: var(--dash-lime); font-size:12px; font-weight:700; text-decoration:none;">Ver historial →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="dash-table">
                        <thead><tr><th>Venta</th><th>Cliente</th><th>Responsable</th><th>Estado</th><th>Total</th></tr></thead>
                        <tbody>
                            @forelse ($recentSales as $sale)
                                <tr>
                                    <td><a href="{{ route('ventas.show', $sale) }}">{{ $sale->sale_number }}</a></td>
                                    <td>{{ $sale->customer_name ?: __('Mostrador') }}</td>
                                    <td>{{ $sale->user?->name ?: __('Sistema') }}</td>
                                    <td>
                                        @if ($sale->status === 'completed')
                                            <span class="dash-status" style="background:rgba(52,211,153,.14); color:#6ce7b5;">● {{ __('Completada') }}</span>
                                        @else
                                            <span class="dash-status" style="background:rgba(251,113,133,.14); color:#fba8b5;">● {{ __('Anulada') }}</span>
                                        @endif
                                    </td>
                                    <td><strong style="color:#f4fafc;">{!! dbl_price($sale->total, 'text-xs font-normal text-slate-400') !!}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="dash-empty">{{ __('Todavía no hay ventas registradas.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dash-now" style="margin-top:26px; text-align:center; font-size:12px;">
                {{ $isAdmin ? 'Gestiona tu farmacia desde el panel: inventario, ventas y clientes en un solo lugar.' : 'Punto de venta listo. ¡Buena jornada!' }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function panelVivo() {
                return {
                    userName: @json(auth()->user()->name),
                    greeting: '',
                    today: '',
                    clock: '',
                    init() {
                        this.greeting = this.hourGreeting();
                        this.tick();
                        setInterval(() => this.tick(), 1000);

                        const fmt = new Intl.DateTimeFormat('es-MX', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                        this.today = this.cap(fmt.format(new Date()));

                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (!entry.isIntersecting) return;
                                entry.target.classList.add('is-in');
                                observer.unobserve(entry.target);
                            });
                        }, { threshold: 0.08 });
                        document.querySelectorAll('.dash-reveal').forEach((el) => observer.observe(el));

                        document.querySelectorAll('[data-count]').forEach((el) => {
                            const target = parseFloat(el.dataset.target);
                            const currency = el.dataset.format === 'currency';
                            const dur = 900;
                            const t0 = performance.now();
                            const step = (now) => {
                                const p = Math.min((now - t0) / dur, 1);
                                const eased = 1 - Math.pow(1 - p, 3);
                                const value = target * eased;
                                el.textContent = currency
                                    ? 'Bs ' + value.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                                    : value.toLocaleString('es-BO', { maximumFractionDigits: 0 });
                                if (p < 1) requestAnimationFrame(step);
                            };
                            requestAnimationFrame(step);
                        });
                    },
                    hourGreeting() {
                        const h = parseInt(new Date().toLocaleTimeString('es-MX', { hour: '2-digit', hour12: false }), 10);
                        if (h < 12) return 'Buenos días';
                        if (h < 19) return 'Buenas tardes';
                        return 'Buenas noches';
                    },
                    cap(str) { return str.charAt(0).toUpperCase() + str.slice(1); },
                    tick() {
                        this.clock = new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>