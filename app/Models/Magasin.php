<?php
// app/Models/Magasin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Magasin extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'parent_id',
        'name',
        'code',
        'type', // entrepot, magasin, boutique
        'address',
        'phone',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ELOQUENT
    |--------------------------------------------------------------------------
    */

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Magasin::class, 'parent_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * ⚠️ Ancienne relation HasMany gardée pour rétro-compatibilité
     * Utilisée uniquement pour les produits liés directement via magasin_id (stock global)
     * Pour le multi-magasins, utilise la relation Many-to-Many `products()` ci-dessous.
     */
    public function productsDirect(): HasMany
    {
        return $this->hasMany(Product::class, 'magasin_id');
    }

    /**
     * ✅ NOUVEAU : Relation Many-to-Many avec les produits (stock par magasin)
     * Table pivot : product_magasin
     * Colonnes pivot : stock, seuil_alerte
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_magasin')
                    ->withPivot('id', 'stock', 'seuil_alerte')
                    ->withTimestamps();
    }

    public function transfersFrom(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_magasin_id');
    }

    public function transfersTo(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_magasin_id');
    }

    public function transferRequestsFrom(): HasMany
    {
        return $this->hasMany(TransferRequest::class, 'from_magasin_id');
    }

    public function transferRequestsTo(): HasMany
    {
        return $this->hasMany(TransferRequest::class, 'to_magasin_id');
    }

    public function purchaseOrdersAsSupplier(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'supplier_magasin_id');
    }

    public function purchaseOrdersAsCustomer(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'customer_magasin_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS DE STOCK (Multi-magasins)
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ NOUVEAU : Récupérer le stock d'un produit spécifique dans ce magasin
     * @param int $productId ID du produit
     * @return int Stock disponible
     */
    public function getStockForProduct(int $productId): int
    {
        $pivot = $this->products->firstWhere('id', $productId)?->pivot;
        return $pivot?->stock ?? 0;
    }

    /**
     * ✅ NOUVEAU : Vérifier si un produit est en rupture dans ce magasin
     */
    public function isProductOutOfStock(int $productId): bool
    {
        return $this->getStockForProduct($productId) <= 0;
    }

    /**
     * ✅ NOUVEAU : Vérifier si un produit a un stock faible dans ce magasin
     */
    public function isProductLowStock(int $productId): bool
    {
        $product = $this->products->firstWhere('id', $productId);
        if (!$product) return true;
        
        $stock = $this->getStockForProduct($productId);
        return $stock <= $product->min_stock && $stock > 0;
    }

    /**
     * ✅ NOUVEAU : Obtenir la valeur totale du stock de ce magasin
     * @param string $priceType 'purchase' ou 'sale' pour le type de prix utilisé
     * @return float Valeur totale du stock
     */
    public function getTotalStockValue(string $priceType = 'purchase'): float
    {
        $total = 0;
        
        foreach ($this->products as $product) {
            $stock = $product->pivot->stock ?? 0;
            $price = $priceType === 'sale' 
                ? $product->sale_price_detail 
                : $product->purchase_price;
            $total += $stock * $price;
        }
        
        return $total;
    }

    /**
     * ✅ NOUVEAU : Obtenir le nombre total de produits en rupture dans ce magasin
     */
    public function getOutOfStockCount(): int
    {
        return $this->products->filter(function ($product) {
            return ($product->pivot->stock ?? 0) <= 0;
        })->count();
    }

    /**
     * ✅ NOUVEAU : Obtenir le nombre total de produits avec stock faible dans ce magasin
     */
    public function getLowStockCount(): int
    {
        return $this->products->filter(function ($product) {
            $stock = $product->pivot->stock ?? 0;
            return $stock > 0 && $stock <= ($product->min_stock ?? 10);
        })->count();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS DE TYPE
    |--------------------------------------------------------------------------
    */

    public function isEntrepot(): bool
    {
        return $this->type === 'entrepot';
    }

    public function isMagasin(): bool
    {
        return $this->type === 'magasin';
    }

    public function isBoutique(): bool
    {
        return $this->type === 'boutique';
    }

    /**
     * ✅ NOUVEAU : Vérifier si ce magasin est un entrepôt principal
     */
    public function isMainWarehouse(): bool
    {
        return $this->isEntrepot() && $this->parent_id === null;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES ELOQUENT
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * ✅ NOUVEAU : Scope pour filtrer les magasins qui ont un produit en stock
     */
    public function scopeHasProductInStock($query, int $productId, int $minStock = 1)
    {
        return $query->whereHas('products', function($q) use ($productId, $minStock) {
            $q->where('product_id', $productId)
              ->where('product_magasin.stock', '>=', $minStock);
        });
    }

    /**
     * ✅ NOUVEAU : Scope pour filtrer les magasins avec des produits en rupture
     */
    public function scopeHasOutOfStockProducts($query)
    {
        return $query->whereHas('products', function($q) {
            $q->where('product_magasin.stock', '<=', 0);
        });
    }

    /**
     * ✅ NOUVEAU : Scope pour filtrer les magasins avec des produits à stock faible
     */
    public function scopeHasLowStockProducts($query, ?int $threshold = null)
    {
        return $query->whereHas('products', function($q) use ($threshold) {
            if ($threshold !== null) {
                $q->whereColumn('product_magasin.stock', '<=', 'products.min_stock')
                  ->where('product_magasin.stock', '>', 0);
            } else {
                $q->where('product_magasin.stock', '<', 10) // défaut: seuil à 10
                  ->where('product_magasin.stock', '>', 0);
            }
        });
    }

    /**
     * ✅ NOUVEAU : Scope pour trier les magasins par valeur totale de stock
     */
    public function scopeOrderByTotalStockValue($query, string $direction = 'desc', string $priceType = 'purchase')
    {
        // Note: Ce scope nécessite un calcul en PHP ou une sous-requête complexe
        // Pour une optimisation, préférez charger les relations et trier en collection
        return $query; // Placeholder - implémentation avancée si nécessaire
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES UTILITAIRES
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ NOUVEAU : Attacher un produit à ce magasin avec un stock initial
     * @param Product|int $product Produit ou ID
     * @param int $stock Quantité initiale
     * @param int $seuilAlerte Seuil d'alerte (défaut: 10)
     * @return $this
     */
    public function attachProduct($product, int $stock = 0, int $seuilAlerte = 10): self
    {
        $productId = $product instanceof Product ? $product->id : $product;
        
        $this->products()->syncWithoutDetaching([
            $productId => [
                'stock' => $stock,
                'seuil_alerte' => $seuilAlerte,
            ]
        ]);
        
        return $this;
    }

    /**
     * ✅ NOUVEAU : Mettre à jour le stock d'un produit dans ce magasin
     * @param Product|int $product Produit ou ID
     * @param int $quantity Quantité à ajouter (négatif pour retirer)
     * @return int Nouveau stock
     * @throws \Exception Si le stock devient négatif
     */
    public function updateProductStock($product, int $quantity): int
    {
        $productId = $product instanceof Product ? $product->id : $product;
        
        $pivot = $this->products()
            ->wherePivot('product_id', $productId)
            ->firstOrFail()
            ->pivot;
        
        $newStock = $pivot->stock + $quantity;
        
        if ($newStock < 0) {
            throw new \Exception("Stock insuffisant : impossible de retirer {$quantity} unités (stock actuel: {$pivot->stock})");
        }
        
        $pivot->update(['stock' => $newStock]);
        
        // Créer un mouvement de stock pour la traçabilité
        // StockMovement::create([...]);
        
        return $newStock;
    }

    /**
     * ✅ NOUVEAU : Vérifier si ce magasin peut fournir une quantité d'un produit
     */
    public function canFulfillProduct($product, int $quantity): bool
    {
        $productId = $product instanceof Product ? $product->id : $product;
        return $this->getStockForProduct($productId) >= $quantity;
    }

    /**
     * ✅ NOUVEAU : Obtenir le nom complet avec type
     */
    public function getFullNameAttribute(): string
    {
        $typeLabel = match($this->type) {
            'entrepot' => '🏭',
            'magasin' => '🏪',
            'boutique' => '🛍️',
            default => '📦',
        };
        return "{$typeLabel} {$this->name}";
    }
}