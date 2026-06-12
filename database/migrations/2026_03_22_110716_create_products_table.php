<?php
// database/migrations/xxxx_create_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('magasin_id')->nullable()->constrained('magasins')->onDelete('set null');
            $table->string('reference')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('unit')->default('unité');
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->decimal('sale_price_gros', 15, 2)->default(0);
            $table->decimal('sale_price_detail', 15, 2)->default(0);
            $table->integer('stock_qty')->default(0);
            $table->integer('min_stock')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'magasin_id']);
            $table->index(['category_id', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};