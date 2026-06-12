<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sale_lines', function (Blueprint $table) {
            // Option A (Recommandée) : Supprimer l'ancienne colonne 'price' si elle existe
            if (Schema::hasColumn('sale_lines', 'price')) {
                $table->dropColumn('price');
            }
            
            // Option B (Alternative si tu veux garder la colonne mais sans erreur) :
            // Si tu ne veux pas supprimer, décommente ceci à la place :
            /*
            if (Schema::hasColumn('sale_lines', 'price')) {
                $table->decimal('price', 15, 2)->nullable()->default(null)->change();
            }
            */
        });
    }

    public function down(): void {
        Schema::table('sale_lines', function (Blueprint $table) {
            // Recréer la colonne price si on annule la migration
            if (!Schema::hasColumn('sale_lines', 'price')) {
                $table->decimal('price', 15, 2)->nullable();
            }
        });
    }
};