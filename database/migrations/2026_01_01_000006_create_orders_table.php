<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel orders.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('user_id')->index()->constrained('users');
            $table->string('status', 30)->default('waiting_payment')->index();
            $table->string('type', 10)->default('ready');
            $table->unsignedInteger('total_price');
            $table->unsignedInteger('proposed_price')->nullable();
            $table->string('negotiation_status', 30)->default('none');
            $table->string('negotiation_note')->nullable();
            $table->text('shipping_address');
            $table->dateTime('checkout_at');
            $table->dateTime('pay_deadline')->nullable();
            $table->string('proof_path')->nullable();
            $table->unsignedSmallInteger('proof_upload_count')->default(0);
            $table->string('reject_reason')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->dateTime('terms_accepted_at');
            $table->dateTime('shipping_fee_paid_at')->nullable();
            $table->string('delivery_method', 10)->nullable();
            $table->string('courier_name', 50)->nullable();
            $table->string('tracking_number', 50)->nullable();
            $table->string('cancel_reason')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'pay_deadline']);
        });
    }

    /**
     * Kembalikan migrasi tabel orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
