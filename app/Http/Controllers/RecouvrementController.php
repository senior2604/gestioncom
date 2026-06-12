<?php
namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\CollectionAction;
use App\Models\Client;
use App\Models\User;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecouvrementController extends Controller
{
    // 1️⃣ LISTE DES CRÉANCES (Filtrée par rôle) — VERSION OPTIMISÉE
    public function index(Request $request)
    {
        $user = auth()->user();
        $entityId = $user->entity_id;

        // 🔐 FILTRAGE PAR RÔLE — On construit la query de base SANS relations lourdes
        $baseQuery = Receivable::where('entity_id', $entityId);

        if ($user->isCashier() || $user->isSeller()) {
            $baseQuery->where('magasin_id', $user->magasin_id ?? 0);
        }

        // 🎛️ Filtres optionnels — appliqués à la base query
        if ($request->filled('status')) $baseQuery->where('status', $request->status);
        if ($request->filled('aging')) $baseQuery->where('aging', $request->aging);
        if ($request->filled('client_id')) $baseQuery->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $baseQuery->whereHas('client', fn($q) => $q->where('name', 'LIKE', "%{$request->search}%"));
        }

        // 📊 STATS — Requêtes SIMPLES et INDÉPENDANTES (pas de clone de query complexe)
        $stats = [
            'total_due' => Receivable::where('entity_id', $entityId)
                ->when($user->isCashier() || $user->isSeller(), fn($q) => $q->where('magasin_id', $user->magasin_id))
                ->where('status', '!=', 'paid')
                ->sum('remaining_amount') ?? 0,
                
            'critical' => Receivable::where('entity_id', $entityId)
                ->when($user->isCashier() || $user->isSeller(), fn($q) => $q->where('magasin_id', $user->magasin_id))
                ->where('aging', '90+')
                ->count(),
                
            'promised' => Receivable::where('entity_id', $entityId)
                ->when($user->isCashier() || $user->isSeller(), fn($q) => $q->where('magasin_id', $user->magasin_id))
                ->where('status', 'promised')
                ->count(),
                
            'pending' => Receivable::where('entity_id', $entityId)
                ->when($user->isCashier() || $user->isSeller(), fn($q) => $q->where('magasin_id', $user->magasin_id))
                ->where('status', 'pending')
                ->count(),
        ];

        // 📋 LISTE — On ajoute les relations SEULEMENT pour l'affichage, avec simplePaginate
        $receivables = (clone $baseQuery)
            ->with(['client:id,name', 'assignedUser:id,name', 'magasin:id,name'])
            ->latest('due_date')
            ->simplePaginate(20);

        // 👥 Clients pour le filtre dropdown
        $clients = Client::where('entity_id', $entityId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // 👥 Users pour l'assignation (Admin/Comptable uniquement)
        $users = collect();
        if ($user->isAdmin() || $user->isAccountant()) {
            $users = User::where('entity_id', $entityId)
                ->whereIn('role', ['admin', 'accountant', 'cashier'])
                ->select('id', 'name', 'role')
                ->get();
        }

        return view('recouvrement.index', compact('receivables', 'stats', 'clients', 'users'));
    }

    // ✅ 2️⃣ FORMULAIRE DE CRÉATION MANUELLE (Admin/Comptable uniquement)
    public function create()
    {
        $user = auth()->user();
        
        // 🔐 Vérification des permissions
        if (!($user->isAdmin() || $user->isAccountant())) {
            abort(403, 'Accès réservé aux administrateurs et comptables.');
        }
        
        $entityId = $user->entity_id;
        
        // Charger les clients et magasins pour les dropdowns
        $clients = Client::where('entity_id', $entityId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
            
        $magasins = Magasin::where('entity_id', $entityId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        // Users pour l'assignation (optionnelle)
        $assignedUsers = User::where('entity_id', $entityId)
            ->whereIn('role', ['admin', 'accountant', 'cashier', 'seller'])
            ->orderBy('name')
            ->get();
        
        return view('recouvrement.create', compact('clients', 'magasins', 'assignedUsers'));
    }

    // ✅ 3️⃣ ENREGISTREMENT D'UNE CRÉANCE MANUELLE (Admin/Comptable uniquement)
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // 🔐 Vérification des permissions
        if (!($user->isAdmin() || $user->isAccountant())) {
            abort(403, 'Accès réservé aux administrateurs et comptables.');
        }
        
        $entityId = $user->entity_id;
        
        // ✅ Validation stricte
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'magasin_id' => 'nullable|exists:magasins,id',
            'amount' => 'required|numeric|min:1|max:999999999.99',
            'due_date' => 'required|date|after_or_equal:today',
            'description' => 'required|string|max:500',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        DB::beginTransaction();
        try {
            // ✅ Créer la créance
            $receivable = Receivable::create([
                'entity_id' => $entityId,
                'magasin_id' => $validated['magasin_id'] ?? $user->magasin_id,
                'client_id' => $validated['client_id'],
                'sale_id' => null, // Pas de vente liée (création manuelle)
                'assigned_to' => $validated['assigned_to'] ?? $user->id,
                'original_amount' => $validated['amount'],
                'paid_amount' => 0,
                'remaining_amount' => $validated['amount'],
                'due_date' => $validated['due_date'],
                'created_at_date' => now(),
                'aging' => '0-30', // Par défaut, sera recalculé automatiquement
                'status' => 'pending',
                'notes' => $validated['notes'] ?? "Créée manuellement par {$user->name}: " . $validated['description'],
            ]);
            
            // ✅ Logger l'action de création
            CollectionAction::create([
                'receivable_id' => $receivable->id,
                'user_id' => $user->id,
                'type' => 'note',
                'amount' => 0,
                'description' => 'Créance créée manuellement: ' . $validated['description'],
            ]);
            
            DB::commit();
            
            return redirect()->route('recouvrement.show', $receivable)
                ->with('success', "✅ Créance #{$receivable->id} créée avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

    // 4️⃣ DÉTAIL D'UNE CRÉANCE
    public function show(Receivable $receivable)
    {
        $user = auth()->user();
        
        // 🔐 Vérification d'accès
        if ($user->isCashier() && $receivable->magasin_id != $user->magasin_id) {
            abort(403, 'Accès non autorisé à cette créance.');
        }

        // Charge seulement ce qui est nécessaire pour la vue
        $receivable->load([
            'client:id,name,phone,email', 
            'assignedUser:id,name', 
            'actions.user:id,name'
        ]);
        
        return view('recouvrement.show', compact('receivable'));
    }

    // 5️⃣ ENCAISSER UN PAIEMENT 💰
    public function storePayment(Request $request, Receivable $receivable)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $receivable->remaining_amount,
            'description' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $amount = (float) $request->amount;

        DB::beginTransaction();
        try {
            // 1. Mettre à jour la créance
            $receivable->increment('paid_amount', $amount);
            $receivable->save(); // Le "booted" recalcule remaining_amount et status

            // 2. Logger l'action
            CollectionAction::create([
                'receivable_id' => $receivable->id,
                'user_id' => $user->id,
                'type' => 'payment',
                'amount' => $amount,
                'description' => $request->description ?? 'Paiement enregistré',
            ]);

            DB::commit();
            return back()->with('success', "✅ Paiement de " . number_format($amount, 0, ',', ' ') . " FCFA enregistré.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "❌ Erreur: " . $e->getMessage())->withInput();
        }
    }

    // 6️⃣ NOTER UNE ACTION (Relance, promesse, visite) 📞
    public function storeAction(Request $request, Receivable $receivable)
    {
        $request->validate([
            'type' => 'required|in:call,sms,email,visit,note,promise',
            'description' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();

        CollectionAction::create([
            'receivable_id' => $receivable->id,
            'user_id' => $user->id,
            'type' => $request->type,
            'amount' => 0,
            'description' => $request->description,
        ]);

        // Si c'est une promesse, on change le statut
        if ($request->type === 'promise') {
            $receivable->status = 'promised';
            $receivable->save();
        }

        return back()->with('success', "✅ Action enregistrée.");
    }

    // 7️⃣ ASSIGNER UN RESPONSABLE (Admin/Comptable uniquement) 👥
    public function assign(Request $request, Receivable $receivable)
    {
        $request->validate(['assigned_to' => 'required|exists:users,id']);
        
        if (!auth()->user()->isAdmin() && !auth()->user()->isAccountant()) {
            abort(403);
        }

        $old = $receivable->assigned_to;
        $receivable->update(['assigned_to' => $request->assigned_to]);
        
        CollectionAction::create([
            'receivable_id' => $receivable->id,
            'user_id' => auth()->id(),
            'type' => 'note',
            'description' => 'Assigné à ' . User::find($request->assigned_to)?->name . ' (était: ' . User::find($old)?->name . ')',
        ]);

        return back()->with('success', "✅ Créance réassignée.");
    }

    // 8️⃣ ANNULER UNE CRÉANCE (Admin uniquement) 🗑️
    public function cancel(Request $request, Receivable $receivable)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        
        $request->validate(['reason' => 'required|string|max:255']);
        
        $receivable->update([
            'status' => 'cancelled',
            'notes' => ($receivable->notes ?? '') . "\n[Annulé: " . $request->reason . "]",
        ]);

        CollectionAction::create([
            'receivable_id' => $receivable->id,
            'user_id' => auth()->id(),
            'type' => 'note',
            'description' => 'Créance annulée: ' . $request->reason,
        ]);

        return back()->with('success', "✅ Créance annulée.");
    }

    // ✅ 9️⃣ FORMULAIRE D'ÉDITION LIMITÉ (Admin/Comptable uniquement)
    public function edit(Receivable $receivable)
    {
        $user = auth()->user();
        
        // 🔐 Vérification des permissions
        if (!($user->isAdmin() || $user->isAccountant())) {
            abort(403, 'Accès réservé aux administrateurs et comptables.');
        }
        
        $entityId = $user->entity_id;
        
        // Charger les données pour les dropdowns
        $magasins = Magasin::where('entity_id', $entityId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
            
        $assignedUsers = User::where('entity_id', $entityId)
            ->whereIn('role', ['admin', 'accountant', 'cashier', 'seller'])
            ->orderBy('name')
            ->get();
        
        return view('recouvrement.edit', compact('receivable', 'magasins', 'assignedUsers'));
    }

    // ✅ 🔟 MISE À JOUR LIMITÉE (Admin/Comptable uniquement)
    public function update(Request $request, Receivable $receivable)
    {
        $user = auth()->user();
        
        // 🔐 Vérification des permissions
        if (!($user->isAdmin() || $user->isAccountant())) {
            abort(403, 'Accès réservé aux administrateurs et comptables.');
        }
        
        // ✅ Validation stricte sur les 3 champs modifiables UNIQUEMENT
        $validated = $request->validate([
            'due_date'    => 'required|date|after_or_equal:today',
            'notes'       => 'nullable|string|max:1000',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        DB::beginTransaction();
        try {
            // 🔍 Préparer le log des changements pour traçabilité
            $changes = [];
            
            // Vérifier changement de date d'échéance
            if ($receivable->due_date->format('Y-m-d') !== $validated['due_date']) {
                $changes['due_date'] = [
                    'ancien' => $receivable->due_date->format('d/m/Y'),
                    'nouveau' => Carbon::parse($validated['due_date'])->format('d/m/Y')
                ];
            }
            
            // Vérifier changement de responsable
            if ($receivable->assigned_to != $validated['assigned_to']) {
                $oldName = \App\Models\User::find($receivable->assigned_to)?->name ?? 'Non assigné';
                $newName = $validated['assigned_to'] ? \App\Models\User::find($validated['assigned_to'])?->name : 'Non assigné';
                $changes['assigned_to'] = ['ancien' => $oldName, 'nouveau' => $newName];
            }
            
            // ✅ Appliquer les mises à jour autorisées uniquement
            $receivable->update([
                'due_date'    => $validated['due_date'],
                'notes'       => $validated['notes'] ?? $receivable->notes,
                'assigned_to' => $validated['assigned_to'],
            ]);
            
            // 📝 Logger les modifications dans l'historique
            if (!empty($changes)) {
                CollectionAction::create([
                    'receivable_id' => $receivable->id,
                    'user_id' => $user->id,
                    'type' => 'note',
                    'amount' => 0,
                    'description' => 'Modification : ' . json_encode($changes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('recouvrement.show', $receivable)
                ->with('success', "✅ Créance #{$receivable->id} mise à jour avec succès.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }
}