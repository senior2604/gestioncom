<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ─────────────────────────────────────────────────────────────
// Controllers Principaux
// ─────────────────────────────────────────────────────────────
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MagasinController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\TransferRequestController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RecouvrementController; // ✅ AJOUTÉ : Controller Recouvrement

// ─────────────────────────────────────────────────────────────
// Controllers Comptabilité
// ─────────────────────────────────────────────────────────────
use App\Http\Controllers\Accounting\DashboardController as AccountingDashboardController;
use App\Http\Controllers\Accounting\JournalEntryController;
use App\Http\Controllers\Accounting\AccountController;
use App\Http\Controllers\Accounting\ReportController as AccountingReportController;

// ─────────────────────────────────────────────────────────────
// Controllers Stock
// ─────────────────────────────────────────────────────────────
use App\Http\Controllers\Stock\StockMovementController;
use App\Http\Controllers\Stock\InventoryController;

// ─────────────────────────────────────────────────────────────
// Controllers Achats
// ─────────────────────────────────────────────────────────────
use App\Http\Controllers\Purchases\PurchaseOrderController;
use App\Http\Controllers\Purchases\SupplierInvoiceController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PRINCIPAL
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/widgets/stock-alerts', [DashboardController::class, 'stockAlerts'])->name('dashboard.widgets.stock-alerts');
    Route::get('/dashboard/widgets/recent-transfers', [DashboardController::class, 'recentTransfers'])->name('dashboard.widgets.recent-transfers');

    /*
    |--------------------------------------------------------------------------
    | PROFIL UTILISATEUR
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | GESTION DES UTILISATEURS (Admin uniquement)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE STOCK — Produits & Catalogue
    |--------------------------------------------------------------------------
    */
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [ProductController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProductController::class, 'exportPdf'])->name('export.pdf');
    });

    Route::resource('categories', CategoryController::class)->names('categories');

    /*
    |--------------------------------------------------------------------------
    | MODULE MULTI-MAGASINS
    |--------------------------------------------------------------------------
    */
    Route::resource('magasins', MagasinController::class)->names('magasins');

    /*
    |--------------------------------------------------------------------------
    | MODULE STOCK — Transferts & Demandes
    |--------------------------------------------------------------------------
    */
    Route::prefix('stock')->name('stock.')->group(function () {
        
        // Demandes de transfert
        Route::prefix('transfer-requests')->name('transfer-requests.')->group(function () {
            Route::get('/', [TransferRequestController::class, 'index'])->name('index');
            Route::get('/create', [TransferRequestController::class, 'create'])->name('create');
            Route::post('/', [TransferRequestController::class, 'store'])->name('store');
            Route::get('/{transferRequest}', [TransferRequestController::class, 'show'])->name('show');
            Route::get('/{transferRequest}/print', [TransferRequestController::class, 'printRequest'])->name('print');
            Route::put('/{transferRequest}/approve', [TransferRequestController::class, 'approve'])->name('approve');
            Route::put('/{transferRequest}/reject', [TransferRequestController::class, 'reject'])->name('reject');
            Route::put('/{transferRequest}/cancel', [TransferRequestController::class, 'cancel'])->name('cancel');
        });
        
        // Transferts de stock
        Route::prefix('transfers')->name('transfers.')->group(function () {
            Route::get('/', [TransferController::class, 'index'])->name('index');
            Route::get('/create', [TransferController::class, 'create'])->name('create');
            Route::post('/', [TransferController::class, 'store'])->name('store');
            Route::get('/{transfer}', [TransferController::class, 'show'])->name('show');
            Route::get('/{transfer}/pdf', [TransferController::class, 'exportPdf'])->name('pdf');
            Route::put('/{transfer}/approve', [TransferController::class, 'approve'])->name('approve');
            Route::put('/{transfer}/ship', [TransferController::class, 'ship'])->name('ship');
            Route::put('/{transfer}/receive', [TransferController::class, 'receive'])->name('receive');
            Route::put('/{transfer}/cancel', [TransferController::class, 'cancel'])->name('cancel');
            Route::get('/{transfer}/export/pdf', [TransferController::class, 'exportPdf'])->name('export.pdf');
        });
        
        // Bons de commande
        Route::prefix('purchase-orders')->name('purchase-orders.')->group(function () {
            Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
            Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
            Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
            Route::get('/from-transfer/{transfer}', [PurchaseOrderController::class, 'createFromTransfer'])->name('create-from-transfer');
            Route::post('/from-transfer/{transfer}', [PurchaseOrderController::class, 'storeFromTransfer'])->name('store-from-transfer');
            Route::get('/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
            Route::put('/{purchaseOrder}/validate', [PurchaseOrderController::class, 'validate'])->name('validate');
            Route::put('/{purchaseOrder}/invoice', [PurchaseOrderController::class, 'invoice'])->name('invoice');
            Route::put('/{purchaseOrder}/pay', [PurchaseOrderController::class, 'markAsPaid'])->name('pay');
            Route::put('/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('cancel');
            Route::get('/{purchaseOrder}/export/pdf', [PurchaseOrderController::class, 'exportPdf'])->name('export.pdf');
        });
        
        // Import/Export
        Route::prefix('import')->name('import.')->group(function () {
            Route::get('/products', [ImportController::class, 'showImportForm'])->name('products.form');
            Route::get('/products/template', [ImportController::class, 'downloadTemplate'])->name('products.template');
            Route::post('/products', [ImportController::class, 'import'])->name('products.import');
            Route::get('/products/export', [ImportController::class, 'export'])->name('products.export');
        });
        
        // Mouvements & Inventaire
        Route::get('/movements', [StockMovementController::class, 'index'])->name('movements.index');
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
        Route::get('/inventory/report', [InventoryController::class, 'report'])->name('inventory.report');
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE VENTES — WORKFLOW VENDEUR / CAISSIER
    |--------------------------------------------------------------------------
    */
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/create', [SaleController::class, 'create'])->name('create'); 
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('/{sale}', [SaleController::class, 'show'])->name('show');

        // Caissier
        Route::get('/caisse', [SaleController::class, 'caisse'])->name('caisse');
        Route::get('/cashier/{sale}', [SaleController::class, 'showCashier'])->name('cashier.show');
        Route::delete('/cashier/lines/{line}', [SaleController::class, 'destroyLine'])->name('cashier.lines.destroy');

        // Paiement
        Route::put('/{sale}/pay', [SaleController::class, 'processPayment'])->name('process.payment');
        
        // Reçu / Ticket
        Route::get('/{sale}/receipt', [SaleController::class, 'receipt'])->name('receipt');
        Route::get('/{sale}/ticket', [SaleController::class, 'ticket'])->name('ticket');
        
        // Historique
        Route::get('/', [SaleController::class, 'index'])->name('index');

        // Retours Clients (Avoirs)
        Route::prefix('returns')->name('returns.')->group(function () {
            Route::get('/from-sale/{sale}', [SaleReturnController::class, 'create'])->name('create');
            Route::post('/from-sale/{sale}', [SaleReturnController::class, 'store'])->name('store');
            Route::get('/{saleReturn}', [SaleReturnController::class, 'show'])->name('show');
            Route::get('/{saleReturn}/print', [SaleReturnController::class, 'print'])->name('print');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE COMPTABILITÉ
    |--------------------------------------------------------------------------
    */
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/dashboard', [AccountingDashboardController::class, 'index'])->name('dashboard');
        Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
        Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
        Route::get('/journal', [JournalEntryController::class, 'index'])->name('journal.index');
        Route::get('/journal/create', [JournalEntryController::class, 'create'])->name('journal.create');
        Route::post('/journal', [JournalEntryController::class, 'store'])->name('journal.store');
        Route::get('/journal/{entry}', [JournalEntryController::class, 'show'])->name('journal.show');
        Route::get('/journal/{entry}/edit', [JournalEntryController::class, 'edit'])->name('journal.edit');
        Route::put('/journal/{entry}', [JournalEntryController::class, 'update'])->name('journal.update');
        Route::delete('/journal/{entry}', [JournalEntryController::class, 'destroy'])->name('journal.destroy');
        Route::post('/journal/{entry}/validate', [JournalEntryController::class, 'validateEntry'])->name('journal.validate');
        Route::get('/reports/balance', [AccountingReportController::class, 'balance'])->name('reports.balance');
        Route::get('/reports/income-statement', [AccountingReportController::class, 'incomeStatement'])->name('reports.income');
        Route::get('/reports/cash-flow', [AccountingReportController::class, 'cashFlow'])->name('reports.cashflow');
        Route::get('/reports/general-ledger', [AccountingReportController::class, 'generalLedger'])->name('reports.ledger');
        Route::get('/reports/account-balance', [AccountingReportController::class, 'accountBalance'])->name('reports.account-balance');
        Route::get('/reports/export/pdf', [AccountingReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/export/excel', [AccountingReportController::class, 'exportExcel'])->name('reports.export.excel');
    });

    /*
    |--------------------------------------------------------------------------
    | 💸 MODULE DÉPENSES
    |--------------------------------------------------------------------------
    */
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::get('/create', [ExpenseController::class, 'create'])->name('create');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::get('/{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::get('/{expense}/edit', [ExpenseController::class, 'edit'])->name('edit');
        Route::put('/{expense}', [ExpenseController::class, 'update'])->name('update');
        
        // Validation (comptable uniquement)
        Route::middleware('can:approve,expense')->group(function () {
            Route::post('/{expense}/approve', [ExpenseController::class, 'approve'])->name('approve');
            Route::post('/{expense}/reject', [ExpenseController::class, 'reject'])->name('reject');
        });
        
        // Suppression (créateur uniquement, si pending)
        Route::delete('/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | 💰 MODULE RECROUVREMENT — COMPLET (CRUD + Actions) — ORDRE CORRIGÉ
    |--------------------------------------------------------------------------
    */
    Route::prefix('recouvrement')->name('recouvrement.')->group(function () {
        // 📋 Liste (toujours en premier)
        Route::get('/', [RecouvrementController::class, 'index'])->name('index');
        
        // ✏️ Routes STATIQUES — DOIVENT ÊTRE AVANT /{receivable}
        Route::get('/create', [RecouvrementController::class, 'create'])->name('create');
        Route::post('/', [RecouvrementController::class, 'store'])->name('store');
        
        // ✏️ Édition limitée — /{receivable}/edit doit être avant /{receivable}
        Route::get('/{receivable}/edit', [RecouvrementController::class, 'edit'])->name('edit');
        Route::put('/{receivable}', [RecouvrementController::class, 'update'])->name('update');
        
        // 📋 Détail — DOIT ÊTRE APRÈS les routes statiques
        Route::get('/{receivable}', [RecouvrementController::class, 'show'])->name('show');
        
        // 💰 Actions de recouvrement (après /{receivable} car elles ont aussi un paramètre)
        Route::post('/{receivable}/pay', [RecouvrementController::class, 'storePayment'])->name('pay');
        Route::post('/{receivable}/action', [RecouvrementController::class, 'storeAction'])->name('action');
        Route::post('/{receivable}/assign', [RecouvrementController::class, 'assign'])->name('assign');
        Route::post('/{receivable}/cancel', [RecouvrementController::class, 'cancel'])->name('cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE CLIENTS
    |--------------------------------------------------------------------------
    */
    Route::resource('clients', ClientController::class)->names('clients');
    Route::get('/clients/{client}/statements', [ClientController::class, 'statements'])->name('clients.statements');
    Route::get('/exports/client/{client}/pdf', [ExportController::class, 'clientPdf'])->name('exports.client.pdf');
    Route::get('/exports/client/{client}/excel', [ExportController::class, 'clientExcel'])->name('exports.client.excel');

    /*
    |--------------------------------------------------------------------------
    | MODULE FOURNISSEURS & ACHATS
    |--------------------------------------------------------------------------
    */
    Route::resource('fournisseurs', FournisseurController::class)->names('fournisseurs');
    Route::get('/exports/supplier/{supplier}/pdf', [ExportController::class, 'supplierPdf'])->name('exports.supplier.pdf');
    Route::get('/exports/supplier/{supplier}/excel', [ExportController::class, 'supplierExcel'])->name('exports.supplier.excel');

    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/orders', [PurchaseOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [PurchaseOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [PurchaseOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [PurchaseOrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/edit', [PurchaseOrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [PurchaseOrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [PurchaseOrderController::class, 'destroy'])->name('orders.destroy');
        Route::post('/orders/{order}/validate', [PurchaseOrderController::class, 'validateOrder'])->name('orders.validate');
        Route::get('/orders/{order}/receive', [PurchaseOrderController::class, 'receive'])->name('orders.receive');
        Route::post('/orders/{order}/receive', [PurchaseOrderController::class, 'storeReceive'])->name('orders.receive.store');
        Route::post('/orders/{order}/cancel', [PurchaseOrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/export/pdf', [PurchaseOrderController::class, 'exportPdf'])->name('orders.export.pdf');
        Route::get('/orders/{order}/export/excel', [PurchaseOrderController::class, 'exportExcel'])->name('orders.export.excel');
        Route::get('/invoices', [SupplierInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/create', [SupplierInvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoices', [SupplierInvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{invoice}', [SupplierInvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/edit', [SupplierInvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('/invoices/{invoice}', [SupplierInvoiceController::class, 'update'])->name('invoices.update');
        Route::post('/invoices/{invoice}/match', [SupplierInvoiceController::class, 'match'])->name('invoices.match');
        Route::post('/invoices/{invoice}/payment', [SupplierInvoiceController::class, 'recordPayment'])->name('invoices.payment');
        Route::get('/invoices/{invoice}/export/pdf', [SupplierInvoiceController::class, 'exportPdf'])->name('invoices.export.pdf');
        Route::get('/invoices/{invoice}/export/excel', [SupplierInvoiceController::class, 'exportExcel'])->name('invoices.export.excel');
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE ADMIN — Audit & Rapports
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('role:admin,accountant,stock_manager')->group(function () {
        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/', [AuditController::class, 'index'])->name('index');
            Route::get('/{auditLog}', [AuditController::class, 'show'])->name('show');
            Route::get('/export', [AuditController::class, 'export'])->name('export');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE RAPPORTS GÉNÉRAUX
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/stock', [AccountingReportController::class, 'stockReport'])->name('stock');
        Route::get('/sales', [AccountingReportController::class, 'salesReport'])->name('sales');
        Route::get('/purchases', [AccountingReportController::class, 'purchaseReport'])->name('purchases');
    });

    /*
    |--------------------------------------------------------------------------
    | EXPORTS CENTRALISÉS
    |--------------------------------------------------------------------------
    */
    Route::prefix('exports')->name('exports.')->group(function () {
        Route::get('/financial-report', [ExportController::class, 'financialReport'])->name('financial-report');
        Route::get('/stock-report', [ExportController::class, 'stockReport'])->name('stock-report');
        Route::get('/products', [ExportController::class, 'products'])->name('products');
        Route::get('/clients', [ExportController::class, 'clients'])->name('clients');
        Route::get('/reports', [ExportController::class, 'reports'])->name('reports');
    });

    /*
    |--------------------------------------------------------------------------
    | POINT DE VENTE (POS) — Redirections
    |--------------------------------------------------------------------------
    */
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', function () { return redirect()->route('sales.caisse'); })->name('index');
        Route::post('/sell', function () { return redirect()->route('sales.caisse'); })->name('sell');
        Route::get('/history', function () { return redirect()->route('sales.index'); })->name('history');
        Route::get('/close', function () { return redirect()->route('sales.index'); })->name('close');
    });

}); // ← ← ← FIN du groupe middleware(['auth', 'verified'])

/*
|--------------------------------------------------------------------------
| API ROUTES (Optionnel)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->name('api.')->middleware('auth:sanctum')->group(function () {
    // Routes API futures...
});