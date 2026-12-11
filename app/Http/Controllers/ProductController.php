<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** Shop page: all products, with optional category filter and search. */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:30'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::query()
            ->when($validated['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($validated['q'] ?? null, fn ($query, $q) => $query->where('name', 'like', '%' . $q . '%'))
            ->orderBy('name')
            ->get();

        return view('products.index', [
            'products' => $products,
            'categories' => Product::query()->distinct()->orderBy('category')->pluck('category'),
            'activeCategory' => $validated['category'] ?? null,
            'search' => $validated['q'] ?? '',
        ]);
    }

    /** Product detail page. */
    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product,
            'related' => Product::where('category', $product->category)->whereKeyNot($product->id)->take(4)->get(),
        ]);
    }
}
