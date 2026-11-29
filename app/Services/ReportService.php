<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReportService
{
    // =========================
    // STOK REPORT
    // =========================
    public function stokReport()
    {
        return Product::select('id', 'name', 'stock', 'price')
            ->orderBy('stock', 'asc')
            ->get();
    }

    public function lowStock()
    {
        return Product::where('stock', '<', 10)->get();
    }

    // =========================
    // PENJUALAN REPORT (CONTOH)
    // =========================
    public function penjualanReport($startDate = null, $endDate = null)
    {
        // sesuaikan dengan tabel transaksi kamu
        $query = DB::table('sales')
            ->select(
                'id',
                'invoice',
                'total',
                'created_at'
            )
            ->orderBy('created_at', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->get();
    }

    // =========================
    // RUGI LABA REPORT
    // =========================
    public function rugiLabaReport($startDate = null, $endDate = null)
    {
        $penjualan = $this->penjualanReport($startDate, $endDate)->sum('total');

        // contoh sederhana biaya (bisa kamu ganti dari tabel biaya)
        $biaya = DB::table('expenses')->sum('amount');

        return [
            'penjualan' => $penjualan,
            'biaya' => $biaya,
            'laba_rugi' => $penjualan - $biaya,
        ];
    }
}