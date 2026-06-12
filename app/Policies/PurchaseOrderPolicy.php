<?php
// app/Policies/PurchaseOrderPolicy.php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, ['admin', 'stock_manager', 'accountant']); }
    public function view(User $user, PurchaseOrder $order): bool { return $user->entity_id === $order->entity_id && in_array($user->role, ['admin', 'stock_manager', 'accountant']); }
    public function create(User $user): bool { return in_array($user->role, ['admin', 'stock_manager']); }
    public function update(User $user, PurchaseOrder $order): bool { return $user->entity_id === $order->entity_id && in_array($user->role, ['admin', 'stock_manager']) && $order->status === 'pending'; }
    public function receive(User $user, PurchaseOrder $order): bool { return $user->entity_id === $order->entity_id && in_array($user->role, ['admin', 'stock_manager']) && in_array($order->status, ['pending', 'confirmed', 'partial']); }
    public function cancel(User $user, PurchaseOrder $order): bool { return $user->entity_id === $order->entity_id && $user->role === 'admin' && !in_array($order->status, ['received', 'cancelled']); }
}