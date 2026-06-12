<?php
// app/Models/Sale.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\EntityScoped;

class Sale extends Model
{
    use HasFactory, SoftDeletes, EntityScoped;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'entity_id',
        'magasin_id',
        'client_id',
        'user_id',
        'reference',
        'sale_date',
        'subtotal',
        'discount',
        'discount_type',
        'total',
        'status',
        'notes',
        
        // Champs de paiement
        'paid_amount',
        'payment_method',
        'change_amount',
        'completed_at',
    ];

    /**
     * Conversion des attributs.
     */
    protected $casts = [
        'sale_date' => 'date',
        'completed_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    // Constantes de statut
    public const STATUS_PENDING = 'pending_payment';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ELOQUENT
    |--------------------------------------------------------------------------
    */

    public function entity(): BelongsTo 
    { 
        return $this->belongsTo(Entity::class); 
    }

    public function magasin(): BelongsTo 
    { 
        return $this->belongsTo(Magasin::class); 
    }

    public function client(): BelongsTo 
    { 
        return $this->belongsTo(Client::class); 
    }

    public function user(): BelongsTo 
    { 
        return $this->belongsTo(User::class); 
    }

    public function lines(): HasMany 
    { 
        return $this->hasMany(SaleLine::class); 
    }

    public function payments(): HasMany 
    { 
        return $this->hasMany(SalePayment::class); 
    }

    // ✅ NOUVEAU : Relation vers les retours (Avoirs)
    public function returns(): HasMany 
    { 
        return $this->hasMany(SaleReturn::class, 'original_sale_id'); 
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS & ATTRIBUTS VIRTUELS
    |--------------------------------------------------------------------------
    */

    public static function generateReference(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('VNT-%s-%05d', $year, $count);
    }

    public function isCompleted(): bool 
    { 
        return $this->status === self::STATUS_COMPLETED; 
    }

    public function isCancelled(): bool 
    { 
        return $this->status === self::STATUS_CANCELLED; 
    }

    public function isPending(): bool 
    { 
        return $this->status === self::STATUS_PENDING; 
    }

    public function getDiscountLabelAttribute(): string 
    {
        if (!$this->discount || $this->discount <= 0) {
            return 'Aucune';
        }
        return '-' . number_format($this->discount, 0, ',', ' ') . ' FCFA';
    }
    
    public function getDiscountPercentageAttribute(): float
    {
        if ($this->subtotal <= 0) return 0.0;
        return round(($this->discount / $this->subtotal) * 100, 2);
    }

    // ✅ NOUVEAU : Calcule le montant total déjà retourné pour cette vente
    public function getReturnedAmountAttribute(): float
    {
        // On somme les montants des avoirs validés ou remboursés liés à cette vente
        return $this->returns()
            ->whereIn('status', ['validated', 'refunded'])
            ->sum('total_amount');
    }

    // ✅ NOUVEAU : Vérifie si la vente a été entièrement retournée
    public function isFullyReturned(): bool
    {
        // On compare avec une petite tolérance pour les flottants
        return $this->returned_amount >= ($this->total - 0.01);
    }
    
    // ✅ NOUVEAU : Vérifie si un retour est possible (si pas déjà tout retourné)
    public function canBeReturned(): bool
    {
        return $this->isCompleted() && !$this->isFullyReturned() && !$this->isCancelled();
    }
}