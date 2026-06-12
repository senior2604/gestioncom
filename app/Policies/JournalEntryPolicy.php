<?php
// app/Policies/JournalEntryPolicy.php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;

class JournalEntryPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, ['admin', 'accountant']); }
    public function view(User $user, JournalEntry $entry): bool { return $user->entity_id === $entry->entity_id && in_array($user->role, ['admin', 'accountant']); }
    public function create(User $user): bool { return in_array($user->role, ['admin', 'accountant']); }
    public function update(User $user, JournalEntry $entry): bool { return $user->entity_id === $entry->entity_id && in_array($user->role, ['admin', 'accountant']) && !$entry->is_validated; }
    public function validate(User $user, JournalEntry $entry): bool { return $user->entity_id === $entry->entity_id && in_array($user->role, ['admin', 'accountant']) && !$entry->is_validated; }
    public function delete(User $user, JournalEntry $entry): bool { return $user->entity_id === $entry->entity_id && $user->role === 'admin' && !$entry->is_validated; }
}