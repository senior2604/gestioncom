<?php
// database/migrations/xxxx_create_sales_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            
            // Clés étrangères de base
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('magasin_id')->constrained('magasins')->onDelete('cascade');
            
            // 👇 LES DEUX RÔLES CLÉS (Vendeur & Caissier)
            $table->foreignId('seller_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('cashier_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Client (optionnel pour les ventes au comptoir)
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            
            // Montants
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('change_amount', 15, 2)->default(0); // Monnaie rendue
            
            // Paiement
            $table->string('payment_method')->default('cash'); // cash, mobile_money, card
            $table->string('status')->default('pending_payment'); // draft, pending_payment, completed, cancelled
            
            // Dates
            $table->timestamp('paid_at')->nullable();
            
            // Notes internes
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour performances
            $table->index(['entity_id', 'status']);
            $table->index(['magasin_id', 'status']);
            $table->index(['seller_id', 'created_at']);
            $table->index(['cashier_id', 'paid_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales');
    }
};