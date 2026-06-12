<?php
// database/migrations/xxxx_create_clients_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            
            // Informations principales
            $table->string('name');
            $table->string('code')->unique();
            $table->string('contact_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            
            // Informations fiscales
            $table->string('tax_id')->nullable(); // Numéro contribuable
            
            // Comptabilité
            $table->decimal('current_balance', 15, 2)->default(0); // Solde actuel (Ce que le client nous doit)
            $table->integer('credit_limit')->default(0); // Limite de crédit
            
            // Statut et catégorie
            $table->enum('category', ['vip', 'regular', 'occasional'])->default('regular');
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('clients');
    }
};