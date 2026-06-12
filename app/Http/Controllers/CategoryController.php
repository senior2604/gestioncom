<?php
// app/Http/Controllers/CategoryController.php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Afficher la liste des catégories
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        
        $query = Category::where('entity_id', auth()->user()->entity_id);

        // Filtre recherche
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('code', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        // Filtre statut
        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $categories = $query->withCount('products')->latest()->paginate(20)->withQueryString();

        return view('categories.index', compact('categories', 'filters'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:100',
                'unique:categories,name,NULL,id,entity_id,' . auth()->user()->entity_id
            ],
            'code' => [
                'nullable', 
                'string', 
                'max:50',
                'unique:categories,code,NULL,id,entity_id,' . auth()->user()->entity_id
            ],
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Ce nom de catégorie existe déjà.',
            'code.unique' => 'Ce code de catégorie existe déjà.',
            'color.regex' => 'La couleur doit être au format hexadécimal (ex: #3b82f6).',
        ]);

        $validated['entity_id'] = auth()->user()->entity_id;
        $validated['color'] = $validated['color'] ?? '#3b82f6';
        $validated['is_active'] = $validated['is_active'] ?? true;

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Afficher les détails d'une catégorie
     */
    public function show(Category $category)
    {
        $this->authorize('view', $category);
        
        $category->load(['products' => function($q) {
            $q->with('magasin')->latest()->take(20);
        }]);

        $stats = [
            'total_products' => $category->products()->count(),
            'active_products' => $category->products()->where('is_active', true)->count(),
            'stock_value' => $category->products()->sum(\DB::raw('stock_qty * purchase_price')),
            'low_stock' => $category->products()->whereColumn('stock_qty', '<=', 'min_stock')->count(),
        ];

        return view('categories.show', compact('category', 'stats'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Category $category)
    {
        $this->authorize('update', $category);
        return view('categories.edit', compact('category'));
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);
        
        $validated = $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:100',
                'unique:categories,name,' . $category->id . ',id,entity_id,' . auth()->user()->entity_id
            ],
            'code' => [
                'nullable', 
                'string', 
                'max:50',
                'unique:categories,code,' . $category->id . ',id,entity_id,' . auth()->user()->entity_id
            ],
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Ce nom de catégorie existe déjà.',
            'code.unique' => 'Ce code de catégorie existe déjà.',
            'color.regex' => 'La couleur doit être au format hexadécimal (ex: #3b82f6).',
        ]);

        $validated['color'] = $validated['color'] ?? '#3b82f6';

        $category->update($validated);

        return redirect()->route('categories.show', $category)
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Supprimer une catégorie
     */
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        
        // Vérifier qu'il n'y a pas de produits associés
        if ($category->products()->count() > 0) {
            return back()->withErrors([
                'destroy' => 'Impossible de supprimer : cette catégorie contient ' . $category->products()->count() . ' produit(s).'
            ]);
        }
        
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}