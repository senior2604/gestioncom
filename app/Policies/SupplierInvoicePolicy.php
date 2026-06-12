<?php
// app/Policies/SupplierInvoicePolicy.php

namespace App\Policies;

use App\Models\SupplierInvoice;
use App\Models\User;

class SupplierInvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['admin', 'accountant', 'stock_manager']);
    }

    public function view(User $user, SupplierInvoice $invoice): bool
    {
        return $user->entity_id === $invoice->entity_id && $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['admin', 'accountant', 'stock_manager']);
    }

    public function update(User $user, SupplierInvoice $invoice): bool
    {
        return $user->entity_id === $invoice->entity_id 
            && $user->is_active 
            && in_array($user->role, ['admin', 'accountant'])
            && $invoice->status !== 'paid';
    }

    public function match(User $user, SupplierInvoice $invoice): bool
    {
        return $user->entity_id === $invoice->entity_id 
            && $user->is_active 
            && in_array($user->role, ['admin', 'accountant', 'stock_manager'])
            && !$invoice->is_matched;
    }

    public function payment(User $user, SupplierInvoice $invoice): bool
    {
        return $user->entity_id === $invoice->entity_id 
            && $user->is_active 
            && in_array($user->role, ['admin', 'accountant'])
            && $invoice->amount_remaining > 0
            && $invoice->status !== 'cancelled';
    }

    public function delete(User $user, SupplierInvoice $invoice): bool
    {
        return $user->entity_id === $invoice->entity_id 
            && $user->is_active 
            && $user->role === 'admin'
            && $invoice->status === 'pending'
            && $invoice->amount_paid == 0;
    }
}