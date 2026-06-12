<?php
// database/migrations/xxxx_xx_xx_create_recouvrement_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABLE DES CRÉANCES
        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('magasin_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            
            $table->decimal('original_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2);
            
            $table->date('due_date');
            $table->date('created_at_date')->nullable();
            
            $table->enum('aging', ['0-30', '31-60', '61-90', '90+'])->default('0-30');
            $table->enum('status', ['pending', 'promised', 'partial', 'paid', 'cancelled'])->default('pending');
            
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'status']);
            $table->index(['client_id', 'status']);
            $table->index(['assigned_to']);
        });

        // 2. TABLE DES ACTIONS
        Schema::create('collection_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receivable_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['call', 'sms', 'email', 'visit', 'payment', 'note']);
            $table->decimal('amount', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->foreign('receivable_id')->references('id')->on('receivables')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_actions');
        Schema::dropIfExists('receivables');
    }
};