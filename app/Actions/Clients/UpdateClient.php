<?php
// app/Actions/Clients/UpdateClient.php

namespace App\Actions\Clients;

use App\Models\Client;
use Illuminate\Support\Facades\DB;

class UpdateClient
{
    public function execute(Client $client, array $data): Client
    {
        return DB::transaction(function () use ($client, $data) {
            $oldValues = $client->toArray();

            $client->update([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'num_fiscal' => $data['num_fiscal'] ?? null,
                'credit_limit' => $data['credit_limit'] ?? $client->credit_limit,
                'category' => $data['category'] ?? $client->category,
                'payment_mode' => $data['payment_mode'] ?? $client->payment_mode,
                'zone' => $data['zone'] ?? $client->zone,
                'notes' => $data['notes'] ?? $client->notes,
                'is_active' => $data['is_active'] ?? $client->is_active,
            ]);

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'table_name' => 'clients',
                'record_id' => $client->id,
                'old_values' => $oldValues,
                'new_values' => $client->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $client;
        });
    }
}