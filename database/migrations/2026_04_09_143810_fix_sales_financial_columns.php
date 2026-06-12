<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('sales', function (Blueprint $table) {
            // 1. Colonne 'reference' (Identifiant unique de la vente)
            if (!Schema::hasColumn('sales', 'reference')) {
                $table->string('reference')->nullable()->after('client_id');
            }

            // 2. Colonne 'sale_date' (Date de la vente)
            if (!Schema::hasColumn('sales', 'sale_date')) {
                $table->date('sale_date')->nullable()->after('reference');
            }

            // 3. Colonne 'subtotal' (Total avant remise) - C'est celle qui plante là !
            if (!Schema::hasColumn('sales', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('sale_date');
            }

            // 4. Colonne 'discount' (Montant de la remise)
            if (!Schema::hasColumn('sales', 'discount')) {
                $table->decimal('discount', 15, 2)->default(0)->after('subtotal');
            }

            // 5. Colonne 'discount_type' (Type: percent/fixed)
            if (!Schema::hasColumn('sales', 'discount_type')) {
                $table->string('discount_type')->default('none')->after('discount');
            }

            // 6. Colonne 'total' (Net à payer)
            if (!Schema::hasColumn('sales', 'total')) {
                $table->decimal('total', 15, 2)->default(0)->after('discount_type');
            }
            
            // 7. Colonne 'status' (Statut de la vente) - Souvent oubliée
            if (!Schema::hasColumn('sales', 'status')) {
                $table->string('status')->default('pending_payment')->after('total');
            }
        });
    }

    public function down(): void {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['reference', 'sale_date', 'subtotal', 'discount', 'discount_type', 'total', 'status']);
        });
    }
};