<?php
// app/Actions/Accounting/CreateJournalEntry.php

namespace App\Actions\Accounting;

use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateJournalEntry
{
    public function execute(array $data): JournalEntry
    {
        return DB::transaction(function () use ($data) {
            // Générer une référence unique
            $reference = 'ECR-' . date('Y') . '-' . Str::upper(Str::random(6));

            // Créer l'écriture
            $entry = JournalEntry::create([
                'entity_id' => auth()->user()->entity_id,
                'reference' => $reference,
                'date' => $data['date'],
                'libelle' => $data['libelle'],
                'magasin_id' => $data['magasin_id'] ?? null,
                'user_id' => auth()->id(),
                'piece_jointe_path' => $data['piece_jointe'] ?? null,
                'is_validated' => false,
            ]);

            // Créer les lignes d'écriture
            $totalDebit = 0;
            $totalCredit = 0;

            foreach ($data['lines'] as $lineData) {
                $line = JournalLine::create([
                    'entity_id' => auth()->user()->entity_id,
                    'journal_entry_id' => $entry->id,
                    'account_id' => $lineData['account_id'],
                    'debit' => $lineData['debit'] ?? 0,
                    'credit' => $lineData['credit'] ?? 0,
                    'libelle' => $lineData['libelle'] ?? null,
                ]);

                $totalDebit += $line->debit;
                $totalCredit += $line->credit;

                // Mettre à jour le solde du compte
                $account = Account::find($lineData['account_id']);
                if ($account->type === Account::TYPE_ASSET || $account->type === Account::TYPE_EXPENSE) {
                    $account->balance += $line->debit - $line->credit;
                } else {
                    $account->balance += $line->credit - $line->debit;
                }
                $account->save();
            }

            // Vérifier que l'écriture est équilibrée (Section 2.1.2)
            if (abs($totalDebit - $totalCredit) > 0.01) {
                throw new \Exception('L\'écriture n\'est pas équilibrée. Total Débit: ' . $totalDebit . ' != Total Crédit: ' . $totalCredit);
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'journal_entries',
                'record_id' => $entry->id,
                'new_values' => $entry->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $entry;
        });
    }

    public function update(JournalEntry $entry, array $data): JournalEntry
    {
        return DB::transaction(function () use ($entry, $data) {
            $oldValues = $entry->toArray();

            // Supprimer les anciennes lignes et recréer
            foreach ($entry->lines as $line) {
                $account = $line->account;
                // Annuler l'impact sur le solde
                if ($account->type === Account::TYPE_ASSET || $account->type === Account::TYPE_EXPENSE) {
                    $account->balance -= $line->debit - $line->credit;
                } else {
                    $account->balance -= $line->credit - $line->debit;
                }
                $account->save();
                $line->delete();
            }

            // Mettre à jour l'écriture
            $entry->update([
                'date' => $data['date'],
                'libelle' => $data['libelle'],
                'magasin_id' => $data['magasin_id'] ?? null,
                'piece_jointe_path' => $data['piece_jointe'] ?? $entry->piece_jointe_path,
                'is_validated' => false, // Re-dévalider si modification
            ]);

            // Recréer les lignes
            $totalDebit = 0;
            $totalCredit = 0;

            foreach ($data['lines'] as $lineData) {
                $line = JournalLine::create([
                    'entity_id' => auth()->user()->entity_id,
                    'journal_entry_id' => $entry->id,
                    'account_id' => $lineData['account_id'],
                    'debit' => $lineData['debit'] ?? 0,
                    'credit' => $lineData['credit'] ?? 0,
                    'libelle' => $lineData['libelle'] ?? null,
                ]);

                $totalDebit += $line->debit;
                $totalCredit += $line->credit;

                // Mettre à jour le solde du compte
                $account = Account::find($lineData['account_id']);
                if ($account->type === Account::TYPE_ASSET || $account->type === Account::TYPE_EXPENSE) {
                    $account->balance += $line->debit - $line->credit;
                } else {
                    $account->balance += $line->credit - $line->debit;
                }
                $account->save();
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'table_name' => 'journal_entries',
                'record_id' => $entry->id,
                'old_values' => $oldValues,
                'new_values' => $entry->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $entry;
        });
    }
}