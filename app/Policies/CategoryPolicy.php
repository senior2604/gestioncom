<?php
// app/Policies/CategoryPolicy.php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class CategoryPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir la catégorie
     */
    public function view(User $user, Category $category): bool
    {
        // ✅ Utilisateur de la même entité peut voir
        return $category->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut créer une catégorie
     */
    public function create(User $user): bool
    {
        // ✅ Admin et stock_manager peuvent créer
        return $user->isAdmin() || $user->isStockManager();
    }

    /**
     * Déterminer si l'utilisateur peut modifier la catégorie
     */
    public function update(User $user, Category $category): bool
    {
        // ✅ Admin peut modifier toute catégorie de son entité
        if ($user->isAdmin()) {
            return $category->entity_id === $user->entity_id;
        }
        // ❌ Autres rôles ne peuvent pas modifier
        return false;
    }

    /**
     * ✅ Déterminer si l'utilisateur peut SUPPRIMER la catégorie
     */
    public function delete(User $user, Category $category): bool
    {
        // ✅ SEUL L'ADMIN peut supprimer
        if (!$user->isAdmin()) {
            return false;
        }
        
        // ✅ L'admin ne peut supprimer que les catégories de son entité
        if ($category->entity_id !== $user->entity_id) {
            return false;
        }
        
        // ✅ Optionnel : bloquer si la catégorie a des produits
        // if (Product::where('category_id', $category->id)->exists()) {
        //     return false;
        // }
        
        // ✅ L'admin peut supprimer (le controller gère la vérification des produits)
        return true;
    }
}