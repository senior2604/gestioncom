<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id',
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ✅ Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ✅ Scope: seulement les catégories actives
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ✅ Scope: par entity
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }
}