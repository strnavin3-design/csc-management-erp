<?php

namespace App\Livewire\Loans;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\LoanSchedule;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Loan Details & Repayments')]
class LoanShow extends Component
{
    public Loan $loan;
    public bool $showCollectModal = false;
    public ?int $selectedScheduleId = null;

    public string $payment_date = '';
    public string $principal_amount = '0.00';
    public string $interest_amount = '0.00';
    public string $penalty_amount = '0.00';
    public string $payment_mode = 'cash';
    public ?int $bank_account_id = null;
    public string $remarks = '';

    public function mount(Loan $loan): void
    {
        BranchContext::authorizeBranchAccess($loan->branch_id);
        $this->loan = $loan;
        $this->payment_date = now()->toDateString();
        $this->bank_account_id = BankAccount::query()->where('branch_id', $loan->branch_id)->value('id') ?? BankAccount::query()->value('id');
    }

    public function openCollect(int $scheduleId): void
    {
        abort_unless(auth()->user()->can('loans.collect'), 403);
        $sched = LoanSchedule::query()->where('loan_id', $this->loan->id)->findOrFail($scheduleId);
        $this->selectedScheduleId = $sched->id;
        $this->principal_amount = Money::sub($sched->principal_component, $sched->paid_principal);
        $this->interest_amount = Money::sub($sched->interest_component, $sched->paid_interest);
        $this->penalty_amount = '0.00';
        $this->payment_date = now()->toDateString();
        $this->payment_mode = 'cash';
        $this->remarks = "EMI #{$sched->installment_no} payment";
        $this->resetValidation();
        $this->showCollectModal = true;
    }

    public function collectPayment(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('loans.collect'), 403);
        $this->validate([
            'payment_date' => ['required', 'date'],
            'principal_amount' => ['required', 'numeric', 'min:0'],
            'interest_amount' => ['required', 'numeric', 'min:0'],
            'penalty_amount' => ['required', 'numeric', 'min:0'],
            'payment_mode' => ['required', 'in:cash,bank'],
            'bank_account_id' => ['required_if:payment_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'remarks' => ['nullable', 'string', 'max:400'],
        ]);

        $p = Money::normalize($this->principal_amount);
        $i = Money::normalize($this->interest_amount);
        $pen = Money::normalize($this->penalty_amount);
        $total = Money::add(Money::add($p, $i), $pen);

        if (! Money::isPositive($total)) {
            $this->addError('principal_amount', 'Total repayment must be greater than zero.');
            return;
        }

        $sched = LoanSchedule::query()->where('loan_id', $this->loan->id)->findOrFail($this->selectedScheduleId);

        try {
            $moneyAccId = $this->payment_mode === 'bank'
                ? BankAccount::query()->findOrFail($this->bank_account_id)->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $loanRecId = TransactionService::accountByCode(TransactionService::ACC_LOAN_RECEIVABLE)->id;
            $loanIntId = TransactionService::accountByCode(TransactionService::ACC_LOAN_INTEREST)->id;
            $loanFeeId = TransactionService::accountByCode(TransactionService::ACC_LOAN_FEE_PENALTY)->id;

            $lines = [['account_id' => $moneyAccId, 'debit' => $total, 'memo' => "EMI #{$sched->installment_no} collected"]];
            if (Money::isPositive($p)) {
                $lines[] = ['account_id' => $loanRecId, 'credit' => $p, 'memo' => 'Principal recovery'];
            }
            if (Money::isPositive($i)) {
                $lines[] = ['account_id' => $loanIntId, 'credit' => $i, 'memo' => 'Interest income'];
            }
            if (Money::isPositive($pen)) {
                $lines[] = ['account_id' => $loanFeeId, 'credit' => $pen, 'memo' => 'Late penalty fee'];
            }

            $repNo = ReferenceGenerator::next('REP', str_replace('-', '', $this->payment_date));
            $tx = $txService->post([
                'branch_id' => $this->loan->branch_id,
                'transaction_type' => 'loan_repayment',
                'transaction_date' => $this->payment_date,
                'description' => "Loan {$this->loan->loan_no} EMI #{$sched->installment_no} repayment ({$repNo})",
                'payment_mode' => $this->payment_mode,
                'lines' => $lines,
                'customer_ledger' => Money::isPositive($p) ? [
                    'customer_id' => $this->loan->customer_id,
                    'entry_type' => 'loan_repayment',
                    'debit' => 0,
                    'credit' => $p,
                    'description' => "Loan {$this->loan->loan_no} EMI #{$sched->installment_no} principal",
                ] : null,
                'receipt' => [
                    'receipt_type' => 'loan_repayment',
                    'payer_name' => $this->loan->customer->full_name,
                    'payer_phone' => $this->loan->customer->phone,
                    'amount' => $total,
                    'payment_mode' => $this->payment_mode,
                    'customer_id' => $this->loan->customer_id,
                    'description' => "Loan {$this->loan->loan_no} EMI #{$sched->installment_no}",
                    'line_items' => [
                        ['label' => 'Principal Component', 'amount' => $p],
                        ['label' => 'Interest Component', 'amount' => $i],
                        ...(Money::isPositive($pen) ? [['label' => 'Late Penalty', 'amount' => $pen]] : []),
                    ],
                ],
            ]);

            LoanRepayment::query()->create([
                'repayment_no' => $repNo,
                'loan_id' => $this->loan->id,
                'loan_schedule_id' => $sched->id,
                'branch_id' => $this->loan->branch_id,
                'financial_transaction_id' => $tx->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'payment_date' => $this->payment_date,
                'total_amount' => $total,
                'principal_amount' => $p,
                'interest_amount' => $i,
                'penalty_amount' => $pen,
                'payment_mode' => $this->payment_mode,
                'remarks' => $this->remarks ?: null,
                'status' => 'posted',
                'collected_by' => auth()->id(),
            ]);

            $sched->paid_principal = Money::add($sched->paid_principal, $p);
            $sched->paid_interest = Money::add($sched->paid_interest, $i);
            $sched->paid_penalty = Money::add($sched->paid_penalty, $pen);
            $sched->penalty_charged = Money::add($sched->penalty_charged, $pen);
            $remP = Money::sub($sched->principal_component, $sched->paid_principal);
            $remI = Money::sub($sched->interest_component, $sched->paid_interest);
            $sched->status = (Money::cmp($remP, '0') <= 0 && Money::cmp($remI, '0') <= 0) ? 'paid' : 'partial';
            $sched->paid_date = $this->payment_date;
            $sched->save();

            $loan = $this->loan->fresh();
            $loan->principal_paid = Money::add($loan->principal_paid, $p);
            $loan->interest_paid = Money::add($loan->interest_paid, $i);
            $loan->penalty_paid = Money::add($loan->penalty_paid, $pen);
            if (Money::cmp($loan->principal_paid, $loan->principal_amount) >= 0) {
                $loan->status = 'closed';
            }
            $loan->save();

            $this->showCollectModal = false;
            session()->flash('toast_success', "EMI repayment {$repNo} collected and receipt generated.");
        } catch (AccountingException $e) {
            $this->addError('principal_amount', $e->getMessage());
        }
    }

    public function render()
    {
        $loan = $this->loan->fresh(['branch', 'customer', 'product', 'schedules', 'repayments.collector', 'repayments.financialTransaction.receipt']);

        return view('livewire.loans.loan-show', [
            'l' => $loan,
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
