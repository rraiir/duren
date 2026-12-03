<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan relasi role_id ke tabel users dan hapus kolom role string lama.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->restrictOnDelete();
        });

        if (Schema::hasColumn('users', 'role')) {
            if (DB::table('users')->exists()) {
                $now = now();
                $defaults = [
                    ['name' => 'admin', 'label' => 'Administrator'],
                    ['name' => 'buyer', 'label' => 'Pembeli'],
                ];

                foreach ($defaults as $roleData) {
                    DB::table('roles')->updateOrInsert(
                        ['name' => $roleData['name']],
                        ['label' => $roleData['label'], 'created_at' => $now, 'updated_at' => $now]
                    );
                }

                $roleMap = DB::table('roles')->pluck('id', 'name');
                foreach ($roleMap as $name => $id) {
                    DB::table('users')->where('role', $name)->update(['role_id' => $id]);
                }
            }

            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }

    /**
     * Kembalikan kolom role string dan hapus role_id.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->default('buyer')->after('password');
        });

        if (Schema::hasColumn('users', 'role_id')) {
            $roleMap = DB::table('roles')->pluck('name', 'id');
            foreach ($roleMap as $id => $name) {
                DB::table('users')->where('role_id', $id)->update(['role' => $name]);
            }

            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('role_id');
            });
        }
    }
};
