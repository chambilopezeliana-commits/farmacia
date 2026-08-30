<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('medicines')
            ->orderBy('name')
            ->paginate(15);

        return view('categorias.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $category = Category::create([
            ...$this->validatedData($request),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', "Categoría {$category->name} creada correctamente.");
    }

    public function edit(Category $category): View
    {
        return view('categorias.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update([
            ...$this->validatedData($request),
            'active' => $request->boolean('active', true),
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', "Categoría {$category->name} actualizada correctamente.");
    }

    public function destroy(Category $category)
    {
        if ($category->medicines()->exists()) {
            return redirect()
                ->route('categorias.index')
                ->with('error', 'No se puede eliminar una categoría que tiene medicamentos asociados.');
        }

        $category->delete();

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($request->route('category')?->id)],
            'description' => ['nullable', 'string'],
            'active' => ['boolean'],
        ]);
    }
}
