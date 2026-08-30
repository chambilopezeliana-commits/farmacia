<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Cliente;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        $sales = Sale::query()
            ->with(['user:id,name', 'cliente:id,nombre'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('sale_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['completed', 'cancelled'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('ventas.index', compact('sales', 'search', 'status'));
    }

    public function create(): View
    {
        $medicineIds = Medicine::where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'price', 'stock']);

        $customers = Cliente::where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'documento']);

        $categories = Category::where('active', true)->orderBy('name')->get(['id', 'name']);

        return view('ventas.create', compact('medicineIds', 'customers', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', Rule::exists('clientes', 'id')->where(fn ($query) => $query->where('activo', true))],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cash,card,transfer,credit'],
            'items' => ['sometimes', 'array'],
            'items.*.medicine_id' => ['required', 'integer', Rule::exists('medicines', 'id')->where(fn ($query) => $query->where('active', true))],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'new_products' => ['sometimes', 'array', 'max:50'],
            'new_products.*.name' => ['required', 'string', 'max:255'],
            'new_products.*.price' => ['required', 'numeric', 'min:0.01', 'decimal:0,2'],
            'new_products.*.quantity' => ['required', 'integer', 'min:1', 'max:999999'],
            'new_products.*.sku' => ['nullable', 'string', 'max:50'],
            'new_products.*.category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('active', true))],
            'new_products.*.expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $newProducts = $validated['new_products'] ?? [];
        $items = $validated['items'] ?? [];

        if ($items === [] && $newProducts === []) {
            throw ValidationException::withMessages([
                'items' => 'Debes agregar al menos un producto a la venta.',
            ]);
        }

        if ($newProducts !== [] && ! $request->user()->isAdmin()) {
            abort(403, 'Solo los administradores pueden crear productos desde el punto de venta.');
        }

        $quantities = [];
        foreach ($items as $item) {
            $medicineId = (int) $item['medicine_id'];
            $quantities[$medicineId] = ($quantities[$medicineId] ?? 0) + (int) $item['quantity'];
        }

        $medicines = Medicine::whereIn('id', array_keys($quantities))->get()->keyBy('id');

        $customer = $request->input('customer_id') ? Cliente::find($request->input('customer_id')) : null;
        $customerName = $customer?->nombre
            ?: $request->input('customer_name')
            ?: 'Cliente mostrador';

        try {
            $sale = DB::transaction(function () use ($quantities, $medicines, $customer, $customerName, $validated, $newProducts) {
                foreach ($newProducts as $row) {
                    $categoryId = $row['category_id'] ?? null;

                    if ($categoryId === null) {
                        $categoryId = Category::where('active', true)->value('id')
                            ?? Category::create(['name' => 'General', 'active' => true])->id;
                    }

                    $medicine = Medicine::create([
                        'name' => trim($row['name']),
                        'sku' => $this->createProductSku((string) ($row['sku'] ?? '')),
                        'price' => (float) $row['price'],
                        'stock' => 0,
                        'minimum_stock' => 1,
                        'category_id' => $categoryId,
                        'expiration_date' => $row['expiration_date'] ?? null,
                        'active' => true,
                        'requires_prescription' => false,
                        'description' => null,
                    ]);

                    InventoryStockService::registerEntry($medicine, [
                        'quantity' => (int) $row['quantity'],
                        'batch_number' => 'INICIAL-'.$medicine->sku,
                        'expiration_date' => $row['expiration_date'] ?? null,
                        'reason' => 'recepcion',
                        'notes' => 'Producto creado desde el punto de venta',
                    ], auth()->user());

                    $medicines->put($medicine->id, $medicine);
                    $quantities[$medicine->id] = (int) $row['quantity'];
                }

                $saleNumber = $this->nextSaleNumber();

                $subtotal = 0;
                foreach ($quantities as $medicineId => $quantity) {
                    $medicine = $medicines->get($medicineId);

                    $available = (int) $medicine->batches()->where('quantity', '>', 0)->sum('quantity');

                    if ($available === 0 && $medicine->stock > 0) {
                        $medicine->batches()->create([
                            'batch_number' => 'AUTO-'.now()->format('YmdHis'),
                            'quantity' => $medicine->stock,
                            'expiration_date' => $medicine->expiration_date,
                            'received_at' => now(),
                            'notes' => 'Lote inicial implícito desde el stock registrado',
                        ]);
                        $available = (int) $medicine->stock;
                    }

                    if ($available < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stock insuficiente para {$medicine->name} (disponible: {$available}).",
                        ]);
                    }

                    $subtotal += $medicine->price * $quantity;
                }

                $taxRate = (float) config('site.sales.tax_rate', 0);
                $tax = round($subtotal * ($taxRate / 100), 2);
                $total = round($subtotal + $tax, 2);

                $sale = Sale::create([
                    'sale_number' => $saleNumber,
                    'user_id' => auth()->id(),
                    'customer_id' => $customer?->id,
                    'customer_name' => $customerName,
                    'payment_method' => $validated['payment_method'],
                    'status' => 'completed',
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total,
                ]);

                foreach ($quantities as $medicineId => $quantity) {
                    $medicine = $medicines->get($medicineId);

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'medicine_id' => $medicine->id,
                        'quantity' => $quantity,
                        'unit_price' => $medicine->price,
                        'subtotal' => round($medicine->price * $quantity, 2),
                    ]);

                    InventoryStockService::registerExit(
                        $medicine,
                        $quantity,
                        auth()->user(),
                        'sale',
                        "Venta {$saleNumber}",
                    );
                }

                return $sale;
            });
        } catch (ValidationException $exception) {
            return back()
                ->withErrors($exception->errors())
                ->withInput();
        }

        return redirect()
            ->route('ventas.show', $sale)
            ->with('success', "Venta {$sale->sale_number} registrada correctamente.");
    }

    public function show(Sale $sale): View
    {
        $sale->load(['user:id,name', 'cliente:id,nombre,telefono,documento', 'saleItems.medicine:id,name,sku']);

        return view('ventas.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'cancelled') {
            return redirect()
                ->route('ventas.show', $sale)
                ->with('error', 'Esta venta ya fue anulada.');
        }

        DB::transaction(function () use ($sale) {
            foreach ($sale->saleItems as $item) {
                $medicine = $item->medicine()->first();

                if (! $medicine) {
                    continue;
                }

                $batch = $medicine->batches()
                    ->whereNotNull('expiration_date')
                    ->orderByDesc('expiration_date')
                    ->first();

                InventoryStockService::registerEntry($medicine, [
                    'batch_number' => $batch?->batch_number,
                    'quantity' => $item->quantity,
                    'purchase_price' => $batch?->purchase_price,
                    'expiration_date' => $batch?->expiration_date,
                    'reason' => 'cancelacion',
                    'notes' => "Devolución de stock por anulación de {$sale->sale_number}",
                ], auth()->user());
            }

            $sale->update(['status' => 'cancelled']);
        });

        return redirect()
            ->route('ventas.show', $sale)
            ->with('success', "Venta {$sale->sale_number} anulada. El stock fue reintegrado.");
    }

    private function nextSaleNumber(): string
    {
        $nextId = (Sale::max('id') ?? 0) + 1;

        return 'V-'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Genera un SKU único para un producto creado desde el punto de venta.
     */
    private function createProductSku(string $sku): string
    {
        $sku = strtoupper(trim($sku));

        if ($sku !== '' && ! Medicine::where('sku', $sku)->exists()) {
            return $sku;
        }

        do {
            $generated = 'NUEVO-'.strtoupper(Str::random(6));
        } while (Medicine::where('sku', $generated)->exists());

        return $generated;
    }
}
