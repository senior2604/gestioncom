<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Magasin;
use Illuminate\Support\Facades\DB;

class MigrateStockToPivot extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:migrate-to-pivot 
                            {--magasin= : ID du magasin par défaut (optionnel)} 
                            {--dry-run : Afficher ce qui serait fait sans modifier la BDD}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migre le stock global des produits (stock_qty) vers la table pivot product_magasin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Migration du stock vers la table pivot product_magasin...');
        $this->line('');

        // 1. Déterminer le magasin par défaut
        $defaultMagasinId = $this->option('magasin');
        
        if ($defaultMagasinId) {
            $defaultMagasin = Magasin::find($defaultMagasinId);
            if (!$defaultMagasin) {
                $this->error("❌ Magasin #{$defaultMagasinId} non trouvé.");
                return 1;
            }
        } else {
            // Cherche l'entrepôt principal d'abord
            $defaultMagasin = Magasin::where('type', 'entrepot')
                ->whereNull('parent_id')
                ->first();
            
            // Sinon, le premier magasin actif
            if (!$defaultMagasin) {
                $defaultMagasin = Magasin::where('is_active', true)->first();
            }
            
            if (!$defaultMagasin) {
                $this->error('❌ Aucun magasin trouvé pour la migration.');
                $this->info('💡 Crée d\'abord un magasin ou précise --magasin=ID');
                return 1;
            }
        }

        $this->info("📦 Magasin par défaut : #{$defaultMagasin->id} ({$defaultMagasin->name})");
        $this->line('');

        // 2. Compter les produits à migrer
        $totalProducts = Product::whereNotNull('stock_qty')->where('stock_qty', '>', 0)->count();
        
        if ($totalProducts === 0) {
            $this->warn('⚠️  Aucun produit avec stock_qty > 0 trouvé. Rien à migrer.');
            return 0;
        }

        $this->info("📊 {$totalProducts} produits à migrer...");
        
        if ($this->option('dry-run')) {
            $this->info('🔍 Mode DRY-RUN : aucune modification ne sera effectuée.');
            $this->line('');
        }

        // 3. Migrer les produits par lots
        $count = 0;
        $errors = 0;
        $skipped = 0;

        $bar = $this->output->createProgressBar($totalProducts);
        $bar->start();

        Product::whereNotNull('stock_qty')->chunkById(100, function ($products) use ($defaultMagasin, &$count, &$errors, &$skipped, $bar) {
            foreach ($products as $product) {
                try {
                    // Skip si stock_qty est nul ou négatif
                    if (!$product->stock_qty || $product->stock_qty <= 0) {
                        $skipped++;
                        $bar->advance();
                        continue;
                    }

                    // Vérifie si la relation existe déjà dans la pivot
                    $existingPivot = DB::table('product_magasin')
                        ->where('product_id', $product->id)
                        ->where('magasin_id', $defaultMagasin->id)
                        ->first();

                    if ($existingPivot) {
                        // Mise à jour si existe déjà
                        if (!$this->option('dry-run')) {
                            DB::table('product_magasin')
                                ->where('id', $existingPivot->id)
                                ->update([
                                    'stock' => $existingPivot->stock + $product->stock_qty,
                                    'seuil_alerte' => $product->min_stock ?? 10,
                                    'updated_at' => now(),
                                ]);
                        }
                    } else {
                        // Insertion nouvelle ligne
                        if (!$this->option('dry-run')) {
                            DB::table('product_magasin')->insert([
                                'product_id' => $product->id,
                                'magasin_id' => $defaultMagasin->id,
                                'stock' => $product->stock_qty,
                                'seuil_alerte' => $product->min_stock ?? 10,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    $count++;
                    $bar->advance();

                } catch (\Exception $e) {
                    $errors++;
                    $this->warn("⚠️  Produit #{$product->id}: " . $e->getMessage());
                    $bar->advance();
                }
            }
        });

        $bar->finish();
        $this->line('');
        $this->line('');

        // 4. Afficher le rapport
        $this->info('✅ Migration terminée !');
        $this->line('');
        $this->table(
            ['Statut', 'Nombre'],
            [
                ['✅ Migrés', $count],
                ['⏭️  Ignorés (stock <= 0)', $skipped],
                ['❌ Erreurs', $errors],
            ]
        );

        if ($this->option('dry-run')) {
            $this->warn('🔍 Ceci était un DRY-RUN. Aucune donnée n\'a été modifiée.');
            $this->info('💡 Exécute sans --dry-run pour appliquer les changements.');
        } else {
            $this->info('💡 Vérifie dans phpMyAdmin que les données sont correctes dans `product_magasin`.');
            $this->line('');
            $this->warn('⚠️  PROCHAINE ÉTAPE :');
            $this->info('   1. Tester un transfert pour vérifier que le stock se décrémente/incrémente correctement');
            $this->info('   2. Mettre à jour les vues pour afficher getStockForMagasin() au lieu de stock_qty');
            $this->info('   3. (Optionnel) Supprimer les anciens champs stock_qty/magasin_id après validation');
        }

        return 0;
    }
}