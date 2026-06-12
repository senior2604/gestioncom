<?php
// app/Models/TransferLine.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferLine extends Model
{
    protected $fillable = [
        'transfer_id',
        'product_id',
        'quantity',
        'quantity_requested',
        'quantity_approved',
        'quantity_shipped',
        'quantity_received',
        'unit_cost',
        'notes',
        'batch_number',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'quantity_requested' => 'integer',
        'quantity_approved' => 'integer',
        'quantity_shipped' => 'integer',
        'quantity_received' => 'integer',
        'unit_cost' => 'decimal:2',
    ];

    // ✅ Relations
    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ Helpers de quantité
    public function getDisplayQuantityAttribute(): int
    {
        // Retourne la quantité la plus pertinente selon le statut
        return $this->quantity_received ?? 
               $this->quantity_shipped ?? 
               $this->quantity_approved ?? 
               $this->quantity_requested ?? 
               $this->quantity ?? 
               0;
    }

    // ✅ Calculer la valeur de la ligne
    public function getTotalValueAttribute(): float
    {
        return ($this->quantity ?? 0) * ($this->unit_cost ?? 0);
    }

    // ✅ Vérifier si la ligne est complètement reçue
    public function isFullyReceived(): bool
    {
        return $this->quantity_received >= ($this->quantity_requested ?? 0);
    }

    // ✅ Vérifier s'il reste à recevoir
    public function getRemainingToReceiveAttribute(): int
    {
        $requested = $this->quantity_requested ?? 0;
        $received = $this->quantity_received ?? 0;
        return max(0, $requested - $received);
    }
}