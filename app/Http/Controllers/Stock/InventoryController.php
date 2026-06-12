<?php
// app/Http/Controllers/Stock/InventoryController.php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Magasin;
use App\Models\StockMovement;
use App\Http\Requests\StoreInventoryAdjustmentRequest;
use App\Actions\Stock\CreateInventoryAdjustment;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $magasinId = $request->input('magasin', auth()->user()->magasin_id);
        
        $products = Product::where('entity_id', auth()->user()->entity_id)
            ->where('magasin_id', $magasinId)
            ->with(['category', 'magasin'])
            ->orderBy('name')
            ->get();

        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        // Calcul des écarts
        $products = $products->map(function($product) use ($request) {
            $countedQty = $request->input('counted_' . $product->id);
            $product->counted_qty = $countedQty !== null ? (int)$countedQty : null;
            $product->variance = $countedQty !== null ? $countedQty - $product->stock_qty : null;
            return $product;
        });

        return view('stock.inventory.index', compact('products', 'magasins', 'magasinId'));
    }

    public function adjust(StoreInventoryAdjustmentRequest $request, CreateInventoryAdjustment $action)
    {
        $action->execute($request->validated());

        return redirect()->route('stock.inventory.index')
            ->with('success', 'Ajustements d\'inventaire enregistrés avec succès.');
    }

    // Rapport d'inventaire (Section 7.5)
    public function report(Request $request)
    {
        $magasinId = $request->input('magasin');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $adjustments = StockMovement::where('entity_id', auth()->user()->entity_id)
            ->where('type', 'adjustment')
            ->when($magasinId, fn($q) => $q->where('magasin_id', $magasinId))
            ->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate))
            ->with(['product', 'magasin', 'user'])
            ->latest()
            ->get();

        return view('stock.inventory.report', compact('adjustments', 'magasinId', 'startDate', 'endDate'));
    }
}