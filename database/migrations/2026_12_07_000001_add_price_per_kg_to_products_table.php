<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('price_per_kg')->default(0)->after('price');
            $table->boolean('is_weight_confirmed')->default(true)->after('is_active');
        });

        DB::table('products')->select(['id', 'price', 'est_weight_gram'])->orderBy('id')->chunk(100, function ($products) {
            foreach ($products as $product) {
                $rate = $product->est_weight_gram > 0
                    ? (int) round($product->price * 1000 / $product->est_weight_gram)
                    : 0;

                DB::table('products')->where('id', $product->id)->update(['price_per_kg' => $rate]);
            }
        });

        DB::table('products')->update(['is_weight_confirmed' => false]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price_per_kg', 'is_weight_confirmed']);
        });
    }
};
