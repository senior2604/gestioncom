<?php
// app/Models/Fournisseur.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Traits\EntityScoped;

class Fournisseur extends Model
{
    use HasFactory, SoftDeletes, EntityScoped;

    protected $fillable = [
        'entity_id',
        'name',
        'email',
        'phone',
        'address',
        'num_fiscal',
        'delivery_delay',
        'payment_conditions',
        'current_balance',
        'is_active',
    ];

    protected $casts = [
        'delivery_delay' => 'integer',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }
}