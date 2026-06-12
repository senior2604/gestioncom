<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ExpenseSetting;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseSettingPolicy
{
    use HandlesAuthorization;

    /**
     * Déterminer si l'utilisateur peut VOIR les paramètres
     */
    public function view(User $user, ExpenseSetting $setting): bool
    {
        // Comptable et Admin peuvent voir (lecture seule pour admin)
        return $user->isAccountant() || $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut MODIFIER les paramètres
     * → 🔐 SEUL LE COMPTABLE peut modifier (règle métier critique)
     */
    public function update(User $user, ExpenseSetting $setting): bool
    {
        return $user->isAccountant() && $setting->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut CRÉER des paramètres pour une entité
     * → Seulement le comptable peut initialiser
     */
    public function create(User $user, int $entityId): bool
    {
        return $user->isAccountant() && $entityId === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut SUPPRIMER des paramètres
     * → Personne ne supprime, on utilise soft delete via comptable
     */
    public function delete(User $user, ExpenseSetting $setting): bool
    {
        return $user->isAccountant() && $setting->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut restaurer des paramètres supprimés
     */
    public function restore(User $user, ExpenseSetting $setting): bool
    {
        return $user->isAccountant() && $setting->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer définitivement
     */
    public function forceDelete(User $user, ExpenseSetting $setting): bool
    {
        // Jamais autorisé en production (audit financier)
        return false;
    }
}