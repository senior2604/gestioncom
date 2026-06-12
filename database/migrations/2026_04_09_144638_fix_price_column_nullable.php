<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sale_lines', function (Blueprint $table) {
            // On modifie la colonne 'price' existante pour qu'elle accepte NULL et n'ait pas de valeur par défaut requise
            // Cela empêche l'erreur "Field 'price' doesn't have a default value"
            $table->decimal('price', 15, 2)->nullable()->change();
        });
    }

    public function down(): void {
        Schema::table('sale_lines', function (Blueprint $table) {
            // On remet la contrainte stricte si on annule
            $table->decimal('price', 15, 2)->nullable(false)->change();
        });
    }
};