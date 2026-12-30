<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AepsTransaction;
use App\Models\BankTransaction;
use App\Models\Branch;
use App\Models\CashClosing;
use App\Models\CustomerLedgerEntry;
use App\Models\FinanceCollection;
use App\Models\FinancialTransaction;
use App\Models\IncomeExpenseEntry;
use App\Models\Loan;
use App\Models\LoanSchedule;
use App\Models\SalaryRecord;
use App\Models\ServiceOrder;
use App\Models\WalletLedgerEntry;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * @return array{rows: array<int, array<string, mixed>>, total_debit: string, total_credit: string, is_balanced: bool}
     */
    public static function trialBalance(?int $branchId = null, ?string $asOfDate = null): array
    {
        $accounts = Account::query()->orderBy('code')->get();

        $sums = DB::table('journal_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($asOfDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $asOfDate))
            ->groupBy('journal_lines.account_id')
            ->selectRaw('journal_lines.account_id, COALESCE(SUM(journal_lines.debit), 0) as dr, COALESCE(SUM(journal_lines.credit), 0) as cr')
            ->get()
            ->keyBy('account_id');

        $rows = [];
        $totalDr = '0.00';
        $totalCr = '0.00';

        foreach ($accounts as $acc) {
            $s = $sums->get($acc->id);
            $dr = Money::normalize($s->dr ?? '0');
            $cr = Money::normalize($s->cr ?? '0');
            if (Money::isZero($dr) && Money::isZero($cr)) {
                continue;
            }

            $net = Money::sub($dr, $cr);
            $drBal = Money::cmp($net, '0') > 0 ? $net : '0.00';
            $crBal = Money::cmp($net, '0') < 0 ? ltrim($net, '-') : '0.00';

            $totalDr = Money::add($totalDr, $drBal);
            $totalCr = Money::add($totalCr, $crBal);

            $rows[] = [
                'code' => $acc->code,
                'name' => $acc->name,
                'type' => ucfirst($acc->type),
                'debit' => $drBal,
                'credit' => $crBal,
            ];
        }

        return [
            'rows' => $rows,
            'total_debit' => $totalDr,
            'total_credit' => $totalCr,
            'is_balanced' => Money::equals($totalDr, $totalCr),
        ];
    }

    /**
     * @return array{incomes: array<int, array<string, mixed>>, expenses: array<int, array<string, mixed>>, total_income: string, total_expense: string, net_profit: string}
     */
    public static function profitAndLoss(?int $branchId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $accounts = Account::query()->whereIn('type', ['income', 'expense'])->orderBy('code')->get();

        $sums = DB::table('journal_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($fromDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $toDate))
            ->groupBy('journal_lines.account_id')
            ->selectRaw('journal_lines.account_id, COALESCE(SUM(journal_lines.debit), 0) as dr, COALESCE(SUM(journal_lines.credit), 0) as cr')
            ->get()
            ->keyBy('account_id');

        $incomes = [];
        $expenses = [];
        $totalIncome = '0.00';
        $totalExpense = '0.00';

        foreach ($accounts as $acc) {
            $s = $sums->get($acc->id);
            $dr = Money::normalize($s->dr ?? '0');
            $cr = Money::normalize($s->cr ?? '0');
            if (Money::isZero($dr) && Money::isZero($cr)) {
                continue;
            }

            if ($acc->type === 'income') {
                $bal = Money::sub($cr, $dr);
                $incomes[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
                $totalIncome = Money::add($totalIncome, $bal);
            } else {
                $bal = Money::sub($dr, $cr);
                $expenses[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
                $totalExpense = Money::add($totalExpense, $bal);
            }
        }

        return [
            'incomes' => $incomes,
            'expenses' => $expenses,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_profit' => Money::sub($totalIncome, $totalExpense),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function balanceSheet(?int $branchId = null, ?string $asOfDate = null): array
    {
        $accounts = Account::query()->whereIn('type', ['asset', 'liability', 'equity'])->orderBy('code')->get();
        $sums = DB::table('journal_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($asOfDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $asOfDate))
            ->groupBy('journal_lines.account_id')
            ->selectRaw('journal_lines.account_id, COALESCE(SUM(journal_lines.debit), 0) as dr, COALESCE(SUM(journal_lines.credit), 0) as cr')
            ->get()
            ->keyBy('account_id');

        $assets = [];
        $liabilities = [];
        $equity = [];
        $totalAssets = '0.00';
        $totalLiabilities = '0.00';
        $totalEquity = '0.00';

        foreach ($accounts as $acc) {
            $s = $sums->get($acc->id);
            $dr = Money::normalize($s->dr ?? '0');
            $cr = Money::normalize($s->cr ?? '0');
            if (Money::isZero($dr) && Money::isZero($cr)) {
                continue;
            }

            if ($acc->type === 'asset') {
                $bal = Money::sub($dr, $cr);
                $assets[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
                $totalAssets = Money::add($totalAssets, $bal);
            } elseif ($acc->type === 'liability') {
                $bal = Money::sub($cr, $dr);
                $liabilities[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
                $totalLiabilities = Money::add($totalLiabilities, $bal);
            } else {
                $bal = Money::sub($cr, $dr);
                $equity[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $bal];
                $totalEquity = Money::add($totalEquity, $bal);
            }
        }

        // Current period net profit / loss flows into Equity
        $pnl = self::profitAndLoss($branchId, null, $asOfDate);
        if (! Money::isZero($pnl['net_profit'])) {
            $equity[] = ['code' => '3999', 'name' => 'Current Period Net Profit / (Loss)', 'amount' => $pnl['net_profit']];
            $totalEquity = Money::add($totalEquity, $pnl['net_profit']);
        }

        $liabPlusEquity = Money::add($totalLiabilities, $totalEquity);

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => $totalAssets,
            'total_liabilities' => $totalLiabilities,
            'total_equity' => $totalEquity,
            'total_liabilities_and_equity' => $liabPlusEquity,
            'is_balanced' => Money::equals($totalAssets, $liabPlusEquity),
        ];
    }

    /**
     * Build structured report rows + headings for HTML/PDF/Excel exports.
     *
     * @return array{title: string, headings: array<int, string>, rows: array<int, array<int, mixed>>, summary: array<string, string>}
     */
    public static function buildExport(string $type, ?int $branchId, ?string $fromDate, ?string $toDate, ?int $customerId = null): array
    {
        return match ($type) {
            'day_book' => self::dayBookReport($branchId, $fromDate, $toDate),
            'aeps_register' => self::aepsReport($branchId, $fromDate, $toDate),
            'service_orders' => self::serviceOrdersReport($branchId, $fromDate, $toDate),
            'loan_portfolio' => self::loanPortfolioReport($branchId),
            'overdue_emis' => self::overdueEmiReport($branchId),
            'finance_collections' => self::financeCollectionsReport($branchId, $fromDate, $toDate),
            'income_expense' => self::incomeExpenseReport($branchId, $fromDate, $toDate),
            'wallet_ledger' => self::walletLedgerReport($branchId, $fromDate, $toDate),
            'bank_book' => self::bankBookReport($branchId, $fromDate, $toDate),
            'cash_closings' => self::cashClosingsReport($branchId, $fromDate, $toDate),
            'customer_ledger' => self::customerLedgerReport($customerId, $fromDate, $toDate),
            'trial_balance' => self::trialBalanceExport($branchId, $toDate),
            'profit_loss' => self::pnlExport($branchId, $fromDate, $toDate),
            'balance_sheet' => self::balanceSheetExport($branchId, $toDate),
            'payroll' => self::payrollReport($branchId),
            'branch_performance' => self::branchPerformanceReport($fromDate, $toDate),
            default => self::dayBookReport($branchId, $fromDate, $toDate),
        };
    }

    private static function dayBookReport(?int $branchId, ?string $from, ?string $to): array
    {
        $txs = FinancialTransaction::query()->with('branch', 'creator')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to))
            ->orderByDesc('transaction_date')->orderByDesc('id')->get();

        $total = '0.00';
        $rows = [];
        foreach ($txs as $t) {
            if ($t->status === 'posted' && $t->transaction_type !== 'reversal') {
                $total = Money::add($total, $t->amount);
            }
            $rows[] = [$t->transaction_date->format('Y-m-d'), $t->reference_no, $t->branch?->code, strtoupper(str_replace('_', ' ', $t->transaction_type)), $t->description, strtoupper((string) $t->payment_mode), $t->amount, strtoupper($t->status), $t->creator?->name];
        }

        return [
            'title' => 'Day Book / Transaction Register',
            'headings' => ['Date', 'Reference', 'Branch', 'Type', 'Description', 'Mode', 'Amount (INR)', 'Status', 'Created By'],
            'rows' => $rows,
            'summary' => ['Transactions' => (string) count($rows), 'Posted Volume' => Money::format($total)],
        ];
    }

    private static function aepsReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = AepsTransaction::query()->with('branch', 'operator')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to))
            ->orderByDesc('transaction_date')->orderByDesc('id')->get();

        $vol = '0.00';
        $comm = '0.00';
        $rows = [];
        foreach ($items as $a) {
            if ($a->status !== 'reversed') {
                $vol = Money::add($vol, $a->amount);
                $comm = Money::add($comm, Money::add($a->customer_fee, $a->commission_earned));
            }
            $rows[] = [$a->transaction_date->format('Y-m-d'), $a->reference_no, $a->branch?->code, $a->customer_name, 'XXXX-' . $a->aadhaar_last4, $a->bank_name, strtoupper(str_replace('_', ' ', $a->transaction_type)), $a->rrn_utr, $a->amount, $a->commission_earned, strtoupper($a->status)];
        }

        return [
            'title' => 'AEPS Manual Transaction Register (No Biometrics/PIN/OTP)',
            'headings' => ['Date', 'Ref', 'Branch', 'Customer', 'Aadhaar (Last 4)', 'Bank', 'Type', 'RRN/UTR', 'Amount', 'Commission', 'Status'],
            'rows' => $rows,
            'summary' => ['Entries' => (string) count($rows), 'Total Volume' => Money::format($vol), 'Total Fee & Commission' => Money::format($comm)],
        ];
    }

    private static function serviceOrdersReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = ServiceOrder::query()->with('branch', 'customer', 'service')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
            ->orderByDesc('order_date')->orderByDesc('id')->get();

        $total = '0.00';
        $due = '0.00';
        $rows = [];
        foreach ($items as $o) {
            $total = Money::add($total, $o->total_amount);
            $due = Money::add($due, $o->due_amount);
            $rows[] = [$o->order_date->format('Y-m-d'), $o->order_no, $o->branch?->code, $o->customer?->full_name, $o->service?->name, $o->govt_fee, $o->service_fee, $o->total_amount, $o->paid_amount, $o->due_amount, strtoupper($o->status)];
        }

        return [
            'title' => 'CSC Service Orders Report',
            'headings' => ['Date', 'Order No', 'Branch', 'Customer', 'Service', 'Govt Fee', 'Service Fee', 'Total', 'Paid', 'Due', 'Status'],
            'rows' => $rows,
            'summary' => ['Orders' => (string) count($rows), 'Total Billed' => Money::format($total), 'Total Due' => Money::format($due)],
        ];
    }

    private static function loanPortfolioReport(?int $branchId): array
    {
        $loans = Loan::query()->with('branch', 'customer', 'product')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->orderByDesc('id')->get();

        $disbursed = '0.00';
        $outstanding = '0.00';
        $rows = [];
        foreach ($loans as $l) {
            if (in_array($l->status, ['active', 'closed', 'defaulted'], true)) {
                $disbursed = Money::add($disbursed, $l->principal_amount);
                $outstanding = Money::add($outstanding, $l->outstanding_principal);
            }
            $rows[] = [$l->loan_no, $l->branch?->code, $l->customer?->full_name, $l->product?->name, $l->principal_amount, $l->annual_interest_rate . '%', $l->tenure_months . 'm', $l->emi_amount, $l->principal_paid, $l->outstanding_principal, strtoupper($l->status)];
        }

        return [
            'title' => 'Own Loan Portfolio Report',
            'headings' => ['Loan No', 'Branch', 'Customer', 'Product', 'Principal', 'Rate', 'Tenure', 'EMI', 'Principal Paid', 'Outstanding', 'Status'],
            'rows' => $rows,
            'summary' => ['Total Loans' => (string) count($rows), 'Disbursed' => Money::format($disbursed), 'Principal Outstanding' => Money::format($outstanding)],
        ];
    }

    private static function overdueEmiReport(?int $branchId): array
    {
        $items = LoanSchedule::query()->with('loan.customer', 'loan.branch')
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->whereDate('due_date', '<=', now()->toDateString())
            ->whereHas('loan', fn ($q) => $q->where('status', 'active')->when($branchId, fn ($b) => $b->where('branch_id', $branchId)))
            ->orderBy('due_date')->get();

        $totalDue = '0.00';
        $rows = [];
        foreach ($items as $s) {
            $dueAmt = Money::sub($s->emi_amount, Money::add($s->paid_principal, $s->paid_interest));
            $totalDue = Money::add($totalDue, $dueAmt);
            $rows[] = [$s->due_date->format('Y-m-d'), $s->loan?->loan_no, $s->loan?->branch?->code, $s->loan?->customer?->full_name, $s->loan?->customer?->phone, '#' . $s->installment_no, $s->emi_amount, $dueAmt, strtoupper($s->status)];
        }

        return [
            'title' => 'Due & Overdue EMIs Report',
            'headings' => ['Due Date', 'Loan No', 'Branch', 'Customer', 'Phone', 'Inst.', 'EMI', 'Balance Due', 'Status'],
            'rows' => $rows,
            'summary' => ['Installments Due' => (string) count($rows), 'Total Overdue Amount' => Money::format($totalDue)],
        ];
    }

    private static function financeCollectionsReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = FinanceCollection::query()->with('branch', 'company')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('collection_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('collection_date', '<=', $to))
            ->orderByDesc('collection_date')->get();

        $coll = '0.00';
        $remit = '0.00';
        $rows = [];
        foreach ($items as $c) {
            if ($c->status !== 'reversed') {
                if ($c->entry_kind === 'collection') {
                    $coll = Money::add($coll, $c->amount);
                } else {
                    $remit = Money::add($remit, $c->amount);
                }
            }
            $rows[] = [$c->collection_date->format('Y-m-d'), $c->collection_no, $c->branch?->code, $c->company?->name, strtoupper($c->entry_kind), $c->borrower_name ?? '-', $c->loan_account_no ?? '-', $c->amount, $c->commission_amount, strtoupper($c->payment_mode), strtoupper($c->status)];
        }

        return [
            'title' => 'Finance Company Collection & Settlement Report',
            'headings' => ['Date', 'Ref No', 'Branch', 'Finance Company', 'Kind', 'Borrower', 'Loan A/C', 'Amount', 'Commission', 'Mode', 'Status'],
            'rows' => $rows,
            'summary' => ['Total Collected' => Money::format($coll), 'Total Remitted' => Money::format($remit), 'Net Payable' => Money::format(Money::sub($coll, $remit))],
        ];
    }

    private static function incomeExpenseReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = IncomeExpenseEntry::query()->with('branch', 'category')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('entry_date', '<=', $to))
            ->orderByDesc('entry_date')->get();

        $inc = '0.00';
        $exp = '0.00';
        $rows = [];
        foreach ($items as $e) {
            if ($e->status === 'posted') {
                $e->type === 'income' ? $inc = Money::add($inc, $e->amount) : $exp = Money::add($exp, $e->amount);
            }
            $rows[] = [$e->entry_date->format('Y-m-d'), $e->entry_no, $e->branch?->code, strtoupper($e->type), $e->category?->name, $e->party_name ?? '-', $e->description, $e->amount, strtoupper($e->payment_mode), strtoupper($e->status)];
        }

        return [
            'title' => 'Income & Expense Register',
            'headings' => ['Date', 'Entry No', 'Branch', 'Type', 'Category', 'Party', 'Description', 'Amount', 'Mode', 'Status'],
            'rows' => $rows,
            'summary' => ['Income' => Money::format($inc), 'Expense' => Money::format($exp), 'Net' => Money::format(Money::sub($inc, $exp))],
        ];
    }

    private static function walletLedgerReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = WalletLedgerEntry::query()->with('wallet', 'branch')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('entry_date', '<=', $to))
            ->orderByDesc('entry_date')->orderByDesc('id')->get();

        $rows = $items->map(fn ($e) => [$e->entry_date->format('Y-m-d'), $e->reference_no, $e->branch?->code, $e->wallet?->name, strtoupper($e->entry_type), $e->description, $e->debit, $e->credit, $e->running_balance])->all();

        return [
            'title' => 'Wallet Ledger Report',
            'headings' => ['Date', 'Reference', 'Branch', 'Wallet', 'Type', 'Description', 'Credit In (Dr)', 'Usage Out (Cr)', 'Balance'],
            'rows' => $rows,
            'summary' => ['Entries' => (string) count($rows)],
        ];
    }

    private static function bankBookReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = BankTransaction::query()->with('bankAccount', 'branch')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to))
            ->orderByDesc('transaction_date')->orderByDesc('id')->get();

        $rows = $items->map(fn ($t) => [$t->transaction_date->format('Y-m-d'), $t->reference_no, $t->branch?->code, $t->bankAccount?->bank_name, strtoupper(str_replace('_', ' ', $t->type)), $t->utr_cheque_no ?? '-', $t->description, $t->amount, $t->reconciled_at ? 'YES' : 'NO', strtoupper($t->status)])->all();

        return [
            'title' => 'Bank Book & Reconciliation Report',
            'headings' => ['Date', 'Ref', 'Branch', 'Bank', 'Type', 'UTR/Cheque', 'Description', 'Amount', 'Reconciled', 'Status'],
            'rows' => $rows,
            'summary' => ['Entries' => (string) count($rows)],
        ];
    }

    private static function cashClosingsReport(?int $branchId, ?string $from, ?string $to): array
    {
        $items = CashClosing::query()->with('branch', 'submitter', 'approver')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($from, fn ($q) => $q->whereDate('closing_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('closing_date', '<=', $to))
            ->orderByDesc('closing_date')->get();

        $rows = $items->map(fn ($c) => [$c->closing_date->format('Y-m-d'), $c->closing_no, $c->branch?->code, $c->opening_balance, $c->total_inflow, $c->total_outflow, $c->expected_closing, $c->physical_counted, $c->variance, strtoupper($c->status), $c->approver?->name ?? '-'])->all();

        return [
            'title' => 'Daily Cash Closing Report',
            'headings' => ['Date', 'Closing No', 'Branch', 'Opening', 'Inflow', 'Outflow', 'Expected', 'Physical', 'Variance', 'Status', 'Approved By'],
            'rows' => $rows,
            'summary' => ['Closings' => (string) count($rows)],
        ];
    }

    private static function customerLedgerReport(?int $customerId, ?string $from, ?string $to): array
    {
        $items = CustomerLedgerEntry::query()->with('customer', 'branch')
            ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
            ->when($from, fn ($q) => $q->whereDate('entry_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('entry_date', '<=', $to))
            ->orderBy('entry_date')->orderBy('id')->get();

        $rows = $items->map(fn ($e) => [$e->entry_date->format('Y-m-d'), $e->reference_no, $e->customer?->full_name, strtoupper(str_replace('_', ' ', $e->entry_type)), $e->description, $e->debit, $e->credit, $e->running_balance])->all();

        return [
            'title' => 'Customer Ledger Statement',
            'headings' => ['Date', 'Reference', 'Customer', 'Type', 'Description', 'Debit', 'Credit', 'Balance'],
            'rows' => $rows,
            'summary' => ['Entries' => (string) count($rows)],
        ];
    }

    private static function trialBalanceExport(?int $branchId, ?string $asOf): array
    {
        $tb = self::trialBalance($branchId, $asOf);
        $rows = array_map(fn ($r) => [$r['code'], $r['name'], $r['type'], $r['debit'], $r['credit']], $tb['rows']);

        return [
            'title' => 'Trial Balance',
            'headings' => ['Code', 'Account Name', 'Type', 'Debit (INR)', 'Credit (INR)'],
            'rows' => $rows,
            'summary' => ['Total Debit' => Money::format($tb['total_debit']), 'Total Credit' => Money::format($tb['total_credit']), 'Balanced' => $tb['is_balanced'] ? 'YES' : 'NO'],
        ];
    }

    private static function pnlExport(?int $branchId, ?string $from, ?string $to): array
    {
        $pnl = self::profitAndLoss($branchId, $from, $to);
        $rows = [];
        foreach ($pnl['incomes'] as $r) {
            $rows[] = ['INCOME', $r['code'], $r['name'], $r['amount']];
        }
        foreach ($pnl['expenses'] as $r) {
            $rows[] = ['EXPENSE', $r['code'], $r['name'], $r['amount']];
        }

        return [
            'title' => 'Profit & Loss Statement',
            'headings' => ['Group', 'Code', 'Account Name', 'Amount (INR)'],
            'rows' => $rows,
            'summary' => ['Total Income' => Money::format($pnl['total_income']), 'Total Expense' => Money::format($pnl['total_expense']), 'Net Profit / Loss' => Money::format($pnl['net_profit'])],
        ];
    }

    private static function balanceSheetExport(?int $branchId, ?string $asOf): array
    {
        $bs = self::balanceSheet($branchId, $asOf);
        $rows = [];
        foreach ($bs['assets'] as $r) {
            $rows[] = ['ASSET', $r['code'], $r['name'], $r['amount']];
        }
        foreach ($bs['liabilities'] as $r) {
            $rows[] = ['LIABILITY', $r['code'], $r['name'], $r['amount']];
        }
        foreach ($bs['equity'] as $r) {
            $rows[] = ['EQUITY', $r['code'], $r['name'], $r['amount']];
        }

        return [
            'title' => 'Balance Sheet',
            'headings' => ['Group', 'Code', 'Account Name', 'Amount (INR)'],
            'rows' => $rows,
            'summary' => ['Total Assets' => Money::format($bs['total_assets']), 'Liabilities + Equity' => Money::format($bs['total_liabilities_and_equity']), 'Balanced' => $bs['is_balanced'] ? 'YES' : 'NO'],
        ];
    }

    private static function payrollReport(?int $branchId): array
    {
        $items = SalaryRecord::query()->with('staffProfile.user', 'branch')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->orderByDesc('salary_month')->get();

        $total = '0.00';
        $rows = [];
        foreach ($items as $s) {
            if ($s->status === 'paid') {
                $total = Money::add($total, $s->net_salary);
            }
            $rows[] = [$s->payroll_no, $s->salary_month, $s->branch?->code, $s->staffProfile?->user?->name, $s->base_salary, $s->commission_bonus, $s->deductions, $s->net_salary, strtoupper($s->status)];
        }

        return [
            'title' => 'Staff Payroll Report',
            'headings' => ['Payroll No', 'Month', 'Branch', 'Staff', 'Base Salary', 'Bonus', 'Deductions', 'Net Salary', 'Status'],
            'rows' => $rows,
            'summary' => ['Records' => (string) count($rows), 'Total Paid' => Money::format($total)],
        ];
    }

    private static function branchPerformanceReport(?string $from, ?string $to): array
    {
        $branches = Branch::query()->orderByDesc('is_head_office')->orderBy('name')->get();
        $rows = [];
        foreach ($branches as $b) {
            $pnl = self::profitAndLoss($b->id, $from, $to);
            $cash = TransactionService::cashBalance($b->id);
            $orders = ServiceOrder::query()->where('branch_id', $b->id)
                ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
                ->count();
            $aeps = AepsTransaction::query()->where('branch_id', $b->id)->where('status', '!=', 'reversed')
                ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to))
                ->sum('amount');
            $rows[] = [$b->code, $b->name, $cash, $orders, Money::normalize($aeps), $pnl['total_income'], $pnl['total_expense'], $pnl['net_profit']];
        }

        return [
            'title' => 'Branch Performance Comparison',
            'headings' => ['Code', 'Branch', 'Cash in Hand', 'CSC Orders', 'AEPS Volume', 'Income', 'Expense', 'Net Profit'],
            'rows' => $rows,
            'summary' => ['Branches' => (string) count($rows)],
        ];
    }
}
