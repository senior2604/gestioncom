<?php
namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use App\Models\Expense;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user     = auth()->user();
        $entityId = (int) $user->entity_id;

        // ─────────────────────────────────────────────
        // 1. FILTRE PAR BOUTIQUE (Admin/Comptable uniquement)
        // ─────────────────────────────────────────────
        $selectedMagasinId = null;
        if ($user->isAdmin() || $user->isAccountant()) {
            $selectedMagasinId = $request->input('magasin_id');
            if ($selectedMagasinId === 'all' || empty($selectedMagasinId)) {
                $selectedMagasinId = null;
            }
        } elseif ($user->magasin_id) {
            $selectedMagasinId = $user->magasin_id;
        }

        // Helper pour appliquer le filtre boutique
        $filterByMagasin = function($query) use ($selectedMagasinId) {
            if ($selectedMagasinId) {
                return $query->where('magasin_id', $selectedMagasinId);
            }
            return $query;
        };

        // ─────────────────────────────────────────────
        // 2. RÉSOLUTION DE LA PLAGE DE DATES
        // ─────────────────────────────────────────────
        $selectedYear  = $request->input('year');
        $selectedMonth = $request->input('month');
        $viewAll       = $request->input('view') === 'all';

        if ($viewAll) {
            $startDate = Carbon::create(2020, 1, 1)->startOfDay();
            $endDate   = Carbon::now()->endOfYear()->endOfDay();
        } elseif ($selectedYear && $selectedMonth) {
            $startDate = Carbon::create((int)$selectedYear, (int)$selectedMonth, 1)->startOfMonth();
            $endDate   = $startDate->copy()->endOfMonth();
        } elseif ($selectedYear) {
            $startDate = Carbon::create((int)$selectedYear, 1, 1)->startOfYear();
            $endDate   = Carbon::create((int)$selectedYear, 12, 31)->endOfYear();
        } else {
            $startDate = Carbon::now()->startOfMonth();
            $endDate   = Carbon::now()->endOfMonth();
        }

        // ─────────────────────────────────────────────
        // 3. REVENUS
        // ─────────────────────────────────────────────
        $totalRevenue = JournalLine::whereHas('journalEntry', function ($q) use ($entityId, $startDate, $endDate, $filterByMagasin) {
                $q->where('entity_id', $entityId)
                  ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                  ->where('is_validated', true);
                $filterByMagasin($q);
            })
            ->whereHas('account', fn($a) => $a->where('type', 'revenue'))
            ->sum('credit') ?? 0;

        // ─────────────────────────────────────────────
        // 4. DÉPENSES COMPTABLES (Journal)
        // ─────────────────────────────────────────────
        $totalAccountingExpenses = JournalLine::whereHas('journalEntry', function ($q) use ($entityId, $startDate, $endDate, $filterByMagasin) {
                $q->where('entity_id', $entityId)
                  ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                  ->where('is_validated', true);
                $filterByMagasin($q);
            })
            ->whereHas('account', fn($a) => $a->where('type', 'expense'))
            ->sum('debit') ?? 0;

        // ─────────────────────────────────────────────
        // 5. DÉPENSES MODULE (Table expenses)
        // ─────────────────────────────────────────────
        $totalModuleExpensesQuery = DB::table('expenses')
            ->where('entity_id', $entityId)
            ->where('status', 'approved')
            ->whereBetween('expense_date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
            ]);
        if ($selectedMagasinId) {
            $totalModuleExpensesQuery = $totalModuleExpensesQuery->where('magasin_id', $selectedMagasinId);
        }
        $totalModuleExpenses = $totalModuleExpensesQuery->sum('amount') ?? 0;

        // ─────────────────────────────────────────────
        // 6. DÉPENSES MODULE — GLOBALES (toutes périodes)
        // ─────────────────────────────────────────────
        $totalModuleExpensesGlobalQuery = DB::table('expenses')
            ->where('entity_id', $entityId)
            ->where('status', 'approved');
        if ($selectedMagasinId) {
            $totalModuleExpensesGlobalQuery = $totalModuleExpensesGlobalQuery->where('magasin_id', $selectedMagasinId);
        }
        $totalModuleExpensesGlobal = $totalModuleExpensesGlobalQuery->sum('amount') ?? 0;

        // ─────────────────────────────────────────────
        // 7. DÉPENSES PAR MOIS (Graphique 12 mois)
        // ─────────────────────────────────────────────
        $expensesByMonthQuery = DB::table('expenses')
            ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
            ->where('entity_id', $entityId)
            ->where('status', 'approved')
            ->where('expense_date', '>=', Carbon::now()->subMonths(11)->startOfMonth()->format('Y-m-d'));
        if ($selectedMagasinId) {
            $expensesByMonthQuery = $expensesByMonthQuery->where('magasin_id', $selectedMagasinId);
        }
        $expensesByMonth = $expensesByMonthQuery
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->keyBy(fn($row) => $row->year . '-' . str_pad($row->month, 2, '0', STR_PAD_LEFT));

        // ─────────────────────────────────────────────
        // 8. RÉSULTAT NET
        // ─────────────────────────────────────────────
        $netIncome = $totalRevenue - $totalAccountingExpenses;

        // ─────────────────────────────────────────────
        // 9. ✅ TRÉSORERIE — VERSION ROBUSTE FINALE
        // ─────────────────────────────────────────────
        $cashQuery = Account::where('entity_id', $entityId)
            ->where('type', 'asset')
            // Supporte les 2 orthographes : EN + FR
            ->whereIn('category', ['cash', 'bank', 'caisse', 'banque']);
        
        // Filtrer par boutique SEULEMENT si la colonne existe
        if ($selectedMagasinId && Schema::hasColumn('accounts', 'magasin_id')) {
            $cashQuery = $cashQuery->where('magasin_id', $selectedMagasinId);
        }
        
        $cashAccounts = $cashQuery->sum('balance') ?? 0;

        // 🔍 Logs de debug (à retirer en production si besoin)
        Log::info('=== DASHBOARD CALCULS ===', [
            'entity_id' => $entityId,
            'magasin_id' => $selectedMagasinId,
            'period' => $startDate->format('Y-m-d') . ' → ' . $endDate->format('Y-m-d'),
            'revenue' => $totalRevenue,
            'expenses_journal' => $totalAccountingExpenses,
            'expenses_module' => $totalModuleExpenses,
            'expenses_module_global' => $totalModuleExpensesGlobal,
            'net_income' => $netIncome,
            'cash_accounts' => $cashAccounts,
            'cash_query_sql' => $cashQuery->toSql(),
        ]);

        // ─────────────────────────────────────────────
        // 10. TRANSACTIONS RÉCENTES
        // ─────────────────────────────────────────────
        $recentTransactionsQuery = JournalEntry::where('entity_id', $entityId)
            ->where('is_validated', true);
        if ($selectedMagasinId) {
            $recentTransactionsQuery = $recentTransactionsQuery->where('magasin_id', $selectedMagasinId);
        }
        $recentTransactions = $recentTransactionsQuery
            ->with(['lines.account', 'magasin'])
            ->latest('date')
            ->take(10)
            ->get()
            ->map(function ($entry) {
                $firstLine = $entry->lines->first();
                return [
                    'date' => $entry->date,
                    'reference' => $entry->reference,
                    'label' => $entry->description,
                    'magasin' => $entry->magasin?->name,
                    'amount' => max($entry->total_debit ?? 0, $entry->total_credit ?? 0),
                    'type' => $firstLine?->account->type === 'revenue' ? 'income' : 'expense',
                    'status' => 'validated',
                    'route' => '#',
                ];
            });

        // ─────────────────────────────────────────────
        // 11. ÉCRITURES EN ATTENTE
        // ─────────────────────────────────────────────
        $pendingEntries = JournalEntry::where('entity_id', $entityId)
            ->where('is_validated', false)
            ->when($selectedMagasinId, fn($q) => $q->where('magasin_id', $selectedMagasinId))
            ->count();

        // ─────────────────────────────────────────────
        // 12. DÉPENSES EN ATTENTE (Module)
        // ─────────────────────────────────────────────
        $pendingExpensesQuery = Expense::where('entity_id', $entityId)
            ->whereIn('status', ['pending', 'pending_retroactive'])
            ->when($selectedMagasinId, fn($q) => $q->where('magasin_id', $selectedMagasinId));
        $pendingExpenses = $pendingExpensesQuery->count();
        $recentPendingExpenses = (clone $pendingExpensesQuery)
            ->with(['category', 'createdBy', 'magasin'])
            ->latest('created_at')
            ->take(5)
            ->get();

        // ─────────────────────────────────────────────
        // 13. TIERS (Créances / Dettes) — Global par défaut
        // ─────────────────────────────────────────────
        $totalReceivables = Account::where('entity_id', $entityId)
            ->where('type', 'asset')
            ->where('category', 'receivable')
            ->sum('balance') ?? 0;
        $totalPayables = Account::where('entity_id', $entityId)
            ->where('type', 'liability')
            ->where('category', 'payable')
            ->sum('balance') ?? 0;

        // ─────────────────────────────────────────────
        // 14. GRAPHIQUE 6 MOIS
        // ─────────────────────────────────────────────
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $mStart = Carbon::now()->subMonths($i)->startOfMonth();
            $mEnd   = Carbon::now()->subMonths($i)->endOfMonth();
            $key    = $mStart->format('Y-m');

            $monthRevenue = JournalLine::whereHas('journalEntry', function ($q) use ($entityId, $mStart, $mEnd, $filterByMagasin) {
                    $q->where('entity_id', $entityId)
                      ->whereBetween('date', [$mStart->format('Y-m-d'), $mEnd->format('Y-m-d')])
                      ->where('is_validated', true);
                    $filterByMagasin($q);
                })
                ->whereHas('account', fn($a) => $a->where('type', 'revenue'))
                ->sum('credit') ?? 0;

            $monthExpensesJournal = JournalLine::whereHas('journalEntry', function ($q) use ($entityId, $mStart, $mEnd, $filterByMagasin) {
                    $q->where('entity_id', $entityId)
                      ->whereBetween('date', [$mStart->format('Y-m-d'), $mEnd->format('Y-m-d')])
                      ->where('is_validated', true);
                    $filterByMagasin($q);
                })
                ->whereHas('account', fn($a) => $a->where('type', 'expense'))
                ->sum('debit') ?? 0;

            $monthExpensesModule = isset($expensesByMonth[$key]) ? (float) $expensesByMonth[$key]->total : 0;

            $monthlyData[] = [
                'month' => $mStart->translatedFormat('M Y'),
                'revenue' => (float) $monthRevenue,
                'expenses' => (float) $monthExpensesJournal,
                'expensesModule' => $monthExpensesModule,
            ];
        }

        // ─────────────────────────────────────────────
        // 15. LISTE DES BOUTIQUES (pour le sélecteur)
        // ─────────────────────────────────────────────
        $availableMagasins = collect();
        if ($user->isAdmin() || $user->isAccountant()) {
            $availableMagasins = Magasin::where('entity_id', $entityId)
                ->where('is_active', 1)
                ->orderBy('name')
                ->get();
        }

        // ─────────────────────────────────────────────
        // 16. FILTRES DISPONIBLES
        // ─────────────────────────────────────────────
        $currentYear = (int) now()->year;
        $availableYears = collect(range($currentYear - 4, $currentYear))->reverse()->values();
        $availableMonths = collect([
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
            7 => 'Juillet', 8 => 'Août', 9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
        ]);

        // ─────────────────────────────────────────────
        // 17. RETOUR VUE
        // ─────────────────────────────────────────────
        return view('accounting.dashboard', compact(
            'totalRevenue',
            'totalAccountingExpenses',
            'totalModuleExpenses',
            'totalModuleExpensesGlobal',
            'netIncome',
            'cashAccounts',
            'recentTransactions',
            'pendingEntries',
            'pendingExpenses',
            'recentPendingExpenses',
            'totalReceivables',
            'totalPayables',
            'monthlyData',
            'availableYears',
            'availableMonths',
            'availableMagasins',
            'selectedMagasinId',
            'selectedYear',
            'selectedMonth',
            'viewAll',
            'startDate',
            'endDate'
        ));
    }
}