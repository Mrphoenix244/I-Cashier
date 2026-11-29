<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        /**
         * =========================================
         * CEK KOLOM TRANSAKSI
         * =========================================
         */
        $transactionColumns = Schema::getColumnListing('transactions');

        /**
         * =========================================
         * DETEKSI FIELD TOTAL
         * =========================================
         */
        $totalField = 'total';

        if (in_array('grand_total', $transactionColumns)) {
            $totalField = 'grand_total';
        } elseif (in_array('total_price', $transactionColumns)) {
            $totalField = 'total_price';
        } elseif (in_array('amount', $transactionColumns)) {
            $totalField = 'amount';
        } elseif (in_array('subtotal', $transactionColumns)) {
            $totalField = 'subtotal';
        }

        /**
         * =========================================
         * TOTAL PENJUALAN
         * =========================================
         */
        $totalSales = (float) Transaction::sum($totalField);

        /**
         * =========================================
         * TOTAL TRANSAKSI
         * =========================================
         */
        $totalTransactions = (int) Transaction::count();

        /**
         * =========================================
         * TOTAL PRODUK
         * =========================================
         */
        $totalProducts = (int) Product::count();

        /**
         * =========================================
         * TOTAL USER
         * =========================================
         */
        $totalUsers = (int) User::count();

        /**
         * =========================================
         * GRAFIK PENJUALAN
         * 7 HARI TERAKHIR
         * =========================================
         */
        $salesChart = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw("SUM($totalField) as total")
        )
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'ASC')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => date('d M', strtotime($item->date)),
                    'total' => (float) $item->total,
                ];
            })
            ->values();

        /**
         * =========================================
         * CEK KOLOM TRANSACTION ITEMS
         * =========================================
         */
        $transactionItemColumns = Schema::getColumnListing('transaction_items');

        /**
         * =========================================
         * DETEKSI FIELD QTY
         * =========================================
         */
        $qtyField = 'quantity';

        if (in_array('qty', $transactionItemColumns)) {
            $qtyField = 'qty';
        } elseif (in_array('jumlah', $transactionItemColumns)) {
            $qtyField = 'jumlah';
        }

        /**
         * =========================================
         * PRODUK TERLARIS
         * =========================================
         */
        $bestProducts = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.title',
                'products.stock',
                DB::raw("SUM(transaction_items.$qtyField) as total_sold")
            )
            ->groupBy(
                'products.id',
                'products.title',
                'products.stock'
            )
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->title,
                    'stock' => $item->stock,
                    'total_sold' => (int) $item->total_sold,
                ];
            });

        /**
         * =========================================
         * STOK MENIPIS
         * =========================================
         */
        $lowStocks = Product::where('stock', '<=', 5)
            ->orderBy('stock', 'ASC')
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->title,
                    'stock' => $product->stock,
                ];
            });
        /**
         * =========================================
         * TRANSAKSI TERBARU
         * =========================================
         */
        $recentTransactions = Transaction::latest()
            ->limit(5)
            ->get()
            ->map(function ($transaction) use ($totalField) {
                return [
                    'id' => $transaction->id,
                    'invoice_number' =>
                    $transaction->invoice_number ?? 'INV-' . $transaction->id,

                    'customer_name' =>
                    $transaction->customer_name ?? 'Customer',

                    'total' => (float) $transaction->$totalField,

                    'created_at' => $transaction->created_at
                        ? $transaction->created_at->format('d M Y H:i')
                        : '-',
                ];
            });

        /**
         * =========================================
         * PENJUALAN HARI INI
         * =========================================
         */
        $todaySales = (float) Transaction::whereDate(
            'created_at',
            today()
        )->sum($totalField);

        /**
         * =========================================
         * TRANSAKSI HARI INI
         * =========================================
         */
        $todayTransactions = (int) Transaction::whereDate(
            'created_at',
            today()
        )->count();

        /**
         * =========================================
         * PRODUK HABIS
         * =========================================
         */
        $outOfStock = (int) Product::where('stock', '<=', 0)->count();

        /**
         * =========================================
         * RATA-RATA TRANSAKSI
         * =========================================
         */
        $averageTransaction = (float) Transaction::avg($totalField);

        /**
         * =========================================
         * PENJUALAN KEMARIN
         * =========================================
         */
        $yesterdaySales = (float) Transaction::whereDate(
            'created_at',
            today()->subDay()
        )->sum($totalField);

        /**
         * =========================================
         * PERTUMBUHAN PENJUALAN
         * =========================================
         */
        $salesGrowth = 0;

        if ($yesterdaySales > 0) {
            $salesGrowth = round(
                (($todaySales - $yesterdaySales) / $yesterdaySales) * 100,
                2
            );
        }

        /**
         * =========================================
         * DEBUG
         * =========================================
         */
        // dd([
        //     'totalField' => $totalField,
        //     'qtyField' => $qtyField,
        //     'transactions' => Transaction::count(),
        //     'sales' => Transaction::sum($totalField),
        // ]);

        /**
         * =========================================
         * RETURN VIEW
         * =========================================
         */
        return Inertia::render('Dashboard', [

            /**
             * MAIN STATS
             */
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions,
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,

            /**
             * TODAY STATS
             */
            'todaySales' => $todaySales,
            'todayTransactions' => $todayTransactions,
            'averageTransaction' => $averageTransaction,
            'salesGrowth' => $salesGrowth,

            /**
             * ALERT
             */
            'outOfStock' => $outOfStock,

            /**
             * CHART
             */
            'salesChart' => $salesChart,

            /**
             * TABLE
             */
            'bestProducts' => $bestProducts,
            'lowStocks' => $lowStocks,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
