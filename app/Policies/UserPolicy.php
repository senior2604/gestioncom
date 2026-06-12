<?php
// app/Policies/UserPolicy.php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $authUser): bool
    {
        return $authUser->role === 'admin';
    }

    public function view(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin' 
            && $authUser->entity_id === $user->entity_id;
    }

    public function create(User $authUser): bool
    {
        return $authUser->role === 'admin';
    }

    public function update(User $authUser, User $user): bool
    {
        // Un admin ne peut pas modifier un autre admin (sécurité)
        if ($user->role === 'admin' && $authUser->id !== $user->id) {
            return false;
        }
        
        return $authUser->role === 'admin' 
            && $authUser->entity_id === $user->entity_id;
    }

    public function delete(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin' 
            && $authUser->entity_id === $user->entity_id
            && $authUser->id !== $user->id; // On ne peut pas se désactiver soi-même
    }

    public function resetPassword(User $authUser, User $user): bool
    {
        return $authUser->role === 'admin' 
            && $authUser->entity_id === $user->entity_id
            && $authUser->id !== $user->id;
    }
}