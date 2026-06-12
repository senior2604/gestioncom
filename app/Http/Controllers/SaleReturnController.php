<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleLine;
use App\Models\SaleReturn;
use App\Models\SaleReturnLine;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SaleReturnController extends Controller
{
    /**
     * 1. Affiche le formulaire de création de retour
     */
    public function create(Sale $sale)
    {
        $user = Auth::user();

        // Sécurité : Vente doit être complétée et non déjà totalement retournée
        if (!$sale->isCompleted()) {
            abort(403, 'Impossible de retourner une vente non payée.');
        }
        if ($sale->isFullyReturned()) {
            abort(403, 'Cette vente a déjà été entièrement retournée.');
        }
        
        // Permission : Seul Admin, Manager ou Caissier peut faire un retour
        if (!$user->isAdmin() && !$user->isStockManager() && !$user->isCashier()) {
            abort(403, 'Accès refusé.');
        }

        // Charger les lignes de la vente qui n'ont pas encore été totalement retournées
        // (Logique simplifiée : on affiche tout, le contrôleur vérifiera les quantités max au submit)
        $sale->load(['lines.product', 'client', 'magasin']);

        return view('sales.returns.create', compact('sale'));
    }

    /**
     * 2. Enregistre le retour (Crée l'Avoir et gère le stock)
     */
    public function store(Request $request, Sale $sale)
    {
        $user = Auth::user();

        // Permissions
        if (!$user->isAdmin() && !$user->isStockManager() && !$user->isCashier()) {
            abort(403);
        }

        // Validation stricte
        $validated = $request->validate([
            'lines' => 'required|array|min:1',
            'lines.*.sale_line_id' => 'required|exists:sale_lines,id',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.condition' => 'required|in:good,damaged,expired',
            'reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // 1. Vérifications préalables & Calcul du total
            $totalAmount = 0;
            $returnLinesData = [];

            foreach ($validated['lines'] as $inputLine) {
                $originalLine = SaleLine::with('product')->find($inputLine['sale_line_id']);
                
                if (!$originalLine || $originalLine->sale_id !== $sale->id) {
                    throw new \Exception("Ligne de vente invalide.");
                }

                // Vérifier quantité max retournable (Quantité vendue - Quantité déjà retournée)
                $alreadyReturned = SaleReturnLine::where('original_sale_line_id', $originalLine->id)->sum('quantity');
                $maxReturnable = $originalLine->quantity - $alreadyReturned;

                if ($inputLine['quantity'] > $maxReturnable) {
                    throw new \Exception("Quantité excessive pour le produit '{$originalLine->product->name}'. Max retournable : {$maxReturnable}");
                }

                $subtotal = $inputLine['quantity'] * $originalLine->unit_price;
                $totalAmount += $subtotal;

                $returnLinesData[] = [
                    'sale_line_id' => $originalLine->id,
                    'product_id' => $originalLine->product_id,
                    'quantity' => $inputLine['quantity'],
                    'unit_price' => $originalLine->unit_price,
                    'subtotal' => $subtotal,
                    'condition' => $inputLine['condition'],
                ];
            }

            // 2. Créer l'Avoir (SaleReturn)
            $saleReturn = SaleReturn::create([
                'entity_id' => $user->entity_id,
                'original_sale_id' => $sale->id,
                'client_id' => $sale->client_id,
                'magasin_id' => $sale->magasin_id,
                'user_id' => $user->id,
                'reference' => SaleReturn::generateReference(),
                'status' => 'validated', // Validé auto par simplicité, ou 'pending' si besoin d'approbation
                'total_amount' => $totalAmount,
                'reason' => $validated['reason'],
                'validated_at' => now(),
                'validated_by' => $user->id,
            ]);

            // 3. Créer les lignes et Gérer le Stock
            foreach ($returnLinesData as $lineData) {
                // Création ligne avoir
                SaleReturnLine::create([
                    'sale_return_id' => $saleReturn->id,
                    'original_sale_line_id' => $lineData['sale_line_id'],
                    'product_id' => $lineData['product_id'],
                    'quantity' => $lineData['quantity'],
                    'unit_price' => $lineData['unit_price'],
                    'subtotal' => $lineData['subtotal'],
                    'condition' => $lineData['condition'],
                ]);

                // Gestion Stock : Réintégration SEULEMENT si état 'good'
                if ($lineData['condition'] === 'good') {
                    $product = Product::lockForUpdate()->find($lineData['product_id']);
                    
                    if ($product) {
                        $oldQty = $product->stock_qty;
                        $product->increment('stock_qty', $lineData['quantity']);
                        
                        // Log mouvement de stock
                        StockMovement::create([
                            'entity_id' => $user->entity_id,
                            'magasin_id' => $sale->magasin_id,
                            'product_id' => $product->id,
                            'type' => 'sale_return_in',
                            'quantity' => $lineData['quantity'],
                            'stock_before' => $oldQty,
                            'stock_after' => $product->stock_qty,
                            'user_id' => $user->id,
                            'reference_id' => $saleReturn->id,
                            'notes' => "Retour client (Avoir #{$saleReturn->reference}) - État: Bon"
                        ]);
                    }
                } else {
                    // Si abîmé, on pourrait créer un mouvement de type 'damage_out' ou juste logguer
                    Log::info("Produit retourné abîmé/expiré non réintégré au stock vendu : ID {$lineData['product_id']}");
                }
            }

            DB::commit();

            return redirect()->route('sales.returns.show', $saleReturn)
                ->with('success', "✅ Avoir #{$saleReturn->reference} créé avec succès. Montant : " . number_format($totalAmount, 0, ',', ' ') . " FCFA");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création avoir : ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * 3. Affiche le détail de l'Avoir (PDF-like)
     */
    public function show(SaleReturn $saleReturn)
    {
        $saleReturn->load(['originalSale', 'client', 'lines.product', 'user', 'validatedBy']);
        return view('sales.returns.show', compact('saleReturn'));
    }

    /**
     * 4. Génère le PDF de l'Avoir
     */
    public function print(SaleReturn $saleReturn)
    {
        $saleReturn->load(['originalSale', 'client', 'lines.product', 'user']);
        
        // Utilisation de DomPDF (assure-toi d'avoir le package)
        // $pdf = Pdf::loadView('sales.returns.pdf', compact('saleReturn'));
        // return $pdf->stream('Avoir-' . $saleReturn->reference . '.pdf');
        
        // Pour l'instant, on affiche la vue simple
        return view('sales.returns.print', compact('saleReturn'));
    }
}