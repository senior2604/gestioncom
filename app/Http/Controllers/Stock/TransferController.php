<?php
// app/Http/Controllers/Stock/TransferController.php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Magasin;
use App\Models\Product;
use App\Http\Requests\StoreTransferRequest;
use App\Actions\Stock\CreateTransfer;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['origin', 'destination', 'status', 'start_date', 'end_date']);
        
        $query = StockMovement::where('entity_id', auth()->user()->entity_id)
            ->where('type', 'transfer')
            ->with(['product', 'magasin', 'user', 'relatedMovement']);

        if ($filters['origin'] ?? null) {
            $query->whereHas('magasin', fn($q) => $q->where('id', $filters['origin']));
        }

        if ($filters['status'] ?? null) {
            // pending = no related_movement, completed = has related_movement
            if ($filters['status'] === 'pending') {
                $query->whereNull('related_movement_id');
            } else {
                $query->whereNotNull('related_movement_id');
            }
        }

        $transfers = $query->latest()->paginate(20)->withQueryString();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('stock.transfers.index', compact('transfers', 'magasins', 'filters'));
    }

    public function create()
    {
        $products = Product::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->get();
        
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->get();

        return view('stock.transfers.create', compact('products', 'magasins'));
    }

    public function store(StoreTransferRequest $request, CreateTransfer $action)
    {
        $transfer = $action->execute($request->validated());

        return redirect()->route('stock.transfers.show', $transfer)
            ->with('success', 'Transfert créé avec succès. En attente de confirmation à la réception.');
    }

    public function show(StockMovement $transfer)
    {
        $this->authorize('view', $transfer);

        $transfer->load(['product', 'magasin', 'user', 'relatedMovement.magasin']);

        return view('stock.transfers.show', compact('transfer'));
    }

    // Confirmer la réception du transfert (Section 3.3.3)
    public function confirmReceipt(StockMovement $transfer, CreateTransfer $action)
    {
        $this->authorize('confirm', $transfer);

        $action->confirmReceipt($transfer);

        return redirect()->route('stock.transfers.show', $transfer)
            ->with('success', 'Transfert confirmé. Stock mis à jour dans le magasin de destination.');
    }
}