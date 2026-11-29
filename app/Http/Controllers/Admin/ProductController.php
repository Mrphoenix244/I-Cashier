<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $products = Product::with(['category:id,name'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'filters' => $request->only('search'),
        ]);
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return Inertia::render('Admin/Products/Create', [
            'categories' => Category::select('id', 'name')->get(),
        ]);
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'barcode'      => 'required|unique:products,barcode',
            'title'        => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string',
            'buy_price'    => 'required|numeric|min:0',
            'sell_price'   => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'is_active'    => 'nullable|boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'barcode',
            'title',
            'category_id',
            'description',
            'buy_price',
            'sell_price',
            'stock',
        ]);

        $data['slug'] = Str::slug($request->title . '-' . uniqid());
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit(Product $product)
    {
        return Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => Category::select('id', 'name')->get(),
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'barcode'      => 'required|unique:products,barcode,' . $product->id,
            'title'        => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string',
            'buy_price'    => 'required|numeric|min:0',
            'sell_price'   => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'is_active'    => 'nullable|boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'barcode',
            'title',
            'category_id',
            'description',
            'buy_price',
            'sell_price',
            'stock',
        ]);

        $data['slug'] = $product->slug;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    // =========================
    // DELETE / SOFT DELETE
    // =========================
    public function destroy(Product $product)
    {
        /*
        Karena Product memakai SoftDeletes, cukup $product->delete().
        Jangan ubah transaction_items.product_id menjadi NULL.
        Histori transaksi tetap aman selama relasi TransactionItem::product()
        memakai withTrashed().
        */

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus tanpa menghapus histori transaksi');
    }
}