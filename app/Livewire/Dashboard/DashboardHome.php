<?php

namespace App\Livewire\Dashboard;

use App\Models\AepsTransaction;
use App\Models\BankAccount;
use App\Models\CashClosing;
use App\Models\Customer;
use App\Models\FinancialTransaction;
use App\Models\IncomeExpenseEntry;
use App\Models\Loan;
use App\Models\LoanSchedule;
use App\Models\ServiceOrder;
use App\Models\Wallet;
use App\Models\WorkAssignment;
use App\Services\ReportService;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class DashboardHome extends Component
{
    public function render()
    {
        $user = auth()->user();
        $branchId = BranchContext::activeBranchId($user);
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        $isAdminView = $user->isAdminPanelUser();

        // Live GL-backed balances (never fake!)
        $cashBalance = TransactionService::cashBalance($branchId);

        $bankAccounts = BankAccount::query()->forActiveBranch($user)->where('is_active', true)->with('glAccount')->get();
        $bankBalance = '0.00';
        foreach ($bankAccounts as $ba) {
            $bankBalance = Money::add($bankBalance, $ba->glAccount?->balance() ?? '0');
        }

        $wallets = Wallet::query()->forActiveBranch($user)->where('is_active', true)->get();
        $walletBalance = '0.00';
        $lowWallets = 0;
        foreach ($wallets as $w) {
            $wb = $w->currentBalance();
            $walletBalance = Money::add($walletBalance, $wb);
            if (Money::cmp($wb, $w->low_balance_threshold) <= 0) {
                $lowWallets++;
            }
        }

        $todayAepsVolume = Money::normalize(
            AepsTransaction::query()->forActiveBranch($user)
                ->whereDate('transaction_date', $today)
                ->where('status', '!=', 'reversed')
                ->sum('amount')
        );

        $activeLoans = Loan::query()->forActiveBranch($user)->where('status', 'active')->count();
        $overdueEmis = LoanSchedule::query()
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->whereDate('due_date', '<', $today)
            ->whereHas('loan', fn ($q) => $q->where('status', 'active')->forActiveBranch($user))
            ->count();

        $openOrders = ServiceOrder::query()->forActiveBranch($user)
            ->whereIn('status', ['pending', 'in_progress', 'submitted'])->count();

        $pnlMonth = ReportService::profitAndLoss($branchId, $monthStart, $today);

        $pendingTasks = WorkAssignment::query()->forActiveBranch($user)
            ->when(! $isAdminView, fn ($q) => $q->where('assigned_to', $user->id))
            ->whereIn('status', ['pending', 'in_progress'])
            ->with('assignee', 'customer')
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $recentTransactions = FinancialTransaction::query()->forActiveBranch($user)
            ->with('branch', 'creator')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $todayClosingStatus = $branchId
            ? (CashClosing::query()->where('branch_id', $branchId)->whereDate('closing_date', $today)->value('status') ?? 'open')
            : 'multi-branch';

        $pendingExpenses = IncomeExpenseEntry::query()->forActiveBranch($user)
            ->where('status', 'pending_approval')->count();

        $customerCount = Customer::query()->forActiveBranch($user)->where('is_active', true)->count();

        // Last 7 days income vs expense trend for Chart.js
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $dayPnl = ReportService::profitAndLoss($branchId, $d, $d);
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartIncome[] = (float) $dayPnl['total_income'];
            $chartExpense[] = (float) $dayPnl['total_expense'];
        }

        // Order status distribution
        $orderStatusData = [
            'pending' => ServiceOrder::query()->forActiveBranch($user)->where('status', 'pending')->count(),
            'in_progress' => ServiceOrder::query()->forActiveBranch($user)->where('status', 'in_progress')->count(),
            'submitted' => ServiceOrder::query()->forActiveBranch($user)->where('status', 'submitted')->count(),
            'completed' => ServiceOrder::query()->forActiveBranch($user)->where('status', 'completed')->count(),
        ];

        return view($isAdminView ? 'livewire.dashboard.admin-dashboard' : 'livewire.dashboard.operator-dashboard', [
            'cashBalance' => $cashBalance,
            'bankBalance' => $bankBalance,
            'walletBalance' => $walletBalance,
            'lowWallets' => $lowWallets,
            'todayAepsVolume' => $todayAepsVolume,
            'activeLoans' => $activeLoans,
            'overdueEmis' => $overdueEmis,
            'openOrders' => $openOrders,
            'pnlMonth' => $pnlMonth,
            'pendingTasks' => $pendingTasks,
            'recentTransactions' => $recentTransactions,
            'todayClosingStatus' => $todayClosingStatus,
            'pendingExpenses' => $pendingExpenses,
            'customerCount' => $customerCount,
            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
            'orderStatusData' => $orderStatusData,
        ]);
    }
}
