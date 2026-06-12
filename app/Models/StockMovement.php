<?php
// app/Models/StockMovement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'entity_id',
        'product_id',
        'magasin_id',
        'user_id',
        'type', // transfer_in, transfer_out, sale, purchase, adjustment, etc.
        'quantity',
        'stock_before',
        'stock_after',
        'reference_type',
        'reference_id',
        'unit_cost',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'unit_cost' => 'decimal:2',
    ];

    // ✅ Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relation polymorphique vers la source (transfer, sale, etc.)
    public function reference()
    {
        return $this->morphTo();
    }

    // ✅ Helpers de type
    public function isIncoming(): bool
    {
        return in_array($this->type, ['transfer_in', 'purchase', 'adjustment_in']);
    }

    public function isOutgoing(): bool
    {
        return in_array($this->type, ['transfer_out', 'sale', 'adjustment_out']);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'transfer_in' => 'Entrée (Transfert)',
            'transfer_out' => 'Sortie (Transfert)',
            'sale' => 'Vente',
            'purchase' => 'Achat',
            'adjustment_in' => 'Ajustement (+)',
            'adjustment_out' => 'Ajustement (-)',
            default => ucfirst(str_replace('_', ' ', $this->type)),
        };
    }

    // ✅ Calculer la valeur du mouvement
    public function getValueAttribute(): float
    {
        return abs($this->quantity) * ($this->unit_cost ?? 0);
    }

    // ✅ Scope: par type
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // ✅ Scope: par produit
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    // ✅ Scope: par magasin
    public function scopeForMagasin($query, $magasinId)
    {
        return $query->where('magasin_id', $magasinId);
    }

    // ✅ Scope: entrées seulement
    public function scopeIncoming($query)
    {
        return $query->whereIn('type', ['transfer_in', 'purchase', 'adjustment_in']);
    }

    // ✅ Scope: sorties seulement
    public function scopeOutgoing($query)
    {
        return $query->whereIn('type', ['transfer_out', 'sale', 'adjustment_out']);
    }
}