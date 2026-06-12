<?php
// app/Actions/Stock/DeleteMagasin.php

namespace App\Actions\Stock;

use App\Models\Magasin;
use Illuminate\Support\Facades\DB;

class DeleteMagasin
{
    public function execute(Magasin $magasin): bool
    {
        return DB::transaction(function () use ($magasin) {
            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'table_name' => 'magasins',
                'record_id' => $magasin->id,
                'old_values' => $magasin->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Soft delete
            return $magasin->delete();
        });
    }
}