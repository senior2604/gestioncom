<?php
// app/Actions/Purchases/RecordInvoicePayment.php

namespace App\Actions\Purchases;

use App\Models\SupplierInvoice;
use App\Models\SupplierPayment;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecordInvoicePayment
{
    public function execute(SupplierInvoice $invoice, array $data): SupplierPayment
    {
        return DB::transaction(function () use ($invoice, $data) {
            // Générer une référence unique
            $reference = 'PAY-SUP-' . date('Y') . '-' . Str::upper(Str::random(6));

            // Créer le paiement
            $payment = SupplierPayment::create([
                'entity_id' => auth()->user()->entity_id,
                'fournisseur_id' => $invoice->fournisseur_id,
                'supplier_invoice_id' => $invoice->id,
                'reference' => $reference,
                'payment_date' => $data['payment_date'],
                'amount' => $data['amount'],
                'payment_mode' => $data['payment_mode'],
                'check_number' => $data['check_number'] ?? null,
                'bank_account' => $data['bank_account'] ?? null,
                'notes' => $data['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // Mettre à jour la facture
            $newAmountPaid = $invoice->amount_paid + $data['amount'];
            $newAmountRemaining = $invoice->amount_ttc - $newAmountPaid;

            $status = 'pending';
            if ($newAmountRemaining <= 0) {
                $status = 'paid';
            } elseif ($newAmountPaid > 0) {
                $status = 'partial';
            }

            $invoice->update([
                'amount_paid' => $newAmountPaid,
                'amount_remaining' => max(0, $newAmountRemaining),
                'status' => $status,
                'payment_mode' => $data['payment_mode'],
                'payment_date' => $data['payment_date'],
            ]);

            // Mettre à jour le solde du fournisseur
            $fournisseur = Fournisseur::find($invoice->fournisseur_id);
            $fournisseur->decrement('current_balance', $data['amount']);

            // Créer l'écriture comptable automatique (Section 2.1.2)
            $this->createAccountingEntry($invoice, $payment, $data['amount']);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'payment_recorded',
                'table_name' => 'supplier_payments',
                'record_id' => $payment->id,
                'new_values' => $payment->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $payment;
        });
    }

    protected function createAccountingEntry(SupplierInvoice $invoice, SupplierPayment $payment, float $amount): void
    {
        // Cette méthode crée automatiquement l'écriture comptable pour le paiement
        // À implémenter selon la structure comptable de l'entreprise
        // Pour l'instant, on laisse en commentaire pour personnalisation
    }
}