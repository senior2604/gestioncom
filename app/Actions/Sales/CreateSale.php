<?php
// app/Actions/Sales/CreateSale.php

namespace App\Actions\Sales;

use App\Models\Sale;
use App\Models\SaleLine;
use App\Models\SalePayment;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateSale
{
    /**
     * Créer une nouvelle vente avec ses lignes et paiements
     * 
     * @param array $data Données de la vente (magasin_id, client_id, total, etc.)
     * @param array $items Liste des articles [{product_id, quantity, price, subtotal}, ...]
     * @param array $payment Données de paiement [method, amount, reference]
     * @return \App\Models\Sale
     */
    public function execute(array $data, array $items, array $payment): Sale
    {
        return DB::transaction(function () use ($data, $items, $payment) {
            
            // ✅ Récupérer l'utilisateur et l'entité (SÉCURITÉ : ne pas faire confiance au frontend)
            $user = auth()->user();
            $entityId = $user->entity_id;  // ← entity_id vient TOUJOURS de l'utilisateur

            // ✅ 1. Générer une référence unique pour la vente
            $reference = 'VNT-' . date('Y') . '-' . str_pad(
                Sale::whereYear('created_at', date('Y'))
                    ->where('entity_id', $entityId)  // ← Filtrer par entité pour la référence
                    ->count() + 1, 
                5, 
                '0', 
                STR_PAD_LEFT
            );

            // ✅ 2. Créer la vente principale
            $sale = Sale::create([
                'entity_id' => $entityId,              // ← Vient de l'utilisateur, pas du frontend
                'magasin_id' => $data['magasin_id'],
                'client_id' => $data['client_id'] ?? null,
                'user_id' => $user->id,
                'reference' => $reference,
                'sale_date' => $data['sale_date'] ?? today(),
                'subtotal' => $data['subtotal'],
                'discount' => $data['discount'] ?? 0,
                'total' => $data['total'],
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
            ]);

            // ✅ 3. Créer les lignes de vente et gérer le stock pour chaque article
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // 🔒 Vérification : le produit doit appartenir à la même entité
                if ($product->entity_id !== $entityId) {
                    throw new \Exception("Le produit {$product->name} n'appartient pas à votre entité.");
                }

                // 🔒 Vérification : le produit doit appartenir au même magasin que la vente
                if ($product->magasin_id !== $sale->magasin_id) {
                    throw new \Exception("Le produit {$product->name} n'appartient pas au magasin de cette vente.");
                }

                // 🔒 Vérification : stock suffisant
                if ($product->stock_qty < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}. Disponible: {$product->stock_qty}, Demandé: {$item['quantity']}");
                }

                // ✅ Créer la ligne de vente
                SaleLine::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['subtotal'] ?? ($item['quantity'] * $item['price']),
                ]);

                // ✅ Décrémenter le stock IMMÉDIATEMENT
                $product->decrement('stock_qty', $item['quantity']);

                // ✅ Enregistrer le mouvement de stock AVEC stock_before/after
                $stockBefore = $product->stock_qty + $item['quantity']; // Stock AVANT la vente
                $stockAfter = $product->stock_qty; // Stock APRÈS la vente (après decrement)

                StockMovement::create([
                    'entity_id' => $entityId,
                    'product_id' => $product->id,
                    'magasin_id' => $sale->magasin_id,
                    'user_id' => $user->id,
                    'type' => 'sale_out',
                    'quantity' => -$item['quantity'],
                    'stock_before' => $stockBefore,      // ← Stock avant le mouvement
                    'stock_after' => $stockAfter,        // ← Stock après le mouvement
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'unit_cost' => $product->purchase_price, // Coût d'achat pour la valorisation
                    'notes' => "Vente {$sale->reference} - {$product->name}",
                ]);
            }

            // ✅ 4. Enregistrer le paiement
            if (!empty($payment['method']) && ($payment['amount'] ?? 0) > 0) {
                SalePayment::create([
                    'sale_id' => $sale->id,
                    'payment_method' => $payment['method'],
                    'amount' => $payment['amount'],
                    'reference' => $payment['reference'] ?? null,
                    'paid_at' => now(),
                ]);
            }

            // ✅ 5. Mettre à jour le client (si fourni) avec la dernière date d'achat
            if ($sale->client_id) {
                $client = Client::find($sale->client_id);
                if ($client) {
                    $client->update([
                        'last_purchase_date' => today(),
                        'total_spent' => DB::raw('COALESCE(total_spent, 0) + ' . $sale->total),
                    ]);
                }
            }

            return $sale->load(['lines.product', 'client', 'user', 'magasin', 'payments']);
        });
    }
}