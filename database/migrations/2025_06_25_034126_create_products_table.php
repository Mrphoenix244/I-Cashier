<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // RELASI CATEGORY
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            // IDENTITAS PRODUK
            $table->string('barcode')->unique();
            $table->string('title');
            $table->string('slug')->unique();

            // MEDIA
            $table->string('image')->nullable();

            // DESKRIPSI
            $table->text('description')->nullable();

            // HARGA
            $table->unsignedBigInteger('buy_price');
            $table->unsignedBigInteger('sell_price');

            // STOCK
            $table->unsignedInteger('stock')->default(0);

            // STATUS
            $table->boolean('is_active')->default(true);

            // TIMESTAMP
            $table->timestamps();

            // SOFT DELETE
            $table->softDeletes();

            // INDEX (biar POS cepat)
            $table->index(['category_id', 'is_active']);
            $table->index('barcode');
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
