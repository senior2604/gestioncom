<?php
// app/Http/Controllers/PurchaseOrderController.php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Transfer;
use App\Models\Product;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    /**
     * Liste des bons de commande
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = PurchaseOrder::where('entity_id', $user->entity_id);
        
        // ✅ Filtrage par rôle
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            // Vendeur/Caissier : voit seulement les commandes de/vers son magasin
            $query->where(function($q) use ($user) {
                $q->where('customer_magasin_id', $user->magasin_id)
                  ->orWhere('supplier_magasin_id', $user->magasin_id);
            });
        }
        
        // ✅ Filtres optionnels
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('customer_magasin_id')) {
            $query->where('customer_magasin_id', $request->customer_magasin_id);
        }
        if ($request->filled('supplier_magasin_id')) {
            $query->where('supplier_magasin_id', $request->supplier_magasin_id);
        }
        
        $orders = $query->with(['supplierMagasin', 'customerMagasin', 'createdBy', 'lines.product'])
            ->latest()
            ->paginate(20)
            ->withQueryString();
            
        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->get();
            
        return view('stock.purchase-orders.index', compact('orders', 'magasins'));
    }

    /**
     * Créer un bon de commande DEPUIS un transfert (workflow automatique)
     */
    public function createFromTransfer(Transfer $transfer)
    {
        $user = auth()->user();
        
        // ✅ Vérifications
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des bons de commande.');
        }
        
        if ($transfer->status !== 'received') {
            return back()->withErrors(['status' => 'Le transfert doit être reçu avant de créer un bon de commande.']);
        }
        
        // ✅ Vérifier si un BC existe déjà pour ce transfert
        $existingOrder = PurchaseOrder::where('transfer_id', $transfer->id)->first();
        if ($existingOrder) {
            return redirect()->route('stock.purchase-orders.show', $existingOrder)
                ->with('info', 'Un bon de commande existe déjà pour ce transfert.');
        }
        
        // ✅ Préparer les données
        $supplierMagasin = $transfer->fromMagasin;
        $customerMagasin = $transfer->toMagasin;
        
        // ✅ Prix à utiliser : gros si client est boutique, détail si client est magasin
        $priceType = $customerMagasin->isBoutique() ? 'sale_price_gros' : 'sale_price_detail';
        
        return view('stock.purchase-orders.create-from-transfer', compact(
            'transfer', 'supplierMagasin', 'customerMagasin', 'priceType'
        ));
    }

    /**
     * Enregistrer un bon de commande depuis un transfert
     */
    public function storeFromTransfer(Request $request, Transfer $transfer)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des bons de commande.');
        }
        
        $validated = $request->validate([
            'tva_rate' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string|max:500',
            'lines' => 'required|array',
            'lines.*.product_id' => 'required|exists:products,id',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);
        
        // ✅ Créer le bon de commande
        $order = PurchaseOrder::create([
            'entity_id' => $transfer->entity_id,
            'supplier_magasin_id' => $transfer->from_magasin_id,
            'customer_magasin_id' => $transfer->to_magasin_id,
            'created_by' => $user->id,
            'reference' => PurchaseOrder::generateReference(),
            'status' => 'drafted',
            'transfer_id' => $transfer->id,
            'tva_rate' => $validated['tva_rate'] ?? 18,
            'notes' => $validated['notes'] ?? null,
            'order_date' => now(),
        ]);
        
        // ✅ Créer les lignes
        foreach ($validated['lines'] as $lineData) {
            $product = Product::find($lineData['product_id']);
            $unitCost = $product?->purchase_price ?? 0;
            $unitPrice = $lineData['unit_price'];
            $quantity = $lineData['quantity'];
            $tvaRate = $order->tva_rate;
            
            $totalHt = $quantity * $unitPrice;
            $totalTtc = $totalHt * (1 + $tvaRate / 100);
            
            PurchaseOrderLine::create([
                'purchase_order_id' => $order->id,
                'product_id' => $lineData['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'unit_cost' => $unitCost,
                'total_ht' => $totalHt,
                'tva_rate' => $tvaRate,
                'total_ttc' => $totalTtc,
            ]);
        }
        
        // ✅ Calculer et sauvegarder les totaux
        $order->calculateTotals();
        
        Log::info('PurchaseOrder created from Transfer', [
            'order_id' => $order->id,
            'transfer_id' => $transfer->id,
            'reference' => $order->reference,
        ]);
        
        return redirect()->route('stock.purchase-orders.show', $order)
            ->with('success', 'Bon de commande créé avec succès.');
    }

    /**
     * Créer un bon de commande manuel
     */
    public function create()
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des bons de commande.');
        }
        
        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
            
        $products = Product::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();
            
        return view('stock.purchase-orders.create', compact('magasins', 'products'));
    }

    /**
     * Enregistrer un bon de commande manuel
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des bons de commande.');
        }
        
        $validated = $request->validate([
            'supplier_magasin_id' => 'required|exists:magasins,id',
            'customer_magasin_id' => 'required|exists:magasins,id|different:supplier_magasin_id',
            'tva_rate' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string|max:500',
            'order_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date|after:order_date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);
        
        // ✅ Créer le bon de commande
        $order = PurchaseOrder::create([
            'entity_id' => $user->entity_id,
            'supplier_magasin_id' => $validated['supplier_magasin_id'],
            'customer_magasin_id' => $validated['customer_magasin_id'],
            'created_by' => $user->id,
            'reference' => PurchaseOrder::generateReference(),
            'status' => 'drafted',
            'tva_rate' => $validated['tva_rate'] ?? 18,
            'notes' => $validated['notes'] ?? null,
            'order_date' => $validated['order_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
        ]);
        
        // ✅ Créer les lignes
        foreach ($validated['products'] as $item) {
            $product = Product::find($item['product_id']);
            $unitCost = $product?->purchase_price ?? 0;
            $unitPrice = $item['unit_price'];
            $quantity = $item['quantity'];
            $tvaRate = $order->tva_rate;
            
            $totalHt = $quantity * $unitPrice;
            $totalTtc = $totalHt * (1 + $tvaRate / 100);
            
            PurchaseOrderLine::create([
                'purchase_order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'unit_cost' => $unitCost,
                'total_ht' => $totalHt,
                'tva_rate' => $tvaRate,
                'total_ttc' => $totalTtc,
            ]);
        }
        
        // ✅ Calculer et sauvegarder les totaux
        $order->calculateTotals();
        
        Log::info('PurchaseOrder created (manual)', [
            'order_id' => $order->id,
            'reference' => $order->reference,
        ]);
        
        return redirect()->route('stock.purchase-orders.show', $order)
            ->with('success', 'Bon de commande créé avec succès.');
    }

    /**
     * Afficher un bon de commande
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        // ✅ Vérification d'accès
        if (!$user->canViewMagasinData($purchaseOrder->supplier_magasin_id) 
            && !$user->canViewMagasinData($purchaseOrder->customer_magasin_id)) {
            abort(403, 'Accès refusé.');
        }
        
        $purchaseOrder->load(['supplierMagasin', 'customerMagasin', 'createdBy', 'validatedBy', 'lines.product', 'transfer']);
        
        return view('stock.purchase-orders.show', compact('purchaseOrder'));
    }

    /**
     * Valider un bon de commande
     */
    public function validate(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à valider des bons de commande.');
        }
        
        if ($purchaseOrder->status !== 'drafted') {
            return back()->withErrors(['status' => 'Ce bon de commande ne peut plus être validé.']);
        }
        
        $purchaseOrder->update([
            'status' => 'validated',
            'validated_by' => $user->id,
        ]);
        
        Log::info('PurchaseOrder validated', ['id' => $purchaseOrder->id, 'by' => $user->id]);
        
        return back()->with('success', 'Bon de commande validé.');
    }

    /**
     * Marquer comme facturé
     */
    public function invoice(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant()) {
            abort(403, 'Seul un admin ou comptable peut facturer.');
        }
        
        if ($purchaseOrder->status !== 'validated') {
            return back()->withErrors(['status' => 'Le bon de commande doit être validé avant facturation.']);
        }
        
        $purchaseOrder->update(['status' => 'invoiced']);
        
        Log::info('PurchaseOrder invoiced', ['id' => $purchaseOrder->id, 'by' => $user->id]);
        
        return back()->with('success', 'Bon de commande marqué comme facturé.');
    }

    /**
     * Marquer comme payé
     */
    public function markAsPaid(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant()) {
            abort(403, 'Seul un admin ou comptable peut marquer comme payé.');
        }
        
        if (!in_array($purchaseOrder->status, ['validated', 'invoiced'])) {
            return back()->withErrors(['status' => 'Statut invalide pour paiement.']);
        }
        
        $purchaseOrder->update(['status' => 'paid']);
        
        Log::info('PurchaseOrder paid', ['id' => $purchaseOrder->id, 'by' => $user->id]);
        
        return back()->with('success', 'Bon de commande marqué comme payé.');
    }

    /**
     * Annuler un bon de commande
     */
    public function cancel(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Seul un administrateur peut annuler un bon de commande.');
        }
        
        if (!in_array($purchaseOrder->status, ['drafted', 'validated'])) {
            return back()->withErrors(['status' => 'Ce bon de commande ne peut plus être annulé.']);
        }
        
        $purchaseOrder->update([
            'status' => 'cancelled',
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);
        
        Log::info('PurchaseOrder cancelled', ['id' => $purchaseOrder->id, 'by' => $user->id]);
        
        return back()->with('success', 'Bon de commande annulé.');
    }

    /**
     * Export PDF
     */
    public function exportPdf(PurchaseOrder $purchaseOrder)
    {
        $user = auth()->user();
        
        if (!$user->canViewMagasinData($purchaseOrder->supplier_magasin_id) 
            && !$user->canViewMagasinData($purchaseOrder->customer_magasin_id)) {
            abort(403, 'Accès refusé.');
        }
        
        $purchaseOrder->load(['supplierMagasin', 'customerMagasin', 'lines.product']);
        
        return view('stock.purchase-orders.pdf', compact('purchaseOrder'));
    }
}