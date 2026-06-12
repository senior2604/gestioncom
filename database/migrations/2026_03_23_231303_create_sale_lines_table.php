<?php
// database/migrations/xxxx_create_sale_lines_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sale_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            
            $table->integer('quantity')->default(1);
            $table->decimal('price', 15, 2); // Prix unitaire au moment de la vente
            $table->decimal('subtotal', 15, 2); // Quantity * Price
            
            $table->timestamps();
            
            $table->index(['sale_id']);
            $table->index(['product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('sale_lines');
    }
};