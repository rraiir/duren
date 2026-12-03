<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel order_items.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->index()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->index()->constrained('products');
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('price_at_purchase');
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi tabel order_items.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
