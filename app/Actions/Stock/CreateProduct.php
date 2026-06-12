<?php
// app/Actions/Stock/CreateProduct.php

namespace App\Actions\Stock;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreateProduct
{
    public function execute(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            // Gestion de l'image
            $imagePath = null;
            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $imagePath = $data['image']->store('products/' . auth()->user()->entity_id, 'public');
            }

            // Création du produit
            $product = Product::create([
                'entity_id' => auth()->user()->entity_id,
                'reference' => $data['reference'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'magasin_id' => $data['magasin_id'],
                'unit' => $data['unit'],
                'purchase_price' => $data['purchase_price'],
                'sale_price' => $data['sale_price'],
                'stock_qty' => $data['stock_qty'] ?? 0,
                'min_stock' => $data['min_stock'],
                'max_stock' => $data['max_stock'] ?? null,
                'stock_method' => $data['stock_method'],
                'barcode' => $data['barcode'] ?? null,
                'image_path' => $imagePath,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Créer un mouvement de stock initial si stock_qty > 0
            if (($data['stock_qty'] ?? 0) > 0) {
                StockMovement::create([
                    'entity_id' => auth()->user()->entity_id,
                    'product_id' => $product->id,
                    'magasin_id' => $product->magasin_id,
                    'type' => StockMovement::TYPE_ENTRY,
                    'quantity' => $data['stock_qty'],
                    'stock_before' => 0,
                    'stock_after' => $data['stock_qty'],
                    'unit_price' => $data['purchase_price'],
                    'user_id' => auth()->id(),
                    'reason' => 'Stock initial',
                ]);
            }

            // Audit log
            AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'table_name' => 'products',
                'record_id' => $product->id,
                'new_values' => $product->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $product;
        });
    }
}