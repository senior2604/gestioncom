<?php
// app/Services/Export/Accounting/FinancialReportPdfService.php

namespace App\Services\Export\Accounting;

use App\Services\Export\BaseExportService;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportPdfService extends BaseExportService
{
    public function toPdf(): string
    {
        return Pdf::loadView('pdf.accounting.financial-report', [
            'company' => $this->getCompanyHeader(),
            'reportType' => $this->data['reportType'],
            'reportData' => $this->data['reportData'],
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ])->output();
    }

    public function downloadPdf($filename = null)
    {
        $filename = $filename ?? $this->generateFilename('rapport_financier');
        
        return Pdf::loadView('pdf.accounting.financial-report', [
            'company' => $this->getCompanyHeader(),
            'reportType' => $this->data['reportType'],
            'reportData' => $this->data['reportData'],
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ])->download($filename . '.pdf');
    }

    public function toExcel(): \Maatwebsite\Excel\Concerns\FromCollection
    {
        return new \App\Services\Export\Accounting\FinancialReportExcelService($this->data);
    }

    public function downloadExcel($filename = null)
    {
        $filename = $filename ?? $this->generateFilename('rapport_financier');
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            $this->toExcel(),
            $filename . '.xlsx'
        );
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }
}