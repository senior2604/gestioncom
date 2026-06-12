<?php
// app/Models/PurchaseOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'supplier_magasin_id',
        'customer_magasin_id',
        'created_by',
        'validated_by',
        'reference',
        'status', // drafted, validated, invoiced, paid, cancelled
        'transfer_id',
        'transfer_request_id',
        'invoice_id',
        'total_ht',
        'total_tva',
        'total_ttc',
        'tva_rate',
        'notes',
        'order_date',
        'expected_delivery_date',
    ];

    protected $casts = [
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'tva_rate' => 'integer',
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
    ];

    // ✅ Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function supplierMagasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'supplier_magasin_id');
    }

    public function customerMagasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'customer_magasin_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function transferRequest(): BelongsTo
    {
        return $this->belongsTo(TransferRequest::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(PurchaseOrderLine::class);
    }

    // ✅ Helpers de statut
    public function isDrafted(): bool
    {
        return $this->status === 'drafted';
    }

    public function isValidated(): bool
    {
        return $this->status === 'validated';
    }

    public function isInvoiced(): bool
    {
        return $this->status === 'invoiced';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'drafted' => 'Brouillon',
            'validated' => 'Validé',
            'invoiced' => 'Facturé',
            'paid' => 'Payé',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status),
        };
    }

    // ✅ Calculer les totaux si pas déjà faits
    public function calculateTotals(): void
    {
        $this->total_ht = $this->lines->sum('total_ht');
        $this->total_tva = $this->lines->sum(fn($l) => $l->total_ht * ($this->tva_rate / 100));
        $this->total_ttc = $this->total_ht + $this->total_tva;
        $this->save();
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

    // ✅ Scope: commandes validées
    public function scopeValidated($query)
    {
        return $query->where('status', 'validated');
    }

    // ✅ Générer une référence unique
    public static function generateReference(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        return 'BC-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}