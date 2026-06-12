<?php
// app/Actions/Stock/CreateStockMovement.php

namespace App\Actions\Stock;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CreateStockMovement
{
    public function execute(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            $product = Product::find($data['product_id']);
            $oldStockQty = $product->stock_qty;

            // Calculer le nouveau stock
            $newStockQty = $data['type'] === 'entry' 
                ? $oldStockQty + $data['quantity']
                : $oldStockQty - $data['quantity'];

            if ($newStockQty < 0) {
                throw new \Exception('Stock insuffisant pour ce mouvement.');
            }

            // Créer le mouvement
            $movement = StockMovement::create([
                'entity_id' => auth()->user()->entity_id,
                'product_id' => $data['product_id'],
                'magasin_id' => $data['magasin_id'],
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'stock_before' => $oldStockQty,
                'stock_after' => $newStockQty,
                'unit_price' => $data['unit_price'] ?? $product->purchase_price,
                'user_id' => auth()->id(),
                'reason' => $data['reason'] ?? null,
                'related_movement_id' => $data['related_movement_id'] ?? null,
            ]);

            // Mettre à jour le stock du produit
            $product->update([
                'stock_qty' => $newStockQty,
            ]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'stock_movements',
                'record_id' => $movement->id,
                'new_values' => $movement->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $movement;
        });
    }
}