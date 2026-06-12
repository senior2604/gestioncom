<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Fournisseur;

class FournisseurPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir la liste des fournisseurs
     */
    public function viewAny(User $user): bool
    {
        // ✅ Admin + StockManager + Comptable peuvent voir la liste
        return $user->isAdmin() 
            || $user->isStockManager() 
            || $user->isAccountant();
    }

    /**
     * Déterminer si l'utilisateur peut voir un fournisseur spécifique
     */
    public function view(User $user, Fournisseur $fournisseur): bool
    {
        // ✅ Admin + StockManager + Comptable peuvent voir un fournisseur
        // + vérification multi-entités pour la sécurité
        return ($user->isAdmin() 
            || $user->isStockManager() 
            || $user->isAccountant())
            && $fournisseur->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut créer un fournisseur
     */
    public function create(User $user): bool
    {
        // ✅ Seul Admin + StockManager peuvent créer (pas le comptable)
        return $user->isAdmin() || $user->isStockManager();
    }

    /**
     * Déterminer si l'utilisateur peut modifier un fournisseur
     */
    public function update(User $user, Fournisseur $fournisseur): bool
    {
        // ✅ Admin + StockManager peuvent modifier
        // + vérification que le fournisseur appartient à la même entité
        return ($user->isAdmin() || $user->isStockManager())
            && $fournisseur->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer un fournisseur
     */
    public function delete(User $user, Fournisseur $fournisseur): bool
    {
        // ✅ Seul l'Admin peut supprimer (plus restrictif pour la sécurité)
        return $user->isAdmin() && $fournisseur->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut restaurer un fournisseur (soft delete)
     */
    public function restore(User $user, Fournisseur $fournisseur): bool
    {
        return $user->isAdmin() && $fournisseur->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer définitivement un fournisseur
     */
    public function forceDelete(User $user, Fournisseur $fournisseur): bool
    {
        return $user->isAdmin() && $fournisseur->entity_id === $user->entity_id;
    }
}