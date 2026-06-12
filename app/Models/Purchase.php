<?php
// app/Models/Purchase.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Traits\EntityScoped;

class Purchase extends Model
{
    use HasFactory, SoftDeletes, EntityScoped;

    protected $fillable = [
        'entity_id', 'client_id', 'magasin_id', 'reference',
        'purchase_date', 'total_amount', 'amount_paid',
        'payment_mode', 'status', 'user_id', 'notes', 'is_active',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'purchase_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Relations
    public function entity(): BelongsTo { return $this->belongsTo(Entity::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function magasin(): BelongsTo { return $this->belongsTo(Magasin::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}