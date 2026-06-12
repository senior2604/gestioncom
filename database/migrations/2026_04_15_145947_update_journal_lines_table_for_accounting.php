<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('journal_lines', function (Blueprint $table) {
            // Lien vers le client (pour les encaissements)
            if (!Schema::hasColumn('journal_lines', 'client_id')) {
                $table->foreignId('client_id')->nullable()->after('credit')
                    ->constrained('clients')->onDelete('set null');
            }
            
            // Lien vers le fournisseur (pour les paiements)
            if (!Schema::hasColumn('journal_lines', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('client_id')
                    ->constrained('fournisseurs')->onDelete('set null');
            }
            
            // Lien vers le produit (pour le suivi détaillé)
            if (!Schema::hasColumn('journal_lines', 'product_id')) {
                $table->foreignId('product_id')->nullable()->after('supplier_id')
                    ->constrained('products')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_lines', function (Blueprint $table) {
            // Supprimer les clés étrangères d'abord
            $table->dropForeign(['client_id']);
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['product_id']);
            
            // Puis supprimer les colonnes
            $table->dropColumn([
                'client_id',
                'supplier_id',
                'product_id',
            ]);
        });
    }
};