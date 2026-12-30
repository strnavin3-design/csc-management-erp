<?php

namespace App\Livewire\Reports;

use App\Models\Customer;
use App\Services\ReportService;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Reports Center')]
class ReportCenter extends Component
{
    public string $reportType = 'day_book';
    public string $fromDate = '';
    public string $toDate = '';
    public string $branchFilter = '';
    public ?int $customerId = null;

    public function mount(): void
    {
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->toDateString();
        $active = BranchContext::activeBranchId();
        $this->branchFilter = $active ? (string) $active : 'all';
    }

    public function render()
    {
        $branchId = $this->branchFilter === 'all' || $this->branchFilter === ''
            ? (BranchContext::canAccessAllBranches() ? null : BranchContext::requiredBranchId())
            : (int) $this->branchFilter;

        $report = ReportService::buildExport($this->reportType, $branchId, $this->fromDate, $this->toDate, $this->customerId);

        $catalog = [
            'day_book' => 'Day Book / Transaction Register',
            'aeps_register' => 'AEPS Manual Register',
            'service_orders' => 'CSC Service Orders',
            'loan_portfolio' => 'Own Loan Portfolio',
            'overdue_emis' => 'Due & Overdue EMIs',
            'finance_collections' => 'Finance Co. Collections & Settlements',
            'income_expense' => 'Income & Expense Register',
            'wallet_ledger' => 'Wallet Ledger',
            'bank_book' => 'Bank Book & Reconciliation',
            'cash_closings' => 'Daily Cash Closings',
            'customer_ledger' => 'Customer Ledger Statement',
            'trial_balance' => 'Trial Balance',
            'profit_loss' => 'Profit & Loss Statement',
            'balance_sheet' => 'Balance Sheet',
            'payroll' => 'Staff Payroll Report',
            'branch_performance' => 'Branch Performance Comparison',
        ];

        return view('livewire.reports.report-center', [
            'report' => $report,
            'catalog' => $catalog,
            'branches' => BranchContext::accessibleBranches(),
            'canAllBranches' => BranchContext::canAccessAllBranches(),
            'customers' => Customer::query()->forActiveBranch()->orderBy('full_name')->get(),
        ]);
    }
}
