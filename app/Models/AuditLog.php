<?php
// app/Models/AuditLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'entity_id',
        'user_id',
        'action',
        'table_name',
        'record_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'record_id' => 'integer',
    ];

    // ✅ Relations
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Helpers d'action
    public function isCreate(): bool
    {
        return $this->action === 'created';
    }

    public function isUpdate(): bool
    {
        return $this->action === 'updated';
    }

    public function isDelete(): bool
    {
        return $this->action === 'deleted';
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'created' => 'Création',
            'updated' => 'Modification',
            'deleted' => 'Suppression',
            'approved' => 'Approbation',
            'rejected' => 'Rejet',
            'shipped' => 'Expédition',
            'received' => 'Réception',
            default => ucfirst($this->action),
        };
    }

    // ✅ Scope: par table
    public function scopeForTable($query, $tableName)
    {
        return $query->where('table_name', $tableName);
    }

    // ✅ Scope: par utilisateur
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ✅ Scope: par entité
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    // ✅ Scope: dernières actions
    public function scopeRecent($query, $limit = 50)
    {
        return $query->latest()->limit($limit);
    }
}