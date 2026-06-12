<?php
// app/Actions/Purchases/ReceivePurchaseOrder.php

namespace App\Actions\Purchases;

use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReceivePurchaseOrder
{
    public function execute(PurchaseOrder $order, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($order, $data) {
            $receivedLines = $data['lines'] ?? [];
            $totalReceived = 0;
            $totalOrdered = $order->lines->sum('quantity_ordered');

            // Traiter chaque ligne reçue
            foreach ($receivedLines as $lineData) {
                $orderLine = $order->lines->find($lineData['line_id']);
                
                if (!$orderLine) {
                    continue;
                }

                $quantityReceived = $lineData['quantity_received'] ?? 0;
                
                if ($quantityReceived > 0) {
                    // Mettre à jour la ligne de commande
                    $orderLine->increment('quantity_received', $quantityReceived);

                    // Trouver ou créer le produit dans le magasin de destination
                    $product = Product::firstOrCreate(
                        [
                            'entity_id' => auth()->user()->entity_id,
                            'magasin_id' => $order->magasin_id,
                            'reference' => $orderLine->product->reference,
                        ],
                        [
                            'name' => $orderLine->product->name,
                            'category_id' => $orderLine->product->category_id,
                            'unit' => $orderLine->product->unit,
                            'purchase_price' => $orderLine->unit_price,
                            'sale_price' => $orderLine->product->sale_price,
                            'stock_qty' => 0,
                            'min_stock' => $orderLine->product->min_stock,
                            'stock_method' => $orderLine->product->stock_method,
                        ]
                    );

                    // Mettre à jour le prix d'achat si différent
                    if ($product->purchase_price != $orderLine->unit_price) {
                        $product->update(['purchase_price' => $orderLine->unit_price]);
                    }

                    // Créer le mouvement de stock (Section 3.5.1)
                    $oldStockQty = $product->stock_qty;
                    $newStockQty = $oldStockQty + $quantityReceived;

                    StockMovement::create([
                        'entity_id' => auth()->user()->entity_id,
                        'product_id' => $product->id,
                        'magasin_id' => $order->magasin_id,
                        'type' => StockMovement::TYPE_ENTRY,
                        'quantity' => $quantityReceived,
                        'stock_before' => $oldStockQty,
                        'stock_after' => $newStockQty,
                        'unit_price' => $orderLine->unit_price,
                        'user_id' => auth()->id(),
                        'reason' => 'Réception commande ' . $order->reference,
                    ]);

                    // Mettre à jour le stock du produit
                    $product->update(['stock_qty' => $newStockQty]);

                    $totalReceived += $quantityReceived;
                }
            }

            // Mettre à jour le statut de la commande (Section 6.2.2)
            if ($totalReceived >= $totalOrdered) {
                $order->update([
                    'status' => 'received',
                    'actual_delivery_date' => now(),
                ]);
            } elseif ($totalReceived > 0) {
                $order->update(['status' => 'partial']);
            }

            // Mettre à jour la date de dernière commande du fournisseur
            $order->fournisseur->update(['last_order_date' => now()]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'received',
                'table_name' => 'purchase_orders',
                'record_id' => $order->id,
                'new_values' => $order->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $order;
        });
    }
}