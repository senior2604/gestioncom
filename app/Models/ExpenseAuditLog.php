<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseAuditLog extends Model
{
    use HasFactory;

    // Pas de timestamps ni soft deletes pour un log d'audit (on garde tout)
    public $timestamps = false;
    
    protected $fillable = [
        'entity_id',
        'expense_id',
        'user_id',
        'action',
        'old_values',
        'new_values',
        'comment',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    // ✅ Relations
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Scope : logs d'une dépense spécifique
    public function scopeForExpense($query, $expenseId)
    {
        return $query->where('expense_id', $expenseId)
                    ->orderBy('created_at', 'desc');
    }

    // ✅ Scope : logs d'une entité
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    // ✅ Scope : filtrer par action
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    // ✅ Helper : créer un log automatiquement
    public static function log($expenseId, $userId, $action, $oldValues = null, $newValues = null, $comment = null)
    {
        $expense = Expense::find($expenseId);
        
        return self::create([
            'entity_id' => $expense->entity_id,
            'expense_id' => $expenseId,
            'user_id' => $userId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'comment' => $comment,
            'created_at' => now(),
        ]);
    }
}