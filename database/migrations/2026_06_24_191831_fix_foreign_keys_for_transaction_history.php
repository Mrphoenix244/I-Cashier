<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function foreignKeyExists(string $table, string $foreignKey): bool
    {
        $database = DB::getDatabaseName();

        $result = DB::selectOne("
            SELECT COUNT(*) as total
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = ?
              AND TABLE_NAME = ?
              AND CONSTRAINT_NAME = ?
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$database, $table, $foreignKey]);

        return $result && $result->total > 0;
    }

    private function dropForeignIfExists(string $table, string $foreignKey): void
    {
        if ($this->foreignKeyExists($table, $foreignKey)) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$foreignKey}`");
        }
    }

    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | DROP FOREIGN KEY LAMA
        |--------------------------------------------------------------------------
        */

        $this->dropForeignIfExists('transactions', 'transactions_customer_id_foreign');
        $this->dropForeignIfExists('transaction_items', 'transaction_items_product_id_foreign');
        $this->dropForeignIfExists('products', 'products_category_id_foreign');

        /*
        |--------------------------------------------------------------------------
        | UBAH KOLOM JADI NULLABLE
        |--------------------------------------------------------------------------
        | Wajib dilakukan sebelum ON DELETE SET NULL.
        |--------------------------------------------------------------------------
        */

        if (Schema::hasColumn('transactions', 'customer_id')) {
            DB::statement("
                ALTER TABLE `transactions`
                MODIFY `customer_id` BIGINT UNSIGNED NULL
            ");
        }

        if (Schema::hasColumn('transaction_items', 'product_id')) {
            DB::statement("
                ALTER TABLE `transaction_items`
                MODIFY `product_id` BIGINT UNSIGNED NULL
            ");
        }

        if (Schema::hasColumn('products', 'category_id')) {
            DB::statement("
                ALTER TABLE `products`
                MODIFY `category_id` BIGINT UNSIGNED NULL
            ");
        }

        /*
        |--------------------------------------------------------------------------
        | PASANG FOREIGN KEY BARU YANG AMAN UNTUK HISTORI
        |--------------------------------------------------------------------------
        */

        if (!$this->foreignKeyExists('transactions', 'transactions_customer_id_foreign')) {
            DB::statement("
                ALTER TABLE `transactions`
                ADD CONSTRAINT `transactions_customer_id_foreign`
                FOREIGN KEY (`customer_id`)
                REFERENCES `customers` (`id`)
                ON DELETE SET NULL
            ");
        }

        if (!$this->foreignKeyExists('transaction_items', 'transaction_items_product_id_foreign')) {
            DB::statement("
                ALTER TABLE `transaction_items`
                ADD CONSTRAINT `transaction_items_product_id_foreign`
                FOREIGN KEY (`product_id`)
                REFERENCES `products` (`id`)
                ON DELETE SET NULL
            ");
        }

        if (!$this->foreignKeyExists('products', 'products_category_id_foreign')) {
            DB::statement("
                ALTER TABLE `products`
                ADD CONSTRAINT `products_category_id_foreign`
                FOREIGN KEY (`category_id`)
                REFERENCES `categories` (`id`)
                ON DELETE SET NULL
            ");
        }
    }

    public function down(): void
    {
        $this->dropForeignIfExists('transactions', 'transactions_customer_id_foreign');
        $this->dropForeignIfExists('transaction_items', 'transaction_items_product_id_foreign');
        $this->dropForeignIfExists('products', 'products_category_id_foreign');

        if (!$this->foreignKeyExists('transactions', 'transactions_customer_id_foreign')) {
            DB::statement("
                ALTER TABLE `transactions`
                ADD CONSTRAINT `transactions_customer_id_foreign`
                FOREIGN KEY (`customer_id`)
                REFERENCES `customers` (`id`)
                ON DELETE CASCADE
            ");
        }

        if (!$this->foreignKeyExists('transaction_items', 'transaction_items_product_id_foreign')) {
            DB::statement("
                ALTER TABLE `transaction_items`
                ADD CONSTRAINT `transaction_items_product_id_foreign`
                FOREIGN KEY (`product_id`)
                REFERENCES `products` (`id`)
                ON DELETE CASCADE
            ");
        }

        if (!$this->foreignKeyExists('products', 'products_category_id_foreign')) {
            DB::statement("
                ALTER TABLE `products`
                ADD CONSTRAINT `products_category_id_foreign`
                FOREIGN KEY (`category_id`)
                REFERENCES `categories` (`id`)
                ON DELETE CASCADE
            ");
        }
    }
};