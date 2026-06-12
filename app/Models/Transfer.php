<?php
// app/Models/Transfer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transfer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'from_magasin_id',
        'to_magasin_id',
        'created_by',
        'approved_by',
        'shipped_by',
        'received_by',
        'cancelled_by',
        'reference',
        'status', // pending, approved, shipped, received, cancelled
        'is_exception',
        'exception_reason',
        'transfer_date',
        'expected_delivery_date',
        'actual_delivery_date',
        'approved_at',
        'shipped_at',
        'received_at',
        'cancelled_at',
        'total_items',
        'total_value',
        'notes',
        'rejection_reason',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'shipped_at' => 'datetime',
        'received_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'is_exception' => 'boolean',
        'total_items' => 'integer',
        'total_value' => 'decimal:2',
    ];

    // ✅ Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function fromMagasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'from_magasin_id');
    }

    public function toMagasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'to_magasin_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function shippedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shipped_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(TransferLine::class);
    }

    public function purchaseOrder(): HasOne
    {
        return $this->hasOne(PurchaseOrder::class);
    }

    public function transferRequest(): BelongsTo
    {
        return $this->belongsTo(TransferRequest::class, 'id', 'converted_transfer_id');
    }

    // ✅ Helpers de statut
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isShipped(): bool
    {
        return $this->status === 'shipped';
    }

    public function isReceived(): bool
    {
        return $this->status === 'received';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'shipped' => 'Expédié',
            'received' => 'Reçu',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status),
        };
    }

    // ✅ Vérifier si c'est une exception
    public function isException(): bool
    {
        return $this->is_exception;
    }

    // ✅ Calculer le total des items (si pas déjà calculé)
    public function calculateTotalItems(): int
    {
        return $this->lines->sum('quantity');
    }

    // ✅ Calculer la valeur totale (si pas déjà calculée)
    public function calculateTotalValue(): float
    {
        return $this->lines->sum(fn($line) => $line->quantity * ($line->unit_cost ?? 0));
    }

    // ✅ Scope: par statut
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // ✅ Scope: par entité
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    // ✅ Scope: transferts en attente
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // ✅ Générer une référence unique
    public static function generateReference(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        return 'TRF-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}