<?php
// app/Actions/Clients/DeleteClient.php

namespace App\Actions\Clients;

use App\Models\Client;
use Illuminate\Support\Facades\DB;

class DeleteClient
{
    public function execute(Client $client): bool
    {
        return DB::transaction(function () use ($client) {
            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'table_name' => 'clients',
                'record_id' => $client->id,
                'old_values' => $client->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Soft delete
            return $client->delete();
        });
    }
}