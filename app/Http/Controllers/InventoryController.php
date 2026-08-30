<?php

namespace App\Http\Controllers;

use App\Helpers\InventoryHelper;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category_id');

        $totalActive = Medicine::where('active', true)->count();
        $totalUnits = (int) Medicine::where('active', true)->sum('stock');
        $lowStock = Medicine::where('active', true)->whereColumn('stock', '<=', 'minimum_stock')->count();
        $expired = Medicine::where('active', true)->whereDate('expiration_date', '<', today())->count();

        $inventoryValue = (float) MedicineBatch::query()
            ->selectRaw('SUM(quantity * purchase_price) as total')
            ->whereNotNull('purchase_price')
            ->value('total');

        $entriesThisMonth = (int) InventoryMovement::where('type', 'entry')
            ->whereDate('movement_date', '>=', now()->startOfMonth())
            ->sum('quantity');

        $exitsThisMonth = (int) InventoryMovement::where('type', 'exit')
            ->whereDate('movement_date', '>=', now()->startOfMonth())
            ->sum('quantity');

        $lowStockList = Medicine::with('category')
            ->where('active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $expiringSoon = MedicineBatch::with('medicine:id,name,sku')
            ->where('quantity', '>', 0)
            ->whereNotNull('expiration_date')
            ->whereBetween('expiration_date', [today(), today()->addDays(30)])
            ->orderBy('expiration_date')
            ->limit(8)
            ->get();

        $recentMovements = InventoryMovement::with(['medicine:id,name,sku', 'user:id,name'])
            ->latest('movement_date')
            ->limit(8)
            ->get();

        $products = Medicine::with('category:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->latest('updated_at')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('inventario.index', compact(
            'totalActive',
            'totalUnits',
            'lowStock',
            'expired',
            'inventoryValue',
            'entriesThisMonth',
            'exitsThisMonth',
            'lowStockList',
            'expiringSoon',
            'recentMovements',
            'products',
            'search',
            'categoryId',
            'categories',
        ));
    }

    public function movements(Request $request): View
    {
        $type = $request->string('type')->toString();
        $search = $request->string('search')->trim()->toString();
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        $movements = InventoryMovement::with(['medicine:id,name,sku', 'batch:id,batch_number', 'user:id,name'])
            ->when(in_array($type, ['entry', 'exit'], true), fn ($query) => $query->where('type', $type))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('medicine', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"))
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($from !== '', fn ($query) => $query->whereDate('movement_date', '>=', $from))
            ->when($to !== '', fn ($query) => $query->whereDate('movement_date', '<=', $to))
            ->latest('movement_date')
            ->paginate(20)
            ->withQueryString();

        return view('inventario.movements', compact('movements', 'type', 'search', 'from', 'to'));
    }

    public function createEntry(Request $request): View
    {
        $medicines = Medicine::where('active', true)->orderBy('name')->get(['id', 'sku', 'name']);

        $selectedMedicine = $request->has('medicine_id')
            ? Medicine::where('active', true)->find((int) $request->integer('medicine_id'))
            : null;

        return view('inventario.entries.create', compact('medicines', 'selectedMedicine'));
    }

    public function storeEntry(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => ['required', 'integer', Rule::exists('medicines', 'id')->where(fn ($query) => $query->where('active', true))],
            'quantity' => ['required', 'integer', 'min:1'],
            'batch_number' => ['nullable', 'string', 'max:255'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'reason' => ['required', Rule::in(array_keys(InventoryHelper::entryReasons()))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $medicine = Medicine::findOrFail($validated['medicine_id']);

        $batch = InventoryStockService::registerEntry($medicine, $validated, auth()->user());

        return redirect()
            ->route('inventario.entries.create', ['medicine_id' => $medicine->id])
            ->with('success', "Entrada registrada: {$validated['quantity']} unidades de {$medicine->name} (lote {$batch->batch_number}).");
    }

    public function createExit(Request $request): View
    {
        $medicines = Medicine::where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'stock']);

        $selectedMedicine = $request->has('medicine_id')
            ? Medicine::where('active', true)->find((int) $request->integer('medicine_id'))
            : null;

        return view('inventario.exits.create', compact('medicines', 'selectedMedicine'));
    }

    public function storeExit(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => ['required', 'integer', Rule::exists('medicines', 'id')->where(fn ($query) => $query->where('active', true))],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(array_keys(InventoryHelper::exitReasons()))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $medicine = Medicine::findOrFail($validated['medicine_id']);

        InventoryStockService::registerExit(
            $medicine,
            (int) $validated['quantity'],
            auth()->user(),
            $validated['reason'],
            $validated['notes'] ?? null,
        );

        return redirect()
            ->route('inventario.exits.create', ['medicine_id' => $medicine->id])
            ->with('success', "Salida registrada: {$validated['quantity']} unidades de {$medicine->name}.");
    }

    public function lotes(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        $batches = MedicineBatch::with('medicine:id,name,sku')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('batch_number', 'like', "%{$search}%")
                        ->orWhereHas('medicine', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
                });
            })
            ->when($status === 'vigente', fn ($query) => $query->where('quantity', '>', 0)->where(fn ($q) => $q->whereNull('expiration_date')->orWhere('expiration_date', '>=', today()->addDays(30))))
            ->when($status === 'por-vencer', fn ($query) => $query->where('quantity', '>', 0)->whereBetween('expiration_date', [today(), today()->addDays(30)]))
            ->when($status === 'caducado', fn ($query) => $query->where('quantity', '>', 0)->whereDate('expiration_date', '<', today()))
            ->when($status === 'agotado', fn ($query) => $query->where('quantity', 0))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('inventario.lotes', compact('batches', 'search', 'status'));
    }
}
