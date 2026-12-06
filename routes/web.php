<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Cashier\ExpenseController as CashierExpenseController;
use App\Http\Controllers\Cashier\NotificationController as CashierNotificationController;
use App\Http\Controllers\Cashier\PendingSyncController as CashierPendingSyncController;
use App\Http\Controllers\Cashier\PosController;
use App\Http\Controllers\Cashier\RefundController as CashierRefundController;
use App\Http\Controllers\Cashier\ReportController as CashierReportController;
use App\Http\Controllers\Cashier\SalesHistoryController as CashierSalesHistoryController;
use App\Http\Controllers\Checker\AdjustmentController as CheckerAdjustmentController;
use App\Http\Controllers\Checker\BarcodeController as CheckerBarcodeController;
use App\Http\Controllers\Checker\DashboardController as CheckerDashboardController;
use App\Http\Controllers\Checker\InventoryLevelController as CheckerInventoryLevelController;
use App\Http\Controllers\Checker\NotificationController as CheckerNotificationController;
use App\Http\Controllers\Checker\ProductController as CheckerProductController;
use App\Http\Controllers\Checker\PurchaseController as CheckerPurchaseController;
use App\Http\Controllers\Checker\SyncReviewController as CheckerSyncReviewController;
use App\Http\Controllers\Checker\TransferController as CheckerTransferController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Owner\BirReportController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ExpenseController as OwnerExpenseController;
use App\Http\Controllers\Owner\FinancialStatementController;
use App\Http\Controllers\Owner\FixedAssetController;
use App\Http\Controllers\Owner\InventoryController as OwnerInventoryController;
use App\Http\Controllers\Owner\JournalController;
use App\Http\Controllers\Owner\LedgerController;
use App\Http\Controllers\Owner\LoanController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use App\Http\Controllers\Owner\ReceivableController;
use App\Http\Controllers\Owner\RefundController as OwnerRefundController;
use App\Http\Controllers\Owner\SalesHistoryController as OwnerSalesHistoryController;
use App\Http\Controllers\Owner\TransferController as OwnerTransferController;
use App\Http\Controllers\Owner\TrialBalanceController;
use Illuminate\Support\Facades\Route;

// Public Landing Page (Fig. 3) & Catalog
Route::get('/', fn () => view('welcome'))->name('landing');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::post('/customer/logout', [AuthController::class, 'customerLogout'])->name('customer.logout');

