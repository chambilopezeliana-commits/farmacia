<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $inventory = [
            'total' => Medicine::count(),
            'active' => Medicine::where('active', true)->count(),
            'low_stock' => Medicine::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'expired' => Medicine::whereDate('expiration_date', '<', today())->count(),
        ];

        $recentSales = Sale::query()
            ->with('user:id,name')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('inventory', 'recentSales'));
    }
}
