<?php
// database/migrations/xxxx_add_is_validated_to_journal_entries_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            // ✅ Ajout de la colonne 'is_validated' (Booléen)
            // Par défaut à false (ou 0), car une nouvelle écriture n'est pas validée
            $table->boolean('is_validated')->default(false)->after('status');
            
            // Optionnel : Qui a validé ?
            $table->foreignId('validated_by')->nullable()->after('is_validated')->constrained('users')->onDelete('set null');
            
            // Optionnel : Date de validation
            $table->timestamp('validated_at')->nullable()->after('validated_by');
            
            // Index pour rechercher rapidement les écritures en attente
            $table->index(['entity_id', 'is_validated']);
        });
    }

    public function down()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex(['entity_id', 'is_validated']);
            $table->dropForeign(['validated_by']); // Si tu as ajouté la FK
            $table->dropColumn(['is_validated', 'validated_by', 'validated_at']);
        });
    }
};