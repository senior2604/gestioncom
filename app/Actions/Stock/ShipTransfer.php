<?php
// app/Actions/Stock/ShipTransfer.php

namespace App\Actions\Stock;

use App\Models\Transfer;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ShipTransfer
{
    public function execute(Transfer $transfer, array $shippedQuantities = []): Transfer
    {
        return DB::transaction(function () use ($transfer, $shippedQuantities) {
            if (!$transfer->canBeShipped()) {
                throw new \Exception('Ce transfert ne peut pas être expédié.');
            }

            foreach ($transfer->lines as $line) {
                $quantityToShip = $shippedQuantities[$line->product_id] ?? $line->quantity_approved;
                
                // Décrémenter le stock de l'entrepôt
                $product = $line->product;
                $product->decrement('stock_qty', $quantityToShip);
                
                // Mouvement de stock SORTIE
                StockMovement::create([
                    'entity_id' => $transfer->entity_id,
                    'product_id' => $product->id,
                    'magasin_id' => $transfer->from_magasin_id,
                    'user_id' => auth()->id(),
                    'type' => 'transfer_out',
                    'quantity' => -$quantityToShip,
                    'reference_type' => Transfer::class,
                    'reference_id' => $transfer->id,
                    'unit_cost' => $line->unit_cost,
                    'notes' => "Expédition vers {$transfer->toMagasin->name}",
                ]);
                
                $line->update(['quantity_shipped' => $quantityToShip]);
            }

            $allShipped = $transfer->lines->every(fn($l) => $l->quantity_shipped == $l->quantity_approved);
            $transfer->update([
                'status' => $allShipped ? Transfer::STATUS_SHIPPED : Transfer::STATUS_PARTIAL,
            ]);

            // Audit log
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::create([
                    'entity_id' => $transfer->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'transfer_shipped',
                    'table_name' => 'transfers',
                    'record_id' => $transfer->id,
                    'new_values' => ['status' => $transfer->status],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            return $transfer;
        });
    }
}