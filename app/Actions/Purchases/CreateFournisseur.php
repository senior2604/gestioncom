<?php

namespace App\Actions\Purchases;

use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;

class CreateFournisseur
{
    /**
     * Créer un nouveau fournisseur
     */
    public function execute(array $data): Fournisseur
    {
        return DB::transaction(function () use ($data) {
            $fournisseur = Fournisseur::create([
                'entity_id' => auth()->user()->entity_id,
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'num_fiscal' => $data['num_fiscal'] ?? null,
                'category' => $data['category'] ?? 'standard',
                'payment_conditions' => $data['payment_conditions'] ?? null,
                'delivery_delay' => $data['delivery_delay'] ?? null,
                'notes' => $data['notes'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Log d'audit (optionnel)
            // \App\Models\AuditLog::create([...]);

            return $fournisseur;
        });
    }
}