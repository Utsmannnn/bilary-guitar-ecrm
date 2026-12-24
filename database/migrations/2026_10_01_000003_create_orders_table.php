<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('order_type', ['reguler', 'custom'])->default('reguler');
            $table->text('custom_spec')->nullable();
            $table->text('shipping_address')->nullable();
            $table->boolean('packing_kayu')->default(false);
            $table->enum('payment_method', ['transfer', 'qris', 'cod_solo']);
            $table->string('payment_proof', 255)->nullable();
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('packing_fee')->default(0);
            $table->unsignedInteger('total_amount')->default(0);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('order_status', ['pending', 'diproses', 'dikirim', 'selesai', 'batal'])->default('pending');
            $table->unsignedInteger('points_earned')->default(0)->comment('Ditambahkan HANYA setelah lunas & selesai');
            $table->timestamps();
            $table->index(['user_id', 'order_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
