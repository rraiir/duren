<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel settings.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('qris_image_path')->nullable();
            $table->string('admin_whatsapp', 20)->nullable();
            $table->text('warranty_text')->nullable();
            $table->text('shipping_rules_text')->nullable();
            $table->unsignedSmallInteger('shipping_fee_deadline_days')->default(2);
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi tabel settings.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
