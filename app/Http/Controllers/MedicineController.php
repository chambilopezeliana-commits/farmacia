<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $stock = $request->string('stock')->toString();

        $medicines = Medicine::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('active', false))
            ->when($stock === 'low', fn ($query) => $query->whereColumn('stock', '<=', 'minimum_stock'))
            ->when($stock === 'expired', fn ($query) => $query->whereDate('expiration_date', '<', today()))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('medicines.index', compact('medicines', 'search', 'status', 'stock'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();

        return view('medicines.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $medicine = Medicine::create($this->validatedData($request));

        if ($medicine->stock > 0 && $medicine->batches()->count() === 0) {
            InventoryStockService::registerEntry($medicine, [
                'quantity' => $medicine->stock,
                'batch_number' => 'INICIAL-'.$medicine->sku,
                'expiration_date' => $medicine->expiration_date,
                'reason' => 'recepcion',
                'notes' => 'Stock inicial registrado al crear el medicamento',
            ], $request->user());
        }

        return redirect()
            ->route('medicamentos.index')
            ->with('success', "Medicamento {$medicine->name} creado correctamente.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        $medicine->load([
            'category',
            'saleItems.sale',
            'batches',
            'inventoryMovements' => fn ($query) => $query->with('user:id,name')->limit(10),
        ]);

        return view('medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        $categories = Category::where('active', true)
            ->orWhere('id', $medicine->category_id)
            ->orderBy('name')
            ->get();

        return view('medicines.edit', compact('medicine', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $validated = $this->validatedData($request, $medicine);

        if (array_key_exists('stock', $validated) && (int) $validated['stock'] !== (int) $medicine->stock) {
            $diff = (int) $validated['stock'] - (int) $medicine->stock;

            if ($diff > 0) {
                InventoryStockService::registerEntry($medicine, [
                    'quantity' => $diff,
                    'reason' => 'ajuste',
                    'notes' => 'Ajuste manual de stock desde la ficha del medicamento',
                ], $request->user());
            } else {
                InventoryStockService::registerExit(
                    $medicine,
                    abs($diff),
                    $request->user(),
                    'ajuste',
                    'Ajuste manual de stock desde la ficha del medicamento',
                );
            }
        }

        $medicine->update($validated);

        return redirect()
            ->route('medicamentos.index')
            ->with('success', "Medicamento {$medicine->name} actualizado correctamente.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        if ($medicine->saleItems()->exists()) {
            return redirect()
                ->route('medicamentos.index')
                ->with('error', 'No se puede eliminar un medicamento que tiene ventas asociadas.');
        }

        $medicine->delete();

        return redirect()
            ->route('medicamentos.index')
            ->with('success', 'Medicamento eliminado correctamente.');
    }

    /**
     * Validate and normalize inventory data for create and update operations.
     */
    private function validatedData(Request $request, ?Medicine $medicine = null): array
    {
        $data = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('medicines', 'sku')->ignore($medicine?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url'],
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'stock' => [$medicine ? 'sometimes' : 'required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'expiration_date' => [$medicine ? 'sometimes' : 'nullable', 'date'],
            'requires_prescription' => ['boolean'],
            'active' => ['boolean'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('active', true))],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->storeAs('medicines', time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension(), 'public');
            $data['image_url'] = Storage::url($path);
        } elseif ($request->has('image_url')) {
            $data['image_url'] = $request->input('image_url') !== '' ? $request->input('image_url') : null;
        }

        $data['requires_prescription'] = $request->boolean('requires_prescription');
        $data['active'] = $request->boolean('active', true);

        return $data;
    }
}
