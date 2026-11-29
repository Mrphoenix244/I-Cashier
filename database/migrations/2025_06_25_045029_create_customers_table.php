<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // DATA CUSTOMER
            $table->string('name');
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable()->unique();
            $table->text('address')->nullable();

            // LOYALTY POINT (POS FEATURE)
            $table->unsignedInteger('points')->default(0);

            // STATUS CUSTOMER
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // INDEXING (PERFORMA POS)
            $table->index(['name', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
