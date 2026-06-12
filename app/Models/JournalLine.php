<?php
// app/Models/JournalLine.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalLine extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * ✅ MISE À JOUR : Ajout des champs requis par AccountingService
     */
    protected $fillable = [
        'journal_entry_id',
        'account_id',
        'debit',
        'credit',
        'libelle',              // Pour rétrocompatibilité avec les vues existantes
        'description',          // ✅ Pour le service comptable
        'client_id',            // ✅ Pour lier à un client (ex: encaissement)
        'supplier_id',          // ✅ Pour lier à un fournisseur (ex: paiement)
        'product_id',           // ✅ Pour lier à un produit (ex: vente/achat détaillé)
    ];

    /**
     * Conversion des attributs.
     */
    protected $casts = [
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ELOQUENT
    |--------------------------------------------------------------------------
    */

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    // Relations optionnelles vers les modèles métier
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES & HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Scope pour filtrer par entity_id via la relation
     */
    public function scopeWhereEntityId($query, $entityId)
    {
        return $query->whereHas('journalEntry', function($q) use ($entityId) {
            $q->where('entity_id', $entityId);
        });
    }

    /**
     * Helper : cette ligne est-elle un débit ?
     */
    public function isDebit(): bool
    {
        return $this->debit > 0 && $this->credit == 0;
    }

    /**
     * Helper : cette ligne est-elle un crédit ?
     */
    public function isCredit(): bool
    {
        return $this->credit > 0 && $this->debit == 0;
    }

    /**
     * Helper : retourne le montant (débit ou crédit)
     */
    public function getAmountAttribute(): float
    {
        return max($this->debit, $this->credit);
    }
}