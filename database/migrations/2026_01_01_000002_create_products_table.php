<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel products.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('size', 10);
            $table->unsignedInteger('est_weight_gram');
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->string('type', 10)->default('ready');
            $table->string('eta_text')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi tabel products.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
