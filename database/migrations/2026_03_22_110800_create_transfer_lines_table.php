<?php
// database/migrations/xxxx_create_transfer_lines_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transfer_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained('transfers')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->integer('quantity_requested');
            $table->integer('quantity_approved')->nullable();
            $table->integer('quantity_shipped')->nullable();
            $table->integer('quantity_received')->nullable();
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('batch_number')->nullable();
            $table->timestamps();
            
            $table->index(['transfer_id', 'product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfer_lines');
    }
};