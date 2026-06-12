<?php
// app/Policies/ClientPolicy.php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, ['admin', 'accountant', 'commercial']); }
    public function view(User $user, Client $client): bool { return $user->entity_id === $client->entity_id && in_array($user->role, ['admin', 'accountant', 'commercial']); }
    public function create(User $user): bool { return in_array($user->role, ['admin', 'commercial']); }
    public function update(User $user, Client $client): bool { return $user->entity_id === $client->entity_id && in_array($user->role, ['admin', 'commercial']); }
    public function delete(User $user, Client $client): bool { return $user->entity_id === $client->entity_id && $user->role === 'admin' && $client->current_balance == 0; }
}