<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->enum('type', ['gitar', 'aksesoris', 'jasa'])->default('gitar');
            $table->enum('series_line', ['classic', 'premium'])->nullable()->comment('Sesuaikan pembagian resmi lini');
            $table->string('wood_spec', 120)->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('stock_qty')->default(0);
            $table->enum('stock_status', ['ready_stock', 'menipis', 'po'])->default('ready_stock');
            $table->string('soundcheck_url', 255)->nullable();
            $table->string('artisan_source', 100)->nullable()->comment('Gitar Cak Bi / Gitar Mesem Muharrom / Gitar Dul');
            $table->string('photo_url', 255)->nullable();
            $table->boolean('is_bundle_item')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['type', 'stock_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
