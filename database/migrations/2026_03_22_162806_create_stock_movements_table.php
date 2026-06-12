<?php
// database/migrations/xxxx_create_stock_movements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('type'); // transfer_in, transfer_out, sale, purchase, adjustment_in, adjustment_out
            $table->integer('quantity'); // négatif pour sortie, positif pour entrée
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('reference_type')->nullable(); // App\Models\Transfer, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['entity_id', 'product_id', 'magasin_id']);
            $table->index(['created_at']);
            $table->index(['reference_type', 'reference_id']); // Pour relation polymorphique
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};