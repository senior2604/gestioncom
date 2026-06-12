<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'entity_id',
        'magasin_id',
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ELOQUENT
    |--------------------------------------------------------------------------
    */

    /**
     * Relation vers l'entité (entreprise)
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Relation vers le magasin assigné
     */
    public function magasin(): BelongsTo
    {
        return $this->belongsTo(Magasin::class);
    }

    /**
     * Transferts créés par cet utilisateur
     */
    public function createdTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'created_by');
    }

    /**
     * Transferts approuvés par cet utilisateur
     */
    public function approvedTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'approved_by');
    }

    /**
     * Transferts expédiés par cet utilisateur
     */
    public function shippedTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'shipped_by');
    }

    /**
     * Transferts reçus par cet utilisateur
     */
    public function receivedTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'received_by');
    }

    /**
     * Demandes de transfert créées par cet utilisateur
     */
    public function createdTransferRequests(): HasMany
    {
        return $this->hasMany(TransferRequest::class, 'created_by');
    }

    /**
     * Demandes de transfert approuvées par cet utilisateur
     */
    public function approvedTransferRequests(): HasMany
    {
        return $this->hasMany(TransferRequest::class, 'approved_by');
    }

    /**
     * Logs d'audit créés par cet utilisateur
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS DE RÔLE
    |--------------------------------------------------------------------------
    */

    /**
     * Est-ce un administrateur ?
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Est-ce un gestionnaire de stock ?
     */
    public function isStockManager(): bool
    {
        return $this->role === 'stock_manager';
    }

    /**
     * Est-ce un comptable ?
     */
    public function isAccountant(): bool
    {
        return $this->role === 'accountant';
    }

    /**
     * Est-ce un vendeur ?
     */
    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    /**
     * Est-ce un caissier ?
     */
    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS — TRANSFERTS
    |--------------------------------------------------------------------------
    */

    /**
     * Peut créer un transfert ?
     */
    public function canCreateTransfer(): bool
    {
        return $this->isAdmin() || $this->isStockManager() || $this->isSeller();
    }

    /**
     * Peut approuver un transfert ?
     */
    public function canApproveTransfer(): bool
    {
        return $this->isAdmin() || $this->isStockManager();
    }

    /**
     * Peut recevoir un transfert ?
     */
    public function canReceiveTransfer(): bool
    {
        return $this->isCashier() || $this->isAdmin() || $this->isStockManager();
    }

    /**
     * Peut voir les données d'un magasin donné ?
     */
    public function canViewMagasinData($magasinId): bool
    {
        if ($this->isAdmin() || $this->isStockManager() || $this->isAccountant()) {
            return true; // Accès global pour ces rôles
        }
        return $this->magasin_id === $magasinId; // Accès limité à son propre magasin
    }

    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS — PRODUITS
    |--------------------------------------------------------------------------
    */

    /**
     * Peut créer un produit ?
     * Admin et Stock Manager uniquement
     */
    public function canCreateProduct(): bool
    {
        return $this->isAdmin() || $this->isStockManager();
    }

    /**
     * Peut modifier un produit ?
     * Admin et Stock Manager uniquement
     */
    public function canEditProduct(): bool
    {
        return $this->isAdmin() || $this->isStockManager();
    }

    /**
     * Peut supprimer un produit ?
     * Admin uniquement
     */
    public function canDeleteProduct(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Peut voir un produit dans un magasin donné ?
     * Utilisé pour les vérifications d'accès granulaires
     */
    public function canViewProductInMagasin(int $magasinId): bool
    {
        if ($this->isAdmin() || $this->isStockManager() || $this->isAccountant()) {
            return true; // Accès global
        }
        return $this->magasin_id === $magasinId; // Accès limité à son magasin
    }

    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS — DASHBOARD & NAVIGATION
    |--------------------------------------------------------------------------
    */

    /**
     * Retourne la route du dashboard selon le rôle
     */
    public function getDashboardRoute(): string
    {
        return match($this->role) {
            'cashier' => 'dashboard',              // Caissier → Point de vente
            'accountant' => 'accounting.dashboard',   // Comptable → Comptabilité
            default => 'dashboard',                    // Autres → Dashboard principal
        };
    }

    /**
     * Vérifie si l'utilisateur peut accéder à un module donné
     * Utilisé dans le sidebar pour afficher/masquer les liens
     */
    public function canAccessModule(string $module): bool
    {
        $accessMap = [
            // Modules accessibles à TOUS les rôles authentifiés
            'dashboard' => true,
            'products' => true,
            'categories' => true,
            'clients' => true,
            'fournisseurs' => true,

            // Modules Stock (transferts)
            'transfers' => $this->canCreateTransfer() || $this->canApproveTransfer() || $this->canReceiveTransfer(),
            'transfer-requests' => $this->canCreateTransfer(),

            // Module Ventes
            'sales' => $this->isSeller() || $this->isCashier(),

            // Module Gestion des magasins
            'magasins' => $this->isAdmin() || $this->isStockManager(),

            // Module Comptabilité
            'accounting' => $this->isAdmin() || $this->isAccountant(),
            'reports' => $this->isAdmin() || $this->isAccountant() || $this->isStockManager(),

            // ✅ NOUVEAU : Module Dépenses (Caissier + Comptable + Admin)
            'expenses' => $this->isCashier() || $this->isAccountant() || $this->isAdmin(),

            // Module Administration
            'admin' => $this->isAdmin(),
            'audit' => $this->isAdmin() || $this->isAccountant() || $this->isStockManager(),
        ];

        return $accessMap[$module] ?? false;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES ELOQUENT (Query Builders)
    |--------------------------------------------------------------------------
    */

    /**
     * Scope: seulement les utilisateurs actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: par rôle
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope: par entité
     */
    public function scopeForEntity($query, int $entityId)
    {
        return $query->where('entity_id', $entityId);
    }

    /**
     * Scope: par magasin
     */
    public function scopeForMagasin($query, int $magasinId)
    {
        return $query->where('magasin_id', $magasinId);
    }
}