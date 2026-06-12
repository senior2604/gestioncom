<?php
// app/Services/Export/Purchases/PurchaseOrderPdfService.php

namespace App\Services\Export\Purchases;

use App\Services\Export\BaseExportService;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseOrderPdfService extends BaseExportService
{
    public function downloadPdf($order, $filename = null)
    {
        $filename = $filename ?? $this->generateFilename('bon_commande_' . $order->reference);
        
        return Pdf::loadView('pdf.purchases.purchase-order', [
            'company' => $this->getCompanyHeader(),
            'order' => $order,
            'fournisseur' => $order->fournisseur,
            'magasin' => $order->magasin,
            'lines' => $order->lines,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ])->download($filename . '.pdf');
    }

    public function downloadExcel($order, $filename = null)
    {
        $filename = $filename ?? $this->generateFilename('bon_commande_' . $order->reference);
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new PurchaseOrderExcelService($order),
            $filename . '.xlsx'
        );
    }
}