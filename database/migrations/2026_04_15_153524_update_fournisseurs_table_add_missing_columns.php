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
        Schema::table('fournisseurs', function (Blueprint $table) {
            // Numéro fiscal / RC / ICE (identifiant légal)
            if (!Schema::hasColumn('fournisseurs', 'num_fiscal')) {
                $table->string('num_fiscal', 100)->nullable()->after('address');
            }
            
            // Catégorie de fournisseur (standard, vip, premium)
            if (!Schema::hasColumn('fournisseurs', 'category')) {
                $table->string('category', 50)->default('standard')->after('num_fiscal');
            }
            
            // Conditions de paiement (ex: "30 jours", "Comptant", "50% à la commande")
            if (!Schema::hasColumn('fournisseurs', 'payment_conditions')) {
                $table->string('payment_conditions', 255)->nullable()->after('category');
            }
            
            // Délai de livraison moyen en jours
            if (!Schema::hasColumn('fournisseurs', 'delivery_delay')) {
                $table->unsignedInteger('delivery_delay')->nullable()->after('payment_conditions');
            }
            
            // Notes internes
            if (!Schema::hasColumn('fournisseurs', 'notes')) {
                $table->text('notes')->nullable()->after('delivery_delay');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->dropColumn([
                'num_fiscal',
                'category',
                'payment_conditions',
                'delivery_delay',
                'notes',
            ]);
        });
    }
};