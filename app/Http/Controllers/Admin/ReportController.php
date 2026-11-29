<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /* =====================================================
        LAPORAN PENJUALAN WEB
    ===================================================== */
    public function penjualan(Request $request): Response
    {
        $query = Transaction::with(['items.product']);

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transactions = $query->latest()->get();

        $rows = [];
        $totalItem = 0;
        $totalRevenue = 0;

        foreach ($transactions as $trx) {
            foreach ($trx->items as $item) {
                /*
                |--------------------------------------------------------------------------
                | AMAN UNTUK PRODUK YANG SUDAH DIHAPUS
                |--------------------------------------------------------------------------
                | Jangan pakai if (!$product) continue.
                | Histori harus tetap muncul dari data snapshot transaction_items.
                |--------------------------------------------------------------------------
                */

                $qty = (int) ($item->quantity ?? 0);
                $price = $item->price ?? $item->product?->sell_price ?? $item->product?->price ?? 0;
                $subtotal = $item->subtotal ?? ($qty * $price);

                $productName = $item->product_name
                    ?? $item->product?->title
                    ?? $item->product?->name
                    ?? '-';

                $rows[] = [
                    'id' => $trx->id,
                    'invoice' => $trx->invoice_number ?? $trx->invoice ?? ('TRX-' . $trx->id),
                    'product_name' => $productName,
                    'quantity' => $qty,
                    'total' => $subtotal,
                    'date' => $trx->created_at,
                ];

                $totalItem += $qty;
                $totalRevenue += $subtotal;
            }
        }

        return Inertia::render('Admin/Reports/LaporanPenjualan', [
            'transactions' => $rows,
            'summary' => [
                'total_transactions' => $transactions->count(),
                'total_items' => $totalItem,
                'total_revenue' => $totalRevenue,
            ],
            'filters' => $request->only(['start_date', 'end_date']),
        ]);
    }

    /* =====================================================
        LAPORAN PENJUALAN PDF
    ===================================================== */
    public function penjualanPdf(Request $request)
    {
        $query = Transaction::with(['items.product']);

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transactions = $query->latest()->get();

        $rows = [];
        $totalItem = 0;
        $totalRevenue = 0;

        foreach ($transactions as $trx) {
            foreach ($trx->items as $item) {
                $qty = (int) ($item->quantity ?? 0);
                $price = $item->price ?? $item->product?->sell_price ?? $item->product?->price ?? 0;
                $subtotal = $item->subtotal ?? ($qty * $price);

                $productName = $item->product_name
                    ?? $item->product?->title
                    ?? $item->product?->name
                    ?? '-';

                $rows[] = [
                    'id' => $trx->id,
                    'invoice' => $trx->invoice_number ?? $trx->invoice ?? ('TRX-' . $trx->id),
                    'product_name' => $productName,
                    'quantity' => $qty,
                    'total' => $subtotal,
                    'date' => $trx->created_at,
                ];

                $totalItem += $qty;
                $totalRevenue += $subtotal;
            }
        }

        return Pdf::loadView('reports.penjualan_pdf', [
            'transactions' => $rows,
            'totalItem' => $totalItem,
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $transactions->count(),
            'filters' => $request->only(['start_date', 'end_date']),
        ])->download('laporan-penjualan.pdf');
    }

    /* =====================================================
        LAPORAN RUGI LABA WEB
    ===================================================== */
    public function rugiLaba(Request $request): Response
    {
        $query = Transaction::with(['items.product']);

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transactions = $query->latest()->get();

        $rows = [];
        $totalRevenue = 0;
        $totalCost = 0;
        $totalProfit = 0;
        $totalItem = 0;

        foreach ($transactions as $trx) {
            foreach ($trx->items as $item) {
                /*
                |--------------------------------------------------------------------------
                | AMAN UNTUK PRODUK YANG SUDAH DIHAPUS
                |--------------------------------------------------------------------------
                | Ambil dari transaction_items dulu.
                | Relasi product hanya fallback.
                |--------------------------------------------------------------------------
                */

                $qty = (int) ($item->quantity ?? 0);

                $productName = $item->product_name
                    ?? $item->product?->title
                    ?? $item->product?->name
                    ?? '-';

                $buyPrice = $item->cost_price ?? $item->product?->buy_price ?? 0;
                $sellPrice = $item->price ?? $item->product?->sell_price ?? $item->product?->price ?? 0;

                $revenue = $item->subtotal ?? ($sellPrice * $qty);
                $cost = $buyPrice * $qty;
                $profit = $revenue - $cost;

                $rows[] = [
                    'id' => $trx->id,
                    'date' => $trx->created_at,
                    'invoice' => $trx->invoice_number ?? $trx->invoice ?? ('TRX-' . $trx->id),
                    'product' => $productName,
                    'product_name' => $productName,
                    'qty' => $qty,
                    'quantity' => $qty,
                    'buy_price' => $buyPrice,
                    'sell_price' => $sellPrice,
                    'revenue' => $revenue,
                    'cost' => $cost,
                    'profit' => $profit,
                ];

                $totalItem += $qty;
                $totalRevenue += $revenue;
                $totalCost += $cost;
                $totalProfit += $profit;
            }
        }

        return Inertia::render('Admin/Reports/RugiLaba', [
            'transactions' => $rows,
            'summary' => [
                'total_transactions' => $transactions->count(),
                'total_items' => $totalItem,
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'profit' => $totalProfit,
                'total_profit' => $totalProfit,
            ],
            'totalRevenue' => $totalRevenue,
            'totalCost' => $totalCost,
            'profit' => $totalProfit,
            'filters' => $request->only(['start_date', 'end_date']),
        ]);
    }

    /* =====================================================
        LAPORAN RUGI LABA PDF
    ===================================================== */
    public function rugiLabaPdf(Request $request)
    {
        $query = Transaction::with(['items.product']);

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transactions = $query->latest()->get();

        $rows = [];
        $totalRevenue = 0;
        $totalCost = 0;
        $totalProfit = 0;
        $totalItem = 0;

        foreach ($transactions as $trx) {
            foreach ($trx->items as $item) {
                $qty = (int) ($item->quantity ?? 0);

                $productName = $item->product_name
                    ?? $item->product?->title
                    ?? $item->product?->name
                    ?? '-';

                $buyPrice = $item->cost_price ?? $item->product?->buy_price ?? 0;
                $sellPrice = $item->price ?? $item->product?->sell_price ?? $item->product?->price ?? 0;

                $revenue = $item->subtotal ?? ($sellPrice * $qty);
                $cost = $buyPrice * $qty;
                $profit = $revenue - $cost;

                $rows[] = [
                    'id' => $trx->id,
                    'date' => $trx->created_at,
                    'invoice' => $trx->invoice_number ?? $trx->invoice ?? ('TRX-' . $trx->id),
                    'product' => $productName,
                    'product_name' => $productName,
                    'qty' => $qty,
                    'quantity' => $qty,
                    'buy_price' => $buyPrice,
                    'sell_price' => $sellPrice,
                    'revenue' => $revenue,
                    'cost' => $cost,
                    'profit' => $profit,
                ];

                $totalItem += $qty;
                $totalRevenue += $revenue;
                $totalCost += $cost;
                $totalProfit += $profit;
            }
        }

        return Pdf::loadView('reports.rugi_laba_pdf', [
            'transactions' => $rows,
            'totalItem' => $totalItem,
            'totalRevenue' => $totalRevenue,
            'totalCost' => $totalCost,
            'profit' => $totalProfit,
            'filters' => $request->only(['start_date', 'end_date']),
        ])->download('laporan-rugi-laba.pdf');
    }

    /* =====================================================
        LAPORAN STOK WEB
    ===================================================== */
    public function stok(): Response
    {
        return Inertia::render('Admin/Reports/LaporanStok', [
            'products' => Product::orderBy('title')->get(),
        ]);
    }

    /* =====================================================
        LAPORAN STOK PDF
    ===================================================== */
    public function stokPdf()
    {
        return Pdf::loadView('reports.stok_pdf', [
            'products' => Product::orderBy('title')->get(),
        ])->download('laporan-stok.pdf');
    }
}