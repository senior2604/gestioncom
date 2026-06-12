<?php
// app/Policies/ProductPolicy.php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir le produit
     */
    public function view(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return $product->entity_id === $user->entity_id;
        }

        // Les autres voient seulement les produits de LEUR magasin
        return $product->magasin_id === $user->magasin_id;
    }

    /**
     * Déterminer si l'utilisateur peut créer un produit
     */
    public function create(User $user): bool
    {
        return $user->canCreateProduct();
    }

    /**
     * Déterminer si l'utilisateur peut modifier un produit
     */
    public function update(User $user, Product $product): bool
    {
        if (!$user->canEditProduct()) {
            return false;
        }

        // Stock manager ne peut modifier que les produits de SON magasin
        if ($user->isStockManager()) {
            return $product->magasin_id === $user->magasin_id;
        }

        return true;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer un produit
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}