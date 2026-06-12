<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'entity_id',
        'category_id',
        'magasin_id',        // ⚠️ Gardé pour rétro-compatibilité (produit "par défaut")
        'reference',
        'name',
        'description',
        'unit',
        'purchase_price',
        'sale_price_gros',
        'sale_price_detail',
        'stock_qty',         // ⚠️ Gardé pour rétro-compatibilité (stock global ou par défaut)
        'min_stock',
        'barcode',
        'image_path',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price_gros' => 'decimal:2',
        'sale_price_detail' => 'decimal:2',
        'stock_qty' => 'integer',
        'min_stock' => 'integer',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * ⚠️ Relation BelongsTo gardée pour rétro-compatibilité
     * Utilise cette relation seulement pour les produits "par défaut" liés à un seul magasin.
     * Pour le multi-magasins, utilise la relation Many-to-Many `magasins()` ci-dessous.
     */
    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    /**
     * ✅ NOUVEAU : Relation Many-to-Many avec les magasins (stock par magasin)
     * Table pivot : product_magasin
     * Colonnes pivot : stock, seuil_alerte
     */
    public function magasins(): BelongsToMany
    {
        return $this->belongsToMany(Magasin::class, 'product_magasin')
                    ->withPivot('id', 'stock', 'seuil_alerte')
                    ->withTimestamps();
    }

    public function transferLines(): HasMany
    {
        return $this->hasMany(TransferLine::class);
    }

    public function transferRequestLines(): HasMany
    {
        return $this->hasMany(TransferRequestLine::class);
    }

    public function purchaseOrderLines(): HasMany
    {
        return $this->hasMany(PurchaseOrderLine::class);
    }

    public function saleLines(): HasMany
    {
        return $this->hasMany(SaleLine::class);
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
     * ✅ NOUVEAU : Récupérer le stock d'un produit pour un magasin spécifique
     * @param int|null $magasinId ID du magasin (null = utilise le stock global par défaut)
     * @return int Stock disponible
     */
    public function getStockForMagasin(?int $magasinId = null): int
    {
        // Si un magasin est spécifié, chercher dans la pivot
        if ($magasinId) {
            $pivot = $this->magasins->firstWhere('id', $magasinId)?->pivot;
            return $pivot?->stock ?? 0;
        }
        
        // Fallback : retourne le stock global (rétro-compatibilité)
        return $this->stock_qty ?? 0;
    }

    /**
     * ✅ MIS À JOUR : Vérifier si le stock est bas pour un magasin spécifique
     */
    public function isLowStock(?int $magasinId = null): bool
    {
        $stock = $this->getStockForMagasin($magasinId);
        return $stock <= $this->min_stock && $stock > 0;
    }

    /**
     * ✅ MIS À JOUR : Vérifier si le produit est en rupture pour un magasin spécifique
     */
    public function isOutOfStock(?int $magasinId = null): bool
    {
        return $this->getStockForMagasin($magasinId) <= 0;
    }

    /**
     * ✅ MIS À JOUR : Vérifier si le stock est suffisant pour un magasin spécifique
     */
    public function hasSufficientStock(?int $magasinId = null): bool
    {
        return $this->getStockForMagasin($magasinId) > $this->min_stock;
    }

    /**
     * ✅ MIS À JOUR : Statut du stock pour un magasin spécifique
     */
    public function getStockStatusAttribute(?int $magasinId = null): string
    {
        if ($this->isOutOfStock($magasinId)) {
            return 'out';
        }
        if ($this->isLowStock($magasinId)) {
            return 'low';
        }
        return 'ok';
    }

    /**
     * ✅ MIS À JOUR : Label du statut du stock
     */
    public function getStockStatusLabelAttribute(?int $magasinId = null): string
    {
        return match($this->getStockStatusAttribute($magasinId)) {
            'out' => 'Rupture',
            'low' => 'Faible',
            'ok' => 'OK',
            default => 'Inconnu',
        };
    }

    /**
     * ✅ MIS À JOUR : Calculer le déficit de stock pour un magasin spécifique
     */
    public function getStockDeficitAttribute(?int $magasinId = null): int
    {
        $stock = $this->getStockForMagasin($magasinId);
        if ($stock > $this->min_stock) {
            return 0;
        }
        return max(0, $this->min_stock - $stock);
    }

    /**
     * ✅ NOUVEAU : Obtenir la valeur du stock pour un magasin spécifique
     */
    public function getStockValueForMagasin(?int $magasinId = null): float
    {
        $stock = $this->getStockForMagasin($magasinId);
        return $stock * $this->purchase_price;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS DE PRIX
    |--------------------------------------------------------------------------
    */

    public function getSalePrice(string $type = 'detail'): float
    {
        return $type === 'gros' ? $this->sale_price_gros : $this->sale_price_detail;
    }

    public function getUnitMarginAttribute(): float
    {
        return $this->sale_price_detail - $this->purchase_price;
    }

    public function getMarginRateAttribute(): float
    {
        if ($this->purchase_price <= 0) {
            return 0;
        }
        return round((($this->sale_price_detail - $this->purchase_price) / $this->purchase_price) * 100, 2);
    }

    /**
     * ⚠️ Cette méthode utilise le stock global (stock_qty)
     * Pour une valeur par magasin, utilise getStockValueForMagasin()
     */
    public function getStockValueAttribute(): float
    {
        return $this->stock_qty * $this->purchase_price;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS D'AFFICHAGE
    |--------------------------------------------------------------------------
    */

    public function getDisplayNameAttribute(): string
    {
        return "{$this->reference} - {$this->name}";
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            return asset('storage/' . $this->image_path);
        }
        return 'https://via.placeholder.com/400x400/e4e4de/141412?text=' . urlencode($this->reference);
    }

    /**
     * ✅ MIS À JOUR : Vérifier la disponibilité pour la vente dans un magasin spécifique
     */
    public function isAvailableForSale(?int $magasinId = null): bool
    {
        return $this->is_active && !$this->isOutOfStock($magasinId);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES ELOQUENT (Query Builders)
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * ✅ MIS À JOUR : Scope low stock via la table pivot (multi-magasins)
     * @param int|null $magasinId Filtrer par magasin (optionnel)
     */
    public function scopeLowStock($query, ?int $magasinId = null)
    {
        if ($magasinId) {
            return $query->whereHas('magasins', function($q) use ($magasinId) {
                $q->where('magasin_id', $magasinId)
                  ->whereColumn('product_magasin.stock', '<=', 'products.min_stock')
                  ->where('product_magasin.stock', '>', 0);
            });
        }
        // Fallback : ancien comportement (stock global)
        return $query->whereColumn('stock_qty', '<=', 'min_stock');
    }

    /**
     * ✅ MIS À JOUR : Scope out of stock via la table pivot
     */
    public function scopeOutOfStock($query, ?int $magasinId = null)
    {
        if ($magasinId) {
            return $query->whereHas('magasins', function($q) use ($magasinId) {
                $q->where('magasin_id', $magasinId)
                  ->where('product_magasin.stock', '<=', 0);
            });
        }
        return $query->where('stock_qty', '<=', 0);
    }

    /**
     * ✅ MIS À JOUR : Scope in stock via la table pivot
     */
    public function scopeInStock($query, ?int $magasinId = null)
    {
        if ($magasinId) {
            return $query->whereHas('magasins', function($q) use ($magasinId) {
                $q->where('magasin_id', $magasinId)
                  ->where('product_magasin.stock', '>', 0);
            });
        }
        return $query->where('stock_qty', '>', 0);
    }

    public function scopeForEntity($query, int $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    /**
     * ✅ MIS À JOUR : Scope pour filtrer par magasin via la table pivot
     */
    public function scopeForMagasin($query, int $magasinId)
    {
        return $query->whereHas('magasins', function($q) use ($magasinId) {
            $q->where('magasin_id', $magasinId);
        });
    }

    public function scopeForCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('reference', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%");
        });
    }

    /**
     * ✅ NOUVEAU : Scope pour filtrer les produits selon l'utilisateur connecté
     * - Admin/StockManager : Voient TOUS les produits de l'entité
     * - Vendeur/Caissier : Ne voient QUE les produits de LEUR magasin (avec stock > 0)
     */
    public function scopeForUser($query, $user)
    {
        if (!$user || !$user->entity_id) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isAdmin() || $user->isStockManager()) {
            return $query->where('entity_id', $user->entity_id);
        }

        // Utilisateurs limités à leur magasin : filtrer via la pivot
        return $query->where('entity_id', $user->entity_id)
                     ->whereHas('magasins', function($q) use ($user) {
                         $q->where('magasin_id', $user->magasin_id)
                           ->where('product_magasin.stock', '>', 0);
                     });
    }

    /**
     * ✅ NOUVEAU : Scope pour trier par stock d'un magasin spécifique
     */
    public function scopeOrderByStockForMagasin($query, int $magasinId, string $direction = 'desc')
    {
        return $query->join('product_magasin', 'products.id', '=', 'product_magasin.product_id')
            ->where('product_magasin.magasin_id', $magasinId)
            ->orderBy('product_magasin.stock', $direction)
            ->select('products.*'); // Important pour ne pas casser la pagination Eloquent
    }
}