<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar durian untuk admin.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('orderItems');

        // Pencarian nama varian
        if ($request->filled('search')) {
            $query->whereLike('name', '%' . $request->search . '%');
        }

        if ($request->filter === 'available') {
            $query->availableForSale()->where('stock', '>', 0);
        } elseif ($request->filter === 'sold-out') {
            $query->availableForSale()->where('stock', '<=', 0);
        } elseif ($request->filter === 'inactive') {
            $query->where(fn ($query) => $query->where('is_active', false)->orWhere('is_weight_confirmed', false));
        }

        $products = $query->orderBy('name')->orderBy('est_weight_gram')->paginate(8)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.durian', compact('products', 'categories'));
    }

    /**
     * Simpan durian baru menggunakan Form Request.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $category = Category::findOrFail($data['category_id']);
        $data['name'] = $category->name;
        $data['price_per_kg'] = $category->price_per_kg;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['size'] = Product::sizeForWeightGram((int) $data['est_weight_gram']);
        $data['price'] = (int) round($data['price_per_kg'] * $data['est_weight_gram'] / 1000);
        $data['stock'] = 1;
        $data['is_weight_confirmed'] = true;
        $data['type'] = Product::TYPE_READY;
        $data['eta_text'] = null;

        Product::create($data);

        return redirect()->route('admin.durian.index')->with('success', 'Durian baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data durian menggunakan Form Request.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $product = Product::lockForUpdate()->findOrFail($id);

            if ($product->orderItems()->exists()) {
                return redirect()->route('admin.durian.index')->with('error', 'Durian yang sudah masuk pesanan tidak dapat diubah. Tambahkan data baru untuk buah berikutnya.');
            }

            $data = $request->validated();
            $category = Category::findOrFail($data['category_id']);
            $data['name'] = $category->name;
            $data['price_per_kg'] = $category->price_per_kg;
            $data['is_active'] = $request->boolean('is_active', $product->is_active);
            $data['size'] = Product::sizeForWeightGram((int) $data['est_weight_gram']);
            $data['price'] = (int) round($data['price_per_kg'] * $data['est_weight_gram'] / 1000);
            $data['stock'] = 1;
            $data['is_weight_confirmed'] = true;
            $data['type'] = Product::TYPE_READY;
            $data['eta_text'] = null;

            $product->update($data);

            return redirect()->route('admin.durian.index')->with('success', 'Data durian ' . $product->name . ' berhasil diperbarui.');
        });
    }

    /**
     * Sakelar status aktif / nonaktif produk.
     */
    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);

        if (! $product->is_active && ! $product->is_weight_confirmed) {
            return redirect()->route('admin.durian.index')->with('error', 'Berat durian lama belum dikonfirmasi. Timbang dan simpan ulang sebelum mengaktifkannya.');
        }

        $product->is_active = ! $product->is_active;
        $product->save();

        $statusText = $product->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->route('admin.durian.index')->with('success', "Durian {$product->name} ({$product->formatted_weight}) berhasil {$statusText}.");
    }

    /**
     * Hapus data durian (ditolak jika sudah terkait pesanan atau keranjang).
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->orderItems()->exists() || $product->cartItems()->exists()) {
            return redirect()
                ->route('admin.durian.index')
                ->with('error', "Durian \"{$product->name} ({$product->formatted_weight})\" tidak dapat dihapus karena sudah terikat transaksi pesanan atau keranjang pembeli. Silakan nonaktifkan produk saja.");
        }

        $productLabel = "{$product->name} ({$product->formatted_weight})";
        $product->delete();

        return redirect()
            ->route('admin.durian.index')
            ->with('success', "Durian \"{$productLabel}\" berhasil dihapus.");
    }
}
