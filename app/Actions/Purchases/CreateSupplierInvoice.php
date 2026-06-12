<?php
// app/Actions/Purchases/CreateSupplierInvoice.php

namespace App\Actions\Purchases;

use App\Models\SupplierInvoice;
use App\Models\SupplierInvoiceLine;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateSupplierInvoice
{
    public function execute(array $data): SupplierInvoice
    {
        return DB::transaction(function () use ($data) {
            // Générer une référence unique
            $reference = 'INV-SUP-' . date('Y') . '-' . Str::upper(Str::random(6));

            // Calculer les totaux
            $amountHt = collect($data['lines'])->sum(function($line) {
                return $line['quantity'] * $line['unit_price'];
            });

            $taxRate = $data['tax_rate'] ?? 20;
            $amountTtc = $amountHt * (1 + $taxRate / 100);

            // Créer la facture
            $invoice = SupplierInvoice::create([
                'entity_id' => auth()->user()->entity_id,
                'fournisseur_id' => $data['fournisseur_id'],
                'purchase_order_id' => $data['purchase_order_id'] ?? null,
                'magasin_id' => $data['magasin_id'],
                'reference' => $reference,
                'invoice_number' => $data['invoice_number'] ?? null,
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'] ?? null,
                'amount_ht' => $amountHt,
                'tax_rate' => $taxRate,
                'amount_ttc' => $amountTtc,
                'amount_paid' => 0,
                'amount_remaining' => $amountTtc,
                'status' => 'pending',
                'payment_mode' => null,
                'user_id' => auth()->id(),
                'notes' => $data['notes'] ?? null,
                'is_matched' => $data['purchase_order_id'] ? false : null,
            ]);

            // Créer les lignes de facture
            foreach ($data['lines'] as $lineData) {
                SupplierInvoiceLine::create([
                    'supplier_invoice_id' => $invoice->id,
                    'product_id' => $lineData['product_id'] ?? null,
                    'description' => $lineData['description'],
                    'quantity' => $lineData['quantity'],
                    'unit_price' => $lineData['unit_price'],
                    'total_price' => $lineData['quantity'] * $lineData['unit_price'],
                    'tax_rate' => $taxRate,
                ]);
            }

            // Audit log (Section 9.2)
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'supplier_invoices',
                'record_id' => $invoice->id,
                'new_values' => $invoice->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $invoice;
        });
    }

    public function update(SupplierInvoice $invoice, array $data): SupplierInvoice
    {
        return DB::transaction(function () use ($invoice, $data) {
            $oldValues = $invoice->toArray();

            // Supprimer les anciennes lignes
            foreach ($invoice->lines as $line) {
                $line->delete();
            }

            // Calculer les totaux
            $amountHt = collect($data['lines'])->sum(function($line) {
                return $line['quantity'] * $line['unit_price'];
            });

            $taxRate = $data['tax_rate'] ?? 20;
            $amountTtc = $amountHt * (1 + $taxRate / 100);

            // Mettre à jour la facture
            $invoice->update([
                'fournisseur_id' => $data['fournisseur_id'],
                'purchase_order_id' => $data['purchase_order_id'] ?? null,
                'magasin_id' => $data['magasin_id'],
                'invoice_number' => $data['invoice_number'] ?? null,
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'] ?? null,
                'amount_ht' => $amountHt,
                'tax_rate' => $taxRate,
                'amount_ttc' => $amountTtc,
                'amount_remaining' => $amountTtc - $invoice->amount_paid,
                'notes' => $data['notes'] ?? null,
                'is_matched' => false,
            ]);

            // Recréer les lignes
            foreach ($data['lines'] as $lineData) {
                SupplierInvoiceLine::create([
                    'supplier_invoice_id' => $invoice->id,
                    'product_id' => $lineData['product_id'] ?? null,
                    'description' => $lineData['description'],
                    'quantity' => $lineData['quantity'],
                    'unit_price' => $lineData['unit_price'],
                    'total_price' => $lineData['quantity'] * $lineData['unit_price'],
                    'tax_rate' => $taxRate,
                ]);
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'table_name' => 'supplier_invoices',
                'record_id' => $invoice->id,
                'old_values' => $oldValues,
                'new_values' => $invoice->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $invoice;
        });
    }
}