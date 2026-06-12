<?php
// database/migrations/xxxx_create_accounts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            
            $table->string('code')->unique(); // Ex: 701000
            $table->string('name'); // Ex: Ventes de marchandises
            $table->enum('type', ['asset', 'liability', 'equity', 'revenue', 'expense']); // Actif, Passif, Capitaux, Produits, Charges
            
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounts');
    }
};