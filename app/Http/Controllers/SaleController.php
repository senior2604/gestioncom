<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleLine;
use App\Models\Product;
use App\Models\Client;
use App\Models\StockMovement;
use App\Models\Receivable; // ✅ AJOUTÉ : Pour la génération automatique des créances
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    /**
     * 📜 HISTORIQUE DES VENTES (Admin/Manager/Vendeur)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Charger la liste des clients pour le filtre
        $clients = Client::where('entity_id', $user->entity_id)
            ->orderBy('name')
            ->get();

        // 2. Construire la requête de base
        $query = Sale::with(['user', 'client', 'lines.product', 'magasin', 'returns'])
            ->where('entity_id', $user->entity_id);
        
        // Filtrer par magasin si l'utilisateur n'est pas Admin
        if (!$user->isAdmin()) {
            $query->where('magasin_id', $user->magasin_id);
        }

        // 3. Appliquer les filtres dynamiques
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->latest()->paginate(20);

        return view('sales.index', compact('sales', 'clients'));
    }

    /**
     * 👁️ VOIR LE DÉTAIL D'UNE VENTE (MÉTHODE AJOUTÉE — requis par resource route)
     */
    public function show(Sale $sale)
    {
        $user = Auth::user();

        // ✅ Vérification : l'utilisateur doit avoir accès à cette vente
        if ($sale->entity_id !== $user->entity_id) {
            abort(403, 'Vente non trouvée.');
        }

        // ✅ Filtrage par rôle : non-admin ne voit que les ventes de SON magasin
        if (!$user->isAdmin() && $sale->magasin_id !== $user->magasin_id) {
            abort(403, 'Vous ne pouvez pas voir cette vente.');
        }

        // ✅ Charger les relations nécessaires
        $sale->load(['user', 'client', 'lines.product', 'magasin', 'payments', 'returns']);

        // ✅ Si c'est un caissier et la vente est en attente → rediriger vers la caisse
        if ($user->isCashier() && $sale->status === 'pending_payment') {
            return redirect()->route('sales.cashier.show', $sale);
        }

        return view('sales.show', compact('sale'));
    }

    /**
     * 🛒 VENDEUR : Formulaire de création
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user->isSeller() && !$user->isAdmin()) {
            abort(403, 'Accès refusé.');
        }

        $products = Product::forUser($user)
            ->where('is_active', true)
            ->where('stock_qty', '>', 0)
            ->orderBy('name')
            ->get();
            
        $clients = Client::where('entity_id', $user->entity_id)->take(50)->get();

        return view('sales.create', compact('products', 'clients'));
    }

    /**
     * 🛒 VENDEUR : Enregistrer la vente (Panier + Remise + CRÉANCE AUTO)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isSeller() && !$user->isAdmin()) abort(403);

        // ✅ VALIDATION ÉTENDUE : Ajout des champs pour paiement crédit/partiel
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|exists:products,id',
            'lines.*.quantity' => 'required|integer|min:1',
            'discount_type' => 'nullable|in:percent,fixed,none',
            'discount_value' => 'nullable|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            
            // ✅ NOUVEAUX : Champs pour gestion crédit/partiel
            'payment_status' => 'required|in:cash,credit,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'due_date' => 'required_if:payment_status,credit,partial|date|after_or_equal:today',
        ]);

        // ✅ VALIDATIONS MÉTIER SUPPLÉMENTAIRES
        if (in_array($validated['payment_status'], ['credit', 'partial']) && empty($validated['client_id'])) {
            return back()->withErrors(['client_id' => 'Un client doit être sélectionné pour une vente à crédit.'])->withInput();
        }

        if ($validated['payment_status'] === 'partial') {
            $amountPaid = floatval($request->input('amount_paid', 0));
            if ($amountPaid <= 0) {
                return back()->withErrors(['amount_paid' => 'Le montant payé doit être supérieur à 0 pour un paiement partiel.'])->withInput();
            }
        }

        DB::beginTransaction();
        try {
            // 1. Calculs financiers
            $subtotal = $validated['subtotal'];
            $dtype = $validated['discount_type'] ?? 'none';
            $dval = $validated['discount_value'] ?? 0;
            
            $discountAmount = 0;
            $finalTotal = $subtotal;

            if ($dtype === 'percent') {
                $discountAmount = $subtotal * ($dval / 100);
            } elseif ($dtype === 'fixed') {
                $discountAmount = $dval;
            }

            $finalTotal = max(0, $subtotal - $discountAmount);

            // 2. Créer la vente
            $sale = Sale::create([
                'entity_id' => $user->entity_id,
                'magasin_id' => $user->magasin_id,
                'user_id' => $user->id,
                'client_id' => $validated['client_id'] ?? null,
                'reference' => Sale::generateReference(),
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'discount_type' => $dtype,
                'total' => $finalTotal,
                'status' => 'pending_payment',
                'notes' => $request->notes ?? null,
            ]);

            // 3. Lignes et Stock
            foreach ($validated['lines'] as $line) {
                $product = Product::lockForUpdate()->find($line['product_id']);
                
                if (!$product || $product->stock_qty < $line['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit ID {$line['product_id']}");
                }

                SaleLine::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->sale_price_detail, 
                    'subtotal' => $line['quantity'] * $product->sale_price_detail,
                ]);

                $product->decrement('stock_qty', $line['quantity']);

                StockMovement::create([
                    'entity_id' => $user->entity_id,
                    'magasin_id' => $user->magasin_id,
                    'product_id' => $product->id,
                    'type' => 'sale_out',
                    'quantity' => -$line['quantity'],
                    'stock_before' => $product->stock_qty + $line['quantity'],
                    'stock_after' => $product->stock_qty,
                    'user_id' => $user->id,
                    'reference_id' => $sale->id,
                    'notes' => "Vente #{$sale->reference} par {$user->name}"
                ]);
            }

            // ✅══════════════════════════════════════════════════════════════
            // ✅ CRÉATION AUTOMATIQUE DE LA CRÉANCE (si vente à crédit/partiel)
            // ✅══════════════════════════════════════════════════════════════
            $paymentStatus = $validated['payment_status']; // cash, credit, partial

            if (in_array($paymentStatus, ['credit', 'partial']) && $finalTotal > 0 && $validated['client_id']) {
                // Calcul du montant restant à payer
                $amountPaid = ($paymentStatus === 'partial') ? floatval($request->input('amount_paid', 0)) : 0;
                $remainingAmount = max(0, $finalTotal - $amountPaid);
                
                if ($remainingAmount > 0) {
                    // Créer la créance liée à la vente
                    Receivable::create([
                        'entity_id' => $user->entity_id,
                        'magasin_id' => $user->magasin_id,
                        'client_id' => $validated['client_id'],
                        'sale_id' => $sale->id,              // 🔗 Lien avec la vente d'origine
                        'assigned_to' => $user->id,          // Assigné au vendeur par défaut
                        'original_amount' => $finalTotal,    // Montant total de la vente
                        'paid_amount' => $amountPaid,        // Déjà payé (0 si credit, >0 si partial)
                        'remaining_amount' => $remainingAmount, // Reste à récupérer
                        'due_date' => $validated['due_date'],   // Date limite de paiement
                        'created_at_date' => now(),
                        'status' => 'pending',               // Statut initial
                        'notes' => "Créée automatiquement depuis la vente #{$sale->reference}" . 
                                  ($paymentStatus === 'partial' ? " (Acompte: {$amountPaid} FCFA)" : ""),
                    ]);
                    
                    Log::info("Créance créée automatiquement pour vente #{$sale->reference}", [
                        'client_id' => $validated['client_id'],
                        'remaining_amount' => $remainingAmount,
                        'due_date' => $validated['due_date'],
                        'payment_status' => $paymentStatus,
                    ]);
                }
            }
            // ✅══════════════════════════════════════════════════════════════

            DB::commit();
            
            // Redirection intelligente selon le rôle
            if ($user->isCashier() || $user->isAdmin()) {
                return redirect()->route('sales.caisse') 
                    ->with('success', '✅ Vente préparée ! En attente de paiement.');
            } else {
                return redirect()->route('sales.index') 
                    ->with('success', '✅ Vente envoyée au caissier ! Visible dans votre historique.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur création vente: " . $e->getMessage(), [
                'user_id' => $user->id,
                'client_id' => $request->input('client_id'),
                'payment_status' => $request->input('payment_status'),
            ]);
            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * 💰 CAISSIER : Liste des ventes à encaisser
     */
    public function caisse()
    {
        $user = Auth::user();
        if (!$user->isCashier() && !$user->isAdmin() && !$user->isSeller()) {
            abort(403, 'Accès réservé.');
        }

        $query = Sale::where('magasin_id', $user->magasin_id)
            ->where('status', 'pending_payment')
            ->with(['user', 'client', 'lines.product']);

        if ($user->isSeller() && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $pendingSales = $query->latest()->paginate(20);

        return view('sales.cashier.index', compact('pendingSales'));
    }

    /**
     * 👁️ CAISSIER : Voir le détail d'une vente en attente (Pour modification/suppression)
     */
    public function showCashier(Sale $sale)
    {
        $user = Auth::user();
        
        // Sécurité : Uniquement Caissier/Admin
        if (!$user->isCashier() && !$user->isAdmin()) {
            abort(403, 'Accès réservé au caissier.');
        }

        // Si la vente est déjà payée, on redirige vers le ticket
        if ($sale->status === 'completed') {
            return redirect()->route('sales.ticket', $sale)
                ->with('info', 'Cette vente est déjà payée.');
        }

        $sale->load(['user', 'client', 'lines.product', 'magasin']);
        return view('sales.cashier.show', compact('sale'));
    }

    /**
     * 🗑️ CAISSIER : Supprimer une ligne de vente (Retour stock auto)
     */
    public function destroyLine(SaleLine $line)
    {
        $sale = $line->sale;
        $user = Auth::user();

        // Sécurité : On ne modifie pas une vente payée
        if ($sale->status === 'completed') {
            abort(403, 'Impossible de modifier une vente déjà payée.');
        }
        
        // Permission
        if (!$user->isCashier() && !$user->isAdmin()) {
            abort(403, 'Accès réservé au caissier.');
        }

        DB::beginTransaction();
        try {
            $product = $line->product;
            $qty = $line->quantity;

            // 1. Réintégrer le stock
            $product->increment('stock_qty', $qty);
            
            // 2. Log mouvement de stock (Retour/Correction)
            StockMovement::create([
                'entity_id' => $sale->entity_id,
                'magasin_id' => $sale->magasin_id,
                'product_id' => $product->id,
                'type' => 'sale_correction', 
                'quantity' => $qty, 
                'stock_before' => $product->stock_qty - $qty,
                'stock_after' => $product->stock_qty,
                'user_id' => $user->id,
                'reference_id' => $sale->id,
                'notes' => "Suppression ligne par caissier (Vente #{$sale->reference})"
            ]);

            // 3. Supprimer la ligne
            $line->delete();

            // 4. Recalculer les totaux de la vente
            $newSubtotal = $sale->lines->sum('subtotal');
            
            // Gestion intelligente de la remise : on garde le montant sauf si > subtotal
            $newDiscount = min($sale->discount, $newSubtotal);
            $newTotal = $newSubtotal - $newDiscount;

            $sale->update([
                'subtotal' => $newSubtotal,
                'discount' => $newDiscount,
                'total' => $newTotal
            ]);

            DB::commit();
            return back()->with('success', "Article supprimé. Stock de '{$product->name}' réintégré (+{$qty}).");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }

    /**
     * 💰 CAISSIER : Valider le paiement + CRÉER L'ÉCRITURE COMPTABLE
     */
    public function processPayment(Request $request, Sale $sale)
    {
        $user = Auth::user();
        if (!$user->isCashier() && !$user->isAdmin()) abort(403);

        if ($sale->status !== 'pending_payment') {
            return back()->withErrors(['error' => 'Cette vente a déjà été traitée.']);
        }

        // Validation stricte
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,mobile_money,card',
            'paid_amount' => 'required|numeric|min:' . $sale->total,
        ]);

        DB::beginTransaction();
        try {
            // ✅ SÉCURITÉ : Vérification et correction du montant reçu
            $finalPaidAmount = floatval($validated['paid_amount']);
            
            if ($finalPaidAmount <= 0 || $finalPaidAmount < $sale->total) {
                $finalPaidAmount = $sale->total;
                Log::warning("Forçage du paid_amount pour la vente #{$sale->id}. Reçu: {$validated['paid_amount']}, Forcé: {$finalPaidAmount}");
            }

            $change = $finalPaidAmount - $sale->total;

            $sale->update([
                'status' => 'completed',
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $finalPaidAmount,
                'change_amount' => $change,
                'completed_at' => now(),
            ]);

            // ✅ MISE À JOUR DE LA CRÉANCE LIÉE (si elle existe)
            $receivable = Receivable::where('sale_id', $sale->id)->first();
            if ($receivable && $receivable->status !== 'paid') {
                $newPaid = $receivable->paid_amount + $finalPaidAmount;
                $receivable->update([
                    'paid_amount' => $newPaid,
                    'status' => $newPaid >= $receivable->original_amount ? 'paid' : 'partial',
                ]);
                Log::info("Créance #{$receivable->id} mise à jour suite au paiement de la vente #{$sale->reference}");
            }

            DB::commit();
            
            // ✅ CRÉATION AUTOMATIQUE DE L'ÉCRITURE COMPTABLE (Après commit pour ne pas bloquer la vente)
            try {
                if (class_exists(AccountingService::class)) {
                    $accounting = new AccountingService();
                    $accounting->recordSale($sale);
                    Log::info('Comptabilité : Écriture créée pour vente #' . $sale->reference);
                }
            } catch (\Exception $e) {
                // Si la compta échoue, on log l'erreur mais on ne bloque pas l'utilisateur
                Log::error('Comptabilité : Échec création écriture pour vente #' . $sale->reference, [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            
            return redirect()->route('sales.receipt', $sale)
                ->with('success', 'Paiement validé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur paiement vente #{$sale->id}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()]);
        }
    }

    /**
     * 🧾 Affichage du Reçu
     */
    public function receipt(Sale $sale)
    {
        $sale->load(['user', 'client', 'lines.product', 'magasin']);
        return view('sales.receipt', compact('sale'));
    }

    /**
     * 🎟️ Affichage du Ticket
     */
    public function ticket(Sale $sale)
    {
        $sale->load(['user', 'client', 'lines.product', 'magasin']);
        return view('sales.receipt', compact('sale'));
    }
}