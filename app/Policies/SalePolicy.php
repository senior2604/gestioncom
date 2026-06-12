<?php
// app/Policies/SalePolicy.php

namespace App\Policies;

use App\Models\User;
use App\Models\Sale;

class SalePolicy
{
    /**
     * Déterminer si l'utilisateur peut voir la vente
     */
    public function view(User $user, Sale $sale): bool
    {
        // ✅ Admin voit tout dans son entité
        if ($user->isAdmin()) {
            return $sale->entity_id === $user->entity_id;
        }

        // ✅ Accountant voit toutes les ventes de l'entité
        if ($user->isAccountant()) {
            return $sale->entity_id === $user->entity_id;
        }

        // ✅ Stock Manager voit les ventes de SON magasin
        if ($user->isStockManager()) {
            return $sale->magasin_id === $user->magasin_id;
        }

        // ✅ Caissier voit SEULEMENT ses propres ventes
        if ($user->isCashier()) {
            return $sale->user_id === $user->id && $sale->magasin_id === $user->magasin_id;
        }

        // ✅ Commercial voit ses propres ventes
        if ($user->isCommercial()) {
            return $sale->user_id === $user->id;
        }

        return false;
    }

    /**
     * Déterminer si l'utilisateur peut créer une vente
     */
    public function create(User $user): bool
    {
        return $user->canCreateSale();
    }

    /**
     * Déterminer si l'utilisateur peut annuler une vente
     */
    public function cancel(User $user, Sale $sale): bool
    {
        // ✅ SEUL ADMIN peut annuler une vente validée (RÈGLE STRICTE)
        return $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut modifier une vente
     */
    public function update(User $user, Sale $sale): bool
    {
        // ✅ Admin uniquement (RÈGLE STRICTE)
        return $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut supprimer une vente
     */
    public function delete(User $user, Sale $sale): bool
    {
        // ✅ Admin uniquement (RÈGLE STRICTE)
        return $user->isAdmin();
    }
}