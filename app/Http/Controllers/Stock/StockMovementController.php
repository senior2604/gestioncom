<?php
// app/Http/Controllers/Stock/StockMovementController.php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Magasin;
use App\Http\Requests\StoreStockMovementRequest;
use App\Actions\Stock\CreateStockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['product', 'magasin', 'type', 'start_date', 'end_date', 'user']);
        
        $query = StockMovement::with(['product', 'magasin', 'user'])
            ->where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 3.5)
        if ($filters['product'] ?? null) {
            $query->where('product_id', $filters['product']);
        }

        if ($filters['magasin'] ?? null) {
            $query->where('magasin_id', $filters['magasin']);
        }

        if ($filters['type'] ?? null) {
            $query->where('type', $filters['type']);
        }

        if ($filters['start_date'] ?? null) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if ($filters['end_date'] ?? null) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if ($filters['user'] ?? null) {
            $query->where('user_id', $filters['user']);
        }

        $movements = $query->latest()->paginate(50)->withQueryString();
        $products = Product::where('entity_id', auth()->user()->entity_id)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();
        $types = ['entry', 'exit', 'transfer', 'adjustment'];

        return view('stock.movements.index', compact('movements', 'products', 'magasins', 'filters', 'types'));
    }

    public function create()
    {
        $products = Product::where('entity_id', auth()->user()->entity_id)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('stock.movements.create', compact('products', 'magasins'));
    }

    public function store(StoreStockMovementRequest $request, CreateStockMovement $action)
    {
        $movement = $action->execute($request->validated());

        return redirect()->route('stock.movements.index')
            ->with('success', 'Mouvement de stock enregistré avec succès.');
    }

    public function show(StockMovement $movement)
    {
        $this->authorize('view', $movement);
        $movement->load(['product', 'magasin', 'user', 'relatedMovement']);

        return view('stock.movements.show', compact('movement'));
    }
}