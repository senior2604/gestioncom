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
        Schema::table('journal_entries', function (Blueprint $table) {
            // Type d'écriture (sale, purchase, return, etc.)
            if (!Schema::hasColumn('journal_entries', 'type')) {
                $table->string('type', 50)->nullable()->after('description');
            }
            
            // Statut de l'écriture (completed, pending, cancelled)
            if (!Schema::hasColumn('journal_entries', 'status')) {
                $table->string('status', 50)->nullable()->after('type');
            }
            
            // Totaux débit/crédit pour affichage rapide
            if (!Schema::hasColumn('journal_entries', 'total_debit')) {
                $table->decimal('total_debit', 15, 2)->default(0)->after('validated_at');
            }
            
            if (!Schema::hasColumn('journal_entries', 'total_credit')) {
                $table->decimal('total_credit', 15, 2)->default(0)->after('total_debit');
            }
            
            // Indicateur d'équilibre comptable
            if (!Schema::hasColumn('journal_entries', 'is_balanced')) {
                $table->boolean('is_balanced')->default(false)->after('total_credit');
            }
            
            // Liens vers les modèles métier
            if (!Schema::hasColumn('journal_entries', 'related_sale_id')) {
                $table->foreignId('related_sale_id')->nullable()->after('is_balanced')
                    ->constrained('sales')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('journal_entries', 'related_purchase_id')) {
                $table->foreignId('related_purchase_id')->nullable()->after('related_sale_id')
                    ->constrained('purchase_orders')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('journal_entries', 'related_return_id')) {
                $table->foreignId('related_return_id')->nullable()->after('related_purchase_id')
                    ->constrained('sale_returns')->onDelete('set null');
            }
            
            // Utilisateur qui a créé l'écriture
            if (!Schema::hasColumn('journal_entries', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('magasin_id')
                    ->constrained('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            // Supprimer les clés étrangères d'abord
            $table->dropForeign(['related_sale_id']);
            $table->dropForeign(['related_purchase_id']);
            $table->dropForeign(['related_return_id']);
            $table->dropForeign(['created_by']);
            
            // Puis supprimer les colonnes
            $table->dropColumn([
                'type',
                'status',
                'total_debit',
                'total_credit',
                'is_balanced',
                'related_sale_id',
                'related_purchase_id',
                'related_return_id',
                'created_by',
            ]);
        });
    }
};