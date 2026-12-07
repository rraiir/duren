<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori durian untuk admin dengan pencarian dan pagination.
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->whereLike('name', '%' . $search . '%')
                    ->orWhereLike('slug', '%' . $search . '%');
            });
        }

        $categories = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.categories', compact('categories'));
    }

    /**
     * Simpan kategori durian baru.
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori durian baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data kategori durian.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        DB::transaction(function () use ($request, $category) {
            $category->update($request->validated());

            $category->products()
                ->where('stock', '>', 0)
                ->where('is_weight_confirmed', true)
                ->whereDoesntHave('orderItems')
                ->get()
                ->each(function ($product) use ($category) {
                    $product->name = $category->name;
                    $product->price_per_kg = $category->price_per_kg;
                    $product->price = (int) round($category->price_per_kg * $product->est_weight_gram / 1000);
                    $product->save();
                });
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    /**
     * Hapus kategori durian (ditolak jika masih dipakai oleh produk).
     */
    public function destroy(Category $category)
    {
        $productCount = $category->products()->count();

        if ($productCount > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih digunakan oleh {$productCount} produk durian.");
        }

        $categoryName = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori \"{$categoryName}\" berhasil dihapus.");
    }
}
