<?php

namespace App\Livewire\Banking;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Bank Book & Reconciliation')]
class BankTransactions extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $bankFilter = '';
    public bool $showModal = false;

    public ?int $bank_account_id = null;
    public ?int $target_bank_id = null;
    public string $type = 'deposit';
    public string $transaction_date = '';
    public string $amount = '';
    public string $utr_cheque_no = '';
    public string $counterparty = '';
    public string $description = '';

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('banking.manage'), 403);
        $this->bank_account_id = BankAccount::query()->forActiveBranch()->where('is_active', true)->value('id');
        $this->target_bank_id = BankAccount::query()->where('id', '!=', $this->bank_account_id)->value('id');
        $this->type = 'deposit';
        $this->transaction_date = now()->toDateString();
        $this->reset(['amount', 'utr_cheque_no', 'counterparty', 'description']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function postEntry(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('banking.manage'), 403);
        $this->validate([
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
            'target_bank_id' => ['required_if:type,transfer_out', 'nullable', 'exists:bank_accounts,id', 'different:bank_account_id'],
            'type' => ['required', 'in:deposit,withdrawal,transfer_out,charge,interest'],
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'utr_cheque_no' => ['nullable', 'string', 'max:80'],
            'counterparty' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:400'],
        ]);

        $bank = BankAccount::query()->findOrFail($this->bank_account_id);
        BranchContext::authorizeBranchAccess($bank->branch_id);

        try {
            $amt = Money::normalize($this->amount);
            $cashId = TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $chargesId = TransactionService::accountByCode(TransactionService::ACC_BANK_CHARGES)->id;
            $otherIncId = TransactionService::accountByCode(TransactionService::ACC_OTHER_INCOME)->id;

            $lines = match ($this->type) {
                'deposit' => [['account_id' => $bank->account_id, 'debit' => $amt], ['account_id' => $cashId, 'credit' => $amt]],
                'withdrawal' => [['account_id' => $cashId, 'debit' => $amt], ['account_id' => $bank->account_id, 'credit' => $amt]],
                'charge' => [['account_id' => $chargesId, 'debit' => $amt], ['account_id' => $bank->account_id, 'credit' => $amt]],
                'interest' => [['account_id' => $bank->account_id, 'debit' => $amt], ['account_id' => $otherIncId, 'credit' => $amt]],
                'transfer_out' => [
                    ['account_id' => BankAccount::query()->findOrFail($this->target_bank_id)->account_id, 'debit' => $amt],
                    ['account_id' => $bank->account_id, 'credit' => $amt],
                ],
            };

            $ref = ReferenceGenerator::next('BNK', str_replace('-', '', $this->transaction_date));
            $tx = $txService->post([
                'branch_id' => $bank->branch_id,
                'transaction_type' => 'bank_transaction',
                'transaction_date' => $this->transaction_date,
                'description' => "[{$ref}] {$this->description}",
                'payment_mode' => in_array($this->type, ['deposit', 'withdrawal'], true) ? 'cash' : 'bank',
                'lines' => $lines,
            ]);

            BankTransaction::query()->create([
                'reference_no' => $ref,
                'branch_id' => $bank->branch_id,
                'bank_account_id' => $bank->id,
                'financial_transaction_id' => $tx->id,
                'transaction_date' => $this->transaction_date,
                'type' => $this->type,
                'amount' => $amt,
                'utr_cheque_no' => $this->utr_cheque_no ?: null,
                'counterparty' => $this->counterparty ?: null,
                'description' => $this->description,
                'status' => 'posted',
                'created_by' => auth()->id(),
            ]);

            if ($this->type === 'transfer_out' && $this->target_bank_id) {
                $target = BankAccount::query()->findOrFail($this->target_bank_id);
                BankTransaction::query()->create([
                    'reference_no' => $ref . '-IN',
                    'branch_id' => $target->branch_id,
                    'bank_account_id' => $target->id,
                    'financial_transaction_id' => $tx->id,
                    'transaction_date' => $this->transaction_date,
                    'type' => 'transfer_in',
                    'amount' => $amt,
                    'utr_cheque_no' => $this->utr_cheque_no ?: null,
                    'counterparty' => $bank->bank_name,
                    'description' => "Transfer from {$bank->bank_name}: {$this->description}",
                    'status' => 'posted',
                    'created_by' => auth()->id(),
                ]);
            }

            $this->showModal = false;
            session()->flash('toast_success', "Bank entry {$ref} posted.");
        } catch (AccountingException $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function toggleReconcile(int $id): void
    {
        abort_unless(auth()->user()->can('banking.reconcile'), 403);
        $t = BankTransaction::query()->findOrFail($id);
        BranchContext::authorizeBranchAccess($t->branch_id);
        if ($t->reconciled_at) {
            $t->update(['reconciled_at' => null, 'reconciled_by' => null]);
        } else {
            $t->update(['reconciled_at' => now(), 'reconciled_by' => auth()->id()]);
        }
        AuditService::log('updated', 'banking', "Toggled reconciliation for {$t->reference_no}", $t, $t->reference_no);
    }

    public function render()
    {
        $entries = BankTransaction::query()->forActiveBranch()->with('bankAccount', 'branch', 'reconciler')
            ->when($this->bankFilter, fn ($q) => $q->where('bank_account_id', $this->bankFilter))
            ->when($this->search, fn ($q) => $q->where('reference_no', 'like', "%{$this->search}%")->orWhere('description', 'like', "%{$this->search}%")->orWhere('utr_cheque_no', 'like', "%{$this->search}%"))
            ->orderByDesc('transaction_date')->orderByDesc('id')
            ->paginate(15);

        return view('livewire.banking.bank-transactions', [
            'entries' => $entries,
            'bankAccounts' => BankAccount::query()->where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    }
}
