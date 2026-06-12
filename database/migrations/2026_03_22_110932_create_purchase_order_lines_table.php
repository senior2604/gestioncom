<?php
// database/migrations/xxxx_create_purchase_order_lines_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('purchase_order_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('unit_cost', 15, 2);
            $table->decimal('total_ht', 15, 2);
            $table->integer('tva_rate')->default(18);
            $table->decimal('total_ttc', 15, 2);
            $table->timestamps();
            
            $table->index(['purchase_order_id', 'product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_order_lines');
    }
};