<?php
// app/Http/Requests/StoreProductRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Géré par les Policies si besoin
    }

    public function rules(): array
    {
        return [
            'reference' => ['required', 'string', 'max:50', 'unique:products,reference'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'magasin_id' => ['required', 'exists:magasins,id'],
            'unit' => ['required', 'string', 'max:20'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'sale_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'stock_qty' => ['nullable', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'max_stock' => ['nullable', 'integer', 'min:0'],
            'stock_method' => ['required', Rule::in(['CMUP', 'FIFO'])],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:products,barcode'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà.',
            'name.required' => 'Le nom du produit est obligatoire.',
            'purchase_price.required' => 'Le prix d\'achat est obligatoire.',
            'sale_price.required' => 'Le prix de vente est obligatoire.',
            'magasin_id.required' => 'Le magasin est obligatoire.',
            'min_stock.required' => 'Le seuil minimum est obligatoire.',
        ];
    }
}