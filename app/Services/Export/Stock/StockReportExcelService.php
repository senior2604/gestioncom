<?php
// app/Services/Export/Stock/StockReportExcelService.php

namespace App\Services\Export\Stock;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class StockReportExcelService implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $data;
    protected $options;

    public function __construct(array $data, array $options = [])
    {
        $this->data = $data;
        $this->options = $options;
    }

    public function collection()
    {
        return collect($this->data['products'] ?? []);
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Produit',
            'Catégorie',
            'Magasin',
            'Stock Actuel',
            'Seuil Min',
            'Seuil Max',
            'Prix Achat',
            'Prix Vente',
            'Valeur Stock',
            'Statut',
        ];
    }

    public function map($product): array
    {
        return [
            $product->reference,
            $product->name,
            $product->category?->name ?? '-',
            $product->magasin->name,
            $product->stock_qty,
            $product->min_stock,
            $product->max_stock ?? '-',
            number_format($product->purchase_price, 2),
            number_format($product->sale_price, 2),
            number_format($product->stock_qty * $product->purchase_price, 2),
            $product->isLowStock() ? 'CRITIQUE' : 'OK',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);

        // Highlight low stock rows
        foreach ($this->data['products'] as $index => $product) {
            if ($product->isLowStock()) {
                $row = $index + 2;
                $sheet->getStyle('A' . $row . ':K' . $row)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                ]);
            }
        }

        // Borders
        $sheet->getStyle('A1:K' . ($this->collection()->count() + 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        return [];
    }

    public function title(): string
    {
        return 'Rapport Stock';
    }
}