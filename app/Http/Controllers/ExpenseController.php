<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpenseSetting;
use App\Models\ExpenseAuditLog;
use App\Models\Magasin;
use App\Models\CashBalance; // ✅ Si tu as un modèle pour le solde de caisse
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ExpenseController extends Controller
{
    /**
     * 📋 Liste des dépenses (filtrée par rôle)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $entityId = $user->entity_id;
        
        // Base query avec isolation entité
        $query = Expense::with(['category', 'createdBy', 'approvedBy', 'magasin'])
            ->where('entity_id', $entityId)
            ->whereNull('expenses.deleted_at');
        
        // 🔐 Filtrage par rôle
        if ($user->isCashier() || $user->isSeller()) {
            // Caissier : voit seulement SES dépenses dans SON magasin
            $query->where('created_by', $user->id)
                  ->where('magasin_id', $user->magasin_id);
        } elseif ($user->isStockManager()) {
            // Responsable : voit toutes les dépenses de SON magasin
            $query->where('magasin_id', $user->magasin_id);
        }
        // Comptable/Admin : voit tout (pas de filtre supplémentaire)
        
        // 🎛️ Filtres optionnels
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('expense_date', [$request->start_date, $request->end_date]);
        }
        
        // Tri : urgentes d'abord, puis par date
        $query->orderByRaw("FIELD(priority, 'urgent', 'normal')")
              ->orderBy('expense_date', 'desc');
        
        $expenses = $query->paginate(20);
        
        // Catégories pour le filtre (seulement celles de l'entité)
        $categories = ExpenseCategory::active($entityId)->orderBy('name')->get();
        
        return view('expenses.index', compact('expenses', 'categories'));
    }

    /**
     * 🛒 Formulaire de création
     */
    public function create()
    {
        $user = auth()->user();
        
        // 🔐 Vérification permission
        if (!Gate::allows('create', Expense::class)) {
            abort(403, 'Vous ne pouvez pas créer de dépenses.');
        }
        
        // Catégories disponibles
        $categories = ExpenseCategory::active($user->entity_id)->orderBy('name')->get();
        
        // Paramètres urgents pour info utilisateur
        $settings = ExpenseSetting::getOrCreateForEntity($user->entity_id);
        
        return view('expenses.create', compact('categories', 'settings'));
    }

    /**
     * 💾 Enregistrement d'une nouvelle dépense
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // 🔐 Vérification permission
        if (!Gate::allows('create', Expense::class)) {
            abort(403, 'Vous ne pouvez pas créer de dépenses.');
        }
        
        // Validation des champs
        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01|max:999999999.99',
            'description' => 'required|string|max:255',
            'priority' => 'required|in:normal,urgent',
            'urgency_reason' => 'required_if:priority,urgent|string|max:100',
            'payment_method' => 'required|in:cash,mobile_money,card,bank_transfer',
            'expense_date' => 'required|date|before_or_equal:today',
        ]);
        
        $magasinId = $user->magasin_id;
        $entityId = $user->entity_id;
        $isUrgent = $validated['priority'] === 'urgent';
        
        // 🔴 Si urgent : vérifier les plafonds AVANT de créer
        if ($isUrgent) {
            $settings = ExpenseSetting::getOrCreateForEntity($entityId);
            $validation = $settings->validateUrgentExpense($validated['amount'], $user->id, $validated['expense_date']);
            
            if (!$validation['valid']) {
                return back()->withErrors(['amount' => $validation['reason']])->withInput();
            }
        }
        
        // 🔄 Transaction DB : création dépense + déduction caisse (si urgent)
        DB::beginTransaction();
        
        try {
            // 1️⃣ Créer la dépense
            $expense = Expense::create([
                'entity_id' => $entityId,
                'magasin_id' => $magasinId,
                'created_by' => $user->id,
                'expense_category_id' => $validated['expense_category_id'],
                'reference' => Expense::generateReference($entityId),
                'amount' => $validated['amount'],
                'description' => $validated['description'],
                'priority' => $validated['priority'],
                'urgency_reason' => $isUrgent ? $validated['urgency_reason'] : null,
                'status' => $isUrgent ? Expense::STATUS_PENDING_RETROACTIVE : Expense::STATUS_PENDING,
                'payment_method' => $validated['payment_method'],
                'expense_date' => $validated['expense_date'],
            ]);
            
            // 2️⃣ Si urgent → déduire IMMÉDIATEMENT de la caisse du caissier
            if ($isUrgent) {
                // ✅ Option A : Si tu as un modèle CashBalance
                if (class_exists('App\Models\CashBalance')) {
                    $cash = CashBalance::where('user_id', $user->id)
                                        ->where('magasin_id', $magasinId)
                                        ->lockForUpdate()
                                        ->first();
                    
                    if (!$cash || $cash->balance < $validated['amount']) {
                        throw new \Exception('Solde de caisse insuffisant pour cette dépense urgente.');
                    }
                    
                    $cash->decrement('balance', $validated['amount']);
                }
                // ✅ Option B : Si tu gères le solde dans User
                // $user->decrement('cash_balance', $validated['amount']);
            }
            
            // 3️⃣ Audit log : création
            ExpenseAuditLog::log(
                $expense->id,
                $user->id,
                'created',
                null,
                $expense->getAttributes(),
                $isUrgent ? 'Dépense urgente - déduction caisse immédiate' : null
            );
            
            DB::commit();
            
            // Redirection selon rôle
            if ($user->isAccountant()) {
                return redirect()->route('expenses.index')
                    ->with('success', '✅ Dépense créée et en attente de validation.');
            } else {
                return redirect()->route('expenses.index')
                    ->with('success', $isUrgent 
                        ? '✅ Dépense urgente enregistrée (montant déduit de la caisse).' 
                        : '✅ Dépense créée et en attente de validation.');
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Expense creation failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'amount' => $validated['amount'],
                'priority' => $validated['priority'],
            ]);
            
            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * 👁️ Voir le détail d'une dépense
     */
    public function show(Expense $expense)
    {
        // 🔐 Vérification permission
        if (!Gate::allows('view', $expense)) {
            abort(403, 'Vous ne pouvez pas voir cette dépense.');
        }
        
        // Charger les relations + audit logs
        $expense->load(['category', 'createdBy', 'approvedBy', 'magasin']);
        $auditLogs = ExpenseAuditLog::forExpense($expense->id)->get();
        
        return view('expenses.show', compact('expense', 'auditLogs'));
    }

    /**
     * ✅ Valider une dépense (Comptable uniquement)
     */
    public function approve(Request $request, Expense $expense)
    {
        // 🔐 Vérification permission : SEUL le comptable peut approuver
        if (!Gate::allows('approve', $expense)) {
            abort(403, 'Seul le comptable peut valider les dépenses.');
        }
        
        // Ne pas valider une dépense déjà traitée
        if (!$expense->isPending()) {
            return back()->withErrors(['error' => 'Cette dépense a déjà été traitée.']);
        }
        
        DB::beginTransaction();
        
        try {
            // 1️⃣ Approuver la dépense
            $oldValues = $expense->getAttributes();
            $expense->approve(auth()->id());
            
            // 2️⃣ Si c'était une urgente retroactive → maintenant on peut générer l'écriture compta
            if ($expense->isUrgent() && $expense->status === Expense::STATUS_APPROVED) {
                // ✅ Hook pour AccountingService (à implémenter plus tard)
                // if (class_exists('App\Services\AccountingService')) {
                //     $accounting = new \App\Services\AccountingService();
                //     $entryId = $accounting->recordExpense($expense);
                //     $expense->markAsRecorded($entryId);
                // }
            }
            
            // 3️⃣ Audit log
            ExpenseAuditLog::log(
                $expense->id,
                auth()->id(),
                'approved',
                $oldValues,
                $expense->getAttributes(),
                $request->comment ?? null
            );
            
            DB::commit();
            
            return back()->with('success', '✅ Dépense validée avec succès.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Expense approval failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors de la validation : ' . $e->getMessage()]);
        }
    }

    /**
     * ❌ Rejeter une dépense (Comptable uniquement)
     */
    public function reject(Request $request, Expense $expense)
    {
        // 🔐 Vérification permission
        if (!Gate::allows('reject', $expense)) {
            abort(403, 'Seul le comptable peut rejeter les dépenses.');
        }
        
        // Validation du motif de refus
        $validated = $request->validate([
            'rejected_reason' => 'required|string|max:500',
        ]);
        
        // Ne pas rejeter une dépense déjà traitée
        if (!$expense->isPending()) {
            return back()->withErrors(['error' => 'Cette dépense a déjà été traitée.']);
        }
        
        DB::beginTransaction();
        
        try {
            $oldValues = $expense->getAttributes();
            
            // 1️⃣ Rejeter la dépense
            $expense->reject($validated['rejected_reason'], auth()->id());
            
            // 2️⃣ Si c'était une urgente → le caissier doit rembourser (optionnel selon ta règle métier)
            if ($expense->isUrgent()) {
                // ✅ Option : débiter le caissier ou marquer comme "à rembourser"
                // Pour l'instant, on laisse en rejected et on notifie le caissier
                // Tu pourras ajouter ici la logique de remboursement si besoin
            }
            
            // 3️⃣ Audit log
            ExpenseAuditLog::log(
                $expense->id,
                auth()->id(),
                'rejected',
                $oldValues,
                $expense->getAttributes(),
                $validated['rejected_reason']
            );
            
            DB::commit();
            
            return back()->with('success', '❌ Dépense rejetée. Le créateur a été notifié.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Expense rejection failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors du refus : ' . $e->getMessage()]);
        }
    }

    /**
     * 🗑️ Supprimer une dépense (seulement si pending + créateur)
     */
    public function destroy(Expense $expense)
    {
        // 🔐 Vérification permission
        if (!Gate::allows('delete', $expense)) {
            abort(403, 'Vous ne pouvez pas supprimer cette dépense.');
        }
        
        // Ne supprimer que si encore en pending
        if (!$expense->isPending()) {
            return back()->withErrors(['error' => 'Impossible de supprimer une dépense déjà traitée.']);
        }
        
        // Si c'était une urgente → remettre l'argent dans la caisse
        if ($expense->isUrgent()) {
            // ✅ Option A : Si tu as CashBalance
            if (class_exists('App\Models\CashBalance')) {
                $cash = CashBalance::where('user_id', $expense->created_by)
                                    ->where('magasin_id', $expense->magasin_id)
                                    ->lockForUpdate()
                                    ->first();
                if ($cash) {
                    $cash->increment('balance', $expense->amount);
                }
            }
            // ✅ Option B : Si solde dans User
            // $expense->createdBy->increment('cash_balance', $expense->amount);
        }
        
        // Soft delete + audit
        $oldValues = $expense->getAttributes();
        $expense->delete();
        
        ExpenseAuditLog::log(
            $expense->id,
            auth()->id(),
            'deleted',
            $oldValues,
            null,
            'Suppression par le créateur'
        );
        
        return redirect()->route('expenses.index')
            ->with('success', '🗑️ Dépense supprimée.');
    }
}