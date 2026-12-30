<?php

namespace App\Livewire\Loans;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanProduct;
use App\Models\LoanSchedule;
use App\Services\AuditService;
use App\Services\LoanCalculator;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Own Customer Loans')]
class LoanManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $statusFilter = '';
    public bool $showCreateModal = false;

    public ?int $branch_id = null;
    public ?int $customer_id = null;
    public ?int $loan_product_id = null;
    public string $principal_amount = '15000.00';
    public int $tenure_months = 12;
    public string $disbursement_mode = 'cash';
    public ?int $bank_account_id = null;
    public string $application_date = '';
    public string $first_emi_date = '';
    public string $guarantor_name = '';
    public string $guarantor_phone = '';
    public string $purpose = '';

    public function updatedLoanProductId($value): void
    {
        if ($value && ($p = LoanProduct::query()->find($value))) {
            $this->tenure_months = $p->default_tenure_months;
        }
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('loans.create'), 403);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->customer_id = null;
        $this->loan_product_id = LoanProduct::query()->where('is_active', true)->value('id');
        $this->principal_amount = '15000.00';
        $this->tenure_months = LoanProduct::query()->find($this->loan_product_id)?->default_tenure_months ?? 12;
        $this->disbursement_mode = 'cash';
        $this->bank_account_id = BankAccount::query()->forActiveBranch()->value('id') ?? BankAccount::query()->value('id');
        $this->application_date = now()->toDateString();
        $this->first_emi_date = now()->addMonth()->toDateString();
        $this->reset(['guarantor_name', 'guarantor_phone', 'purpose']);
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function createLoan(): void
    {
        abort_unless(auth()->user()->can('loans.create'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'loan_product_id' => ['required', 'exists:loan_products,id'],
            'principal_amount' => ['required', 'numeric', 'min:500'],
            'tenure_months' => ['required', 'integer', 'min:1', 'max:120'],
            'disbursement_mode' => ['required', 'in:cash,bank'],
            'bank_account_id' => ['required_if:disbursement_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'application_date' => ['required', 'date'],
            'first_emi_date' => ['required', 'date'],
            'guarantor_name' => ['nullable', 'string', 'max:150'],
            'guarantor_phone' => ['nullable', 'string', 'max:20'],
            'purpose' => ['nullable', 'string', 'max:255'],
        ]);

        $prod = LoanProduct::query()->findOrFail($this->loan_product_id);
        $calc = LoanCalculator::calculate(
            $this->principal_amount,
            $prod->annual_interest_rate,
            $this->tenure_months,
            $prod->interest_type,
            $prod->processing_fee_percent,
            $this->first_emi_date
        );

        $loanNo = ReferenceGenerator::next('LN', str_replace('-', '', $this->application_date));
        $loan = Loan::query()->create([
            'loan_no' => $loanNo,
            'branch_id' => (int) $this->branch_id,
            'customer_id' => $this->customer_id,
            'loan_product_id' => $prod->id,
            'bank_account_id' => $this->disbursement_mode === 'bank' ? $this->bank_account_id : null,
            'principal_amount' => Money::normalize($this->principal_amount),
            'interest_type' => $prod->interest_type,
            'annual_interest_rate' => $prod->annual_interest_rate,
            'tenure_months' => $this->tenure_months,
            'processing_fee' => $calc['processing_fee'],
            'emi_amount' => $calc['emi_amount'],
            'total_interest' => $calc['total_interest'],
            'total_payable' => $calc['total_payable'],
            'disbursement_mode' => $this->disbursement_mode,
            'application_date' => $this->application_date,
            'first_emi_date' => $this->first_emi_date,
            'guarantor_name' => $this->guarantor_name ?: null,
            'guarantor_phone' => $this->guarantor_phone ?: null,
            'purpose' => $this->purpose ?: null,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        AuditService::log('created', 'loans', "Created loan application {$loanNo} for " . Money::format($this->principal_amount), $loan, $loanNo);
        $this->showCreateModal = false;
        session()->flash('toast_success', "Loan application {$loanNo} submitted for approval & disbursement.");
    }

    public function disburseLoan(int $loanId, TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('loans.approve'), 403);
        $loan = Loan::query()->with('customer', 'product', 'bankAccount')->findOrFail($loanId);
        BranchContext::authorizeBranchAccess($loan->branch_id);

        if (! in_array($loan->status, ['pending', 'approved'], true)) {
            return;
        }

        try {
            $disbDate = now()->toDateString();
            $calc = LoanCalculator::calculate(
                $loan->principal_amount,
                $loan->annual_interest_rate,
                $loan->tenure_months,
                $loan->interest_type,
                $loan->product->processing_fee_percent,
                $loan->first_emi_date?->toDateString()
            );

            $loanRecId = TransactionService::accountByCode(TransactionService::ACC_LOAN_RECEIVABLE)->id;
            $loanFeeId = TransactionService::accountByCode(TransactionService::ACC_LOAN_FEE_PENALTY)->id;
            $moneyAccId = $loan->disbursement_mode === 'bank' && $loan->bankAccount
                ? $loan->bankAccount->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;

            $netDisb = Money::sub($loan->principal_amount, $calc['processing_fee']);
            $lines = [
                ['account_id' => $loanRecId, 'debit' => $loan->principal_amount, 'memo' => "Loan disbursement {$loan->loan_no}"],
                ['account_id' => $moneyAccId, 'credit' => $netDisb, 'memo' => 'Net loan paid to borrower'],
            ];
            if (Money::isPositive($calc['processing_fee'])) {
                $lines[] = ['account_id' => $loanFeeId, 'credit' => $calc['processing_fee'], 'memo' => 'Processing fee'];
            }

            $tx = $txService->post([
                'branch_id' => $loan->branch_id,
                'transaction_type' => 'loan_disbursement',
                'transaction_date' => $disbDate,
                'description' => "Loan Disbursement {$loan->loan_no} to {$loan->customer->full_name}",
                'payment_mode' => $loan->disbursement_mode,
                'lines' => $lines,
                'customer_ledger' => [
                    'customer_id' => $loan->customer_id,
                    'entry_type' => 'loan_disbursement',
                    'debit' => $loan->principal_amount,
                    'credit' => 0,
                    'description' => "Loan {$loan->loan_no} disbursed",
                ],
                'receipt' => [
                    'receipt_type' => 'loan_disbursement',
                    'payer_name' => $loan->customer->full_name,
                    'payer_phone' => $loan->customer->phone,
                    'amount' => $loan->principal_amount,
                    'payment_mode' => $loan->disbursement_mode,
                    'customer_id' => $loan->customer_id,
                    'description' => "Loan {$loan->loan_no} disbursed (Fee: " . Money::format($calc['processing_fee']) . ')',
                ],
            ]);

            $loan->update([
                'disbursement_transaction_id' => $tx->id,
                'disbursed_date' => $disbDate,
                'status' => 'active',
                'approved_by' => auth()->id(),
            ]);

            foreach ($calc['schedules'] as $s) {
                LoanSchedule::query()->create(array_merge($s, ['loan_id' => $loan->id, 'status' => 'pending']));
            }

            session()->flash('toast_success', "Loan {$loan->loan_no} disbursed and {$loan->tenure_months} EMI installments generated.");
        } catch (AccountingException $e) {
            session()->flash('toast_error', $e->getMessage());
        }
    }

    public function render()
    {
        $loans = Loan::query()->forActiveBranch()->with('branch', 'customer', 'product')
            ->when($this->search, fn ($q) => $q->where('loan_no', 'like', "%{$this->search}%")->orWhereHas('customer', fn ($c) => $c->where('full_name', 'like', "%{$this->search}%")))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('id')
            ->paginate(12);

        $preview = null;
        if ($this->showCreateModal && $this->loan_product_id && is_numeric($this->principal_amount) && $this->principal_amount >= 500 && $this->tenure_months >= 1) {
            $p = LoanProduct::query()->find($this->loan_product_id);
            if ($p) {
                $preview = LoanCalculator::calculate($this->principal_amount, $p->annual_interest_rate, $this->tenure_months, $p->interest_type, $p->processing_fee_percent, $this->first_emi_date ?: now()->addMonth()->toDateString());
            }
        }

        return view('livewire.loans.loan-manager', [
            'loans' => $loans,
            'preview' => $preview,
            'branches' => BranchContext::accessibleBranches(),
            'customers' => Customer::query()->forActiveBranch()->where('is_active', true)->orderBy('full_name')->get(),
            'products' => LoanProduct::query()->where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
