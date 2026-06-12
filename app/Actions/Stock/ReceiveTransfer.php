<?php
// app/Actions/Stock/ReceiveTransfer.php

namespace App\Actions\Stock;

use App\Models\Transfer;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ReceiveTransfer
{
    public function execute(Transfer $transfer, array $receivedQuantities = []): Transfer
    {
        return DB::transaction(function () use ($transfer, $receivedQuantities) {
            if (!$transfer->canBeReceived()) {
                throw new \Exception('Ce transfert ne peut pas être reçu.');
            }

            foreach ($transfer->lines as $line) {
                $quantityToReceive = $receivedQuantities[$line->product_id] ?? $line->quantity_shipped;
                
                // Incrémenter le stock du magasin
                $product = $line->product;
                $product->increment('stock_qty', $quantityToReceive);
                
                // Mouvement de stock ENTRÉE
                StockMovement::create([
                    'entity_id' => $transfer->entity_id,
                    'product_id' => $product->id,
                    'magasin_id' => $transfer->to_magasin_id,
                    'user_id' => auth()->id(),
                    'type' => 'transfer_in',
                    'quantity' => $quantityToReceive,
                    'reference_type' => Transfer::class,
                    'reference_id' => $transfer->id,
                    'unit_cost' => $line->unit_cost,
                    'notes' => "Réception depuis {$transfer->fromMagasin->name}",
                ]);
                
                $line->update(['quantity_received' => $quantityToReceive]);
            }

            $transfer->update([
                'status' => Transfer::STATUS_RECEIVED,
                'actual_delivery_date' => today(),
                'received_by' => auth()->id(),
            ]);

            // Audit log
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::create([
                    'entity_id' => $transfer->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'transfer_received',
                    'table_name' => 'transfers',
                    'record_id' => $transfer->id,
                    'new_values' => ['status' => Transfer::STATUS_RECEIVED],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            return $transfer;
        });
    }
}