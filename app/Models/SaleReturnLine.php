<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleReturnLine extends Model
{
    protected $fillable = [
        'sale_return_id',
        'product_id',
        'original_sale_line_id',
        'quantity',
        'unit_price',
        'subtotal',
        'condition',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relations
    public function saleReturn(): BelongsTo
    {
        return $this->belongsTo(SaleReturn::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function originalSaleLine(): BelongsTo
    {
        return $this->belongsTo(SaleLine::class, 'original_sale_line_id');
    }
    
    // Calculer le subtotal automatiquement si besoin
    public static function boot()
    {
        parent::boot();
        
        static::saving(function ($line) {
            if (!$line->subtotal) {
                $line->subtotal = $line->quantity * $line->unit_price;
            }
        });
    }
}