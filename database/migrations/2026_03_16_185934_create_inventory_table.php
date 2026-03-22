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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
             $table->foreignId('product_id')->unique()->constrained();
            $table->unsignedInteger('quantity')->default(0); //current stock of the product.
            $table->unsignedInteger('reserved_quantity')->default(0);//quantity that is reserved for orders but not yet shipped.
            $table->unsignedInteger('low_stock_threshold')->default(10);//minimum stock before you consider it to be low
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
