<?php
// database/migrations/xxxx_add_current_balance_to_fournisseurs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            // Ajoute la colonne current_balance après credit_limit
            $table->decimal('current_balance', 15, 2)->default(0)->after('credit_limit');
        });
    }

    public function down()
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->dropColumn('current_balance');
        });
    }
};