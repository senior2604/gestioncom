<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'entity_id',
        'urgent_max_amount',
        'urgent_max_per_day',
        'urgent_total_max_per_day',
        'normal_requires_approval',
        'updated_by',
    ];

    protected $casts = [
        'urgent_max_amount' => 'decimal:2',
        'urgent_total_max_per_day' => 'decimal:2',
        'urgent_max_per_day' => 'integer',
        'normal_requires_approval' => 'boolean',
    ];

    // ✅ Relation : appartient à une entité
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    // ✅ Relation : mis à jour par un utilisateur (comptable)
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ✅ Helper : récupérer ou créer les settings pour une entité
    public static function getOrCreateForEntity($entityId)
    {
        return self::firstOrCreate(
            ['entity_id' => $entityId],
            [
                'urgent_max_amount' => 25000.00,
                'urgent_max_per_day' => 2,
                'urgent_total_max_per_day' => 50000.00,
                'normal_requires_approval' => true,
                'updated_by' => auth()->id(),
            ]
        );
    }

    // ✅ Helper : vérifier si une dépense urgente respecte les plafonds
    public function validateUrgentExpense($amount, $cashierId, $expenseDate = null)
    {
        $date = $expenseDate ?? today();
        
        // Compter les dépenses urgentes du caissier aujourd'hui
        $todayUrgent = Expense::where('created_by', $cashierId)
            ->where('priority', Expense::PRIORITY_URGENT)
            ->whereDate('expense_date', $date)
            ->where('status', '!=', Expense::STATUS_REJECTED)
            ->get();
        
        $count = $todayUrgent->count();
        $total = $todayUrgent->sum('amount');
        
        // Vérifier les 3 plafonds
        if ($amount > $this->urgent_max_amount) {
            return [
                'valid' => false,
                'reason' => "Dépasse le montant max par dépense urgente ({$this->urgent_max_amount} FCFA)",
            ];
        }
        
        if ($count >= $this->urgent_max_per_day) {
            return [
                'valid' => false,
                'reason' => "Dépasse le nombre max de dépenses urgentes/jour ({$this->urgent_max_per_day})",
            ];
        }
        
        if (($total + $amount) > $this->urgent_total_max_per_day) {
            return [
                'valid' => false,
                'reason' => "Dépasse le montant total max urgent/jour ({$this->urgent_total_max_per_day} FCFA)",
            ];
        }
        
        return ['valid' => true];
    }
}