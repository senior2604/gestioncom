<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'entity_id',
        'name',
        'code',
        'account_code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ✅ Relation : une catégorie appartient à une entité
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    // ✅ Relation : une catégorie a plusieurs dépenses
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // ✅ Scope : uniquement les catégories actives d'une entité
    public function scopeActive($query, $entityId = null)
    {
        $query->where('is_active', true);
        
        if ($entityId) {
            $query->where('entity_id', $entityId);
        }
        
        return $query;
    }

    // ✅ Scope : filtrer par entité (pour isolation multi-tenant)
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    // ✅ Helper : formatage du nom avec code
    public function getFullNameAttribute()
    {
        return $this->code ? "{$this->code} - {$this->name}" : $this->name;
    }
}