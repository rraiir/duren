<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel roles.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30)->unique();
            $table->string('label', 60);
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi tabel roles.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
