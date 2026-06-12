<?php
// app/Actions/Stock/CreateInventoryAdjustment.php

namespace App\Actions\Stock;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CreateInventoryAdjustment
{
    public function execute(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $adjustments = [];

            foreach ($data['adjustments'] as $adjustment) {
                $product = Product::find($adjustment['product_id']);
                $oldStockQty = $product->stock_qty;
                $countedQty = $adjustment['counted_qty'];
                $difference = $countedQty - $oldStockQty;

                // Ignorer si pas de différence
                if ($difference == 0) {
                    continue;
                }

                // Créer le mouvement d'ajustement
                $movement = StockMovement::create([
                    'entity_id' => auth()->user()->entity_id,
                    'product_id' => $product->id,
                    'magasin_id' => $product->magasin_id,
                    'type' => StockMovement::TYPE_ADJUSTMENT,
                    'quantity' => abs($difference),
                    'stock_before' => $oldStockQty,
                    'stock_after' => $countedQty,
                    'unit_price' => $product->purchase_price,
                    'user_id' => auth()->id(),
                    'reason' => $adjustment['reason'] ?? 'Inventaire physique',
                ]);

                // Mettre à jour le stock
                $product->update(['stock_qty' => $countedQty]);

                $adjustments[] = $movement;

                // Audit log (Section 3.4.3)
                AuditLog::create([
                    'entity_id' => auth()->user()->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'inventory_adjustment',
                    'table_name' => 'stock_movements',
                    'record_id' => $movement->id,
                    'old_values' => ['stock_qty' => $oldStockQty],
                    'new_values' => ['stock_qty' => $countedQty],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            return $adjustments;
        });
    }
}