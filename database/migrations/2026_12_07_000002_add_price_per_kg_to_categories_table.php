<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedInteger('price_per_kg')->default(100000)->after('slug');
        });

        $categoryIds = DB::table('categories')->pluck('id');
        foreach ($categoryIds as $categoryId) {
            $rate = DB::table('products')
                ->where('category_id', $categoryId)
                ->where('price_per_kg', '>', 0)
                ->avg('price_per_kg');

            if ($rate !== null) {
                DB::table('categories')->where('id', $categoryId)->update([
                    'price_per_kg' => (int) round($rate),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('price_per_kg');
        });
    }
};
