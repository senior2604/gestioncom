<?php
// app/Services/AccountingService.php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use App\Models\Sale;
use App\Models\PurchaseOrder;
use App\Models\Transfer;
use App\Models\SaleReturn;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountingService
{
    /**
     * Créer une écriture comptable pour une vente complétée
     * Partie double : Débit Caisse/Banque, Crédit Ventes
     */
    public function recordSale(Sale $sale): JournalEntry
    {
        return DB::transaction(function () use ($sale) {
            
            // Trouver les comptes (avec fallback si pas trouvés)
            $cashAccount = $this->findAccount($sale->entity_id, '512000', 'asset', 'cash');
            $revenueAccount = $this->findAccount($sale->entity_id, '701000', 'revenue', 'sales');
            
            // Créer l'écriture principale
            $entry = JournalEntry::create([
                'entity_id' => $sale->entity_id,
                'magasin_id' => $sale->magasin_id,
                'created_by' => $sale->user_id,
                'reference' => 'VNT-' . $sale->reference,
                'description' => 'Vente #' . $sale->reference . ' - ' . ($sale->client?->name ?? 'Client Comptoir'),
                'type' => 'sale',
                'date' => $sale->completed_at ?? now(),
                'is_validated' => true, // Auto-validé pour les ventes simples
                'validated_at' => now(),
                'validated_by' => $sale->user_id,
                'related_sale_id' => $sale->id,
            ]);
            
            $paidAmount = $sale->paid_amount ?? $sale->total;
            
            // Ligne 1 : Débit Caisse (argent reçu)
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $cashAccount->id,
                'debit' => $paidAmount,
                'credit' => 0,
                'description' => 'Encaissement vente #' . $sale->reference,
                'client_id' => $sale->client_id,
            ]);
            
            // Ligne 2 : Crédit Ventes (chiffre d'affaires)
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $revenueAccount->id,
                'debit' => 0,
                'credit' => $sale->total,
                'description' => 'Chiffre d\'affaires vente #' . $sale->reference,
            ]);
            
            // Si remise : créer une ligne de charge "Remises accordées"
            if ($sale->discount > 0) {
                $discountAccount = $this->findAccount($sale->entity_id, '709000', 'revenue', 'discounts');
                JournalLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $discountAccount->id,
                    'debit' => $sale->discount,
                    'credit' => 0,
                    'description' => 'Remise sur vente #' . $sale->reference,
                ]);
            }
            
            // Mettre à jour les totaux de l'écriture
            $entry->update([
                'total_debit' => $entry->lines->sum('debit'),
                'total_credit' => $entry->lines->sum('credit'),
            ]);
            
            // Mettre à jour le solde des comptes impactés
            $this->updateAccountBalances($entry);
            
            Log::info('Journal entry created for sale', [
                'sale_id' => $sale->id,
                'entry_id' => $entry->id,
                'amount' => $sale->total,
            ]);
            
            return $entry;
        });
    }
    
    /**
     * Créer une écriture pour un achat reçu/paid
     */
    public function recordPurchase(PurchaseOrder $purchase): JournalEntry
    {
        return DB::transaction(function () use ($purchase) {
            
            $expenseAccount = $this->findAccount($purchase->entity_id, '601000', 'expense', 'purchases');
            $payableAccount = $this->findAccount($purchase->entity_id, '401000', 'liability', 'payable');
            $cashAccount = $this->findAccount($purchase->entity_id, '512000', 'asset', 'cash');
            
            $entry = JournalEntry::create([
                'entity_id' => $purchase->entity_id,
                'magasin_id' => $purchase->magasin_id,
                'created_by' => $purchase->created_by,
                'reference' => 'ACH-' . $purchase->reference,
                'description' => 'Achat #' . $purchase->reference . ' - ' . ($purchase->supplier?->name ?? 'Fournisseur'),
                'type' => 'purchase',
                'date' => $purchase->received_at ?? $purchase->created_at,
                'is_validated' => true,
                'validated_at' => now(),
                'related_purchase_id' => $purchase->id,
            ]);
            
            // Ligne 1 : Débit Charges (achat de marchandises)
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $expenseAccount->id,
                'debit' => $purchase->total_amount,
                'credit' => 0,
                'description' => 'Achat marchandises #' . $purchase->reference,
                'supplier_id' => $purchase->supplier_id,
            ]);
            
            // Ligne 2 : Crédit Fournisseur (si pas encore payé) OU Crédit Caisse (si payé)
            if ($purchase->status === 'paid') {
                JournalLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $cashAccount->id,
                    'debit' => 0,
                    'credit' => $purchase->total_amount,
                    'description' => 'Paiement achat #' . $purchase->reference,
                ]);
            } else {
                JournalLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $payableAccount->id,
                    'debit' => 0,
                    'credit' => $purchase->total_amount,
                    'description' => 'Dette fournisseur achat #' . $purchase->reference,
                    'supplier_id' => $purchase->supplier_id,
                ]);
            }
            
            $entry->update([
                'total_debit' => $entry->lines->sum('debit'),
                'total_credit' => $entry->lines->sum('credit'),
            ]);
            
            $this->updateAccountBalances($entry);
            
            return $entry;
        });
    }
    
    /**
     * Créer une écriture pour un retour client (avoir)
     */
    public function recordSaleReturn(SaleReturn $return): JournalEntry
    {
        return DB::transaction(function () use ($return) {
            
            $cashAccount = $this->findAccount($return->entity_id, '512000', 'asset', 'cash');
            $revenueAccount = $this->findAccount($return->entity_id, '701000', 'revenue', 'sales');
            
            $entry = JournalEntry::create([
                'entity_id' => $return->entity_id,
                'magasin_id' => $return->magasin_id,
                'created_by' => $return->user_id,
                'reference' => 'AVOIR-' . $return->reference,
                'description' => 'Avoir #' . $return->reference . ' - Retour sur vente #' . $return->originalSale->reference,
                'type' => 'return',
                'date' => $return->created_at,
                'is_validated' => true,
                'validated_at' => now(),
                'related_sale_id' => $return->original_sale_id,
            ]);
            
            // Ligne 1 : Crédit Caisse (remboursement client) - sens inverse de la vente
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $cashAccount->id,
                'debit' => 0,
                'credit' => $return->total_amount,
                'description' => 'Remboursement avoir #' . $return->reference,
                'client_id' => $return->client_id,
            ]);
            
            // Ligne 2 : Débit Ventes (annulation du CA) - sens inverse
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $revenueAccount->id,
                'debit' => $return->total_amount,
                'credit' => 0,
                'description' => 'Annulation CA avoir #' . $return->reference,
            ]);
            
            $entry->update([
                'total_debit' => $entry->lines->sum('debit'),
                'total_credit' => $entry->lines->sum('credit'),
            ]);
            
            $this->updateAccountBalances($entry);
            
            return $entry;
        });
    }
    
    /**
     * Helper : Trouver ou créer un compte comptable
     */
    protected function findAccount(int $entityId, string $code, string $type, ?string $category = null): Account
    {
        return Account::firstOrCreate(
            ['entity_id' => $entityId, 'code' => $code],
            [
                'name' => "Compte {$code}",
                'type' => $type,
                'category' => $category,
                'balance' => 0,
                'is_active' => true,
            ]
        );
    }
    
    /**
     * Helper : Mettre à jour les soldes des comptes impactés par une écriture
     */
    protected function updateAccountBalances(JournalEntry $entry): void
    {
        $accountIds = $entry->lines->pluck('account_id')->unique();
        
        foreach ($accountIds as $accountId) {
            $account = Account::findOrFail($accountId);
            
            // Calculer le nouveau solde : solde précédent + débits - crédits
            $totalDebit = $entry->lines->where('account_id', $accountId)->sum('debit');
            $totalCredit = $entry->lines->where('account_id', $accountId)->sum('credit');
            
            // Selon le type de compte, le solde augmente avec débit ou crédit
            if (in_array($account->type, ['asset', 'expense'])) {
                $newBalance = $account->balance + $totalDebit - $totalCredit;
            } else {
                // liability, equity, revenue
                $newBalance = $account->balance + $totalCredit - $totalDebit;
            }
            
            $account->update(['balance' => max(0, $newBalance)]);
        }
    }
}