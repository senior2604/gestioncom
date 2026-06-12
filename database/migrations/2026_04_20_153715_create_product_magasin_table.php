<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_magasin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('seuil_alerte')->default(10);
            $table->timestamps();
            
            // Un produit ne peut avoir qu'une ligne par magasin
            $table->unique(['product_id', 'magasin_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_magasin');
    }
};