<?php
// app/Services/Pdf/FinancialReportPdfGenerator.php

namespace App\Services\Pdf;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Entity;

class FinancialReportPdfGenerator
{
    protected $reportType;
    protected $params;
    protected $entity;

    public function __construct(string $reportType, array $params = [])
    {
        $this->reportType = $reportType;
        $this->params = $params;
        $this->entity = auth()->user()->entity;
    }

    public function download($filename = 'rapport.pdf')
    {
        $view = $this->getView();
        $data = $this->getData();

        $pdf = Pdf::loadView($view, array_merge($data, [
            'entity' => $this->entity,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ]));

        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download($filename);
    }

    public function stream($filename = 'rapport.pdf')
    {
        $view = $this->getView();
        $data = $this->getData();

        $pdf = Pdf::loadView($view, array_merge($data, [
            'entity' => $this->entity,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ]));

        return $pdf->stream($filename);
    }

    protected function getView(): string
    {
        return match($this->reportType) {
            'balance' => 'pdf.reports.balance',
            'income' => 'pdf.reports.income-statement',
            'ledger' => 'pdf.reports.general-ledger',
            'balance-accounts' => 'pdf.reports.account-balance',
            'dashboard' => 'pdf.reports.dashboard',
            default => 'pdf.reports.balance',
        };
    }

    protected function getData(): array
    {
        return match($this->reportType) {
            'balance' => $this->getBalanceData(),
            'income' => $this->getIncomeData(),
            'ledger' => $this->getLedgerData(),
            'balance-accounts' => $this->getAccountBalanceData(),
            'dashboard' => $this->getDashboardData(),
            default => [],
        };
    }

    protected function getBalanceData(): array
    {
        $fiscalYear = $this->params['fiscal_year'] ?? now()->year;
        $startDate = \Carbon\Carbon::createFromDate($fiscalYear, 1, 1);
        $endDate = \Carbon\Carbon::createFromDate($fiscalYear, 12, 31);

        $assets = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('type', 'asset')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $liabilities = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('type', 'liability')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $equity = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('type', 'equity')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return [
            'reportTitle' => 'Bilan Comptable',
            'fiscalYear' => $fiscalYear,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'totalAssets' => $assets->sum('balance'),
            'totalLiabilities' => $liabilities->sum('balance'),
            'totalEquity' => $equity->sum('balance'),
        ];
    }

    protected function getIncomeData(): array
    {
        $fiscalYear = $this->params['fiscal_year'] ?? now()->year;

        $revenues = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('type', 'revenue')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $expenses = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return [
            'reportTitle' => 'Compte de Résultat',
            'fiscalYear' => $fiscalYear,
            'revenues' => $revenues,
            'expenses' => $expenses,
            'totalRevenue' => $revenues->sum('balance'),
            'totalExpenses' => $expenses->sum('balance'),
            'netIncome' => $revenues->sum('balance') - $expenses->sum('balance'),
        ];
    }

    protected function getLedgerData(): array
    {
        $startDate = $this->params['start_date'] ?? now()->startOfMonth();
        $endDate = $this->params['end_date'] ?? now()->endOfMonth();

        $entries = \App\Models\JournalEntry::where('entity_id', $this->entity->id)
            ->with(['lines.account', 'user', 'magasin'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();

        return [
            'reportTitle' => 'Grand Livre Général',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'entries' => $entries,
        ];
    }

    protected function getAccountBalanceData(): array
    {
        $accounts = \App\Models\Account::where('entity_id', $this->entity->id)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return [
            'reportTitle' => 'Balance des Comptes',
            'accounts' => $accounts,
            'totalDebit' => $accounts->filter(fn($a) => $a->balance > 0)->sum('balance'),
            'totalCredit' => $accounts->filter(fn($a) => $a->balance < 0)->sum('balance'),
        ];
    }

    protected function getDashboardData(): array
    {
        $startDate = $this->params['start_date'] ?? now()->startOfMonth();
        $endDate = $this->params['end_date'] ?? now()->endOfMonth();

        $totalRevenue = \App\Models\JournalLine::whereHas('journalEntry', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            ->whereHas('account', fn($a) => $a->where('type', 'revenue'))
            ->sum('credit');

        $totalExpenses = \App\Models\JournalLine::whereHas('journalEntry', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            ->whereHas('account', fn($a) => $a->where('type', 'expense'))
            ->sum('debit');

        return [
            'reportTitle' => 'Tableau de Bord Comptable',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'netIncome' => $totalRevenue - $totalExpenses,
        ];
    }
}