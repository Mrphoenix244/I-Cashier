<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();

            /**
             * =========================
             * RELATION TRANSACTION
             * =========================
             */
            $table->foreignId('transaction_id')
                ->constrained()
                ->cascadeOnDelete();

            /**
             * =========================
             * RELATION PRODUCT
             * =========================
             */
            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            /**
             * =========================
             * SNAPSHOT DATA (ANTI PERUBAHAN PRODUK)
             * =========================
             */
            $table->string('product_name');

            // FIX: gunakan decimal untuk uang (WAJIB POS)
            $table->decimal('cost_price', 15, 2)->nullable();

            /**
             * =========================
             * TRANSACTION DETAIL
             * =========================
             */
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            /**
             * =========================
             * INDEX (PERFORMANCE POS)
             * =========================
             */
            $table->index(['transaction_id', 'product_id']);
            $table->index('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
