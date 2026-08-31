<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Catálogo de accesos rápidos disponibles.
     *
     * @return array<string, array{label: string, svg: string, color: string, route: string}>
     */
    public static function quickAccessCatalog(): array
    {
        return [
            'inventario' => [
                'label' => 'Inventario',
                'color' => '#22d3ee',
                'route' => 'inventario.index',
                'svg' => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8z"/><path d="M3.29 7 12 12l8.71-5"/><path d="M12 22V12"/>',
            ],
            'entrada' => [
                'label' => 'Entrada',
                'color' => '#34d399',
                'route' => 'inventario.entries.create',
                'svg' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="m3.29 7 8.71 5 8.71-5"/><path d="M12 22V12"/>',
            ],
            'movimientos' => [
                'label' => 'Movimientos',
                'color' => '#fbbf24',
                'route' => 'inventario.movements',
                'svg' => '<path d="m18 15-6-6-6 6"/>',
            ],
            'clientes' => [
                'label' => 'Clientes',
                'color' => '#fb7185',
                'route' => 'clientes.index',
                'svg' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            ],
            'categorias' => [
                'label' => 'Categorías',
                'color' => '#d9f99d',
                'route' => 'categorias.index',
                'svg' => '<path d="M19 21V5a2 2 0 0 0-2-2H4"/><path d="M20 12H7"/><path d="M5 16.5 3 15"/>',
            ],
            'medicamentos' => [
                'label' => 'Medicamentos',
                'color' => '#a5b4fc',
                'route' => 'medicamentos.index',
                'svg' => '<path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/><path d="M12 11v6"/><path d="M15 20h6"/><path d="M3 20h6"/>',
            ],
            'ventas' => [
                'label' => 'Punto de venta',
                'color' => '#f472b6',
                'route' => 'ventas.create',
                'svg' => '<path d="m5 20 4-14 2 11 2-9 2 12 4-11"/><path d="M2 4h20"/>',
            ],
        ];
    }

    public function __invoke(): View
    {
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;

        $today = today();

        $salesToday = Sale::whereDate('created_at', $today)->count();
        $revenueToday = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total');
        $averageTicket = $salesToday > 0 ? round($revenueToday / $salesToday, 2) : 0.00;

        $metrics = [
            'sales_today' => $salesToday,
            'revenue_today' => (float) $revenueToday,
            'average_ticket' => $averageTicket,
            'total_medicines' => Medicine::count(),
        ];

        $inventory = null;
        if ($isAdmin) {
            $inventory = [
                'active' => Medicine::where('active', true)->count(),
                'low_stock' => Medicine::whereColumn('stock', '<=', 'minimum_stock')->count(),
                'expired' => Medicine::whereDate('expiration_date', '<', $today)->count(),
            ];
        }

        $recentSales = Sale::query()
            ->with(['user:id,name', 'cliente:id,nombre'])
            ->latest()
            ->limit(5)
            ->get();

        $catalog = self::quickAccessCatalog();
        $stored = $user->quick_access ?? null;

        if ($stored === null) {
            $activeKeys = array_keys($catalog);
        } else {
            $activeKeys = array_values(array_intersect($stored, array_keys($catalog)));
        }

        $quickAccess = collect($catalog)
            ->filter(fn ($item, $key) => in_array($key, $activeKeys, true))
            ->map(function ($item, $key) {
                $item['key'] = $key;
                return $item;
            })
            ->values()
            ->toArray();

        return view('dashboard', compact('metrics', 'inventory', 'recentSales', 'isAdmin', 'catalog', 'activeKeys', 'quickAccess'));
    }

    public function updateQuickAccess(Request $request): RedirectResponse
    {
        $catalog = self::quickAccessCatalog();

        $request->validate([
            'quick_access' => ['nullable', 'array'],
            'quick_access.*' => ['string', 'in:'.implode(',', array_keys($catalog))],
        ]);

        $request->user()->quick_access = $request->input('quick_access', []);
        $request->user()->save();

        return back()->with('status', 'quick-access-updated');
    }
}
