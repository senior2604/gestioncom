<?php
// app/Http/Controllers/TransferController.php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\TransferLine;
use App\Models\TransferRequest;
use App\Models\Product;
use App\Models\Magasin;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    /**
     * Liste des transferts
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = $request->only(['status', 'from_magasin_id', 'to_magasin_id', 'start_date', 'end_date']);

        $query = Transfer::where('entity_id', $user->entity_id);

        // ✅ Filtrage par rôle
        if ($user->isStockManager()) {
            $query->where(function ($q) use ($user) {
                $q->where('from_magasin_id', $user->magasin_id)
                  ->orWhere('to_magasin_id', $user->magasin_id);
            });
        } elseif ($user->isCashier()) {
            $query->where('to_magasin_id', $user->magasin_id);
        } elseif (!$user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('from_magasin_id', $user->magasin_id)
                  ->orWhere('to_magasin_id', $user->magasin_id);
            });
        }

        // ✅ Filtres optionnels
        if ($filters['status'] ?? null) {
            $query->where('status', $filters['status']);
        }
        if ($filters['from_magasin_id'] ?? null) {
            $query->where('from_magasin_id', $filters['from_magasin_id']);
        }
        if ($filters['to_magasin_id'] ?? null) {
            $query->where('to_magasin_id', $filters['to_magasin_id']);
        }
        if ($filters['start_date'] ?? null) {
            $query->where('transfer_date', '>=', $filters['start_date']);
        }
        if ($filters['end_date'] ?? null) {
            $query->where('transfer_date', '<=', $filters['end_date']);
        }

        $transfers = $query->with(['fromMagasin', 'toMagasin', 'createdBy', 'lines.product'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->get();

        $pendingCount = Transfer::where('entity_id', $user->entity_id)
            ->where('status', 'pending')
            ->count();

        return view('stock.transfers.index', compact('transfers', 'magasins', 'filters', 'pendingCount'));
    }

    /**
     * Formulaire de création (manuel)
     */
    public function create()
    {
        $user = auth()->user();

        if (!$user->canCreateTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des transferts.');
        }

        if ($user->isAdmin() || $user->isStockManager()) {
            $fromMagasins = Magasin::where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->orderBy('type')
                ->orderBy('name')
                ->get();
        } else {
            $fromMagasins = Magasin::where('entity_id', $user->entity_id)
                ->where('id', $user->magasin_id)
                ->where('is_active', true)
                ->get();
        }

        $toMagasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        // ✅ MIS À JOUR : Filtrer les produits via la relation Many-to-Many (pivot)
        if ($user->isAdmin() || $user->isStockManager()) {
            $products = Product::where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->whereHas('magasins', function($q) {
                    $q->where('product_magasin.stock', '>', 0);
                })
                ->with(['category', 'magasins']) // Charge les relations pour l'affichage
                ->orderBy('name')
                ->get();
        } else {
            $products = Product::where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->whereHas('magasins', function($q) use ($user) {
                    $q->where('magasin_id', $user->magasin_id)
                      ->where('product_magasin.stock', '>', 0);
                })
                ->with('category')
                ->get();
        }

        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->get();

        return view('stock.transfers.create', compact('fromMagasins', 'toMagasins', 'products', 'magasins'));
    }

    /**
     * Enregistrer un transfert (manuel)
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->canCreateTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des transferts.');
        }

        $validated = $request->validate([
            'from_magasin_id'          => 'required|exists:magasins,id',
            'to_magasin_id'            => 'required|exists:magasins,id|different:from_magasin_id',
            'transfer_date'            => 'required|date',
            'expected_delivery_date'   => 'nullable|date|after:transfer_date',
            'notes'                    => 'nullable|string|max:500',
            'is_exception'             => 'nullable|boolean',
            'exception_reason'         => 'nullable|required_if:is_exception,true|string|max:500',
            'products'                 => 'required|array|min:1',
            'products.*.product_id'    => 'required|exists:products,id',
            'products.*.quantity'      => 'required|integer|min:1',
        ]);

        $from = Magasin::findOrFail($validated['from_magasin_id']);
        $to   = Magasin::findOrFail($validated['to_magasin_id']);

        // ✅ Validation hiérarchie
        if (!($validated['is_exception'] ?? false) || !$user->isAdmin()) {
            if ($from->type === 'entrepot' && $to->type === 'boutique') {
                return back()->withErrors([
                    'to_magasin_id' => 'Transfert direct Entrepôt → Boutique interdit. Passez par un Magasin.'
                ])->withInput();
            }
            if ($from->type === 'magasin' && $to->type === 'magasin') {
                return back()->withErrors([
                    'to_magasin_id' => 'Transfert entre magasins de même niveau interdit. Passez par l\'Entrepôt.'
                ])->withInput();
            }
        }

        // ✅ MIS À JOUR : Vérification du stock via la table pivot (multi-magasins)
        foreach ($validated['products'] as $item) {
            $product = Product::with('magasins')->find($item['product_id']);
            
            if (!$product) {
                return back()->withErrors([
                    "products.{$item['product_id']}.quantity" => "Produit introuvable."
                ])->withInput();
            }

            // Récupère le stock DANS le magasin source via la pivot
            $stockInSource = $product->getStockForMagasin($from->id);
            
            if ($stockInSource < $item['quantity']) {
                return back()->withErrors([
                    "products.{$item['product_id']}.quantity" =>
                        "Stock insuffisant dans {$from->name} pour {$product->name}. Disponible : {$stockInSource}"
                ])->withInput();
            }
        }

        $transfer = Transfer::create([
            'entity_id'              => $user->entity_id,
            'from_magasin_id'        => $validated['from_magasin_id'],
            'to_magasin_id'          => $validated['to_magasin_id'],
            'created_by'             => $user->id,
            'transfer_date'          => $validated['transfer_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
            'status'                 => 'pending',
            'is_exception'           => $validated['is_exception'] ?? false,
            'exception_reason'       => $validated['exception_reason'] ?? null,
            'notes'                  => $validated['notes'] ?? null,
            'reference'              => Transfer::generateReference(),
        ]);

        foreach ($validated['products'] as $item) {
            $product = Product::find($item['product_id']);
            TransferLine::create([
                'transfer_id'        => $transfer->id,
                'product_id'         => $item['product_id'],
                'quantity'           => $item['quantity'],
                'quantity_requested' => $item['quantity'],
                'unit_cost'          => $product?->purchase_price ?? 0,
                'received_quantity'  => 0,
            ]);
        }

        $transfer->refresh();
        $transfer->update([
            'total_items' => $transfer->lines->sum('quantity'),
            'total_value' => $transfer->lines->sum(fn($l) => $l->quantity * $l->unit_cost),
        ]);

        Log::info('Transfer created', ['id' => $transfer->id, 'reference' => $transfer->reference]);

        return redirect()->route('stock.transfers.show', $transfer)
            ->with('success', 'Transfert créé avec succès. En attente d\'approbation.');
    }

    /**
     * Afficher un transfert
     */
    public function show(Transfer $transfer)
    {
        $user = auth()->user();

        if (!$user->canViewMagasinData($transfer->from_magasin_id)
            && !$user->canViewMagasinData($transfer->to_magasin_id)) {
            abort(403, 'Accès refusé.');
        }

        $transfer->load(['fromMagasin', 'toMagasin', 'createdBy', 'approvedBy', 'shippedBy', 'receivedBy', 'lines.product']);

        return view('stock.transfers.show', compact('transfer'));
    }

    /**
     * Générer le PDF du Bon de Transfert
     */
    public function exportPdf(Transfer $transfer)
    {
        $user = auth()->user();

        if (!$user->canViewMagasinData($transfer->from_magasin_id)
            && !$user->canViewMagasinData($transfer->to_magasin_id)) {
            abort(403, 'Accès refusé.');
        }

        $transfer->load([
            'fromMagasin',
            'toMagasin',
            'createdBy',
            'approvedBy',
            'shippedBy',
            'receivedBy',
            'lines.product',
        ]);

        $pdf = Pdf::loadView('stock.transfers.pdf', compact('transfer'))
            ->setPaper('a4', 'portrait');

        $filename = 'bon-transfert-' . $transfer->reference . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Approuver un transfert
     */
    public function approve(Transfer $transfer, Request $request)
    {
        $user = auth()->user();

        if (!$user->canApproveTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à approuver.');
        }

        if ($transfer->status !== 'pending') {
            return back()->withErrors(['status' => 'Ce transfert ne peut plus être approuvé.']);
        }

        if ($transfer->is_exception && !$user->isAdmin()) {
            return back()->withErrors(['status' => 'Seul un admin peut approuver une exception.']);
        }

        $transfer->update([
            'status'      => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        Log::info('Transfer approved', ['id' => $transfer->id, 'by' => $user->id]);

        return back()->with('success', 'Transfert approuvé. Prêt pour expédition.');
    }

    /**
     * Expédier un transfert (DÉCRÉMENTE le stock à la source)
     */
    public function ship(Transfer $transfer, Request $request)
    {
        $user = auth()->user();

        if (!$user->canCreateTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à expédier.');
        }

        if ($transfer->status !== 'approved') {
            return back()->withErrors(['status' => 'Ce transfert doit être approuvé avant expédition.']);
        }

        // ✅ MIS À JOUR : Décrémenter le stock via la table pivot (multi-magasins)
        foreach ($transfer->lines as $line) {
            $product = Product::with('magasins')->find($line->product_id);
            
            if ($product) {
                $qty = (int) ($line->quantity_requested ?? 0);
                if ($qty <= 0) continue;

                // Récupère le stock actuel dans le magasin source via la pivot
                $pivotFrom = $product->magasins->firstWhere('id', $transfer->from_magasin_id)?->pivot;
                
                if (!$pivotFrom) {
                    Log::error("Product #{$product->id} not found in magasin #{$transfer->from_magasin_id}");
                    continue;
                }

                $stockBefore = $pivotFrom->stock;
                
                if ($stockBefore < $qty) {
                    Log::error("Insufficient stock for transfer #{$transfer->id}: product #{$product->id} has {$stockBefore}, needs {$qty}");
                    continue;
                }

                // ✅ Décrémente via la pivot (méthode directe sur la relation)
                $product->magasins()->updateExistingPivot($transfer->from_magasin_id, [
                    'stock' => $stockBefore - $qty
                ]);

                $stockAfter = $stockBefore - $qty;

                // Log du mouvement de stock
                StockMovement::create([
                    'entity_id'      => $transfer->entity_id,
                    'product_id'     => $product->id,
                    'magasin_id'     => $transfer->from_magasin_id,
                    'user_id'        => $user->id,
                    'type'           => 'transfer_out',
                    'quantity'       => -$qty,
                    'stock_before'   => $stockBefore,
                    'stock_after'    => $stockAfter,
                    'reference_type' => Transfer::class,
                    'reference_id'   => $transfer->id,
                    'unit_cost'      => $product->purchase_price,
                    'notes'          => "Transfert {$transfer->reference} vers {$transfer->toMagasin->name}",
                ]);
            }
        }

        $transfer->update([
            'status'      => 'shipped',
            'shipped_by'  => $user->id,
            'shipped_at'  => now(),
        ]);

        Log::info('Transfer shipped', ['id' => $transfer->id, 'by' => $user->id]);

        return back()->with('success', 'Transfert expédié. En attente de réception.');
    }

    /**
     * Recevoir un transfert (INCRÉMENTE le stock à la destination)
     */
    public function receive(Transfer $transfer, Request $request)
    {
        $user = auth()->user();

        if (!$user->canReceiveTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à recevoir.');
        }

        if ($transfer->status !== 'shipped') {
            return back()->withErrors(['status' => 'Ce transfert doit être expédié avant réception.']);
        }

        // ✅ MIS À JOUR : Incrémenter le stock via la table pivot (multi-magasins)
        foreach ($transfer->lines as $line) {
            $product = Product::with('magasins')->find($line->product_id);
            
            if ($product) {
                $receivedQty = (int) ($line->quantity_requested ?? 0);
                if ($receivedQty <= 0) continue;

                // Vérifie si le produit est déjà lié au magasin destination dans la pivot
                $pivotTo = $product->magasins->firstWhere('id', $transfer->to_magasin_id)?->pivot;

                if ($pivotTo) {
                    // ✅ Incrémente via la pivot (mise à jour existante)
                    $stockBefore = $pivotTo->stock;
                    $product->magasins()->updateExistingPivot($transfer->to_magasin_id, [
                        'stock' => $stockBefore + $receivedQty
                    ]);
                    $stockAfter = $stockBefore + $receivedQty;
                } else {
                    // ✅ Crée la relation si elle n'existe pas (premier transfert vers ce magasin)
                    $stockBefore = 0;
                    $product->magasins()->attach($transfer->to_magasin_id, [
                        'stock' => $receivedQty,
                        'seuil_alerte' => $product->min_stock ?? 10
                    ]);
                    $stockAfter = $receivedQty;
                }

                // Log du mouvement de stock
                StockMovement::create([
                    'entity_id'      => $transfer->entity_id,
                    'product_id'     => $product->id,
                    'magasin_id'     => $transfer->to_magasin_id,
                    'user_id'        => $user->id,
                    'type'           => 'transfer_in',
                    'quantity'       => $receivedQty,
                    'stock_before'   => $stockBefore,
                    'stock_after'    => $stockAfter,
                    'reference_type' => Transfer::class,
                    'reference_id'   => $transfer->id,
                    'unit_cost'      => $product->purchase_price,
                    'notes'          => "Réception transfert {$transfer->reference} depuis {$transfer->fromMagasin->name}",
                ]);
            }
        }

        $transfer->update([
            'status'      => 'received',
            'received_by' => $user->id,
            'received_at' => now(),
        ]);

        Log::info('Transfer received', ['id' => $transfer->id, 'by' => $user->id]);

        return redirect()->route('stock.transfers.show', $transfer)
            ->with('success', 'Transfert reçu avec succès. Stock mis à jour.');
    }

    /**
     * Annuler un transfert
     */
    public function cancel(Transfer $transfer)
    {
        $user = auth()->user();

        if (!$user->isAdmin()) {
            abort(403, 'Seul un administrateur peut annuler un transfert.');
        }

        if (!in_array($transfer->status, ['pending', 'approved'])) {
            return back()->withErrors(['status' => 'Ce transfert ne peut plus être annulé.']);
        }

        $transfer->update([
            'status'       => 'cancelled',
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);

        Log::info('Transfer cancelled', ['id' => $transfer->id, 'by' => $user->id]);

        return back()->with('success', 'Transfert annulé.');
    }
}