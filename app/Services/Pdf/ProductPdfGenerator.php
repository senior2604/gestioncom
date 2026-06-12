<?php
// app/Services/Pdf/ProductPdfGenerator.php

namespace App\Services\Pdf;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductPdfGenerator
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function download($filename = 'produits.pdf')
    {
        $pdf = Pdf::loadView('pdf.products.list', [
            'products' => $this->products,
            'entity' => auth()->user()->entity,
            'generatedAt' => now(),
        ]);

        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download($filename);
    }

    public function stream($filename = 'produits.pdf')
    {
        $pdf = Pdf::loadView('pdf.products.list', [
            'products' => $this->products,
            'entity' => auth()->user()->entity,
            'generatedAt' => now(),
        ]);

        return $pdf->stream($filename);
    }
}