<?php
// app/Actions/Stock/DeleteProduct.php

namespace App\Actions\Stock;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteProduct
{
    public function execute(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            // Supprimer l'image si existe
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'table_name' => 'products',
                'record_id' => $product->id,
                'old_values' => $product->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Soft delete
            return $product->delete();
        });
    }
}