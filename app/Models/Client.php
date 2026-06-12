<?php
// app/Models/Client.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;  // ← Ajouter cet import
use App\Models\Traits\EntityScoped;

class Client extends Model
{
    use HasFactory, SoftDeletes, EntityScoped;

    protected $fillable = [
        'entity_id', 'name', 'email', 'phone', 'address',
        'num_fiscal', 'credit_limit', 'current_balance',
        'category', 'payment_mode', 'is_active',
        'purchase_count', 'total_revenue', 'last_purchase_date', 'zone', 'notes',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'last_purchase_date' => 'date',
    ];

    // Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    // ✅ NOUVELLE RELATION : Purchases (ventes/achats du client)
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'client_id');
    }

    // Helpers
    public function isVip(): bool
    {
        return $this->category === 'vip';
    }

    public function hasCreditAvailable(): bool
    {
        return $this->current_balance < $this->credit_limit;
    }

    public function getAvailableCreditAttribute(): float
    {
        return $this->credit_limit - $this->current_balance;
    }
}