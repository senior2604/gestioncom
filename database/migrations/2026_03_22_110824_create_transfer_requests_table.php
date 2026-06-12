<?php
// database/migrations/xxxx_create_transfer_requests_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transfer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('from_magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('to_magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('reference')->unique();
            $table->string('status')->default('pending_request');
            $table->text('justification')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('converted_transfer_id')->nullable()->constrained('transfers')->onDelete('set null');
            $table->foreignId('converted_order_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'status']);
            $table->index(['created_by', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfer_requests');
    }
};