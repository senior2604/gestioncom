<?php
// app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Liste des produits — MIS À JOUR: $currentMagasinId ne peut plus être null
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = $request->only(['search', 'category_id', 'magasin_id', 'stock_filter']);

        // ✅ CORRECTION CRITIQUE: $currentMagasinId ne peut plus être null
        // Fallback: filtre → magasin utilisateur → premier magasin actif de l'entité
        $currentMagasinId = $filters['magasin_id'] 
            ?? $user->magasin_id 
            ?? Magasin::where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->value('id');

        $query = Product::where('entity_id', $user->entity_id)->where('is_active', true);

        // ✅ FILTRAGE STRICT : Caissier/Stock Manager ne voient QUE leur magasin (via la pivot)
        if ($user->isCashier() || $user->isStockManager()) {
            $query->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
        }

        // Filtre recherche texte
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('reference', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('barcode', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Filtre catégorie
        if ($filters['category_id'] ?? null) {
            $query->where('category_id', $filters['category_id']);
        }

        // ✅ Filtre magasin — CORRECTION : utiliser whereHas avec la relation Many-to-Many
        if ($filters['magasin_id'] ?? null) {
            $query->whereHas('magasins', function($q) use ($filters) {
                $q->where('magasin_id', $filters['magasin_id']);
            });
        }

        // ✅ Filtre stock — CORRECTION : filtrer via la table pivot product_magasin
        if (($filters['stock_filter'] ?? null) === 'low') {
            $query->whereHas('magasins', function($q) use ($currentMagasinId) {
                $q->where('magasin_id', $currentMagasinId)
                  ->whereColumn('product_magasin.stock', '<=', 'products.min_stock')
                  ->where('product_magasin.stock', '>', 0);
            });
        } elseif (($filters['stock_filter'] ?? null) === 'out') {
            $query->whereHas('magasins', function($q) use ($currentMagasinId) {
                $q->where('magasin_id', $currentMagasinId)
                  ->where('product_magasin.stock', '<=', 0);
            });
        } elseif (($filters['stock_filter'] ?? null) === 'in_stock') {
            $query->whereHas('magasins', function($q) use ($currentMagasinId) {
                $q->where('magasin_id', $currentMagasinId)
                  ->where('product_magasin.stock', '>', 0);
            });
        }

        // ✅ Charger la relation 'magasins' avec la pivot pour accéder au stock par magasin
        $products = $query->with(['category', 'magasins' => function($q) use ($currentMagasinId) {
            if ($currentMagasinId) {
                $q->where('magasin_id', $currentMagasinId);
            }
        }])->latest()->paginate(20)->withQueryString();
        
        $categories = Category::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();
        $magasins = Magasin::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();

        // ✅ STATS POUR LA VUE — CORRECTION : calculer via la pivot pour le stock par magasin
        $lowStockQuery = Product::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->whereHas('magasins', function($q) use ($currentMagasinId) {
                $q->where('magasin_id', $currentMagasinId)
                  ->whereColumn('product_magasin.stock', '<=', 'products.min_stock')
                  ->where('product_magasin.stock', '>', 0);
            });
            
        $totalQuery = Product::where('entity_id', $user->entity_id)->where('is_active', true);
        $valueQuery = Product::where('entity_id', $user->entity_id)->where('is_active', true);

        // Filtrage par rôle pour les stats
        if ($user->isCashier() || $user->isStockManager()) {
            $lowStockQuery->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
            $totalQuery->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
            $valueQuery->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
        }

        $lowStockCount = $lowStockQuery->count();
        $totalProducts = $totalQuery->count();
        
        // ✅ Valeur du stock : calculer via la pivot (stock * purchase_price)
        $totalValue = $valueQuery->join('product_magasin', 'products.id', '=', 'product_magasin.product_id')
            ->where('product_magasin.magasin_id', $currentMagasinId ?? $user->magasin_id)
            ->sum(DB::raw('product_magasin.stock * products.purchase_price'));

        return view('products.index', compact(
            'products',
            'categories',
            'magasins',
            'filters',
            'lowStockCount',
            'totalProducts',
            'totalValue',
            'currentMagasinId'  // ✅ PASSER À LA VUE pour les calculs frontend
        ));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $user = auth()->user();

        // ✅ Vérification permission
        if (!$user->canCreateProduct()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des produits.');
        }

        $categories = Category::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();
        
        // Magasins : Admin/Stock Manager voient tous, autres voient seulement le leur
        if ($user->isAdmin() || $user->isStockManager()) {
            $magasins = Magasin::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();
        } else {
            $magasins = Magasin::where('entity_id', $user->entity_id)
                ->where('id', $user->magasin_id)
                ->where('is_active', true)
                ->get();
        }

        $defaultMagasin = $user->magasin_id;

        return view('products.create', compact('categories', 'magasins', 'defaultMagasin'));
    }

    /**
     * Enregistrer un nouveau produit
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->canCreateProduct()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des produits.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'reference' => 'required|string|max:50|unique:products,reference,NULL,id,entity_id,' . $user->entity_id,
            'category_id' => 'nullable|exists:categories,id',
            'magasin_id' => 'required|exists:magasins,id',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price_gros' => 'required|numeric|min:0',
            'sale_price_detail' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'barcode' => 'nullable|string|max:100|unique:products,barcode,NULL,id,entity_id,' . $user->entity_id,
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom du produit est obligatoire.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà dans votre entité.',
            'magasin_id.required' => 'Le magasin est obligatoire.',
            'purchase_price.required' => 'Le prix d\'achat est obligatoire.',
            'sale_price_gros.required' => 'Le prix de vente gros est obligatoire.',
            'sale_price_detail.required' => 'Le prix de vente détail est obligatoire.',
            'stock_qty.required' => 'La quantité en stock est obligatoire.',
            'min_stock.required' => 'Le seuil minimum est obligatoire.',
            'unit.required' => 'L\'unité de mesure est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'Formats acceptés : jpg, jpeg, png, gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);

        // ✅ Sécurité supplémentaire : Caissier ne peut PAS créer
        if ($user->isCashier()) {
            abort(403, 'Les caissiers ne peuvent pas créer de produits.');
        }

        // ✅ Stock manager : ne peut créer que dans SON magasin
        if ($user->isStockManager() && $validated['magasin_id'] !== $user->magasin_id) {
            abort(403, 'Vous ne pouvez créer des produits que dans votre magasin.');
        }

        // ✅ Gestion de l'image
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products/' . $user->entity_id, 'public');
        }

        $validated['entity_id'] = $user->entity_id;
        $validated['is_active'] = $validated['is_active'] ?? true;

        $product = Product::create($validated);
        
        // ✅ CORRECTION : Attacher le produit au magasin via la pivot avec le stock initial
        $product->magasins()->attach($validated['magasin_id'], [
            'stock' => $validated['stock_qty'],
            'seuil_alerte' => $validated['min_stock']
        ]);

        Log::info('Product created', ['id' => $product->id, 'reference' => $product->reference, 'by' => $user->id]);

        return redirect()->route('products.index')->with('success', 'Produit "' . $product->name . '" créé avec succès.');
    }

    /**
     * Afficher un produit
     */
    public function show(Product $product)
    {
        $user = auth()->user();

        // ✅ Vérification accès
        if ($product->entity_id !== $user->entity_id) {
            abort(403, 'Produit non trouvé.');
        }

        // ✅ Vérifier si l'utilisateur a accès à AU MOINS UN des magasins du produit
        $hasAccess = $product->magasins->contains(function($magasin) use ($user) {
            return $user->canViewMagasinData($magasin->id);
        });
        
        if (!$hasAccess) {
            abort(403, 'Vous ne pouvez pas voir ce produit.');
        }

        // ✅ Charger les magasins avec la pivot pour afficher le stock par magasin
        $product->load(['category', 'magasins' => function($q) {
            $q->withPivot('stock', 'seuil_alerte');
        }]);

        // Historique des mouvements de stock récents pour ce produit
        $recentMovements = \App\Models\StockMovement::where('product_id', $product->id)
            ->where('entity_id', $user->entity_id)
            ->with('user', 'magasin')
            ->latest()
            ->take(10)
            ->get();

        return view('products.show', compact('product', 'recentMovements'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Product $product)
    {
        $user = auth()->user();

        if (!$user->canEditProduct()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier des produits.');
        }

        if ($product->entity_id !== $user->entity_id) {
            abort(403, 'Produit non trouvé.');
        }

        // ✅ Vérifier l'accès via la relation Many-to-Many
        if (!$product->magasins->contains('id', $user->magasin_id) && !$user->isAdmin()) {
            abort(403, 'Vous ne pouvez modifier que les produits de votre magasin.');
        }

        $categories = Category::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();
        
        if ($user->isAdmin() || $user->isStockManager()) {
            $magasins = Magasin::where('entity_id', $user->entity_id)->where('is_active', true)->orderBy('name')->get();
        } else {
            $magasins = Magasin::where('entity_id', $user->entity_id)
                ->where('id', $user->magasin_id)
                ->where('is_active', true)
                ->get();
        }

        return view('products.edit', compact('product', 'categories', 'magasins'));
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, Product $product)
    {
        $user = auth()->user();

        if (!$user->canEditProduct()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier des produits.');
        }

        if ($product->entity_id !== $user->entity_id) {
            abort(403, 'Produit non trouvé.');
        }

        // ✅ Stock manager : ne peut modifier que SES produits (via la pivot)
        if ($user->isStockManager() && !$product->magasins->contains('id', $user->magasin_id)) {
            abort(403, 'Vous ne pouvez modifier que les produits de votre magasin.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'reference' => 'required|string|max:50|unique:products,reference,' . $product->id . ',id,entity_id,' . $user->entity_id,
            'category_id' => 'nullable|exists:categories,id',
            'magasin_id' => 'required|exists:magasins,id',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price_gros' => 'required|numeric|min:0',
            'sale_price_detail' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $product->id . ',id,entity_id,' . $user->entity_id,
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom du produit est obligatoire.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà dans votre entité.',
            'magasin_id.required' => 'Le magasin est obligatoire.',
            'purchase_price.required' => 'Le prix d\'achat est obligatoire.',
            'sale_price_gros.required' => 'Le prix de vente gros est obligatoire.',
            'sale_price_detail.required' => 'Le prix de vente détail est obligatoire.',
            'stock_qty.required' => 'La quantité en stock est obligatoire.',
            'min_stock.required' => 'Le seuil minimum est obligatoire.',
            'unit.required' => 'L\'unité de mesure est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'Formats acceptés : jpg, jpeg, png, gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);

        // ✅ Stock manager : ne peut PAS changer le magasin du produit
        if ($user->isStockManager() && isset($validated['magasin_id']) && $validated['magasin_id'] !== $user->magasin_id) {
            $validated['magasin_id'] = $user->magasin_id;
        }

        // ✅ Gestion de l'image
        if ($request->hasFile('image')) {
            if ($product->image_path && Storage::exists('public/' . $product->image_path)) {
                Storage::delete('public/' . $product->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('products/' . $user->entity_id, 'public');
        }

        $product->update($validated);
        
        // ✅ CORRECTION : Mettre à jour le stock dans la pivot pour le magasin concerné
        if (isset($validated['stock_qty']) || isset($validated['min_stock'])) {
            $pivotData = [];
            if (isset($validated['stock_qty'])) {
                $pivotData['stock'] = $validated['stock_qty'];
            }
            if (isset($validated['min_stock'])) {
                $pivotData['seuil_alerte'] = $validated['min_stock'];
            }
            
            $product->magasins()->updateExistingPivot($validated['magasin_id'], $pivotData);
        }

        Log::info('Product updated', ['id' => $product->id, 'reference' => $product->reference, 'by' => $user->id]);

        return redirect()->route('products.show', $product)
            ->with('success', 'Produit "' . $product->name . '" mis à jour avec succès.');
    }

    /**
     * Supprimer un produit (soft delete)
     */
    public function destroy(Product $product)
    {
        $user = auth()->user();

        // ✅ SEUL ADMIN peut supprimer définitivement
        if (!$user->isAdmin()) {
            abort(403, 'Seul un administrateur peut supprimer des produits.');
        }

        if ($product->entity_id !== $user->entity_id) {
            abort(403, 'Produit non trouvé.');
        }

        $productName = $product->name;
        $product->delete();

        Log::info('Product deleted', ['id' => $product->id, 'name' => $productName, 'by' => $user->id]);

        return redirect()->route('products.index')->with('success', 'Produit "' . $productName . '" supprimé avec succès.');
    }

    /**
     * Export Excel des produits
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à exporter les produits.');
        }

        $query = Product::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->with(['category', 'magasins']);

        // ✅ Filtrage via la relation Many-to-Many
        if ($user->isStockManager()) {
            $query->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
        }

        // Filtres optionnels pour l'export
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('magasin_id')) {
            $query->whereHas('magasins', function($q) use ($request) {
                $q->where('magasin_id', $request->magasin_id);
            });
        }

        $products = $query->get();

        // ✅ Générer le fichier Excel (à implémenter avec Laravel Excel)
        // Pour l'instant, on retourne une vue simple
        return view('products.exports.excel', compact('products'));
    }

    /**
     * Export PDF des produits
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à exporter les produits.');
        }

        $query = Product::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->with(['category', 'magasins']);

        if ($user->isStockManager()) {
            $query->whereHas('magasins', function($q) use ($user) {
                $q->where('magasin_id', $user->magasin_id);
            });
        }

        $products = $query->get();

        // ✅ Générer le PDF (à implémenter avec DomPDF ou Snappy)
        return view('products.exports.pdf', compact('products'));
    }
}