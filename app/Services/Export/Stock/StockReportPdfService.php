<?php
// app/Services/Export/Stock/StockReportPdfService.php

namespace App\Services\Export\Stock;

use App\Services\Export\BaseExportService;
use Barryvdh\DomPDF\Facade\Pdf;

class StockReportPdfService extends BaseExportService
{
    public function downloadPdf($filename = null, array $options = [])
    {
        $filename = $filename ?? $this->generateFilename('rapport_stock');
        
        return Pdf::loadView('pdf.stock.report', [
            'company' => $this->getCompanyHeader(),
            'reportType' => $options['reportType'] ?? 'Stock',
            'products' => $this->data['products'] ?? [],
            'magasins' => $this->data['magasins'] ?? [],
            'filters' => $options['filters'] ?? [],
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
            'totalValue' => $this->data['totalValue'] ?? 0,
            'totalProducts' => $this->data['totalProducts'] ?? 0,
            'lowStockCount' => $this->data['lowStockCount'] ?? 0,
        ])->download($filename . '.pdf');
    }

    public function downloadExcel($filename = null, array $options = [])
    {
        $filename = $filename ?? $this->generateFilename('rapport_stock');
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new StockReportExcelService($this->data, $options),
            $filename . '.xlsx'
        );
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }
}