<?php
// app/Http/Controllers/DashboardController.php — VERSION FINALE (toutes les stats via collection PHP)

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\TransferRequest;
use App\Models\PurchaseOrder;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $entityId = $user->entity_id;
        
        // 🔍 DEBUG 1: Infos utilisateur
        Log::info('=== DASHBOARD DEBUG START ===', [
            'user_id' => $user->id,
            'role' => $user->role,
            'entity_id' => $entityId,
            'user_magasin_id' => $user->magasin_id,
            'user_magasin_name' => $user->magasin?->name,
        ]);
        
        // ✅ Déterminer le magasin concerné
        $currentMagasinId = $user->magasin_id 
            ?? Magasin::where('entity_id', $entityId)
                ->where('is_active', true)
                ->value('id');
        
        Log::info('DEBUG: currentMagasinId déterminé', ['value' => $currentMagasinId]);
        
        // 🔍 DEBUG 2: Vérifier la table pivot
        $pivotCount = DB::table('product_magasin')
            ->where('magasin_id', $currentMagasinId)
            ->count();
        
        Log::info('DEBUG: product_magasin count', [
            'magasin_id' => $currentMagasinId,
            'count' => $pivotCount,
        ]);
        
        // 🔍 DEBUG 3: Vérifier un produit spécifique
        $sampleProduct = Product::where('entity_id', $entityId)
            ->where('is_active', true)
            ->whereHas('magasins', fn($q) => $q->where('magasin_id', $currentMagasinId))
            ->with(['magasins' => fn($q) => $q->where('magasin_id', $currentMagasinId)->withPivot('stock')])
            ->first();
        
        if ($sampleProduct) {
            $stockViaHelper = $sampleProduct->getStockForMagasin($currentMagasinId);
            $stockViaPivot = $sampleProduct->magasins->first()?->pivot->stock ?? null;
            
            Log::info('DEBUG: Sample product stock', [
                'product_id' => $sampleProduct->id,
                'product_name' => $sampleProduct->name,
                'stock_via_helper' => $stockViaHelper,
                'stock_via_pivot' => $stockViaPivot,
                'stock_qty_global' => $sampleProduct->stock_qty,
            ]);
        }
        
        // ✅ Stats communes — out_of_stock et low_stock_products calculés via collection PHP
        $stats = [
            'total_products' => Product::where('entity_id', $entityId)->where('is_active', true)->count(),
            'current_magasin_id' => $currentMagasinId,
        ];
        
        // ✅ CORRECTION : Charger TOUS les produits de l'entité SANS whereHas bloquant
        if ($currentMagasinId) {
            $allProducts = Product::where('entity_id', $entityId)
                ->where('is_active', true)
                ->with(['magasins' => fn($q) => $q->where('magasin_id', $currentMagasinId)->withPivot('stock', 'seuil_alerte')])
                ->get();
            
            // Compter via getStockForMagasin() qui a son propre fallback sur stock_qty
            $stats['out_of_stock'] = $allProducts->filter(
                fn($p) => $p->getStockForMagasin($currentMagasinId) <= 0
            )->count();
            
            $stats['low_stock_products'] = $allProducts->filter(
                fn($p) => $p->getStockForMagasin($currentMagasinId) > 0
                      && $p->getStockForMagasin($currentMagasinId) <= $p->min_stock
            )->count();
            
            Log::info('DEBUG: Stock stats via collection', [
                'magasin_id' => $currentMagasinId,
                'products_loaded' => $allProducts->count(),
                'out_of_stock' => $stats['out_of_stock'],
                'low_stock_products' => $stats['low_stock_products'],
            ]);
        } else {
            $stats['out_of_stock'] = 0;
            $stats['low_stock_products'] = 0;
        }
        
        Log::info('DEBUG: Stats calculées', [
            'total_products' => $stats['total_products'],
            'low_stock_products' => $stats['low_stock_products'],
            'out_of_stock' => $stats['out_of_stock'],
        ]);
        
        // ✅ Données spécifiques au rôle
        if ($user->isAdmin() || $user->isStockManager() || $user->isAccountant()) {
            $stats['pending_transfers'] = Transfer::where('entity_id', $entityId)->where('status', 'pending')->count();
            $stats['pending_requests'] = TransferRequest::where('entity_id', $entityId)->where('status', 'pending_request')->count();
            $stats['total_transfer_value'] = Transfer::where('entity_id', $entityId)->where('status', 'received')->sum('total_value');
            
            $stockMovements = StockMovement::where('entity_id', $entityId)
                ->where('created_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(created_at) as date, SUM(quantity) as net_movement')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
            $stats['stock_trend'] = $stockMovements;
            
            $stats['total_stock_value'] = DB::table('product_magasin')
                ->join('products', 'products.id', '=', 'product_magasin.product_id')
                ->where('products.entity_id', $entityId)
                ->where('products.is_active', true)
                ->sum(DB::raw('product_magasin.stock * products.purchase_price'));
                
        } elseif ($user->isSeller()) {
            $magasinId = $user->magasin_id ?? $currentMagasinId;
            
            Log::info('DEBUG: Seller branch', ['magasinId' => $magasinId]);
            
            $stats['my_pending_requests'] = TransferRequest::where('created_by', $user->id)->where('status', 'pending_request')->count();
            
            $stats['my_products'] = Product::whereHas('magasins', function($q) use ($magasinId) {
                    $q->where('magasin_id', $magasinId);
                })
                ->where('entity_id', $entityId)
                ->where('is_active', true)
                ->count();
                
            Log::info('DEBUG: my_products count', ['count' => $stats['my_products']]);
                
            $recentTransfers = Transfer::where(function($q) use ($magasinId) {
                    $q->where('from_magasin_id', $magasinId)->orWhere('to_magasin_id', $magasinId);
                })
                ->with(['fromMagasin', 'toMagasin'])
                ->latest()
                ->take(5)
                ->get();
            $stats['recent_transfers'] = $recentTransfers;
            
            $stats['my_stock_value'] = DB::table('product_magasin')
                ->join('products', 'products.id', '=', 'product_magasin.product_id')
                ->where('products.entity_id', $entityId)
                ->where('products.is_active', true)
                ->where('product_magasin.magasin_id', $magasinId)
                ->sum(DB::raw('product_magasin.stock * products.purchase_price'));
                
            Log::info('DEBUG: my_stock_value', ['value' => $stats['my_stock_value']]);
                
        } elseif ($user->isCashier()) {
            // ✅ CORRECTION FINALE : Cashier — critical_stock via collection PHP (MÊME LOGIQUE)
            $magasinId = $user->magasin_id ?? $currentMagasinId;
            
            $stats['incoming_transfers'] = Transfer::where('to_magasin_id', $magasinId)
                ->whereIn('status', ['pending', 'approved', 'shipped'])
                ->count();
                
            $stats['my_products'] = Product::whereHas('magasins', function($q) use ($magasinId) {
                    $q->where('magasin_id', $magasinId);
                })
                ->where('entity_id', $entityId)
                ->where('is_active', true)
                ->count();
            
            // ✅ Charger TOUS les produits + filtrage PHP via getStockForMagasin()
            $allProducts = Product::where('entity_id', $entityId)
                ->where('is_active', true)
                ->with(['magasins' => fn($q) => $q->where('magasin_id', $magasinId)->withPivot('stock', 'seuil_alerte')])
                ->get();
            
            // Filtrer les produits avec stock <= 5 via le helper (avec fallback)
            $stats['critical_stock'] = $allProducts->filter(
                fn($p) => $p->getStockForMagasin($magasinId) <= 5
            )->take(5);
            
            Log::info('DEBUG: critical_stock via collection', [
                'magasin_id' => $magasinId,
                'critical_count' => $stats['critical_stock']->count(),
            ]);
            
            $stats['my_stock_value'] = DB::table('product_magasin')
                ->join('products', 'products.id', '=', 'product_magasin.product_id')
                ->where('products.entity_id', $entityId)
                ->where('products.is_active', true)
                ->where('product_magasin.magasin_id', $magasinId)
                ->sum(DB::raw('product_magasin.stock * products.purchase_price'));
        }
        
        // ✅ Alertes
        $alerts = [];
        
        if ($stats['out_of_stock'] > 0) {
            $alerts[] = [
                'type' => 'error',
                'message' => "{$stats['out_of_stock']} produit(s) en RUPTURE (stock = 0)",
                'action' => route('products.index', ['stock_filter' => 'out', 'magasin_id' => $currentMagasinId]),
            ];
        }
        
        if ($stats['low_stock_products'] > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$stats['low_stock_products']} produit(s) en stock faible",
                'action' => route('products.index', ['stock_filter' => 'low', 'magasin_id' => $currentMagasinId]),
            ];
        }
        
        if (($user->isAdmin() || $user->isStockManager()) && $stats['pending_requests'] > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$stats['pending_requests']} demande(s) de transfert en attente",
                'action' => route('stock.transfer-requests.index', ['status' => 'pending_request']),
            ];
        }
        
        if ($user->isCashier() && $stats['critical_stock']->isNotEmpty()) {
            $alerts[] = [
                'type' => 'error',
                'message' => $stats['critical_stock']->count() . " produit(s) en rupture imminente (≤ 5 unités)",
                'action' => route('products.index', ['stock_filter' => 'out', 'magasin_id' => $currentMagasinId]),
            ];
        }
        
        $stats['alerts'] = $alerts;
        
        Log::info('=== DASHBOARD DEBUG END ===', $stats);
        
        // 🔍 DEBUG FINAL: Dump dans la vue si env=local
        if (app()->environment('local')) {
            $debugData = [
                'user_magasin_id' => $user->magasin_id,
                'currentMagasinId' => $currentMagasinId,
                'pivot_count' => $pivotCount,
                'sample_product' => $sampleProduct ? [
                    'id' => $sampleProduct->id,
                    'name' => $sampleProduct->name,
                    'stock_via_helper' => $sampleProduct->getStockForMagasin($currentMagasinId),
                    'stock_via_pivot' => $sampleProduct->magasins->first()?->pivot->stock ?? null,
                    'stock_qty_global' => $sampleProduct->stock_qty,
                ] : null,
                'stats' => $stats,
            ];
            $stats['_debug'] = $debugData;
        }
        
        return view('dashboard.index', compact('stats', 'user'));
    }

    private function getStockValue(int $entityId, ?int $magasinId = null): float
    {
        $query = DB::table('product_magasin')
            ->join('products', 'products.id', '=', 'product_magasin.product_id')
            ->where('products.entity_id', $entityId)
            ->where('products.is_active', true);
            
        if ($magasinId) {
            $query->where('product_magasin.magasin_id', $magasinId);
        }
        
        return $query->sum(DB::raw('COALESCE(product_magasin.stock, 0) * products.purchase_price'));
    }

    public function stockAlerts()
    {
        $user = auth()->user();
        $entityId = $user->entity_id;
        $magasinId = $user->magasin_id ?? null;
        
        $query = Product::where('entity_id', $entityId)
            ->where('is_active', true)
            ->whereHas('magasins', function($q) use ($magasinId) {
                $q->whereColumn('product_magasin.stock', '<=', 'products.min_stock')
                  ->where('product_magasin.stock', '>', 0);
                  
                if ($magasinId && !$user->isAdmin() && !$user->isStockManager()) {
                    $q->where('magasin_id', $magasinId);
                }
            });
            
        if (!$user->isAdmin() && !$user->isStockManager() && $magasinId) {
            $query->whereHas('magasins', function($q) use ($magasinId) {
                $q->where('magasin_id', $magasinId);
            });
        }
        
        $alerts = $query->with(['magasins' => function($q) use ($magasinId) {
                if ($magasinId) {
                    $q->where('magasin_id', $magasinId);
                }
            }, 'category'])
            ->take(10)
            ->get()
            ->map(function($p) use ($magasinId) {
                $stockInMagasin = $p->getStockForMagasin($magasinId);
                $magasin = $p->magasins->firstWhere('id', $magasinId);
                
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'reference' => $p->reference,
                    'stock' => $stockInMagasin,
                    'min' => $p->min_stock,
                    'magasin' => $magasin?->name ?? '—',
                    'category' => $p->category?->name ?? '—',
                ];
            });
            
        return response()->json(['alerts' => $alerts]);
    }

    public function recentTransfers()
    {
        $user = auth()->user();
        
        $query = Transfer::where('entity_id', $user->entity_id);
        
        if (!$user->isAdmin() && !$user->isStockManager()) {
            $query->where(function($q) use ($user) {
                $q->where('from_magasin_id', $user->magasin_id)
                  ->orWhere('to_magasin_id', $user->magasin_id);
            });
        }
        
        $transfers = $query->with(['fromMagasin', 'toMagasin'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'reference' => $t->reference,
                'status' => $t->status_label,
                'from' => $t->fromMagasin?->name,
                'to' => $t->toMagasin?->name,
                'date' => $t->created_at->format('d/m/Y'),
                'value' => number_format($t->total_value, 0, ',', ' '),
            ]);
            
        return response()->json(['transfers' => $transfers]);
    }
}