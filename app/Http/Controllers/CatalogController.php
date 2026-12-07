<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Tampilkan katalog durian untuk pembeli.
     */
    public function index(Request $request)
    {
        $categories = Category::whereHas('products', fn ($query) => $query->availableForSale()->where('stock', '>', 0))
            ->withCount(['products' => fn ($query) => $query->availableForSale()->where('stock', '>', 0)])
            ->orderBy('name')
            ->get();
        $selectedCategory = $categories->firstWhere('slug', $request->query('category'));
        $query = Product::availableForSale()->where('stock', '>', 0);

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory->id);
        }

        $products = $query->with(['reviews', 'category'])
            ->orderBy('name')
            ->orderBy('est_weight_gram')
            ->paginate(12)
            ->withQueryString();

        return view('buyer.catalog', compact('products', 'categories', 'selectedCategory'));
    }

    /**
     * Tampilkan detail durian untuk pembeli.
     */
    public function show($id)
    {
        $product = Product::availableForSale()->where('stock', '>', 0)->with(['reviews.user'])->findOrFail($id);

        // Rekomendasi 3 produk aktif lainnya
        $otherProducts = Product::availableForSale()->where('stock', '>', 0)
            ->where('id', '!=', $id)
            ->with('reviews')
            ->get();
        $otherProducts = $otherProducts->unique('category_id')->take(3)->values();

        return view('buyer.product-detail', compact('product', 'otherProducts'));
    }
}
