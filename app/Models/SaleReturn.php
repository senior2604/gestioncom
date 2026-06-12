<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleReturn extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'original_sale_id',
        'client_id',
        'magasin_id',
        'user_id',
        'reference',
        'status',
        'total_amount',
        'reason',
        'validated_at',
        'validated_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'validated_at' => 'datetime',
    ];

    // Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function originalSale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'original_sale_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(SaleReturnLine::class);
    }

    // Helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isValidated(): bool
    {
        return $this->status === 'validated';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    // Générateur de référence unique
    public static function generateReference(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        return 'AVOIR-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}