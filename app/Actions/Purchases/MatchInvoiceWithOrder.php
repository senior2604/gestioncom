<?php
// app/Actions/Purchases/MatchInvoiceWithOrder.php

namespace App\Actions\Purchases;

use App\Models\SupplierInvoice;
use Illuminate\Support\Facades\DB;

class MatchInvoiceWithOrder
{
    public function execute(SupplierInvoice $invoice, array $data): SupplierInvoice
    {
        return DB::transaction(function () use ($invoice, $data) {
            $purchaseOrder = \App\Models\PurchaseOrder::find($data['purchase_order_id']);

            if (!$purchaseOrder) {
                throw new \Exception('Bon de commande non trouvé.');
            }

            // Vérifier que les montants correspondent (tolérance 1%)
            $tolerance = $purchaseOrder->total_amount * 0.01;
            $difference = abs($invoice->amount_ttc - $purchaseOrder->total_amount);

            if ($difference > $tolerance) {
                throw new \Exception('Écart de montant trop important entre la facture et le bon de commande.');
            }

            // Mettre à jour la facture
            $invoice->update([
                'purchase_order_id' => $purchaseOrder->id,
                'is_matched' => true,
            ]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'invoice_matched',
                'table_name' => 'supplier_invoices',
                'record_id' => $invoice->id,
                'new_values' => ['purchase_order_id' => $purchaseOrder->id, 'is_matched' => true],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $invoice;
        });
    }
}