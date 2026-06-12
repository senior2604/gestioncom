<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ Catégories de dépenses à insérer
        $categories = [
            [
                'entity_id' => 1,
                'name' => 'Transport',
                'code' => 'TRSP',
                'account_code' => '612000',
                'description' => 'Frais de transport, carburant, taxi, livraison',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'entity_id' => 1,
                'name' => 'Fournitures bureau',
                'code' => 'FOUR',
                'account_code' => '606000',
                'description' => 'Papeterie, consommables, petit matériel de bureau',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'entity_id' => 1,
                'name' => 'Réparation & Maintenance',
                'code' => 'REPA',
                'account_code' => '615000',
                'description' => 'Réparations, entretien, maintenance équipements',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'entity_id' => 1,
                'name' => 'Communication',
                'code' => 'COMM',
                'account_code' => '626000',
                'description' => 'Téléphone, internet, abonnements, frais postaux',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'entity_id' => 1,
                'name' => 'Repas & Déplacements',
                'code' => 'MEAL',
                'account_code' => '625000',
                'description' => 'Frais de repas, hébergement, missions, déplacements',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'entity_id' => 1,
                'name' => 'Autre',
                'code' => 'AUTR',
                'account_code' => '658000',
                'description' => 'Dépenses diverses non catégorisées',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // ✅ Insérer les catégories (ignore si déjà existantes grâce à l'unique entity_id+code)
        foreach ($categories as $category) {
            DB::table('expense_categories')->updateOrInsert(
                ['entity_id' => $category['entity_id'], 'code' => $category['code']],
                $category
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Supprimer uniquement les catégories ajoutées par cette migration (par code)
        $codes = ['TRSP', 'FOUR', 'REPA', 'COMM', 'MEAL', 'AUTR'];
        
        DB::table('expense_categories')
            ->where('entity_id', 1)
            ->whereIn('code', $codes)
            ->delete();
    }
};