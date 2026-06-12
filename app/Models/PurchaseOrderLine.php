<?php
// app/Models/PurchaseOrderLine.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderLine extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'unit_cost',
        'total_ht',
        'tva_rate',
        'total_ttc',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'tva_rate' => 'integer',
        'total_ttc' => 'decimal:2',
    ];

    // ✅ Relations
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ Calculer total_ht si pas défini
    public function calculateTotalHt(): void
    {
        $this->total_ht = $this->quantity * $this->unit_price;
        $this->total_ttc = $this->total_ht * (1 + $this->tva_rate / 100);
    }

    // ✅ Calculer la marge
    public function getMarginAttribute(): float
    {
        return $this->total_ht - ($this->quantity * ($this->unit_cost ?? 0));
    }

    // ✅ Calculer le taux de marge en %
    public function getMarginRateAttribute(): float
    {
        $cost = $this->quantity * ($this->unit_cost ?? 0);
        if ($cost == 0) return 0;
        return (($this->total_ht - $cost) / $cost) * 100;
    }
}