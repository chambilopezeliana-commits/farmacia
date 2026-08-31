<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Farmacia Vital') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            :root {
                --ag-bg0: #050e18;
                --ag-bg1: #0a1f31;
                --ag-lime: #d9f99d;
                --ag-mint: #34d399;
                --ag-cyan: #22d3ee;
                --ag-amber: #fbbf24;
                --ag-rose: #fb7185;
                --ag-indigo: #818cf8;
                --ag-text: #eef5f9;
                --ag-muted: #b3c6d3;
                --ag-line: rgba(255, 255, 255, .12);
                --ag-glass: linear-gradient(150deg, rgba(255, 255, 255, .07), rgba(255, 255, 255, .02));
            }

            body { background: linear-gradient(160deg, var(--ag-bg0), var(--ag-bg1) 60%, #071726); -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; text-rendering: optimizeLegibility; }

            .ag-page {
                position: relative;
                min-height: calc(100vh - 4rem);
                overflow-x: hidden;
                color: var(--ag-text);
                background: radial-gradient(1200px 600px at 88% -8%, rgba(34, 211, 238, .14), transparent 55%), radial-gradient(900px 520px at -8% 18%, rgba(52, 211, 153, .14), transparent 55%), linear-gradient(160deg, var(--ag-bg0), var(--ag-bg1) 60%, #071726);
            }
            .ag-page::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image: radial-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px);
                background-size: 27px 27px;
                mask-image: radial-gradient(circle at 25% 15%, #000 0%, transparent 68%);
                pointer-events: none;
            }
            .ag-wrap { position: relative; z-index: 1; width: min(1180px, calc(100% - 48px)); margin-inline: auto; padding: 26px 0 60px; }

            /* Entorno oscuro: reasignar utilidades comunes */
            .ag-page .bg-white { background: var(--ag-glass); backdrop-filter: blur(10px); }
            .ag-page .shadow-sm { box-shadow: 0 10px 26px rgba(0, 0, 0, .28); }
            .ag-page .shadow { box-shadow: 0 10px 26px rgba(0, 0, 0, .3); }
            .ag-page .border-slate-200, .ag-page .border-slate-100, .ag-page .border-slate-300,
            .ag-page .divide-slate-200 > *, .ag-page .divide-slate-100 > * { border-color: var(--ag-line); }
            .ag-page .text-slate-900 { color: #f8fbfd; }
            .ag-page .text-slate-800 { color: #e2ecf3; }
            .ag-page .text-slate-700 { color: #d2e0e9; }
            .ag-page .text-slate-600 { color: #bfd2dd; }
            .ag-page .text-slate-500, .ag-page .text-gray-500 { color: var(--ag-muted); }
            .ag-page .text-slate-400 { color: #a9beca; }
            .ag-page .bg-slate-50, .ag-page .bg-slate-100 { background: rgba(255, 255, 255, .06); }
            .ag-page .hover\:bg-slate-50:hover { background: rgba(255, 255, 255, .05); }
            .ag-page .hover\:bg-slate-100:hover { background: rgba(255, 255, 255, .08); }
            .ag-page .bg-indigo-50 { background: rgba(99, 102, 241, .18); }
            .ag-page .text-indigo-600 { color: #a5b4fc; }
            .ag-page .hover\:text-indigo-600:hover { color: #c3ceff; }
            .ag-page .hover\:bg-indigo-100:hover { background: rgba(99, 102, 241, .28); }
            .ag-page .bg-emerald-50\/60, .ag-page .bg-emerald-100 { background: rgba(52, 211, 153, .16); }
            .ag-page .text-emerald-700, .ag-page .text-emerald-800 { color: #6ce7b5; }
            .ag-page .hover\:border-emerald-400:hover, .ag-page .hover\:border-amber-400:hover, .ag-page .hover\:border-rose-400:hover, .ag-page .hover\:border-indigo-300:hover { border-color: rgba(255, 255, 255, .35); }
            .ag-page .bg-rose-50\/60, .ag-page .bg-rose-100 { background: rgba(251, 113, 133, .16); }
            .ag-page .text-rose-700, .ag-page .text-rose-800 { color: #fba8b5; }
            .ag-page .bg-amber-100, .ag-page .bg-amber-200 { background: rgb(251 191 36 / .16); }
            .ag-page .text-amber-700, .ag-page .text-amber-800, .ag-page .text-amber-900 { color: #fcd34d; }
            .ag-page .bg-amber-50\/70, .ag-page .bg-rose-50\/70 { background: rgba(255, 255, 255, .045); }

            /* Botones principales */
            .ag-page a.bg-indigo-600, .ag-page button.bg-indigo-600 {
                background: linear-gradient(92deg, var(--ag-lime), var(--ag-mint));
                color: #04121d;
                box-shadow: 0 10px 24px rgba(52, 211, 153, .25);
            }
            .ag-page a.bg-indigo-600:hover, .ag-page button.bg-indigo-600:hover {
                color: #04121d;
                filter: brightness(1.05);
                box-shadow: 0 13px 30px rgba(52, 211, 153, .38);
            }
            .ag-page a.bg-emerald-600, .ag-page button.bg-emerald-600 {
                background: linear-gradient(92deg, var(--ag-mint), #10b981);
                color: #04121d;
            }
            .ag-page a.bg-emerald-600:hover, .ag-page button.bg-emerald-600:hover { color: #04121d; filter: brightness(1.07); }
            .ag-page a.bg-rose-600, .ag-page button.bg-rose-600 {
                background: linear-gradient(92deg, var(--ag-rose), #f43f5e);
                color: #fff;
            }
            .ag-page a.bg-rose-600:hover, .ag-page button.bg-rose-600:hover { color: #fff; filter: brightness(1.07); }
            .ag-page a.bg-slate-800, .ag-page button.bg-slate-800 {
                background: linear-gradient(92deg, var(--ag-cyan), var(--ag-indigo));
                color: #04121d;
            }
            .ag-page a.bg-slate-800:hover, .ag-page button.bg-slate-800:hover { color: #04121d; filter: brightness(1.07); }
            .ag-page .border-slate-300.bg-white {
                background: rgba(255, 255, 255, .05);
                color: var(--ag-text);
                border-color: var(--ag-line);
            }
            .ag-page .hover\:bg-slate-50 + a, .ag-page a.hover\:bg-slate-50:hover { background: rgba(255, 255, 255, .08); }

            /* Formularios */
            .ag-page input, .ag-page select, .ag-page textarea {
                background: rgba(255, 255, 255, .06);
                border-color: rgba(255, 255, 255, .16);
                color: var(--ag-text);
            }
            .ag-page input:focus, .ag-page select:focus, .ag-page textarea:focus {
                border-color: var(--ag-cyan);
                box-shadow: 0 0 0 3px rgba(34, 211, 238, .16);
                background: rgba(255, 255, 255, .09);
            }
            .ag-page input::placeholder, .ag-page textarea::placeholder { color: rgba(176, 196, 209, .85); }
            .ag-page input[disabled] { opacity: .55; }
            .ag-page select option { background: #0b2337; color: #e6f0f5; }
            .ag-page .text-red-600, .ag-page .text-rose-600 { color: #f87171; }
            .ag-page .hover\:bg-rose-50:hover { background: rgba(251, 113, 133, .12); }

            /* Tablas */
            .ag-page table thead { background: rgba(255, 255, 255, .05); }

            /* Encabezado de sección superior */
            .ag-header { border-bottom: 1px solid var(--ag-line); background: rgba(5, 14, 24, .6); backdrop-filter: blur(10px); }
            .ag-header h2, .ag-header .text-slate-900 { color: #f8fbfd; }
            .ag-header .text-indigo-600 { color: var(--ag-cyan); }
            .ag-header .text-slate-500, .ag-header .text-slate-600, .ag-header .text-slate-700 { color: var(--ag-muted); }

            /* Vista de conmutación y tarjetas métricas del inventario */
            .ag-page .rounded-full.bg-indigo-600 { background: linear-gradient(92deg, var(--ag-lime), var(--ag-mint)); color: #04121d; }

            /* Ajustes finos de formularios y texto */
            .ag-page label, .ag-page .text-gray-700, .ag-page .text-slate-700 { color: #d2e0e9; }
            .ag-page .text-gray-900, .ag-page .text-slate-900 { color: #f8fbfd; }
            .ag-page .text-gray-500, .ag-page .text-slate-500 { color: var(--ag-muted); }
            .ag-page .text-slate-400 { color: #a9beca; }
            .ag-page .border-indigo-200, .ag-page .border-emerald-200, .ag-page .border-amber-200, .ag-page .border-rose-200 { border-color: rgba(255, 255, 255, .10); }
            .ag-page .border-indigo-100 { border-color: rgba(34, 211, 238, .22); }
            .ag-page .bg-indigo-50 { background: rgba(34, 211, 238, .08); color: #b5e8ee; }
            .ag-page .group:hover .group-hover\:text-indigo-600 { color: #c3ceff; }
            .ag-page .bg-slate-800 { background: rgba(255, 255, 255, .10); }
            .ag-page .bg-slate-800:hover { background: rgba(255, 255, 255, .16); }
            .ag-page .bg-gray-800 { background: linear-gradient(92deg, var(--ag-lime), var(--ag-mint)); color: #04121d !important; }
            .ag-page .hover\:bg-gray-700:hover { background: linear-gradient(92deg, var(--ag-mint), var(--ag-lime)); }
            .ag-page .bg-white.border-gray-300 { background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .14); }
            .ag-page .bg-white.border-gray-300:hover { background: rgba(255, 255, 255, .14); }

            /* Tarjetas de métricas y badges de estado */
            .ag-page .bg-emerald-50, .ag-page .bg-emerald-50\/60 { background: rgba(16, 185, 129, .10); }
            .ag-page .bg-rose-50, .ag-page .bg-rose-50\/60, .ag-page .bg-rose-50\/70 { background: rgba(244, 63, 94, .10); }
            .ag-page .bg-amber-50, .ag-page .bg-amber-50\/70 { background: rgba(251, 191, 36, .10); }
            .ag-page .bg-emerald-200 { background: rgba(16, 185, 129, .25); }
            .ag-page .bg-amber-200 { background: rgba(251, 191, 36, .28); }
            .ag-page .bg-rose-200 { background: rgba(244, 63, 94, .28); }
            .ag-page .bg-emerald-100 { background: rgba(16, 185, 129, .15); }
            .ag-page .bg-amber-100 { background: rgba(251, 191, 36, .14); }
            .ag-page .bg-rose-100 { background: rgba(244, 63, 94, .15); }
            .ag-page .bg-indigo-100 { background: rgba(129, 140, 248, .16); }
            .ag-page .text-emerald-800, .ag-page .text-emerald-700 { color: #6ee7b7; }
            .ag-page .text-emerald-600 { color: #34d399; }
            .ag-page .text-amber-800, .ag-page .text-amber-700, .ag-page .text-amber-900 { color: #fcd34d; }
            .ag-page .text-rose-800, .ag-page .text-rose-900, .ag-page .text-rose-700, .ag-page .text-rose-600 { color: #fecdd3; }
            .ag-page .group:hover .group-hover\:text-emerald-600 { color: #34d399; }
            .ag-page .group:hover .group-hover\:text-rose-600 { color: #fecdd3; }
            .ag-page .hover\:border-indigo-300:hover, .ag-page .hover\:border-emerald-400:hover, .ag-page .hover\:border-rose-400:hover, .ag-page .hover\:border-amber-400:hover { border-color: rgba(255, 255, 255, .25); }
            .ag-page .hover\:text-slate-700:hover { color: #e6f0f5; }
            .ag-page .hover\:bg-slate-700:hover { background: rgba(255, 255, 255, .16); }

            @media (max-width: 640px) { .ag-wrap { width: calc(100% - 26px); } }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="ag-header">
                    <div class="max-w-7xl py-6 px-4 mx-auto sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>