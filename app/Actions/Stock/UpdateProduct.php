<?php
// app/Actions/Stock/UpdateProduct.php

namespace App\Actions\Stock;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateProduct
{
    public function execute(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $oldValues = $product->toArray();

            // Gestion de l'image
            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                // Supprimer l'ancienne image
                if ($product->image_path) {
                    Storage::disk('public')->delete($product->image_path);
                }
                $data['image_path'] = $data['image']->store('products/' . auth()->user()->entity_id, 'public');
            }

            // Vérifier si le stock a changé
            $stockChanged = isset($data['stock_qty']) && $data['stock_qty'] != $product->stock_qty;
            $oldStockQty = $product->stock_qty;

            // Mise à jour du produit
            $product->update([
                'reference' => $data['reference'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'magasin_id' => $data['magasin_id'],
                'unit' => $data['unit'],
                'purchase_price' => $data['purchase_price'],
                'sale_price' => $data['sale_price'],
                'stock_qty' => $data['stock_qty'] ?? $product->stock_qty,
                'min_stock' => $data['min_stock'],
                'max_stock' => $data['max_stock'] ?? null,
                'stock_method' => $data['stock_method'],
                'barcode' => $data['barcode'] ?? null,
                'image_path' => $data['image_path'] ?? $product->image_path,
                'is_active' => $data['is_active'] ?? $product->is_active,
            ]);

            // Créer un mouvement de stock si changement
            if ($stockChanged) {
                $newStockQty = $data['stock_qty'];
                $difference = $newStockQty - $oldStockQty;

                StockMovement::create([
                    'entity_id' => auth()->user()->entity_id,
                    'product_id' => $product->id,
                    'magasin_id' => $product->magasin_id,
                    'type' => $difference > 0 ? StockMovement::TYPE_ENTRY : StockMovement::TYPE_ADJUSTMENT,
                    'quantity' => abs($difference),
                    'stock_before' => $oldStockQty,
                    'stock_after' => $newStockQty,
                    'unit_price' => $product->purchase_price,
                    'user_id' => auth()->id(),
                    'reason' => 'Ajustement manuel',
                ]);
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'table_name' => 'products',
                'record_id' => $product->id,
                'old_values' => $oldValues,
                'new_values' => $product->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $product;
        });
    }
}