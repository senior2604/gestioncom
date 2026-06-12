<?php
// app/Http/Controllers/ExportController.php

namespace App\Http\Controllers;

use App\Services\Export\Accounting\FinancialReportPdfService;
use App\Services\Export\Stock\StockReportPdfService;
use App\Services\Export\Purchases\PurchaseOrderPdfService;
use App\Models\JournalEntry;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SupplierInvoice;
use App\Models\Client;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // Export Rapports Financiers (Section 2.1.5 & 8)
    public function financialReport(Request $request)
    {
        $type = $request->input('type', 'balance');
        $format = $request->input('format', 'pdf');
        
        $service = new FinancialReportPdfService();
        $data = $this->getFinancialReportData($type, $request->all());
        $service->setData($data);
        
        $filename = 'rapport_' . $type . '_' . date('Y-m-d');
        
        if ($format === 'pdf') {
            return $service->downloadPdf($filename);
        } else {
            return $service->downloadExcel($filename);
        }
    }

    // Export Rapport Stock (Section 3 & 8)
    public function stockReport(Request $request)
    {
        $format = $request->input('format', 'pdf');
        
        $products = Product::where('entity_id', auth()->user()->entity_id)
            ->with(['category', 'magasin'])
            ->when($request->input('magasin'), fn($q) => $q->where('magasin_id', $request->magasin))
            ->when($request->input('category'), fn($q) => $q->where('category_id', $request->category))
            ->get();

        $service = new StockReportPdfService();
        $service->setData([
            'products' => $products,
            'totalValue' => $products->sum(fn($p) => $p->stock_qty * $p->purchase_price),
            'totalProducts' => $products->count(),
            'lowStockCount' => $products->filter(fn($p) => $p->isLowStock())->count(),
        ]);
        
        $filename = 'rapport_stock_' . date('Y-m-d');
        
        if ($format === 'pdf') {
            return $service->downloadPdf($filename, ['reportType' => 'Stock']);
        } else {
            return $service->downloadExcel($filename, ['reportType' => 'Stock']);
        }
    }

    // Export Bon de Commande (Section 6.2 & 8)
    public function purchaseOrder(PurchaseOrder $order, $format = 'pdf')
    {
        $this->authorize('view', $order);
        
        $service = new PurchaseOrderPdfService();
        $filename = 'bon_commande_' . $order->reference;
        
        if ($format === 'pdf') {
            return $service->downloadPdf($order, $filename);
        } else {
            return $service->downloadExcel($order, $filename);
        }
    }

    // Export Facture Fournisseur (Section 6.3 & 8)
    public function supplierInvoice(SupplierInvoice $invoice, $format = 'pdf')
    {
        $this->authorize('view', $invoice);
        
        // Similar structure as purchase order
        // To implement based on invoice template
    }

    // Export Fiche Client (Section 5 & 8)
    public function client(Client $client, $format = 'pdf')
    {
        $this->authorize('view', $client);
        
        // To implement client sheet export
    }

    // Export Fiche Fournisseur (Section 6 & 8)
    public function supplier(Fournisseur $supplier, $format = 'pdf')
    {
        $this->authorize('view', $supplier);
        
        // To implement supplier sheet export
    }

    // Helper: Get Financial Report Data
    protected function getFinancialReportData(string $type, array $params): array
    {
        return match($type) {
            'balance' => $this->getBalanceData($params),
            'income' => $this->getIncomeData($params),
            'ledger' => $this->getLedgerData($params),
            'cashflow' => $this->getCashFlowData($params),
            default => [],
        };
    }

    protected function getBalanceData(array $params): array
    {
        // Implementation from Accounting ReportController
        return [
            'reportType' => 'Bilan Comptable',
            'reportData' => [
                'headings' => ['Compte', 'Libellé', 'Solde'],
                'rows' => [], // To populate from Account model
                'totals' => [],
            ],
            'fiscalYear' => $params['fiscal_year'] ?? now()->year,
        ];
    }

    protected function getIncomeData(array $params): array
    {
        return [
            'reportType' => 'Compte de Résultat',
            'reportData' => [
                'headings' => ['Rubrique', 'Montant'],
                'rows' => [],
                'totals' => [],
            ],
            'fiscalYear' => $params['fiscal_year'] ?? now()->year,
        ];
    }

    protected function getLedgerData(array $params): array
    {
        return [
            'reportType' => 'Grand Livre Général',
            'reportData' => [
                'headings' => ['Date', 'Référence', 'Compte', 'Libellé', 'Débit', 'Crédit'],
                'rows' => [],
            ],
            'period' => ($params['start_date'] ?? '') . ' - ' . ($params['end_date'] ?? ''),
        ];
    }

    protected function getCashFlowData(array $params): array
    {
        return [
            'reportType' => 'Flux de Trésorerie',
            'reportData' => [
                'headings' => ['Rubrique', 'Montant'],
                'rows' => [],
            ],
            'period' => ($params['start_date'] ?? '') . ' - ' . ($params['end_date'] ?? ''),
        ];
    }
}