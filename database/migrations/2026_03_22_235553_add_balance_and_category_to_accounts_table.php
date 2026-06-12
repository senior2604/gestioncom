<?php
// database/migrations/xxxx_add_balance_and_category_to_accounts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accounts', function (Blueprint $table) {
            // ✅ Ajout de la colonne 'category' (ex: cash, bank, receivable, payable)
            $table->string('category')->nullable()->after('type');
            
            // ✅ Ajout de la colonne 'balance' (Solde actuel du compte)
            // Par défaut à 0.00
            $table->decimal('balance', 15, 2)->default(0)->after('category');
            
            // Index pour accélérer les recherches par catégorie (ex: tous les comptes de caisse)
            $table->index(['entity_id', 'category']);
        });
    }

    public function down()
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropIndex(['entity_id', 'category']);
            $table->dropColumn(['category', 'balance']);
        });
    }
};