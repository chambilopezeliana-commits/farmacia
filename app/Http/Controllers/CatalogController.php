<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Medicine::query()
            ->with('category')
            ->where('active', true)
            ->where('stock', '>', 0);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('description', 'like', '%'.$request->q.'%')
                    ->orWhere('sku', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $medicines = $query
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('active', true)
            ->withCount(['medicines' => fn ($q) => $q->where('active', true)->where('stock', '>', 0)])
            ->having('medicines_count', '>', 0)
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('medicines', 'categories'));
    }

    public function show(Medicine $medicine): View
    {
        abort_unless($medicine->active && $medicine->stock > 0, 404);

        $medicine->load('category');

        $related = Medicine::query()
            ->with('category')
            ->where('active', true)
            ->where('stock', '>', 0)
            ->where('id', '!=', $medicine->id)
            ->where('category_id', $medicine->category_id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('catalog.show', compact('medicine', 'related'));
    }
}
