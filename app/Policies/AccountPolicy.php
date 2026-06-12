<?php
// app/Policies/AccountPolicy.php

namespace App\Policies;

use App\Models\Account;
use App\Models\User;

class AccountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['admin', 'accountant']);
    }

    public function create(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['admin', 'accountant']);
    }

    public function update(User $user, Account $account): bool
    {
        return $user->entity_id === $account->entity_id 
            && $user->is_active 
            && $user->role === 'admin';
    }
}