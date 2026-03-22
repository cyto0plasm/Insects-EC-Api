<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Products table indexes
        Schema::table('products', function (Blueprint $table) {
            if (!DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_category_id_index'")) {
                $table->index('category_id');
            }
            if (!DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_is_available_index'")) {
                $table->index('is_available');
            }
            if (!DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_is_featured_index'")) {
                $table->index('is_featured');
            }
            if (!DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_is_available_is_featured_index'")) {
                $table->index(['is_available', 'is_featured']);
            }
            if (!DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_created_at_index'")) {
                $table->index('created_at');
            }
        });

        // Product images table
        Schema::table('product_images', function (Blueprint $table) {
            if (!DB::select("SHOW INDEX FROM product_images WHERE Key_name = 'product_images_product_id_is_primary_index'")) {
                $table->index(['product_id', 'is_primary']);
            }
        });

        // Inventories table
        Schema::table('inventories', function (Blueprint $table) {
            if (!DB::select("SHOW INDEX FROM inventories WHERE Key_name = 'inventories_product_id_index'")) {
                $table->index('product_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropIndex(['is_available']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['is_available', 'is_featured']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex(['product_id', 'is_primary']);
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
        });
    }
};
