<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Type de remise : 'none', 'percent', 'fixed'
            $table->string('discount_type')->default('none')->after('total_amount');
            
            // Valeur de la remise (ex: 10 pour 10% ou 5000 pour 5000 FCFA)
            $table->decimal('discount_value', 10, 2)->default(0)->after('discount_type');
            
            // Le total réel à payer après application de la remise
            $table->decimal('final_total', 15, 2)->default(0)->after('discount_value');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['discount_type', 'discount_value', 'final_total']);
        });
    }
};