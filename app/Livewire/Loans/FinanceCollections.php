<?php

namespace App\Livewire\Loans;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\FinanceCollection;
use App\Models\FinanceCompany;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Finance Co. Collections')]
class FinanceCollections extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $companyFilter = '';
    public string $kindFilter = '';
    public bool $showModal = false;

    public string $entry_kind = 'collection'; // collection or remittance
    public ?int $branch_id = null;
    public ?int $finance_company_id = null;
    public ?int $customer_id = null;
    public string $collection_date = '';
    public string $borrower_name = '';
    public string $borrower_phone = '';
    public string $loan_account_no = '';
    public string $amount = '';
    public string $commission_amount = '0.00';
    public string $payment_mode = 'cash';
    public ?int $bank_account_id = null;
    public string $reference_utr = '';
    public string $remarks = '';

    public function updatedAmount(): void
    {
        if ($this->entry_kind === 'collection' && $this->finance_company_id && is_numeric($this->amount)) {
            $fc = FinanceCompany::query()->find($this->finance_company_id);
            if ($fc) {
                $this->commission_amount = bcdiv(bcmul(Money::normalize($this->amount), Money::normalize($fc->commission_percent), 6), '100', 2);
            }
        }
    }

    public function openCreate(string $kind = 'collection'): void
    {
        abort_unless(auth()->user()->can('finance.manage'), 403);
        $this->entry_kind = $kind;
        $this->branch_id = BranchContext::requiredBranchId();
        $this->finance_company_id = FinanceCompany::query()->where('is_active', true)->value('id');
        $this->collection_date = now()->toDateString();
        $this->payment_mode = $kind === 'remittance' ? 'bank' : 'cash';
        $this->bank_account_id = BankAccount::query()->forActiveBranch()->value('id') ?? BankAccount::query()->value('id');
        $this->reset(['customer_id', 'borrower_name', 'borrower_phone', 'loan_account_no', 'amount', 'reference_utr', 'remarks']);
        $this->commission_amount = '0.00';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('finance.manage'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $rules = [
            'branch_id' => ['required', 'exists:branches,id'],
            'finance_company_id' => ['required', 'exists:finance_companies,id'],
            'collection_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_mode' => ['required', 'in:cash,bank'],
            'bank_account_id' => ['required_if:payment_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'reference_utr' => ['nullable', 'string', 'max:80'],
            'remarks' => ['nullable', 'string', 'max:400'],
        ];
        if ($this->entry_kind === 'collection') {
            $rules['borrower_name'] = ['required', 'string', 'max:150'];
            $rules['loan_account_no'] = ['required', 'string', 'max:80'];
            $rules['commission_amount'] = ['required', 'numeric', 'min:0'];
        }
        $this->validate($rules);

        $fc = FinanceCompany::query()->findOrFail($this->finance_company_id);
        $amt = Money::normalize($this->amount);
        $comm = $this->entry_kind === 'collection' ? Money::normalize($this->commission_amount) : '0.00';

        try {
            $moneyAccId = $this->payment_mode === 'bank'
                ? BankAccount::query()->findOrFail($this->bank_account_id)->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;

            if ($this->entry_kind === 'collection') {
                $commAccId = TransactionService::accountByCode(TransactionService::ACC_FINANCE_COMMISSION)->id;
                $colNo = ReferenceGenerator::next('FIN', str_replace('-', '', $this->collection_date));
                $lines = [
                    ['account_id' => $moneyAccId, 'debit' => Money::add($amt, $comm), 'memo' => 'Borrower collection incl. fee'],
                    ['account_id' => $fc->payable_account_id, 'credit' => $amt, 'memo' => "Payable to {$fc->name}"],
                ];
                if (Money::isPositive($comm)) {
                    $lines[] = ['account_id' => $commAccId, 'credit' => $comm, 'memo' => 'Collection commission'];
                }

                $tx = $txService->post([
                    'branch_id' => (int) $this->branch_id,
                    'transaction_type' => 'finance_collection',
                    'transaction_date' => $this->collection_date,
                    'description' => "Finance Collection {$colNo} - {$fc->name} ({$this->borrower_name}, {$this->loan_account_no})",
                    'payment_mode' => $this->payment_mode,
                    'lines' => $lines,
                    'receipt' => [
                        'receipt_type' => 'finance_collection',
                        'payer_name' => $this->borrower_name,
                        'payer_phone' => $this->borrower_phone ?: null,
                        'amount' => $amt,
                        'payment_mode' => $this->payment_mode,
                        'customer_id' => $this->customer_id,
                        'description' => "{$fc->name} Loan A/C {$this->loan_account_no}",
                    ],
                ]);
            } else {
                $colNo = ReferenceGenerator::next('REM', str_replace('-', '', $this->collection_date));
                $tx = $txService->post([
                    'branch_id' => (int) $this->branch_id,
                    'transaction_type' => 'finance_remittance',
                    'transaction_date' => $this->collection_date,
                    'description' => "Remittance {$colNo} to {$fc->name}" . ($this->reference_utr ? " (UTR: {$this->reference_utr})" : ''),
                    'payment_mode' => $this->payment_mode,
                    'lines' => [
                        ['account_id' => $fc->payable_account_id, 'debit' => $amt, 'memo' => "Settlement paid to {$fc->name}"],
                        ['account_id' => $moneyAccId, 'credit' => $amt, 'memo' => 'Settlement payout'],
                    ],
                ]);
            }

            FinanceCollection::query()->create([
                'collection_no' => $colNo,
                'branch_id' => (int) $this->branch_id,
                'finance_company_id' => $fc->id,
                'customer_id' => $this->customer_id,
                'financial_transaction_id' => $tx->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'entry_kind' => $this->entry_kind,
                'collection_date' => $this->collection_date,
                'borrower_name' => $this->borrower_name ?: null,
                'borrower_phone' => $this->borrower_phone ?: null,
                'loan_account_no' => $this->loan_account_no ?: null,
                'amount' => $amt,
                'commission_amount' => $comm,
                'payment_mode' => $this->payment_mode,
                'reference_utr' => $this->reference_utr ?: null,
                'remarks' => $this->remarks ?: null,
                'status' => 'posted',
                'created_by' => auth()->id(),
            ]);

            $this->showModal = false;
            session()->flash('toast_success', ucfirst($this->entry_kind) . " {$colNo} posted atomically.");
        } catch (AccountingException $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function render()
    {
        $items = FinanceCollection::query()->forActiveBranch()->with('branch', 'company', 'creator', 'financialTransaction.receipt')
            ->when($this->companyFilter, fn ($q) => $q->where('finance_company_id', $this->companyFilter))
            ->when($this->kindFilter, fn ($q) => $q->where('entry_kind', $this->kindFilter))
            ->when($this->search, fn ($q) => $q->where('collection_no', 'like', "%{$this->search}%")->orWhere('borrower_name', 'like', "%{$this->search}%")->orWhere('loan_account_no', 'like', "%{$this->search}%"))
            ->orderByDesc('collection_date')->orderByDesc('id')
            ->paginate(12);

        $companies = FinanceCompany::query()->where('is_active', true)->orderBy('name')->get();
        $branchId = BranchContext::activeBranchId();
        $payables = [];
        foreach ($companies as $c) {
            $payables[$c->id] = $c->pendingPayable($branchId);
        }

        return view('livewire.loans.finance-collections', [
            'items' => $items,
            'companies' => $companies,
            'payables' => $payables,
            'branches' => BranchContext::accessibleBranches(),
            'customers' => Customer::query()->forActiveBranch()->where('is_active', true)->orderBy('full_name')->get(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
