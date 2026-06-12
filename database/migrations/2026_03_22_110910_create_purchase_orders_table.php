<?php
// database/migrations/xxxx_create_purchase_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('supplier_magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('customer_magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('reference')->unique();
            $table->string('status')->default('drafted');
            $table->foreignId('transfer_id')->nullable()->constrained('transfers')->onDelete('set null');
            $table->foreignId('transfer_request_id')->nullable()->constrained('transfer_requests')->onDelete('set null');
            $table->foreignId('invoice_id')->nullable();
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->integer('tva_rate')->default(18);
            $table->text('notes')->nullable();
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'status']);
            $table->index(['customer_magasin_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_orders');
    }
};