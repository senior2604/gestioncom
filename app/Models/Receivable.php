<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receivable extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entity_id', 'magasin_id', 'client_id', 'sale_id', 'assigned_to',
        'original_amount', 'paid_amount', 'remaining_amount', 'due_date',
        'created_at_date', 'aging', 'status', 'notes'
    ];

    protected $casts = [
        'original_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'due_date' => 'date',
        'created_at_date' => 'date',
    ];

    // Relations
    public function client() { return $this->belongsTo(Client::class); }
    public function sale() { return $this->belongsTo(Sale::class); }
    public function magasin() { return $this->belongsTo(Magasin::class); }
    public function assignedUser() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function actions() { return $this->hasMany(CollectionAction::class)->latest(); }

    // Calculs automatiques avant sauvegarde
    protected static function booted()
    {
        static::saving(function ($receivable) {
            // 1. Calculer le reste à payer
            $receivable->remaining_amount = max(0, $receivable->original_amount - $receivable->paid_amount);

            // 2. Définir l'âge (Aging)
            $dueDate = $receivable->due_date ?? now();
            $days = max(0, now()->diffInDays($dueDate, false)); // false = ne pas inverser
            
            if ($days > 90) $receivable->aging = '90+';
            elseif ($days > 60) $receivable->aging = '61-90';
            elseif ($days > 30) $receivable->aging = '31-60';
            else $receivable->aging = '0-30';

            // 3. Mettre à jour le statut automatiquement
            if ($receivable->remaining_amount <= 0 && $receivable->paid_amount > 0) {
                $receivable->status = 'paid';
            } elseif ($receivable->paid_amount > 0 && $receivable->remaining_amount > 0) {
                $receivable->status = 'partial';
            } elseif ($receivable->status === 'promised' && $receivable->remaining_amount <= 0) {
                $receivable->status = 'paid';
            }
        });
    }

    // Helpers
    public function isOverdue(): bool {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'paid';
    }

    public function getAgingColor(): string {
        return match($this->aging) {
            '0-30' => 'text-green-600',
            '31-60' => 'text-amber-600',
            '61-90' => 'text-orange-600',
            '90+' => 'text-red-600',
            default => 'text-gray-600',
        };
    }
}