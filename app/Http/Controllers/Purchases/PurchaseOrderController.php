<?php
// app/Http/Controllers/Purchases/PurchaseOrderController.php

namespace App\Http\Controllers\Purchases;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Fournisseur;
use App\Models\Product;
use App\Models\Magasin;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Actions\Purchases\CreatePurchaseOrder;
use App\Actions\Purchases\ReceivePurchaseOrder;
use App\Actions\Purchases\ValidatePurchaseOrder;
use App\Actions\Purchases\CancelPurchaseOrder;
use App\Services\AccountingService; // ✅ Import du service comptable
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['fournisseur', 'magasin', 'status', 'start_date', 'end_date']);
        
        $query = PurchaseOrder::with(['fournisseur', 'magasin', 'user'])
            ->where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 6.2)
        if ($filters['fournisseur'] ?? null) {
            $query->where('fournisseur_id', $filters['fournisseur']);
        }

        if ($filters['magasin'] ?? null) {
            $query->where('magasin_id', $filters['magasin']);
        }

        if ($filters['status'] ?? null) {
            $query->where('status', $filters['status']);
        }

        if ($filters['start_date'] ?? null) {
            $query->where('order_date', '>=', $filters['start_date']);
        }

        if ($filters['end_date'] ?? null) {
            $query->where('order_date', '<=', $filters['end_date']);
        }

        $orders = $query->latest('order_date')->paginate(20)->withQueryString();
        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();
        $statuses = ['pending', 'confirmed', 'partial', 'received', 'cancelled'];

        return view('purchases.orders.index', compact('orders', 'fournisseurs', 'magasins', 'filters', 'statuses'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $products = Product::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();

        return view('purchases.orders.create', compact('fournisseurs', 'magasins', 'products'));
    }

    public function store(StorePurchaseOrderRequest $request, CreatePurchaseOrder $action)
    {
        $order = $action->execute($request->validated());

        return redirect()->route('purchases.orders.show', $order)
            ->with('success', 'Commande créée avec succès.');
    }

    public function show(PurchaseOrder $order)
    {
        $this->authorize('view', $order);

        $order->load(['fournisseur', 'magasin', 'user', 'lines.product', 'validator']);

        return view('purchases.orders.show', compact('order'));
    }

    public function edit(PurchaseOrder $order)
    {
        $this->authorize('update', $order);

        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $products = Product::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();

        return view('purchases.orders.edit', compact('order', 'fournisseurs', 'magasins', 'products'));
    }

    public function update(StorePurchaseOrderRequest $request, PurchaseOrder $order, CreatePurchaseOrder $action)
    {
        $this->authorize('update', $order);

        $action->update($order, $request->validated());

        return redirect()->route('purchases.orders.show', $order)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    // Valider la commande (Section 6.2)
    public function validateOrder(PurchaseOrder $order, ValidatePurchaseOrder $action)
    {
        $this->authorize('validate', $order);

        $action->execute($order);

        return redirect()->route('purchases.orders.show', $order)
            ->with('success', 'Commande validée avec succès.');
    }

    // Réceptionner la commande (Section 6.2.3 & 6.2.4)
    public function receive(PurchaseOrder $order)
    {
        $this->authorize('receive', $order);

        $order->load(['lines.product', 'magasin']);

        return view('purchases.orders.receive', compact('order'));
    }

    public function storeReceive(PurchaseOrder $order, Request $request, ReceivePurchaseOrder $action)
    {
        $this->authorize('receive', $order);

        $receivedOrder = $action->execute($order, $request->validated());

        // ✅ CRÉATION AUTOMATIQUE DE L'ÉCRITURE COMPTABLE POUR L'ACHAT
        try {
            if (class_exists(AccountingService::class)) {
                $accounting = new AccountingService();
                $accounting->recordPurchase($order);
                Log::info('Comptabilité : Écriture créée pour achat #' . $order->reference);
            }
        } catch (\Exception $e) {
            // Log l'erreur mais ne bloque pas le flux d'achat
            Log::error('Comptabilité : Échec création écriture pour achat #' . $order->reference, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->route('purchases.orders.show', $order)
            ->with('success', 'Réception enregistrée. Stock mis à jour automatiquement.');
    }

    // Annuler la commande (Section 6.2.2)
    public function cancel(PurchaseOrder $order, CancelPurchaseOrder $action)
    {
        $this->authorize('cancel', $order);

        $action->execute($order);

        return redirect()->route('purchases.orders.index')
            ->with('success', 'Commande annulée avec succès.');
    }
}