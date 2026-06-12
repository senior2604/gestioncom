<?php
// app/Http/Controllers/Accounting/JournalEntryController.php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use App\Models\Magasin;
use App\Http\Requests\StoreJournalEntryRequest;
use App\Actions\Accounting\CreateJournalEntry;
use App\Actions\Accounting\ValidateJournalEntry;
use App\Actions\Accounting\DeleteJournalEntry;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'account', 'magasin', 'status', 'start_date', 'end_date']);
        
        $query = JournalEntry::with(['user', 'magasin', 'lines.account'])
            ->where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 2.1.2.4)
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('libelle', 'like', "%{$filters['search']}%")
                  ->orWhere('reference', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['start_date'] ?? null) {
            $query->where('date', '>=', $filters['start_date']);
        }

        if ($filters['end_date'] ?? null) {
            $query->where('date', '<=', $filters['end_date']);
        }

        if ($filters['magasin'] ?? null) {
            $query->where('magasin_id', $filters['magasin']);
        }

        if (isset($filters['status'])) {
            $query->where('is_validated', $filters['status'] === 'validated');
        }

        $entries = $query->latest('date')->paginate(20)->withQueryString();
        $accounts = Account::where('entity_id', auth()->user()->entity_id)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('accounting.journal.index', compact('entries', 'accounts', 'magasins', 'filters'));
    }

    public function create()
    {
        $accounts = Account::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->get()
            ->groupBy('type');
        
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('accounting.journal.create', compact('accounts', 'magasins'));
    }

    public function store(StoreJournalEntryRequest $request, CreateJournalEntry $action)
    {
        $entry = $action->execute($request->validated());

        return redirect()->route('accounting.journal.show', $entry)
            ->with('success', 'Écriture comptable créée avec succès.');
    }

    public function show(JournalEntry $entry)
    {
        $this->authorize('view', $entry);

        $entry->load(['user', 'magasin', 'lines.account', 'validator']);

        return view('accounting.journal.show', compact('entry'));
    }

    public function edit(JournalEntry $entry)
    {
        $this->authorize('update', $entry);

        $accounts = Account::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->get()
            ->groupBy('type');
        
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('accounting.journal.edit', compact('entry', 'accounts', 'magasins'));
    }

    public function update(StoreJournalEntryRequest $request, JournalEntry $entry, CreateJournalEntry $action)
    {
        $this->authorize('update', $entry);

        $action->update($entry, $request->validated());

        return redirect()->route('accounting.journal.show', $entry)
            ->with('success', 'Écriture comptable mise à jour avec succès.');
    }

    public function destroy(JournalEntry $entry, DeleteJournalEntry $action)
    {
        $this->authorize('delete', $entry);

        $action->execute($entry);

        return redirect()->route('accounting.journal.index')
            ->with('success', 'Écriture comptable supprimée avec succès.');
    }

    // ✅ CORRECTION ICI : validate → validateEntry (pour éviter le conflit avec Laravel)
    public function validateEntry(JournalEntry $entry, ValidateJournalEntry $action)
    {
        $this->authorize('validate', $entry);

        $action->execute($entry);

        return redirect()->route('accounting.journal.show', $entry)
            ->with('success', 'Écriture comptable validée avec succès.');
    }
}