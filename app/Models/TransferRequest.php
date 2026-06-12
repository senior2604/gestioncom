<?php
// app/Models/TransferRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransferRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'from_magasin_id',
        'to_magasin_id',
        'created_by',
        'approved_by',
        'reference',
        'status', // pending_request, approved, rejected, converted
        'justification',
        'rejection_reason',
        'converted_transfer_id',
        'converted_order_id',
    ];

    protected $casts = [
        'converted_transfer_id' => 'integer',
        'converted_order_id' => 'integer',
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

    public function lines(): HasMany
    {
        return $this->hasMany(TransferRequestLine::class);
    }

    public function convertedTransfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class, 'converted_transfer_id');
    }

    public function convertedOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'converted_order_id');
    }

    // ✅ Helpers de statut
    public function isPending(): bool
    {
        return $this->status === 'pending_request';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isConverted(): bool
    {
        return $this->status === 'converted';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending_request' => 'En attente',
            'approved' => 'Approuvée',
            'rejected' => 'Refusée',
            'converted' => 'Convertie',
            default => ucfirst($this->status),
        };
    }

    // ✅ Calculer le total des items demandés
    public function getTotalItemsAttribute(): int
    {
        return $this->lines->sum('quantity_requested');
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

    // ✅ Scope: demandes en attente
    public function scopePending($query)
    {
        return $query->where('status', 'pending_request');
    }

    // ✅ Générer une référence unique
    public static function generateReference(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        return 'BD-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}