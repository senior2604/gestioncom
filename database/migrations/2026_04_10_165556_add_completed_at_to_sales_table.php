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
        Schema::table('sales', function (Blueprint $table) {
            // Ajoute la colonne completed_at si elle n'existe pas
            if (!Schema::hasColumn('sales', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('status');
            }
            
            // On en profite pour vérifier change_amount aussi
            if (!Schema::hasColumn('sales', 'change_amount')) {
                $table->decimal('change_amount', 15, 2)->default(0)->after('paid_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['completed_at', 'change_amount']);
        });
    }
};