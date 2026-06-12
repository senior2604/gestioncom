<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entity;
use App\Models\User;
use App\Models\Magasin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ✅ 1. Créer une entité de test
        $entity = Entity::create([
            'name' => 'Entreprise Test',
            'code' => 'TEST001',
            'is_active' => true,
        ]);

        // ✅ 2. Créer la hiérarchie des magasins
        $entrepot = Magasin::create([
            'entity_id' => $entity->id,
            'name' => 'Entrepôt Central',
            'code' => 'ENT001',
            'type' => 'entrepot',
            'is_active' => true,
        ]);

        $magasin = Magasin::create([
            'entity_id' => $entity->id,
            'parent_id' => $entrepot->id,
            'name' => 'Magasin Centre',
            'code' => 'MAG001',
            'type' => 'magasin',
            'is_active' => true,
        ]);

        $boutique = Magasin::create([
            'entity_id' => $entity->id,
            'parent_id' => $magasin->id,
            'name' => 'Boutique Agoe',
            'code' => 'BOUT001',
            'type' => 'boutique',
            'is_active' => true,
        ]);

        // ✅ 3. Créer les utilisateurs (5 rôles différents)
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@gestioncom.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'entity_id' => $entity->id,
            'magasin_id' => $entrepot->id,
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Gestionnaire Stock',
            'email' => 'stock@gestioncom.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'entity_id' => $entity->id,
            'magasin_id' => $entrepot->id,
            'role' => 'stock_manager',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Comptable',
            'email' => 'compta@gestioncom.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'entity_id' => $entity->id,
            'magasin_id' => $entrepot->id,
            'role' => 'accountant',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Vendeur Centre',
            'email' => 'vendeur@magasin.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'entity_id' => $entity->id,
            'magasin_id' => $magasin->id,
            'role' => 'seller',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Caissier Agoe',
            'email' => 'caissier@boutique.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'entity_id' => $entity->id,
            'magasin_id' => $boutique->id,
            'role' => 'cashier',
            'is_active' => true,
        ]);

        // ✅ 4. Créer des catégories
        $cat1 = Category::create([
            'entity_id' => $entity->id,
            'name' => 'Scooters',
            'code' => 'CAT-SCOOTER',
            'is_active' => true,
        ]);

        // ✅ 5. Créer des produits de test
        Product::create([
            'entity_id' => $entity->id,
            'category_id' => $cat1->id,
            'magasin_id' => $entrepot->id,
            'reference' => 'APSONIC-50',
            'name' => 'Apsonic City 50cc',
            'unit' => 'unité',
            'purchase_price' => 300000,
            'sale_price_gros' => 350000,
            'sale_price_detail' => 400000,
            'stock_qty' => 100,
            'min_stock' => 20,
            'is_active' => true,
        ]);

        Product::create([
            'entity_id' => $entity->id,
            'category_id' => $cat1->id,
            'magasin_id' => $entrepot->id,
            'reference' => 'APSONIC-125',
            'name' => 'Apsonic City 125cc',
            'unit' => 'unité',
            'purchase_price' => 400000,
            'sale_price_gros' => 450000,
            'sale_price_detail' => 500000,
            'stock_qty' => 80,
            'min_stock' => 15,
            'is_active' => true,
        ]);
    }
}