<?php
// app/Services/Excel/ProductExporter.php

namespace App\Services\Excel;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductExporter implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function collection()
    {
        return $this->products;
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Nom',
            'Code-barres',
            'Catégorie',
            'Magasin',
            'Unité',
            'Prix Achat (MAD)',
            'Prix Vente (MAD)',
            'Marge (%)',
            'Stock',
            'Seuil Min',
            'Seuil Max',
            'Valeur Stock (MAD)',
            'Statut',
            'Date Création',
        ];
    }

    public function map($product): array
    {
        return [
            $product->reference,
            $product->name,
            $product->barcode ?? '',
            $product->category?->name ?? '',
            $product->magasin->name,
            $product->unit,
            number_format($product->purchase_price, 2),
            number_format($product->sale_price, 2),
            number_format($product->profit_margin, 2),
            $product->stock_qty,
            $product->min_stock,
            $product->max_stock ?? '',
            number_format($product->stock_value, 2),
            $product->is_active ? 'Actif' : 'Inactif',
            $product->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}