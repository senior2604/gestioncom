<?php
// app/Policies/TransferPolicy.php

namespace App\Policies;

use App\Models\User;
use App\Models\Transfer;

class TransferPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir le transfert
     */
    public function view(User $user, Transfer $transfer): bool
    {
        if ($user->isAdmin()) {
            return $transfer->entity_id === $user->entity_id;
        }

        if ($user->isStockManager()) {
            return $transfer->from_magasin_id === $user->magasin_id 
                || $transfer->to_magasin_id === $user->magasin_id;
        }

        if ($user->isCashier()) {
            return $transfer->to_magasin_id === $user->magasin_id;
        }

        return false;
    }

    /**
     * Déterminer si l'utilisateur peut créer un transfert
     */
    public function create(User $user): bool
    {
        return $user->canCreateTransfer();
    }

    /**
     * Déterminer si l'utilisateur peut approuver un transfert
     */
    public function approve(User $user, Transfer $transfer): bool
    {
        if (!$user->canApproveTransfer()) {
            return false;
        }

        // Le manager du magasin de destination peut approuver
        return $transfer->to_magasin_id === $user->magasin_id;
    }

    /**
     * Déterminer si l'utilisateur peut expédier un transfert
     */
    public function ship(User $user, Transfer $transfer): bool
    {
        if (!$user->canCreateTransfer()) {
            return false;
        }

        // Le manager du magasin source peut expédier
        return $transfer->from_magasin_id === $user->magasin_id;
    }

    /**
     * Déterminer si l'utilisateur peut recevoir un transfert
     */
    public function receive(User $user, Transfer $transfer): bool
    {
        return $user->canReceiveTransfer() && $transfer->to_magasin_id === $user->magasin_id;
    }

    /**
     * Déterminer si l'utilisateur peut annuler un transfert
     */
    public function cancel(User $user, Transfer $transfer): bool
    {
        return $user->isAdmin();
    }
}