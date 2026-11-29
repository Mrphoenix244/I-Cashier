<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TransactionController extends Controller
{
    // =====================================================
    // INDEX
    // =====================================================
    public function index()
    {
        return Inertia::render('Admin/Transactions/Index', [
            'transactions' => Transaction::with([
                    'user',
                    'customer',
                    'items',
                ])
                ->latest()
                ->paginate(10),
        ]);
    }

    // =====================================================
    // CREATE
    // =====================================================
    public function create()
    {
        return Inertia::render('Admin/Transactions/Create', [
            'products' => Product::where('stock', '>', 0)
                ->orderBy('title')
                ->get([
                    'id',
                    'title',
                    'barcode',
                    'sell_price',
                    'buy_price',
                    'stock',
                    'image',
                ]),

            'customers' => Customer::orderBy('name')
                ->get([
                    'id',
                    'name',
                ]),
        ]);
    }

    // =====================================================
    // STORE CHECKOUT
    // =====================================================
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:255',
            'paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer,qris',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // =================================================
            // AMBIL NAMA CUSTOMER SECARA AMAN
            // =================================================
            $customerName = $data['customer_name'] ?? null;

            if (!empty($data['customer_id'])) {
                $customer = Customer::find($data['customer_id']);
                $customerName = $customer?->name ?? $customerName;
            }

            // =================================================
            // CREATE TRANSACTION
            // =================================================
            $transaction = Transaction::create([
                'user_id' => $data['user_id'],
                'customer_id' => $data['customer_id'] ?? null,
                'customer_name' => $customerName,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'paid' => $data['paid'],
                'payment_method' => $data['payment_method'],
                'status' => 'completed',
                'transaction_date' => now(),
                'total' => 0,
                'change' => 0,
            ]);

            $total = 0;

            // =================================================
            // LOOP ITEMS
            // =================================================
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->title} tidak cukup");
                }

                $qty = (int) $item['quantity'];
                $sellPrice = $product->sell_price ?? 0;
                $buyPrice = $product->buy_price ?? 0;
                $subtotal = $sellPrice * $qty;

                /*
                |--------------------------------------------------------------------------
                | SNAPSHOT PRODUK
                |--------------------------------------------------------------------------
                | Data produk disimpan ke transaction_items agar histori tetap aman
                | walaupun produk master dihapus dari tabel products.
                |--------------------------------------------------------------------------
                */
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'product_name' => $product->title,
                    'cost_price' => $buyPrice,
                    'price' => $sellPrice,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $qty);

                $total += $subtotal;
            }

            // =================================================
            // VALIDASI BAYAR
            // =================================================
            if ($data['paid'] < $total) {
                throw new \Exception("Nominal bayar kurang dari total belanja");
            }

            // =================================================
            // UPDATE TOTAL
            // =================================================
            $transaction->update([
                'total' => $total,
                'change' => $data['paid'] - $total,
            ]);

            DB::commit();

            return redirect()
                ->route('admin.transactions.print', $transaction->id)
                ->with('success', 'Transaksi berhasil disimpan dan siap dicetak');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => $e->getMessage(),
            ]);
        }
    }

    // =====================================================
    // SHOW
    // =====================================================
    public function show(Transaction $transaction)
    {
        $transaction->load([
            'items.product',
            'user',
            'customer',
        ]);

        return Inertia::render('Admin/Transactions/Show', [
            'transaction' => $transaction,
        ]);
    }

    // =====================================================
    // PRINT STRUK
    // =====================================================
    public function print(Transaction $transaction)
    {
        $transaction->load([
            'items.product',
            'user',
            'customer',
        ]);

        return Inertia::render('Admin/Transactions/Print', [
            'transaction' => $transaction,
        ]);
    }

    // =====================================================
    // DESTROY TRANSACTION
    // =====================================================
    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $transaction->load('items.product');

            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN STOK JIKA PRODUK MASIH ADA
            |--------------------------------------------------------------------------
            | Kalau produk master sudah dihapus, stok tidak perlu dikembalikan.
            |--------------------------------------------------------------------------
            */
            foreach ($transaction->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $transaction->items()->delete();
            $transaction->delete();
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi dihapus');
    }
}