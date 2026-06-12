<?php
// app/Http/Controllers/Accounting/ReportController.php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use App\Services\Pdf\FinancialReportPdfGenerator;
use App\Services\Excel\FinancialReportExporter;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Bilan Comptable (Section 2.1.4 & 2.1.5.1)
    public function balance(Request $request)
    {
        $entityId = auth()->user()->entity_id;
        $fiscalYear = $request->input('fiscal_year', now()->year);
        
        $startDate = Carbon::createFromDate($fiscalYear, 1, 1);
        $endDate = Carbon::createFromDate($fiscalYear, 12, 31);

        // Actif (Assets)
        $assets = Account::where('entity_id', $entityId)
            ->where('type', Account::TYPE_ASSET)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        // Passif (Liabilities + Equity)
        $liabilities = Account::where('entity_id', $entityId)
            ->where('type', Account::TYPE_LIABILITY)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $equity = Account::where('entity_id', $entityId)
            ->where('type', Account::TYPE_EQUITY)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $totalAssets = $assets->sum('balance');
        $totalLiabilities = $liabilities->sum('balance');
        $totalEquity = $equity->sum('balance');

        return view('accounting.reports.balance', compact(
            'assets',
            'liabilities',
            'equity',
            'totalAssets',
            'totalLiabilities',
            'totalEquity',
            'fiscalYear',
            'startDate',
            'endDate'
        ));
    }

    // Compte de Résultat (Section 2.1.5.2)
    public function incomeStatement(Request $request)
    {
        $entityId = auth()->user()->entity_id;
        $fiscalYear = $request->input('fiscal_year', now()->year);
        
        $startDate = Carbon::createFromDate($fiscalYear, 1, 1);
        $endDate = Carbon::createFromDate($fiscalYear, 12, 31);

        // Produits (Revenue)
        $revenues = Account::where('entity_id', $entityId)
            ->where('type', Account::TYPE_REVENUE)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        // Charges (Expenses)
        $expenses = Account::where('entity_id', $entityId)
            ->where('type', Account::TYPE_EXPENSE)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $totalRevenue = $revenues->sum('balance');
        $totalExpenses = $expenses->sum('balance');
        $netIncome = $totalRevenue - $totalExpenses;

        return view('accounting.reports.income-statement', compact(
            'revenues',
            'expenses',
            'totalRevenue',
            'totalExpenses',
            'netIncome',
            'fiscalYear'
        ));
    }

    // Grand Livre Général (Section 2.1.5.4)
    public function generalLedger(Request $request)
    {
        $entityId = auth()->user()->entity_id;
        
        $entries = JournalEntry::where('entity_id', $entityId)
            ->with(['lines.account', 'user', 'magasin'])
            ->when($request->input('start_date'), fn($q) => $q->where('date', '>=', $request->start_date))
            ->when($request->input('end_date'), fn($q) => $q->where('date', '<=', $request->end_date))
            ->when($request->input('account'), fn($q) => $q->whereHas('lines', fn($l) => $l->where('account_id', $request->account)))
            ->orderBy('date')
            ->paginate(50);

        $accounts = Account::where('entity_id', $entityId)->where('is_active', true)->get();

        return view('accounting.reports.general-ledger', compact('entries', 'accounts'));
    }

    // Balance des Comptes (Section 2.1.5.5)
    public function accountBalance(Request $request)
    {
        $entityId = auth()->user()->entity_id;
        
        $accounts = Account::where('entity_id', $entityId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return view('accounting.reports.account-balance', compact('accounts'));
    }

    // Exports PDF & Excel (Section 8)
    public function exportPdf(Request $request)
    {
        $reportType = $request->input('type', 'balance');
        $pdf = new FinancialReportPdfGenerator($reportType, $request->all());
        return $pdf->download('rapport_' . $reportType . '_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $reportType = $request->input('type', 'balance');
        $exporter = new FinancialReportExporter($reportType, $request->all());
        return $exporter->download('rapport_' . $reportType . '_' . date('Y-m-d') . '.xlsx');
    }
}