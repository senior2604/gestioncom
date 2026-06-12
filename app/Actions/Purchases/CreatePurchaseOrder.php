<?php
// app/Actions/Purchases/CreatePurchaseOrder.php

namespace App\Actions\Purchases;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePurchaseOrder
{
    public function execute(array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($data) {
            // Générer une référence unique
            $reference = 'PO-' . date('Y') . '-' . Str::upper(Str::random(6));

            // Créer la commande
            $order = PurchaseOrder::create([
                'entity_id' => auth()->user()->entity_id,
                'fournisseur_id' => $data['fournisseur_id'],
                'magasin_id' => $data['magasin_id'],
                'reference' => $reference,
                'order_date' => $data['order_date'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'status' => 'pending',
                'total_amount' => 0,
                'user_id' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Créer les lignes de commande
            $totalAmount = 0;

            foreach ($data['lines'] as $lineData) {
                $line = PurchaseOrderLine::create([
                    'purchase_order_id' => $order->id,
                    'product_id' => $lineData['product_id'],
                    'quantity_ordered' => $lineData['quantity'],
                    'quantity_received' => 0,
                    'unit_price' => $lineData['unit_price'],
                    'total_price' => $lineData['quantity'] * $lineData['unit_price'],
                    'notes' => $lineData['notes'] ?? null,
                ]);

                $totalAmount += $line->total_price;
            }

            // Mettre à jour le total de la commande
            $order->update(['total_amount' => $totalAmount]);

            // Mettre à jour les stats du fournisseur
            $fournisseur = Fournisseur::find($data['fournisseur_id']);
            $fournisseur->increment('order_count');
            $fournisseur->update([
                'total_orders' => $fournisseur->total_orders + $totalAmount,
                'last_order_date' => now(),
            ]);

            // Audit log (Section 9.2)
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'purchase_orders',
                'record_id' => $order->id,
                'new_values' => $order->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $order;
        });
    }

    public function update(PurchaseOrder $order, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($order, $data) {
            $oldValues = $order->toArray();

            // Supprimer les anciennes lignes
            foreach ($order->lines as $line) {
                $line->delete();
            }

            // Mettre à jour la commande
            $order->update([
                'fournisseur_id' => $data['fournisseur_id'],
                'magasin_id' => $data['magasin_id'],
                'order_date' => $data['order_date'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'pending', // Re-dévalider si modification
            ]);

            // Recréer les lignes
            $totalAmount = 0;

            foreach ($data['lines'] as $lineData) {
                $line = PurchaseOrderLine::create([
                    'purchase_order_id' => $order->id,
                    'product_id' => $lineData['product_id'],
                    'quantity_ordered' => $lineData['quantity'],
                    'quantity_received' => 0,
                    'unit_price' => $lineData['unit_price'],
                    'total_price' => $lineData['quantity'] * $lineData['unit_price'],
                    'notes' => $lineData['notes'] ?? null,
                ]);

                $totalAmount += $line->total_price;
            }

            $order->update(['total_amount' => $totalAmount]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'table_name' => 'purchase_orders',
                'record_id' => $order->id,
                'old_values' => $oldValues,
                'new_values' => $order->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $order;
        });
    }
}