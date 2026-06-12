<?php
// app/Actions/Stock/UpdateMagasin.php

namespace App\Actions\Stock;

use App\Models\Magasin;
use Illuminate\Support\Facades\DB;

class UpdateMagasin
{
    /**
     * Mettre à jour un magasin
     */
    public function execute(Magasin $magasin, array $data): Magasin
    {
        return DB::transaction(function () use ($magasin, $data) {
            
            // Sauvegarder les anciennes valeurs (optionnel, pour debug)
            $oldValues = $magasin->getOriginal();
            
            // Mettre à jour le magasin
            $magasin->update([
                'name' => $data['name'] ?? $magasin->name,
                'code' => $data['code'] ?? $magasin->code,
                'type' => $data['type'] ?? $magasin->type,
                'parent_id' => $data['parent_id'] ?? $magasin->parent_id,
                'address' => $data['address'] ?? $magasin->address,
                'phone' => $data['phone'] ?? $magasin->phone,
                'email' => $data['email'] ?? $magasin->email,
                'is_active' => filter_var($data['is_active'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ]);
            
            // ✅ Audit log — DÉSACTIVÉ POUR L'INSTANT
            // Pour l'activer plus tard :
            // 1. Créer le modèle AuditLog
            // 2. Créer la migration
            // 3. Décommenter ce bloc
            /*
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::create([
                    'entity_id' => auth()->user()->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'updated',
                    'table_name' => 'magasins',
                    'record_id' => $magasin->id,
                    'old_values' => $oldValues,
                    'new_values' => $magasin->toArray(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
            */
            
            return $magasin->fresh();
        });
    }
}