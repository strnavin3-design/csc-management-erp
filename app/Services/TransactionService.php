<?php

namespace App\Services;

use App\Exceptions\AccountingException;
use App\Models\Account;
use App\Models\AepsTransaction;
use App\Models\BankTransaction;
use App\Models\CashClosing;
use App\Models\CashTransfer;
use App\Models\Customer;
use App\Models\CustomerLedgerEntry;
use App\Models\FinanceCollection;
use App\Models\FinancialTransaction;
use App\Models\IncomeExpenseEntry;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Receipt;
use App\Models\SalaryRecord;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletLedgerEntry;
use App\Notifications\SystemAlertNotification;
use App\Support\Money;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    public const ACC_CASH = '1010';
    public const ACC_BANK_DEFAULT = '1020';
    public const ACC_WALLET_DEFAULT = '1030';
    public const ACC_CUSTOMER_RECEIVABLE = '1100';
    public const ACC_LOAN_RECEIVABLE = '1200';
    public const ACC_AEPS_SETTLEMENT = '1300';
    public const ACC_CUSTOMER_DEPOSIT = '2010';
    public const ACC_FINANCE_PAYABLE_DEFAULT = '2100';
    public const ACC_INTER_BRANCH = '2900';
    public const ACC_CAPITAL = '3010';
    public const ACC_RETAINED_EARNINGS = '3020';
    public const ACC_CSC_SERVICE_FEE = '4010';
    public const ACC_AEPS_COMMISSION = '4020';
    public const ACC_LOAN_INTEREST = '4030';
    public const ACC_LOAN_FEE_PENALTY = '4040';
    public const ACC_FINANCE_COMMISSION = '4050';
    public const ACC_OTHER_INCOME = '4090';
    public const ACC_SALARY_EXPENSE = '5010';
    public const ACC_RENT_EXPENSE = '5020';
    public const ACC_UTILITIES_EXPENSE = '5030';
    public const ACC_OFFICE_EXPENSE = '5040';
    public const ACC_TRAVEL_EXPENSE = '5050';
    public const ACC_BANK_CHARGES = '5060';
    public const ACC_MISC_EXPENSE = '5090';

    public static function accountByCode(string $code): Account
    {
        $account = Account::query()->where('code', $code)->first();
        if (! $account) {
            throw new AccountingException("Required Chart of Accounts code '{$code}' not found. Run seeders first.");
        }

        return $account;
    }

    /**
     * Central atomic posting engine for ALL financial transactions in the ERP.
     *
     * @param  array{
     *   branch_id: int,
     *   transaction_type: string,
     *   transaction_date: string,
     *   description: string,
     *   payment_mode?: string|null,
     *   source_type?: string|null,
     *   source_id?: int|null,
     *   created_by?: int|null,
     *   lines: array<int, array{account_id: int, branch_id?: int, debit?: string|int|float, credit?: string|int|float, memo?: string|null}>,
     *   customer_ledger?: array{customer_id: int, entry_type: string, debit?: string|int|float, credit?: string|int|float, description?: string}|null,
     *   wallet_ledger?: array{wallet_id: int, entry_type: string, debit?: string|int|float, credit?: string|int|float, description?: string, allow_negative?: bool}|null,
     *   receipt?: array{receipt_type: string, payer_name: string, payer_phone?: string|null, amount: string|int|float, payment_mode: string, customer_id?: int|null, description?: string, line_items?: array<int, array<string, mixed>>}|null,
     *   ignore_closing_lock?: bool,
     *   reference_no?: string|null,
     * }  $payload
     */
    public function post(array $payload): FinancialTransaction
    {
        return DB::transaction(function () use ($payload) {
            $branchId = (int) $payload['branch_id'];
            $txDate = (string) $payload['transaction_date'];
            $userId = (int) ($payload['created_by'] ?? Auth::id());
            $lines = $payload['lines'] ?? [];
            $ignoreLock = (bool) ($payload['ignore_closing_lock'] ?? false);

            if ($userId <= 0) {
                throw new AccountingException('A valid authenticated user is required to post financial transactions.');
            }

            if (count($lines) < 2) {
                throw new AccountingException('A double-entry journal must contain at least two lines.');
            }

            // Validate balanced debits & credits using exact bcmath precision
            $totalDebit = '0.00';
            $totalCredit = '0.00';
            $cashAccountId = self::accountByCode(self::ACC_CASH)->id;
            $touchesCash = false;
            $normalizedLines = [];

            foreach ($lines as $idx => $line) {
                $accountId = (int) ($line['account_id'] ?? 0);
                if ($accountId <= 0) {
                    throw new AccountingException("Journal line {$idx} is missing a valid account_id.");
                }

                $debit = Money::normalize($line['debit'] ?? '0');
                $credit = Money::normalize($line['credit'] ?? '0');

                if (Money::cmp($debit, '0') < 0 || Money::cmp($credit, '0') < 0) {
                    throw new AccountingException('Debit and credit amounts cannot be negative.');
                }

                if (Money::isPositive($debit) && Money::isPositive($credit)) {
                    throw new AccountingException('A single journal line cannot have both debit and credit values.');
                }

                if (Money::isZero($debit) && Money::isZero($credit)) {
                    continue;
                }

                $lineBranchId = (int) ($line['branch_id'] ?? $branchId);
                if ($accountId === $cashAccountId) {
                    $touchesCash = true;
                    if (! $ignoreLock) {
                        $this->assertCashDateOpen($lineBranchId, $txDate);
                    }
                }

                $totalDebit = Money::add($totalDebit, $debit);
                $totalCredit = Money::add($totalCredit, $credit);

                $normalizedLines[] = [
                    'account_id' => $accountId,
                    'branch_id' => $lineBranchId,
                    'debit' => $debit,
                    'credit' => $credit,
                    'memo' => $line['memo'] ?? null,
                ];
            }

            if (count($normalizedLines) < 2 || Money::isZero($totalDebit)) {
                throw new AccountingException('Transaction total must be greater than zero with at least two non-zero lines.');
            }

            if (! Money::equals($totalDebit, $totalCredit)) {
                throw new AccountingException("Unbalanced journal entry: Total Debit ({$totalDebit}) does not equal Total Credit ({$totalCredit}).");
            }

            // Ensure closed-day protection even if caller passed cash payment mode
            if (! $ignoreLock && ! $touchesCash && ($payload['payment_mode'] ?? null) === 'cash') {
                $this->assertCashDateOpen($branchId, $txDate);
            }

            $period = str_replace('-', '', $txDate);
            $refNo = $payload['reference_no'] ?? ReferenceGenerator::next('TXN', $period);
            $journalNo = ReferenceGenerator::next('JRN', $period);

            $tx = FinancialTransaction::query()->create([
                'reference_no' => $refNo,
                'branch_id' => $branchId,
                'transaction_type' => $payload['transaction_type'],
                'transaction_date' => $txDate,
                'amount' => $totalDebit,
                'payment_mode' => $payload['payment_mode'] ?? null,
                'source_type' => $payload['source_type'] ?? null,
                'source_id' => $payload['source_id'] ?? null,
                'description' => $payload['description'],
                'status' => 'posted',
                'created_by' => $userId,
            ]);

            $journal = JournalEntry::query()->create([
                'entry_no' => $journalNo,
                'financial_transaction_id' => $tx->id,
                'branch_id' => $branchId,
                'entry_date' => $txDate,
                'narration' => $payload['description'],
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'posted',
                'posted_at' => now(),
                'created_by' => $userId,
            ]);

            foreach ($normalizedLines as $line) {
                JournalLine::query()->create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $line['account_id'],
                    'branch_id' => $line['branch_id'],
                    'debit' => $line['debit'],
                    'credit' => $line['credit'],
                    'memo' => $line['memo'],
                ]);
            }

            // Optional atomic customer ledger entry
            if (! empty($payload['customer_ledger'])) {
                $cl = $payload['customer_ledger'];
                $this->appendCustomerLedger(
                    customerId: (int) $cl['customer_id'],
                    branchId: $branchId,
                    txId: $tx->id,
                    entryDate: $txDate,
                    referenceNo: $refNo,
                    entryType: $cl['entry_type'],
                    debit: Money::normalize($cl['debit'] ?? '0'),
                    credit: Money::normalize($cl['credit'] ?? '0'),
                    description: $cl['description'] ?? $payload['description'],
                    userId: $userId
                );
            }

            // Optional atomic wallet ledger entry
            if (! empty($payload['wallet_ledger'])) {
                $wl = $payload['wallet_ledger'];
                $this->appendWalletLedger(
                    walletId: (int) $wl['wallet_id'],
                    branchId: $branchId,
                    txId: $tx->id,
                    entryDate: $txDate,
                    referenceNo: $refNo,
                    entryType: $wl['entry_type'],
                    debit: Money::normalize($wl['debit'] ?? '0'),
                    credit: Money::normalize($wl['credit'] ?? '0'),
                    description: $wl['description'] ?? $payload['description'],
                    userId: $userId,
                    allowNegative: (bool) ($wl['allow_negative'] ?? false)
                );
            }

            // Optional unified receipt
            if (! empty($payload['receipt'])) {
                $rc = $payload['receipt'];
                Receipt::query()->create([
                    'receipt_no' => ReferenceGenerator::next('RCP', $period),
                    'branch_id' => $branchId,
                    'financial_transaction_id' => $tx->id,
                    'customer_id' => $rc['customer_id'] ?? null,
                    'receipt_type' => $rc['receipt_type'],
                    'payer_name' => $rc['payer_name'],
                    'payer_phone' => $rc['payer_phone'] ?? null,
                    'amount' => Money::normalize($rc['amount']),
                    'payment_mode' => $rc['payment_mode'],
                    'receipt_date' => $txDate,
                    'description' => $rc['description'] ?? $payload['description'],
                    'line_items' => $rc['line_items'] ?? null,
                    'verification_code' => strtoupper(Str::random(12)),
                    'status' => 'valid',
                    'created_by' => $userId,
                ]);
            }

            AuditService::log(
                action: 'created',
                module: $payload['transaction_type'],
                description: "Posted {$refNo} ({$journalNo}): {$payload['description']} — " . Money::format($totalDebit),
                auditable: $tx,
                referenceNo: $refNo,
                newValues: [
                    'amount' => $totalDebit,
                    'payment_mode' => $payload['payment_mode'] ?? null,
                    'journal_no' => $journalNo,
                    'lines_count' => count($normalizedLines),
                ],
                branchId: $branchId,
                userId: $userId
            );

            return $tx->fresh(['journalEntry.lines', 'receipt']);
        });
    }

    /**
     * Reverse a posted FinancialTransaction atomically with mirror journal, ledger, and wallet entries.
     */
    public function reverse(FinancialTransaction $original, string $reason, ?int $userId = null): FinancialTransaction
    {
        $reason = trim($reason);
        if ($reason === '') {
            throw new AccountingException('A reversal reason is required for audit compliance.');
        }

        return DB::transaction(function () use ($original, $reason, $userId) {
            $userId = (int) ($userId ?? Auth::id());
            $tx = FinancialTransaction::query()->whereKey($original->id)->lockForUpdate()->firstOrFail();

            if ($tx->status === 'reversed') {
                throw new AccountingException("Transaction {$tx->reference_no} is already reversed.");
            }

            if ($tx->transaction_type === 'reversal') {
                throw new AccountingException('A reversal entry cannot itself be reversed.');
            }

            $origJournal = JournalEntry::query()
                ->with('lines')
                ->where('financial_transaction_id', $tx->id)
                ->firstOrFail();

            $period = now()->format('Ymd');
            $revDate = now()->toDateString();
            $revRef = ReferenceGenerator::next('REV', $period);
            $revJournalNo = ReferenceGenerator::next('JRN', $period);

            $revTx = FinancialTransaction::query()->create([
                'reference_no' => $revRef,
                'branch_id' => $tx->branch_id,
                'transaction_type' => 'reversal',
                'transaction_date' => $revDate,
                'amount' => $tx->amount,
                'payment_mode' => $tx->payment_mode,
                'source_type' => $tx->source_type,
                'source_id' => $tx->source_id,
                'description' => "REVERSAL of {$tx->reference_no}: {$reason}",
                'status' => 'posted',
                'reversal_of_id' => $tx->id,
                'reversal_reason' => $reason,
                'created_by' => $userId,
            ]);

            $revJournal = JournalEntry::query()->create([
                'entry_no' => $revJournalNo,
                'financial_transaction_id' => $revTx->id,
                'branch_id' => $tx->branch_id,
                'entry_date' => $revDate,
                'narration' => "REVERSAL of {$origJournal->entry_no}: {$reason}",
                'total_debit' => $origJournal->total_credit,
                'total_credit' => $origJournal->total_debit,
                'status' => 'posted',
                'reversal_of_id' => $origJournal->id,
                'posted_at' => now(),
                'created_by' => $userId,
            ]);

            foreach ($origJournal->lines as $line) {
                JournalLine::query()->create([
                    'journal_entry_id' => $revJournal->id,
                    'account_id' => $line->account_id,
                    'branch_id' => $line->branch_id,
                    'debit' => $line->credit,
                    'credit' => $line->debit,
                    'memo' => "Reversal: " . ($line->memo ?? $tx->reference_no),
                ]);
            }

            // Mirror any customer ledger entries
            $customerEntries = CustomerLedgerEntry::query()
                ->where('financial_transaction_id', $tx->id)
                ->get();
            foreach ($customerEntries as $ce) {
                $this->appendCustomerLedger(
                    customerId: $ce->customer_id,
                    branchId: $ce->branch_id,
                    txId: $revTx->id,
                    entryDate: $revDate,
                    referenceNo: $revRef,
                    entryType: 'reversal',
                    debit: (string) $ce->credit,
                    credit: (string) $ce->debit,
                    description: "Reversal of {$ce->reference_no}: {$reason}",
                    userId: $userId
                );
            }

            // Mirror any wallet ledger entries
            $walletEntries = WalletLedgerEntry::query()
                ->where('financial_transaction_id', $tx->id)
                ->get();
            foreach ($walletEntries as $we) {
                $this->appendWalletLedger(
                    walletId: $we->wallet_id,
                    branchId: $we->branch_id,
                    txId: $revTx->id,
                    entryDate: $revDate,
                    referenceNo: $revRef,
                    entryType: 'reversal',
                    debit: (string) $we->credit,
                    credit: (string) $we->debit,
                    description: "Reversal of {$we->reference_no}: {$reason}",
                    userId: $userId,
                    allowNegative: true
                );
            }

            // Controlled immutability-safe status update on original records
            FinancialTransaction::runControlledReversalUpdate(function () use ($tx, $reason, $userId) {
                $tx->status = 'reversed';
                $tx->reversal_reason = $reason;
                $tx->reversed_at = now();
                $tx->reversed_by = $userId;
                $tx->save();
            });

            JournalEntry::runControlledReversalUpdate(function () use ($origJournal) {
                $origJournal->status = 'reversed';
                $origJournal->save();
            });

            // Mark linked receipt & module records reversed
            Receipt::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            AepsTransaction::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            BankTransaction::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            FinanceCollection::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            IncomeExpenseEntry::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            SalaryRecord::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);
            CashTransfer::query()->where('financial_transaction_id', $tx->id)->update(['status' => 'reversed']);

            // Reverse loan repayment totals if applicable
            $repayment = LoanRepayment::query()->where('financial_transaction_id', $tx->id)->first();
            if ($repayment && $repayment->status !== 'reversed') {
                $repayment->update(['status' => 'reversed']);
                $loan = Loan::query()->whereKey($repayment->loan_id)->lockForUpdate()->first();
                if ($loan) {
                    $loan->principal_paid = Money::sub($loan->principal_paid, $repayment->principal_amount);
                    $loan->interest_paid = Money::sub($loan->interest_paid, $repayment->interest_amount);
                    $loan->penalty_paid = Money::sub($loan->penalty_paid, $repayment->penalty_amount);
                    if ($loan->status === 'closed') {
                        $loan->status = 'active';
                    }
                    $loan->save();
                }
                if ($repayment->loan_schedule_id) {
                    $sched = $repayment->schedule()->lockForUpdate()->first();
                    if ($sched) {
                        $sched->paid_principal = max(0, (float) Money::sub($sched->paid_principal, $repayment->principal_amount));
                        $sched->paid_interest = max(0, (float) Money::sub($sched->paid_interest, $repayment->interest_amount));
                        $sched->paid_penalty = max(0, (float) Money::sub($sched->paid_penalty, $repayment->penalty_amount));
                        $sched->status = ($sched->due_date->isPast()) ? 'overdue' : 'pending';
                        $sched->paid_date = null;
                        $sched->save();
                    }
                }
            }

            AuditService::log(
                action: 'reversed',
                module: $tx->transaction_type,
                description: "Reversed {$tx->reference_no} with {$revRef}. Reason: {$reason}",
                auditable: $tx,
                referenceNo: $revRef,
                oldValues: ['status' => 'posted'],
                newValues: ['status' => 'reversed', 'reversal_ref' => $revRef, 'reason' => $reason],
                branchId: $tx->branch_id,
                userId: $userId
            );

            // Notify admins / branch managers
            $managers = User::role(['super_admin', 'admin', 'branch_manager'])
                ->where(function ($q) use ($tx) {
                    $q->where('branch_id', $tx->branch_id)->orWhereHas('roles', fn ($r) => $r->whereIn('name', ['super_admin', 'admin']));
                })->get();

            foreach ($managers as $manager) {
                $manager->notify(new SystemAlertNotification(
                    title: "Transaction Reversed: {$tx->reference_no}",
                    message: "Reversed by " . (Auth::user()?->name ?? 'System') . " for " . Money::format($tx->amount) . ". Reason: {$reason}",
                    category: 'warning',
                    actionUrl: route('accounting.journals'),
                    branchId: $tx->branch_id
                ));
            }

            return $revTx->fresh(['journalEntry.lines']);
        });
    }

    public function assertCashDateOpen(int $branchId, string $date): void
    {
        $locked = CashClosing::query()
            ->where('branch_id', $branchId)
            ->whereDate('closing_date', $date)
            ->where('status', 'approved')
            ->exists();

        if ($locked) {
            throw new AccountingException("Daily Cash Closing for {$date} is already approved and locked for this branch. Cash entries cannot be backdated.");
        }
    }

    private function appendCustomerLedger(
        int $customerId,
        int $branchId,
        int $txId,
        string $entryDate,
        string $referenceNo,
        string $entryType,
        string $debit,
        string $credit,
        string $description,
        int $userId
    ): CustomerLedgerEntry {
        Customer::query()->whereKey($customerId)->lockForUpdate()->firstOrFail();

        $lastBalance = CustomerLedgerEntry::query()
            ->where('customer_id', $customerId)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->value('running_balance') ?? '0.00';

        $newBalance = Money::sub(Money::add($lastBalance, $debit), $credit);

        return CustomerLedgerEntry::query()->create([
            'customer_id' => $customerId,
            'branch_id' => $branchId,
            'financial_transaction_id' => $txId,
            'entry_date' => $entryDate,
            'reference_no' => $referenceNo,
            'entry_type' => $entryType,
            'description' => $description,
            'debit' => $debit,
            'credit' => $credit,
            'running_balance' => $newBalance,
            'created_by' => $userId,
        ]);
    }

    private function appendWalletLedger(
        int $walletId,
        int $branchId,
        int $txId,
        string $entryDate,
        string $referenceNo,
        string $entryType,
        string $debit,
        string $credit,
        string $description,
        int $userId,
        bool $allowNegative = false
    ): WalletLedgerEntry {
        $wallet = Wallet::query()->whereKey($walletId)->lockForUpdate()->firstOrFail();

        $lastBalance = WalletLedgerEntry::query()
            ->where('wallet_id', $walletId)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->value('running_balance') ?? '0.00';

        $newBalance = Money::sub(Money::add($lastBalance, $debit), $credit);

        if (! $allowNegative && Money::cmp($newBalance, '0') < 0) {
            throw new AccountingException("Insufficient balance in wallet '{$wallet->name}'. Available: " . Money::format($lastBalance) . ', required: ' . Money::format($credit));
        }

        $entry = WalletLedgerEntry::query()->create([
            'wallet_id' => $walletId,
            'branch_id' => $branchId,
            'financial_transaction_id' => $txId,
            'entry_date' => $entryDate,
            'reference_no' => $referenceNo,
            'entry_type' => $entryType,
            'debit' => $debit,
            'credit' => $credit,
            'running_balance' => $newBalance,
            'description' => $description,
            'created_by' => $userId,
        ]);

        // Fire low balance alert when dropping below threshold
        if (Money::cmp($newBalance, $wallet->low_balance_threshold) <= 0 && Money::cmp($credit, '0') > 0) {
            $recipients = User::role(['super_admin', 'admin', 'branch_manager'])
                ->where(function ($q) use ($wallet) {
                    $q->where('branch_id', $wallet->branch_id)->orWhereHas('roles', fn ($r) => $r->whereIn('name', ['super_admin', 'admin']));
                })->get();

            foreach ($recipients as $recipient) {
                $recipient->notify(new SystemAlertNotification(
                    title: "Low Wallet Balance: {$wallet->name}",
                    message: "Balance dropped to " . Money::format($newBalance) . " (threshold: " . Money::format($wallet->low_balance_threshold) . ").",
                    category: 'warning',
                    actionUrl: route('wallets.index'),
                    branchId: $wallet->branch_id
                ));
            }
        }

        return $entry;
    }

    /**
     * Compute branch cash balance from posted journal lines up to a given date (or before a date).
     */
    public static function cashBalance(?int $branchId = null, ?string $asOfDate = null, bool $strictlyBefore = false): string
    {
        $cashAccountId = Account::query()->where('code', self::ACC_CASH)->value('id');
        if (! $cashAccountId) {
            return '0.00';
        }

        $sums = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_lines.account_id', $cashAccountId)
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($asOfDate, function ($q) use ($asOfDate, $strictlyBefore) {
                return $strictlyBefore
                    ? $q->whereDate('journal_entries.entry_date', '<', $asOfDate)
                    : $q->whereDate('journal_entries.entry_date', '<=', $asOfDate);
            })
            ->selectRaw('COALESCE(SUM(journal_lines.debit), 0) as dr, COALESCE(SUM(journal_lines.credit), 0) as cr')
            ->first();

        return Money::sub($sums->dr ?? '0', $sums->cr ?? '0');
    }

    /**
     * Compute daily cash inflow & outflow for a branch/date.
     *
     * @return array{opening: string, inflow: string, outflow: string, closing: string}
     */
    public static function dailyCashSummary(int $branchId, string $date): array
    {
        $opening = self::cashBalance($branchId, $date, true);
        $cashAccountId = Account::query()->where('code', self::ACC_CASH)->value('id');

        $sums = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_lines.account_id', $cashAccountId)
            ->where('journal_lines.branch_id', $branchId)
            ->whereDate('journal_entries.entry_date', $date)
            ->selectRaw('COALESCE(SUM(journal_lines.debit), 0) as dr, COALESCE(SUM(journal_lines.credit), 0) as cr')
            ->first();

        $inflow = Money::normalize($sums->dr ?? '0');
        $outflow = Money::normalize($sums->cr ?? '0');
        $closing = Money::sub(Money::add($opening, $inflow), $outflow);

        return compact('opening', 'inflow', 'outflow', 'closing');
    }
}
