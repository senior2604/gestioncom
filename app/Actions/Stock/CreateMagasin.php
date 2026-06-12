<?php
// app/Actions/Stock/CreateMagasin.php

namespace App\Actions\Stock;

use App\Models\Magasin;
use App\Models\AuditLog;  // ← ✅ AJOUT CRITIQUE : Import du modèle AuditLog
use Illuminate\Support\Facades\DB;

class CreateMagasin
{
    public function execute(array $data): Magasin
    {
        return DB::transaction(function () use ($data) {
            $magasin = Magasin::create([
                'entity_id' => auth()->user()->entity_id,
                'name' => $data['name'],
                'code' => $data['code'],
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // 🔐 Audit log - Maintenant que AuditLog est importé, ça fonctionne !
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'magasins',
                'record_id' => $magasin->id,
                'new_values' => $magasin->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $magasin;
        });
    }
}