// Authentication (Fig. 4)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Forced Password Change (Fig. 5)
    Route::get('/password/change', [AuthController::class, 'showForcePasswordChange'])->name('password.change');
    Route::post('/password/change', [AuthController::class, 'updateForcePasswordChange'])->name('password.change.update');

    // Protected Routes (dapat tapos na sa forced password change)
    Route::middleware('force.password.change')->group(function () {

        // Printable documents / receipts (Owner, Cashier, Checker)
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/sales/{sale}', [DocumentController::class, 'saleReceipt'])->name('sales');
            Route::get('/refunds/{refund}', [DocumentController::class, 'refundReceipt'])->name('refunds');
            Route::get('/expenses/{expense}', [DocumentController::class, 'expenseVoucher'])->name('expenses');
            Route::get('/transfers/{transfer}', [DocumentController::class, 'transferReceipt'])->name('transfers');
            Route::get('/purchases/{batch}', [DocumentController::class, 'purchaseReceipt'])->name('purchases');
            Route::get('/receivables/{receivable}/payments/{payment}', [DocumentController::class, 'receivableReceipt'])->name('receivables');

            Route::prefix('bir')->name('bir.')->group(function () {
                Route::get('/percentage-tax', [DocumentController::class, 'birPercentageTax'])->name('percentage-tax');
                Route::get('/income-tax', [DocumentController::class, 'birIncomeTax'])->name('income-tax');
                Route::get('/sales-book', [DocumentController::class, 'birSalesBook'])->name('sales-book');
                Route::get('/inventory-list', [DocumentController::class, 'birInventoryList'])->name('inventory-list');
            });
        });

        // Owner Routes
        Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
            Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

            Route::get('/sales-history', [OwnerSalesHistoryController::class, 'index'])->name('sales-history.index');

            Route::get('/refunds', [OwnerRefundController::class, 'index'])->name('refunds.index');
            Route::post('/refunds/{refund}/approve', [OwnerRefundController::class, 'approve'])->name('refunds.approve');
            Route::post('/refunds/{refund}/reject', [OwnerRefundController::class, 'reject'])->name('refunds.reject');

            Route::get('/receivables', [ReceivableController::class, 'index'])->name('receivables.index');
            Route::post('/receivables/{receivable}/payments', [ReceivableController::class, 'storePayment'])->name('receivables.payments.store');

            Route::get('/products', [OwnerProductController::class, 'index'])->name('products.index');
            Route::get('/products/create', [OwnerProductController::class, 'create'])->name('products.create');
            Route::post('/products', [OwnerProductController::class, 'store'])->name('products.store');
            Route::get('/products/barcode-check', [OwnerProductController::class, 'checkBarcode'])->name('products.barcode-check');
            Route::get('/products/{product}/edit', [OwnerProductController::class, 'edit'])->name('products.edit');
            Route::put('/products/{product}', [OwnerProductController::class, 'update'])->name('products.update');
            Route::get('/inventory', [OwnerInventoryController::class, 'index'])->name('inventory.index');
            Route::get('/transfers', [OwnerTransferController::class, 'index'])->name('transfers.index');

            Route::get('/expenses', [OwnerExpenseController::class, 'index'])->name('expenses.index');
            Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
            Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index');
            Route::get('/trial-balance', [TrialBalanceController::class, 'index'])->name('trial-balance.index');
            Route::get('/financial-statements', [FinancialStatementController::class, 'index'])->name('financial-statements.index');
            Route::get('/financial-statements/{type}', [FinancialStatementController::class, 'show'])
                ->where('type', 'income-statement|balance-sheet|statement-of-equity|cash-flow')
                ->name('financial-statements.show');

            Route::get('/fixed-assets', [FixedAssetController::class, 'index'])->name('fixed-assets.index');
            Route::post('/fixed-assets', [FixedAssetController::class, 'store'])->name('fixed-assets.store');
            Route::post('/fixed-assets/depreciate', [FixedAssetController::class, 'runDepreciation'])->name('fixed-assets.depreciate');
            Route::post('/fixed-assets/{asset}/dispose', [FixedAssetController::class, 'dispose'])->name('fixed-assets.dispose');

            Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
            Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
            Route::post('/loans/{loan}/payments', [LoanController::class, 'storePayment'])->name('loans.payments.store');

            Route::get('/bir', [BirReportController::class, 'index'])->name('bir.index');

            // Employees (Fig. 9 & Fig. 10)
            Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
            Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
            Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
            Route::get('/employees/credentials', [EmployeeController::class, 'credentials'])->name('employees.credentials');
            Route::patch('/employees/{user}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle');

            // Branch Management (Fig. 11)
            Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
            Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
            Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');

            // Employee Activity Log (Fig. 8)
            Route::get('/activity-logs', [EmployeeController::class, 'activityLogs'])->name('activity-logs.index');
        });

        // Cashier Routes
        Route::middleware('role:cashier')->prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/pos', [PosController::class, 'index'])->name('pos');
            Route::get('/products', [PosController::class, 'products'])->name('products');
            Route::get('/products/search', [PosController::class, 'search'])->name('products.search');
            Route::post('/sales', [PosController::class, 'storeSale'])->name('sales.store');
            Route::post('/sales/sync', [PosController::class, 'syncSales'])->name('sales.sync');

            Route::get('/sales-history', [CashierSalesHistoryController::class, 'index'])->name('sales-history.index');

            Route::get('/refunds', [CashierRefundController::class, 'index'])->name('refunds.index');
            Route::post('/refunds', [CashierRefundController::class, 'store'])->name('refunds.store');

            Route::get('/expenses', [CashierExpenseController::class, 'index'])->name('expenses.index');
            Route::post('/expenses', [CashierExpenseController::class, 'store'])->name('expenses.store');

            Route::get('/daily-gross-profit', [CashierReportController::class, 'dailyGrossProfit'])->name('daily-gross-profit.index');

            Route::get('/pending-sync', [CashierPendingSyncController::class, 'index'])->name('pending-sync.index');

            Route::get('/notifications', [CashierNotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications/read-all', [CashierNotificationController::class, 'markAllRead'])->name('notifications.read-all');
            Route::post('/notifications/{notification}/read', [CashierNotificationController::class, 'markRead'])->name('notifications.read');
        });

        // Checker Routes
        Route::middleware('role:checker')->prefix('checker')->name('checker.')->group(function () {
            Route::get('/inventory', [CheckerDashboardController::class, 'index'])->name('inventory');

            Route::get('/products', [CheckerProductController::class, 'index'])->name('products.index');
            Route::get('/products/create', [CheckerProductController::class, 'create'])->name('products.create');
            Route::post('/products', [CheckerProductController::class, 'store'])->name('products.store');
            Route::get('/products/barcode-check', [CheckerProductController::class, 'checkBarcode'])->name('products.barcode-check');
            Route::get('/products/{product}/edit', [CheckerProductController::class, 'edit'])->name('products.edit');
            Route::put('/products/{product}', [CheckerProductController::class, 'update'])->name('products.update');
            Route::get('/products/{product}/barcode', [CheckerProductController::class, 'barcode'])->name('products.barcode');

            Route::get('/purchases', [CheckerPurchaseController::class, 'index'])->name('purchases.index');
            Route::post('/purchases', [CheckerPurchaseController::class, 'store'])->name('purchases.store');

            Route::get('/adjustments', [CheckerAdjustmentController::class, 'index'])->name('adjustments.index');
            Route::post('/adjustments', [CheckerAdjustmentController::class, 'store'])->name('adjustments.store');

            Route::get('/transfers', [CheckerTransferController::class, 'index'])->name('transfers.index');
            Route::post('/transfers', [CheckerTransferController::class, 'store'])->name('transfers.store');
            Route::post('/transfers/{transfer}/receive', [CheckerTransferController::class, 'receive'])->name('transfers.receive');

            Route::get('/inventory-levels', [CheckerInventoryLevelController::class, 'index'])->name('inventory-levels.index');
            Route::get('/barcodes', [CheckerBarcodeController::class, 'index'])->name('barcodes.index');
            Route::get('/sync-review', [CheckerSyncReviewController::class, 'index'])->name('sync-review.index');

            Route::get('/notifications', [CheckerNotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications/read-all', [CheckerNotificationController::class, 'markAllRead'])->name('notifications.read-all');
            Route::post('/notifications/{notification}/read', [CheckerNotificationController::class, 'markRead'])->name('notifications.read');
        });
    });
});