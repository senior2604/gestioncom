<?php
// database/migrations/xxxx_create_fournisseurs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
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
            $table->string('commercial_register')->nullable(); // Registre commerce
            
            // Conditions de paiement par défaut
            $table->string('payment_terms')->default('30 jours'); // 30 jours, 60 jours, Comptant, etc.
            $table->integer('credit_limit')->default(0); // Limite de crédit en FCFA
            
            // Statut et catégorie
            $table->enum('category', ['vip', 'regular', 'occasional'])->default('regular');
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour recherches rapides
            $table->index(['entity_id', 'is_active']);
            $table->index(['entity_id', 'category']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fournisseurs');
    }
};