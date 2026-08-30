<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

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

        return view('dashboard', compact('metrics', 'inventory', 'recentSales', 'isAdmin'));
    }
}
