<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Expense;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpensePolicy
{
    use HandlesAuthorization;

    /**
     * Déterminer si l'utilisateur peut voir la liste des dépenses
     */
    public function viewAny(User $user): bool
    {
        // Tout le monde connecté peut voir AU MOINS ses propres dépenses
        return $user->isAuthenticated();
    }

    /**
     * Déterminer si l'utilisateur peut voir UNE dépense spécifique
     */
    public function view(User $user, Expense $expense): bool
    {
        // Admin/Comptable : voit tout
        if ($user->isAdmin() || $user->isAccountant()) {
            return true;
        }
        
        // Responsable magasin : voit les dépenses de SON magasin
        if ($user->isStockManager() && $expense->magasin_id === $user->magasin_id) {
            return true;
        }
        
        // Caissier/Vendeur : voit seulement SES dépenses dans SON magasin
        if ($user->isCashier() || $user->isSeller()) {
            return $expense->created_by === $user->id 
                && $expense->magasin_id === $user->magasin_id;
        }
        
        return false;
    }

    /**
     * Déterminer si l'utilisateur peut CRÉER une dépense
     */
    public function create(User $user): bool
    {
        // Seul un caissier ou responsable peut créer une dépense
        // Et seulement pour SON magasin
        return ($user->isCashier() || $user->isStockManager()) 
            && $user->magasin_id !== null;
    }

    /**
     * Déterminer si l'utilisateur peut VALIDER une dépense
     * → SEUL LE COMPTABLE peut approuver/refuser
     */
    public function approve(User $user, Expense $expense): bool
    {
        return $user->isAccountant() && $expense->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut REJETER une dépense
     * → SEUL LE COMPTABLE peut rejeter
     */
    public function reject(User $user, Expense $expense): bool
    {
        return $user->isAccountant() && $expense->entity_id === $user->entity_id;
    }

    /**
     * Déterminer si l'utilisateur peut MODIFIER une dépense existante
     */
    public function update(User $user, Expense $expense): bool
    {
        // Seul le créateur peut modifier SI c'est encore en pending
        // OU le comptable pour corriger une erreur
        if ($user->isAccountant()) {
            return $expense->entity_id === $user->entity_id;
        }
        
        if ($user->isCashier() || $user->isStockManager()) {
            return $expense->created_by === $user->id 
                && $expense->magasin_id === $user->magasin_id
                && $expense->isPending(); // Seulement si pas encore validée
        }
        
        return false;
    }

    /**
     * Déterminer si l'utilisateur peut SUPPRIMER une dépense
     */
    public function delete(User $user, Expense $expense): bool
    {
        // Seul le créateur peut supprimer SI c'est encore en pending
        // OU l'admin pour nettoyage (avec audit)
        if ($user->isAdmin()) {
            return $expense->entity_id === $user->entity_id;
        }
        
        if ($user->isCashier() || $user->isStockManager()) {
            return $expense->created_by === $user->id 
                && $expense->magasin_id === $user->magasin_id
                && $expense->isPending();
        }
        
        return false;
    }

    /**
     * Déterminer si l'utilisateur peut FORCER le statut à "recorded"
     * → Seulement pour intégration compta automatique
     */
    public function record(User $user, Expense $expense): bool
    {
        // Réservé au système/comptable pour l'intégration comptable
        return $user->isAccountant() && $expense->isApproved();
    }
}