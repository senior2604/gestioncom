<?php
// app/Models/TransferRequestLine.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferRequestLine extends Model
{
    protected $fillable = [
        'transfer_request_id',
        'product_id',
        'quantity_requested',
        'quantity_approved',
    ];

    protected $casts = [
        'quantity_requested' => 'integer',
        'quantity_approved' => 'integer',
    ];

    // ✅ Relations
    public function transferRequest(): BelongsTo
    {
        return $this->belongsTo(TransferRequest::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ Helper: quantité à utiliser (approuvée ou demandée)
    public function getEffectiveQuantityAttribute(): int
    {
        return $this->quantity_approved ?? $this->quantity_requested;
    }

    // ✅ Vérifier si la ligne a été approuvée
    public function isApproved(): bool
    {
        return !is_null($this->quantity_approved);
    }

    // ✅ Calculer la valeur estimée
    public function getEstimatedValueAttribute(): float
    {
        $qty = $this->quantity_requested;
        $price = $this->product?->purchase_price ?? 0;
        return $qty * $price;
    }
}