<?php
// app/Policies/MagasinPolicy.php

namespace App\Policies;

use App\Models\Magasin;
use App\Models\User;

class MagasinPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin, stock_manager, accountant peuvent voir la liste
        return in_array($user->role, ['admin', 'stock_manager', 'accountant']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Magasin $magasin): bool
    {
        // ✅ Admin voit TOUS les magasins de son entity
        // ✅ Stock manager voit seulement SON magasin (ou tous si magasin_id = null)
        return $user->entity_id === $magasin->entity_id 
            && (
                $user->role === 'admin' 
                || $user->role === 'stock_manager' 
                || $user->magasin_id === null 
                || $user->magasin_id === $magasin->id
            );
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Seul l'admin peut créer des magasins
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Magasin $magasin): bool
    {
        // Admin peut tout modifier, stock_manager peut modifier son magasin
        return $user->entity_id === $magasin->entity_id 
            && (
                $user->role === 'admin' 
                || ($user->role === 'stock_manager' && $user->magasin_id === $magasin->id)
            );
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Magasin $magasin): bool
    {
        // Seul l'admin peut supprimer
        return $user->role === 'admin' && $user->entity_id === $magasin->entity_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Magasin $magasin): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Magasin $magasin): bool
    {
        return $user->role === 'admin';
    }
}