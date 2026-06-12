<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'entity_id',
        'magasin_id',
        'created_by',
        'approved_by',
        'expense_category_id',
        'reference',
        'amount',
        'description',
        'priority',
        'urgency_reason',
        'status',
        'rejected_reason',
        'payment_method',
        'expense_date',
        'approved_at',
        'recorded_at',
        'accounting_entry_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'approved_at' => 'datetime',
        'recorded_at' => 'datetime',
    ];

    // ✅ Statuts constants pour lisibilité
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_RECORDED = 'recorded';
    public const STATUS_PENDING_RETROACTIVE = 'pending_retroactive';

    // ✅ Priorités
    public const PRIORITY_NORMAL = 'normal';
    public const PRIORITY_URGENT = 'urgent';

    // ✅ Relations
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    public function magasin()
    {
        return $this->belongsTo(Magasin::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    // ✅ Scopes pour filtrage par rôle/isolation

    // Pour un caissier : seulement SES dépenses dans SON magasin
    public function scopeForCashier($query, $user)
    {
        return $query->where('created_by', $user->id)
                    ->where('magasin_id', $user->magasin_id);
    }

    // Pour un responsable magasin : toutes les dépenses de SON magasin
    public function scopeForMagasin($query, $magasinId)
    {
        return $query->where('magasin_id', $magasinId);
    }

    // Pour un comptable/admin : toutes les dépenses d'une entité
    public function scopeForEntity($query, $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    // Filtrer par statut
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Filtrer par priorité (urgent en premier)
    public function scopeByPriority($query, $priority = null)
    {
        if ($priority) {
            return $query->where('priority', $priority);
        }
        // Par défaut : urgentes d'abord
        return $query->orderByRaw("FIELD(priority, 'urgent', 'normal')");
    }

    // Filtrer par période
    public function scopeBetweenDates($query, $start, $end)
    {
        return $query->whereBetween('expense_date', [$start, $end]);
    }

    // ✅ Helpers métier

    // Est-ce une dépense urgente ?
    public function isUrgent()
    {
        return $this->priority === self::PRIORITY_URGENT;
    }

    // Est-ce en attente de validation ?
    public function isPending()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PENDING_RETROACTIVE]);
    }

    // Est-ce approuvée ?
    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    // Est-ce rejetée ?
    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    // Est-ce déjà enregistrée en compta ?
    public function isRecorded()
    {
        return $this->status === self::STATUS_RECORDED;
    }

    // Formatage du montant avec devise
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }

    // Génère une référence unique : DEP-2026-00001
    public static function generateReference($entityId)
    {
        $year = date('Y');
        $last = self::where('entity_id', $entityId)
                    ->whereYear('created_at', $year)
                    ->max('id') ?? 0;
        $number = str_pad($last + 1, 5, '0', STR_PAD_LEFT);
        return "DEP-{$year}-{$number}";
    }

    // ✅ Méthode pour valider une dépense (appelée par le comptable)
    public function approve($approvedByUserId)
    {
        return $this->update([
            'status' => self::STATUS_APPROVED,
            'approved_by' => $approvedByUserId,
            'approved_at' => now(),
        ]);
    }

    // ✅ Méthode pour rejeter une dépense
    public function reject($reason, $rejectedByUserId)
    {
        return $this->update([
            'status' => self::STATUS_REJECTED,
            'rejected_reason' => $reason,
            'approved_by' => $rejectedByUserId,
            'approved_at' => now(),
        ]);
    }

    // ✅ Méthode pour marquer comme enregistrée en compta
    public function markAsRecorded($accountingEntryId = null)
    {
        return $this->update([
            'status' => self::STATUS_RECORDED,
            'recorded_at' => now(),
            'accounting_entry_id' => $accountingEntryId,
        ]);
    }
}