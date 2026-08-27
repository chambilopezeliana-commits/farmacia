<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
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

        return redirect()
            ->route('medicines.index')
            ->with('success', "Medicamento {$medicine->name} creado correctamente.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        $medicine->load(['category', 'saleItems.sale']);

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
        $medicine->update($this->validatedData($request, $medicine));

        return redirect()
            ->route('medicines.index')
            ->with('success', "Medicamento {$medicine->name} actualizado correctamente.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        if ($medicine->saleItems()->exists()) {
            return redirect()
                ->route('medicines.index')
                ->with('error', 'No se puede eliminar un medicamento que tiene ventas asociadas.');
        }

        $medicine->delete();

        return redirect()
            ->route('medicines.index')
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
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'expiration_date' => ['nullable', 'date'],
            'requires_prescription' => ['boolean'],
            'active' => ['boolean'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('active', true))],
        ]);

        $data['requires_prescription'] = $request->boolean('requires_prescription');
        $data['active'] = $request->boolean('active', true);

        return $data;
    }
}
