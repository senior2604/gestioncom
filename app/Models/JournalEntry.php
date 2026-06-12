<?php
// app/Models/JournalEntry.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\EntityScoped;

class JournalEntry extends Model
{
    use HasFactory, EntityScoped;

    /**
     * Les attributs assignables en masse.
     * ✅ MISE À JOUR : Ajout des champs requis par AccountingService
     */
    protected $fillable = [
        'entity_id',
        'reference',
        'date',
        'libelle',              // Pour rétrocompatibilité avec les vues existantes
        'description',          // ✅ Pour le service comptable
        'magasin_id',
        'user_id',
        'created_by',           // ✅ Pour tracer qui a créé l'écriture
        'piece_jointe_path',
        'is_validated',
        'validated_by',
        'validated_at',
        'type',                 // ✅ ESSENTIEL : 'sale', 'purchase', 'return' pour le dashboard
        'status',               // ✅ Pour gérer les états (completed, pending, cancelled)
        'total_debit',          // ✅ Utile pour l'affichage rapide sans charger les lignes
        'total_credit',         // ✅ Utile pour l'affichage rapide sans charger les lignes
        'is_balanced',          // ✅ Pour vérifier l'équilibre comptable
        'related_sale_id',      // ✅ Lien vers la vente originale
        'related_purchase_id',  // ✅ Lien vers l'achat original
        'related_return_id',    // ✅ Lien vers un retour client (avoir)
    ];

    /**
     * Conversion des attributs.
     */
    protected $casts = [
        'date'         => 'date',
        'is_validated' => 'boolean',
        'validated_at' => 'datetime',
        'is_balanced'  => 'boolean',
        'total_debit'  => 'decimal:2',
        'total_credit' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ELOQUENT
    |--------------------------------------------------------------------------
    */

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalLine::class);
    }

    // Relations vers les modèles métier
    public function relatedSale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'related_sale_id');
    }

    public function relatedPurchase(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'related_purchase_id');
    }

    public function relatedReturn(): BelongsTo
    {
        return $this->belongsTo(SaleReturn::class, 'related_return_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS & ATTRIBUTS VIRTUELS
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule le total débit depuis les lignes (si pas stocké en base)
     */
    public function getTotalDebitAttribute(): float
    {
        // Si la valeur est déjà en base, on la retourne
        if ($this->attributes['total_debit'] !== null) {
            return (float) $this->attributes['total_debit'];
        }
        // Sinon on calcule depuis les lignes
        return (float) $this->lines()->sum('debit');
    }

    /**
     * Calcule le total crédit depuis les lignes (si pas stocké en base)
     */
    public function getTotalCreditAttribute(): float
    {
        if ($this->attributes['total_credit'] !== null) {
            return (float) $this->attributes['total_credit'];
        }
        return (float) $this->lines()->sum('credit');
    }

    /**
     * Vérifie si l'écriture est équilibrée
     */
    public function isBalanced(): bool
    {
        return abs($this->total_debit - $total_credit) < 0.01;
    }

    /**
     * Helper : l'écriture est-elle de type vente ?
     */
    public function isSale(): bool
    {
        return $this->type === 'sale';
    }

    /**
     * Helper : l'écriture est-elle de type achat ?
     */
    public function isPurchase(): bool
    {
        return $this->type === 'purchase';
    }

    /**
     * Helper : l'écriture est-elle de type retour/avoir ?
     */
    public function isReturn(): bool
    {
        return $this->type === 'return';
    }

    /**
     * Helper : l'écriture est-elle validée ?
     */
    public function isValidated(): bool
    {
        return $this->is_validated === true;
    }
}