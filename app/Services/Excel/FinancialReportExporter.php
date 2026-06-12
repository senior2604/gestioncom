<?php
// app/Services/Excel/FinancialReportExporter.php

namespace App\Services\Excel;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinancialReportExporter implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $reportType;
    protected $params;
    protected $data;

    public function __construct(string $reportType, array $params = [])
    {
        $this->reportType = $reportType;
        $this->params = $params;
        $this->data = $this->loadData();
    }

    public function collection()
    {
        return $this->data['rows'];
    }

    public function headings(): array
    {
        return $this->data['headings'];
    }

    public function map($row): array
    {
        return $this->data['mapper']($row);
    }

    public function styles(Worksheet $sheet)
    {
        // Style header
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563eb']],
            'font' => ['color' => ['rgb' => 'ffffff']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Style borders
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'dddddd']]],
        ]);

        // Auto-size columns
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return match($this->reportType) {
            'balance' => 'Bilan',
            'income' => 'Compte Résultat',
            'ledger' => 'Grand Livre',
            'balance-accounts' => 'Balance',
            default => 'Rapport',
        };
    }

    protected function loadData(): array
    {
        return match($this->reportType) {
            'balance' => $this->loadBalanceData(),
            'income' => $this->loadIncomeData(),
            'ledger' => $this->loadLedgerData(),
            'balance-accounts' => $this->loadAccountBalanceData(),
            default => ['headings' => [], 'rows' => collect([]), 'mapper' => fn($r) => $r],
        };
    }

    protected function loadBalanceData(): array
    {
        $fiscalYear = $this->params['fiscal_year'] ?? now()->year;

        $assets = \App\Models\Account::where('entity_id', auth()->user()->entity_id)
            ->where('type', 'asset')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return [
            'headings' => ['Section', 'Code', 'Compte', 'Solde (MAD)', 'Type'],
            'rows' => $assets->map(fn($a) => ['ACTIF', $a->code, $a->name, $a->balance, 'Asset']),
            'mapper' => fn($r) => [$r[0], $r[1], $r[2], number_format($r[3], 2), $r[4]],
        ];
    }

    protected function loadIncomeData(): array
    {
        $revenues = \App\Models\Account::where('entity_id', auth()->user()->entity_id)
            ->where('type', 'revenue')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $expenses = \App\Models\Account::where('entity_id', auth()->user()->entity_id)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $rows = $revenues->map(fn($a) => ['PRODUIT', $a->code, $a->name, $a->balance, 'Revenue'])
            ->merge($expenses->map(fn($a) => ['CHARGE', $a->code, $a->name, $a->balance, 'Expense']));

        return [
            'headings' => ['Section', 'Code', 'Compte', 'Solde (MAD)', 'Type'],
            'rows' => $rows,
            'mapper' => fn($r) => [$r[0], $r[1], $r[2], number_format($r[3], 2), $r[4]],
        ];
    }

    protected function loadLedgerData(): array
    {
        $startDate = $this->params['start_date'] ?? now()->startOfMonth();
        $endDate = $this->params['end_date'] ?? now()->endOfMonth();

        $entries = \App\Models\JournalEntry::where('entity_id', auth()->user()->entity_id)
            ->with(['lines.account', 'magasin'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->flatMap(fn($e) => $e->lines->map(fn($l) => [
                'date' => $e->date,
                'reference' => $e->reference,
                'account_code' => $l->account->code,
                'account_name' => $l->account->name,
                'libelle' => $l->libelle ?? $e->libelle,
                'magasin' => $e->magasin?->name ?? '-',
                'debit' => $l->debit,
                'credit' => $l->credit,
            ]));

        return [
            'headings' => ['Date', 'Référence', 'Code Compte', 'Compte', 'Libellé', 'Magasin', 'Débit', 'Crédit'],
            'rows' => $entries,
            'mapper' => fn($r) => [
                $r['date']->format('d/m/Y'),
                $r['reference'],
                $r['account_code'],
                $r['account_name'],
                $r['libelle'],
                $r['magasin'],
                number_format($r['debit'], 2),
                number_format($r['credit'], 2),
            ],
        ];
    }

    protected function loadAccountBalanceData(): array
    {
        $accounts = \App\Models\Account::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return [
            'headings' => ['Code', 'Compte', 'Type', 'Débit', 'Crédit', 'Solde'],
            'rows' => $accounts->map(fn($a) => [
                $a->code,
                $a->name,
                $a->type,
                $a->balance > 0 ? $a->balance : 0,
                $a->balance < 0 ? abs($a->balance) : 0,
                $a->balance,
            ]),
            'mapper' => fn($r) => [
                $r[0],
                $r[1],
                ucfirst($r[2]),
                number_format($r[3], 2),
                number_format($r[4], 2),
                number_format($r[5], 2),
            ],
        ];
    }
}