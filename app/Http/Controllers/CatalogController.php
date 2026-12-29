<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        return view('storefront.index', [
            'categories' => Category::query()->active()->orderBy('name')->take(6)->get(),
            'products' => Product::query()->visible()->with('category')->latest()->take(8)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::query()
            ->visible()
            ->with('category')
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereRelation('category', 'slug', $slug))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('storefront.products', [
            'products' => $products,
            'categories' => Category::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()->visible()->with('category')->where('slug', $slug)->firstOrFail();

        return view('storefront.product', [
            'product' => $product,
            'relatedProducts' => Product::query()
                ->visible()
                ->with('category')
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->take(4)
                ->get(),
        ]);
    }
}
