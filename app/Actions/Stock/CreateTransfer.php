<?php
// app/Actions/Stock/CreateTransfer.php

namespace App\Actions\Stock;

use App\Models\Transfer;
use App\Models\TransferLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateTransfer
{
    public function execute(array $data, array $lines): Transfer
    {
        return DB::transaction(function () use ($data, $lines) {
            // 1. Créer le transfert
            $transfer = Transfer::create([
                'entity_id' => auth()->user()->entity_id,
                'from_magasin_id' => $data['from_magasin_id'],
                'to_magasin_id' => $data['to_magasin_id'],
                'reference' => Transfer::generateReference(),
                'transfer_date' => $data['transfer_date'] ?? today(),
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'status' => Transfer::STATUS_PENDING,
                'created_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            $totalValue = 0;

            // 2. Ajouter les lignes
            foreach ($lines as $lineData) {
                $product = \App\Models\Product::findOrFail($lineData['product_id']);
                
                // Vérifier le stock disponible
                if ($product->stock_qty < $lineData['quantity']) {
                    throw ValidationException::withMessages([
                        "lines.{$lineData['product_id']}.quantity" => 
                        "Stock insuffisant pour {$product->name}. Disponible: {$product->stock_qty}"
                    ]);
                }

                $line = TransferLine::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $product->id,
                    'quantity_requested' => $lineData['quantity'],
                    'quantity_approved' => $lineData['quantity'],
                    'unit_cost' => $product->purchase_price,
                    'notes' => $lineData['notes'] ?? null,
                ]);

                $totalValue += $line->quantity_requested * $line->unit_cost;
            }

            // 3. Mettre à jour les totaux
            $transfer->update([
                'total_items' => count($lines),
                'total_value' => $totalValue,
            ]);

            // 4. Audit log
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::create([
                    'entity_id' => auth()->user()->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'transfer_created',
                    'table_name' => 'transfers',
                    'record_id' => $transfer->id,
                    'new_values' => $transfer->toArray(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            return $transfer;
        });
    }
}