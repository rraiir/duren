<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel buyer_addresses.
     */
    public function up(): void
    {
        Schema::create('buyer_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index()->constrained('users')->cascadeOnDelete();
            $table->string('label', 50)->default('Alamat Utama');
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->text('address_line');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi tabel buyer_addresses.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyer_addresses');
    }
};
