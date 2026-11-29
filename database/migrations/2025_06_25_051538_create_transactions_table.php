<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // KASIR (USER)
            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            // CUSTOMER (OPSIONAL)
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // fallback jika customer tidak dipilih
            $table->string('customer_name')->nullable();

            // INVOICE
            $table->string('invoice_number')->unique();

            // NOMINAL TRANSAKSI
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('paid', 15, 2)->default(0);
            $table->decimal('change', 15, 2)->default(0);

            // PAYMENT INFO
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'qris'])
                ->default('cash');

            $table->enum('status', ['pending', 'completed', 'cancelled', 'refunded'])
                ->default('completed');

            // WAKTU TRANSAKSI
            $table->timestamp('transaction_date')->useCurrent();

            $table->timestamps();

            // INDEXING (PERFORMA REPORT POS)
            $table->index(['transaction_date', 'status']);
            $table->index('invoice_number');
            $table->index('user_id');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
