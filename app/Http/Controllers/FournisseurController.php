<?php
// app/Http/Controllers/FournisseurController.php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Http\Requests\StoreFournisseurRequest;
use App\Http\Requests\UpdateFournisseurRequest;
use App\Actions\Purchases\CreateFournisseur;
use App\Actions\Purchases\UpdateFournisseur;
use App\Actions\Purchases\DeleteFournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category', 'payment_conditions', 'status']);
        
        $query = Fournisseur::where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 6.1)
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%")
                  ->orWhere('phone', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['category'] ?? null) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $fournisseurs = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = ['vip', 'regular', 'occasional'];

        return view('purchases.suppliers.index', compact('fournisseurs', 'categories', 'filters'));
    }

    public function create()
    {
        $categories = ['vip', 'regular', 'occasional'];
        $paymentConditions = ['30 jours', '60 jours', '90 jours', 'Comptant', '50% à la commande'];

        return view('purchases.suppliers.create', compact('categories', 'paymentConditions'));
    }

    public function store(StoreFournisseurRequest $request, CreateFournisseur $action)
    {
        $fournisseur = $action->execute($request->validated());

        return redirect()->route('fournisseurs.show', $fournisseur)
            ->with('success', 'Fournisseur créé avec succès.');
    }

    public function show(Fournisseur $fournisseur)
    {
        $this->authorize('view', $fournisseur);

        $stats = [
            'total_orders' => $fournisseur->order_count,
            'total_spent' => $fournisseur->total_orders,
            'last_order' => $fournisseur->last_order_date,
            'rating' => $fournisseur->rating,
        ];

        return view('purchases.suppliers.show', compact('fournisseur', 'stats'));
    }

    public function edit(Fournisseur $fournisseur)
    {
        $this->authorize('update', $fournisseur);

        $categories = ['vip', 'regular', 'occasional'];
        $paymentConditions = ['30 jours', '60 jours', '90 jours', 'Comptant', '50% à la commande'];

        return view('purchases.suppliers.edit', compact('fournisseur', 'categories', 'paymentConditions'));
    }

    public function update(UpdateFournisseurRequest $request, Fournisseur $fournisseur, UpdateFournisseur $action)
    {
        $this->authorize('update', $fournisseur);

        $action->execute($fournisseur, $request->validated());

        return redirect()->route('fournisseurs.show', $fournisseur)
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    public function destroy(Fournisseur $fournisseur, DeleteFournisseur $action)
    {
        $this->authorize('delete', $fournisseur);

        $action->execute($fournisseur);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }
}