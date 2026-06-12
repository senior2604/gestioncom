<?php
// app/Http/Controllers/MagasinController.php

namespace App\Http\Controllers;

use App\Models\Magasin;
use App\Http\Requests\StoreMagasinRequest;
use App\Http\Requests\UpdateMagasinRequest;
use App\Actions\Stock\CreateMagasin;
use App\Actions\Stock\UpdateMagasin;
use App\Actions\Stock\DeleteMagasin;
use Illuminate\Http\Request;

class MagasinController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'type']);
        
        $query = Magasin::where('entity_id', auth()->user()->entity_id);

        // Filtres
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('code', 'like', "%{$filters['search']}%")
                  ->orWhere('address', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['type'] ?? null) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $magasins = $query->with('parent')->orderBy('type')->orderBy('name')->paginate(20)->withQueryString();

        return view('magasins.index', compact('magasins', 'filters'));
    }

    public function create()
    {
        $this->authorize('create', Magasin::class);
        
        // Récupérer tous les magasins de l'entité (pour la liste des parents)
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->whereIn('type', ['entrepot', 'magasin'])
            ->orderBy('name')
            ->get();

        return view('magasins.create', compact('magasins'));
    }

    public function store(StoreMagasinRequest $request, CreateMagasin $action)
    {
        $this->authorize('create', Magasin::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'code' => 'required|string|max:50|unique:magasins,code',
            'type' => 'required|in:entrepot,magasin,pdv',
            'parent_id' => 'nullable|exists:magasins,id',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:200',
            'is_active' => 'boolean',
        ]);

        // Validation personnalisée : PDV doit avoir un parent
        if ($validated['type'] === 'pdv' && empty($validated['parent_id'])) {
            return back()->withErrors(['parent_id' => 'Un point de vente doit avoir un magasin parent.'])->withInput();
        }

        $magasin = $action->execute($validated);

        return redirect()->route('magasins.show', $magasin)
            ->with('success', 'Structure créée avec succès.');
    }

    public function show(Magasin $magasin)
    {
        $this->authorize('view', $magasin);

        $magasin->load(['parent', 'children', 'products' => function($q) {
            $q->with('category')->latest()->take(10);
        }]);

        // Statistiques du magasin
        $stats = [
            'total_products' => $magasin->products()->count(),
            'total_stock_value' => $magasin->products()->sum(\DB::raw('stock_qty * purchase_price')),
            'low_stock_count' => $magasin->products()->whereColumn('stock_qty', '<=', 'min_stock')->count(),
            'children_count' => $magasin->children()->count(),
        ];

        return view('magasins.show', compact('magasin', 'stats'));
    }

    public function edit(Magasin $magasin)
    {
        $this->authorize('update', $magasin);
        
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->where('id', '!=', $magasin->id)
            ->whereIn('type', ['entrepot', 'magasin'])
            ->orderBy('name')
            ->get();

        return view('magasins.edit', compact('magasin', 'magasins'));
    }

    public function update(UpdateMagasinRequest $request, Magasin $magasin, UpdateMagasin $action)
    {
        $this->authorize('update', $magasin);
        
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'code' => 'required|string|max:50|unique:magasins,code,' . $magasin->id,
            'type' => 'required|in:entrepot,magasin,pdv',
            'parent_id' => 'nullable|exists:magasins,id',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:200',
            'is_active' => 'boolean',
        ]);

        // Validation personnalisée : PDV doit avoir un parent
        if ($validated['type'] === 'pdv' && empty($validated['parent_id'])) {
            return back()->withErrors(['parent_id' => 'Un point de vente doit avoir un magasin parent.'])->withInput();
        }

        $action->execute($magasin, $validated);

        return redirect()->route('magasins.show', $magasin)
            ->with('success', 'Structure mise à jour avec succès.');
    }

    public function destroy(Magasin $magasin, DeleteMagasin $action)
    {
        $this->authorize('delete', $magasin);

        // Vérifier qu'il n'a pas d'enfants
        if ($magasin->children()->count() > 0) {
            return back()->withErrors(['destroy' => 'Impossible de supprimer : ce magasin a des points de vente rattachés.']);
        }

        $action->execute($magasin);

        return redirect()->route('magasins.index')
            ->with('success', 'Structure supprimée avec succès.');
    }
}