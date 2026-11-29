<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // JENIS LAPORAN
            $table->string('title');
            $table->string('type')->nullable();
            // contoh: sales, stock, profit, daily, monthly

            // PERIODE LAPORAN
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // ISI / DATA LAPORAN (biasanya JSON atau teks ringkasan)
            $table->longText('content')->nullable();

            // OPSIONAL: file PDF hasil export
            $table->string('file_path')->nullable();

            $table->timestamps();

            // INDEX untuk performa
            $table->index(['type', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
