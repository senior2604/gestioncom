<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sales', function (Blueprint $table) {
            // 1. Ajouter 'reference' si manquant
            if (!Schema::hasColumn('sales', 'reference')) {
                $table->string('reference')->unique()->after('client_id');
            }

            // 2. Ajouter 'sale_date' si manquant (parfois on utilise juste created_at)
            if (!Schema::hasColumn('sales', 'sale_date')) {
                $table->date('sale_date')->nullable()->after('reference');
            }
            
            // 3. Vérifier 'discount_type' au cas où
            if (!Schema::hasColumn('sales', 'discount_type')) {
                $table->string('discount_type')->default('none')->after('discount');
            }
        });
    }

    public function down(): void {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['reference', 'sale_date', 'discount_type']);
        });
    }
};