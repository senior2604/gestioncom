<?php
// app/Actions/Accounting/ValidateJournalEntry.php

namespace App\Actions\Accounting;

use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

class ValidateJournalEntry
{
    public function execute(JournalEntry $entry): JournalEntry
    {
        return DB::transaction(function () use ($entry) {
            // Vérifier que l'écriture est équilibrée
            $totalDebit = $entry->lines->sum('debit');
            $totalCredit = $entry->lines->sum('credit');

            if (abs($totalDebit - $totalCredit) > 0.01) {
                throw new \Exception('Impossible de valider une écriture non équilibrée.');
            }

            $entry->update([
                'is_validated' => true,
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'validated',
                'table_name' => 'journal_entries',
                'record_id' => $entry->id,
                'new_values' => $entry->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $entry;
        });
    }
}