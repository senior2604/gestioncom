<?php
// app/Actions/Clients/CreateClient.php

namespace App\Actions\Clients;

use App\Models\Client;
use Illuminate\Support\Facades\DB;

class CreateClient
{
    public function execute(array $data): Client
    {
        return DB::transaction(function () use ($data) {
            $client = Client::create([
                'entity_id' => auth()->user()->entity_id,
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'num_fiscal' => $data['num_fiscal'] ?? null,
                'credit_limit' => $data['credit_limit'] ?? 0,
                'current_balance' => 0,
                'category' => $data['category'] ?? 'regular',
                'payment_mode' => $data['payment_mode'] ?? 'cash',
                'zone' => $data['zone'] ?? null,
                'purchase_count' => 0,
                'total_revenue' => 0,
                'last_purchase_date' => null,
                'notes' => $data['notes'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Audit log (Section 9.2)
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'clients',
                'record_id' => $client->id,
                'new_values' => $client->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $client;
        });
    }
}