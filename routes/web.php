<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchSwitchController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Livewire\Accounting\ChartOfAccounts;
use App\Livewire\Accounting\FinancialStatements;
use App\Livewire\Accounting\JournalEntries;
use App\Livewire\Aeps\AepsRegister;
use App\Livewire\AuditLogs\AuditLogViewer;
use App\Livewire\Backups\BackupManager;
use App\Livewire\Banking\BankAccountsManager;
use App\Livewire\Banking\BankTransactions;
use App\Livewire\Branches\BranchManager;
use App\Livewire\Cash\CashBook;
use App\Livewire\Cash\DailyCashClosing;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Customers\CustomerShow;
use App\Livewire\Dashboard\DashboardHome;
use App\Livewire\IncomeExpense\IncomeExpenseManager;
use App\Livewire\Loans\FinanceCollections;
use App\Livewire\Loans\FinanceCompanies;
use App\Livewire\Loans\LoanManager;
use App\Livewire\Loans\LoanProducts;
use App\Livewire\Loans\LoanShow;
use App\Livewire\Notifications\NotificationCenter;
use App\Livewire\Receipts\ReceiptList;
use App\Livewire\Reports\ReportCenter;
use App\Livewire\Services\ServiceCatalog;
use App\Livewire\Services\ServiceOrders;
use App\Livewire\Settings\SystemSettings;
use App\Livewire\Staff\PayrollManager;
use App\Livewire\Staff\StaffManager;
use App\Livewire\Tasks\WorkAssignments;
use App\Livewire\Users\ProfilePage;
use App\Livewire\Users\UserManager;
use App\Livewire\Wallets\WalletManager;
use Illuminate\Support\Facades\Route;

// Public Guest Routes
Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated ERP Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/branch/switch', [BranchSwitchController::class, 'switch'])->name('branch.switch');

    // Dashboard (Admin Panel / Operator Workbench rendered automatically by role)
    Route::get('/dashboard', DashboardHome::class)->name('dashboard');
    Route::get('/profile', ProfilePage::class)->name('profile');
    Route::get('/notifications', NotificationCenter::class)->name('notifications.index');

    // Branches & Users
    Route::get('/branches', BranchManager::class)->middleware('permission:branches.view')->name('branches.index');
    Route::get('/users', UserManager::class)->middleware('permission:users.view')->name('users.index');

    // Customers & Ledger
    Route::get('/customers', CustomerList::class)->middleware('permission:customers.view')->name('customers.index');
    Route::get('/customers/{customer}', CustomerShow::class)->middleware('permission:customers.view')->name('customers.show');
    Route::get('/customers/{customer}/statement-pdf', [ReceiptController::class, 'customerStatementPdf'])
        ->middleware('permission:customers.ledger')->name('customers.statement.pdf');
    Route::get('/customer-documents/{document}/download', [FileDownloadController::class, 'downloadCustomerDocument'])
        ->middleware('permission:customers.view')->name('customers.documents.download');

    // CSC Service Catalog & Orders
    Route::get('/services/catalog', ServiceCatalog::class)->middleware('permission:services.view')->name('services.catalog');
    Route::get('/services/orders', ServiceOrders::class)->middleware('permission:orders.view')->name('services.orders');

    // AEPS Manual Transaction Register (Manual record-keeping ONLY)
    Route::get('/aeps', AepsRegister::class)->middleware('permission:aeps.view')->name('aeps.index');

    // Receipts & Print/PDF
    Route::get('/receipts', ReceiptList::class)->middleware('permission:receipts.view')->name('receipts.index');
    Route::get('/receipts/{receipt}/print', [ReceiptController::class, 'print'])->middleware('permission:receipts.print')->name('receipts.print');
    Route::get('/receipts/{receipt}/pdf', [ReceiptController::class, 'pdf'])->middleware('permission:receipts.view')->name('receipts.pdf');

    // Loans & Finance Company Collections
    Route::get('/loans', LoanManager::class)->middleware('permission:loans.view')->name('loans.index');
    Route::get('/loans/products', LoanProducts::class)->middleware('permission:loans.view')->name('loans.products');
    Route::get('/loans/{loan}', LoanShow::class)->middleware('permission:loans.view')->name('loans.show');
    Route::get('/finance/companies', FinanceCompanies::class)->middleware('permission:finance.view')->name('finance.companies');
    Route::get('/finance/collections', FinanceCollections::class)->middleware('permission:finance.view')->name('finance.collections');

    // Cash Management & Daily Cash Closing
    Route::get('/cash/book', CashBook::class)->middleware('permission:cash.view')->name('cash.book');
    Route::get('/cash/closing', DailyCashClosing::class)->middleware('permission:cash.view')->name('cash.closing');
    Route::get('/cash/closing/{closing}/pdf', [ReceiptController::class, 'cashClosingPdf'])->middleware('permission:cash.view')->name('cash.closing.pdf');

    // Banking & Wallets
    Route::get('/banking/accounts', BankAccountsManager::class)->middleware('permission:banking.view')->name('banking.accounts');
    Route::get('/banking/transactions', BankTransactions::class)->middleware('permission:banking.view')->name('banking.transactions');
    Route::get('/wallets', WalletManager::class)->middleware('permission:wallets.view')->name('wallets.index');

    // Income & Expense
    Route::get('/income-expense', IncomeExpenseManager::class)->middleware('permission:income_expense.view')->name('income-expense.index');

    // Double-Entry Accounting
    Route::get('/accounting/chart-of-accounts', ChartOfAccounts::class)->middleware('permission:accounting.view')->name('accounting.coa');
    Route::get('/accounting/journals', JournalEntries::class)->middleware('permission:accounting.view')->name('accounting.journals');
    Route::get('/accounting/statements', FinancialStatements::class)->middleware('permission:accounting.view')->name('accounting.trial-balance');

    // Staff, Attendance, Payroll & Work Assignments
    Route::get('/staff', StaffManager::class)->middleware('permission:staff.view')->name('staff.index');
    Route::get('/staff/payroll', PayrollManager::class)->middleware('permission:payroll.manage')->name('staff.payroll');
    Route::get('/tasks', WorkAssignments::class)->middleware('permission:tasks.view')->name('tasks.index');

    // Reports & Exports (PDF + Excel XLSX)
    Route::get('/reports', ReportCenter::class)->middleware('permission:reports.view')->name('reports.index');
    Route::get('/reports/{type}/pdf', [ReportController::class, 'exportPdf'])->middleware('permission:reports.export')->name('reports.pdf');
    Route::get('/reports/{type}/excel', [ReportController::class, 'exportExcel'])->middleware('permission:reports.export')->name('reports.excel');

    // Administration: Audit Logs, Backups, Settings
    Route::get('/audit-logs', AuditLogViewer::class)->middleware('permission:audit.view')->name('audit.index');
    Route::get('/backups', BackupManager::class)->middleware('permission:backups.manage')->name('backups.index');
    Route::get('/backups/{backup}/download', [FileDownloadController::class, 'downloadBackup'])->middleware('permission:backups.manage')->name('backups.download');
    Route::get('/settings', SystemSettings::class)->middleware('permission:settings.manage')->name('settings.index');
});
