<?php

namespace App\Livewire\IncomeExpense;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\IncomeExpenseCategory;
use App\Models\IncomeExpenseEntry;
use App\Models\Setting;
use App\Models\Wallet;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Income & Expense')]
class IncomeExpenseManager extends Component
{
    use WithFileUploads, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $typeFilter = '';
    public string $statusFilter = '';
    public string $search = '';
    public bool $showModal = false;

    public ?int $branch_id = null;
    public string $type = 'expense';
    public ?int $category_id = null;
    public string $entry_date = '';
    public string $amount = '';
    public string $payment_mode = 'cash';
    public ?int $bank_account_id = null;
    public ?int $wallet_id = null;
    public string $party_name = '';
    public string $bill_reference = '';
    public string $description = '';
    public $attachment;

    public function updatedType(): void
    {
        $this->category_id = IncomeExpenseCategory::query()->where('type', $this->type)->value('id');
    }

    public function openCreate(string $type = 'expense'): void
    {
        abort_unless(auth()->user()->can('income_expense.create'), 403);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->type = $type;
        $this->category_id = IncomeExpenseCategory::query()->where('type', $type)->value('id');
        $this->entry_date = now()->toDateString();
        $this->payment_mode = 'cash';
        $this->bank_account_id = BankAccount::query()->forActiveBranch()->value('id') ?? BankAccount::query()->value('id');
        $this->wallet_id = Wallet::query()->forActiveBranch()->value('id') ?? Wallet::query()->value('id');
        $this->reset(['amount', 'party_name', 'bill_reference', 'description', 'attachment']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('income_expense.create'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'type' => ['required', 'in:income,expense'],
            'category_id' => ['required', 'exists:income_expense_categories,id'],
            'entry_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_mode' => ['required', 'in:cash,bank,wallet'],
            'bank_account_id' => ['required_if:payment_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'wallet_id' => ['required_if:payment_mode,wallet', 'nullable', 'exists:wallets,id'],
            'party_name' => ['nullable', 'string', 'max:150'],
            'bill_reference' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:' . config('csc.max_upload_kb', 5120)],
        ]);

        $cat = IncomeExpenseCategory::query()->findOrFail($this->category_id);
        $amt = Money::normalize($this->amount);
        $threshold = Money::normalize(Setting::getValue('expense_approval_threshold', '10000.00'));
        $needsApproval = $this->type === 'expense'
            && Money::cmp($amt, $threshold) > 0
            && ! auth()->user()->can('income_expense.approve');

        $attachmentPath = $this->attachment ? $this->attachment->store('ie_bills', 'local') : null;
        $entryNo = ReferenceGenerator::next('IE', str_replace('-', '', $this->entry_date));

        if ($needsApproval) {
            $entry = IncomeExpenseEntry::query()->create([
                'entry_no' => $entryNo,
                'branch_id' => (int) $this->branch_id,
                'category_id' => $cat->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'wallet_id' => $this->payment_mode === 'wallet' ? $this->wallet_id : null,
                'type' => $this->type,
                'entry_date' => $this->entry_date,
                'amount' => $amt,
                'payment_mode' => $this->payment_mode,
                'party_name' => $this->party_name ?: null,
                'bill_reference' => $this->bill_reference ?: null,
                'attachment_path' => $attachmentPath,
                'description' => $this->description,
                'status' => 'pending_approval',
                'created_by' => auth()->id(),
            ]);
            AuditService::log('created', 'income_expense', "Submitted expense {$entryNo} pending manager approval", $entry, $entryNo);
            $this->showModal = false;
            session()->flash('toast_success', "Expense {$entryNo} submitted for manager approval.");
            return;
        }

        try {
            $tx = $this->postToLedger($txService, $cat, (int) $this->branch_id, $this->type, $this->entry_date, $amt, $this->payment_mode, $this->bank_account_id, $this->wallet_id, $this->party_name, $this->description, $entryNo);

            IncomeExpenseEntry::query()->create([
                'entry_no' => $entryNo,
                'branch_id' => (int) $this->branch_id,
                'category_id' => $cat->id,
                'financial_transaction_id' => $tx->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'wallet_id' => $this->payment_mode === 'wallet' ? $this->wallet_id : null,
                'type' => $this->type,
                'entry_date' => $this->entry_date,
                'amount' => $amt,
                'payment_mode' => $this->payment_mode,
                'party_name' => $this->party_name ?: null,
                'bill_reference' => $this->bill_reference ?: null,
                'attachment_path' => $attachmentPath,
                'description' => $this->description,
                'status' => 'posted',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'created_by' => auth()->id(),
            ]);

            $this->showModal = false;
            session()->flash('toast_success', ucfirst($this->type) . " {$entryNo} posted to ledger.");
        } catch (AccountingException $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function approveEntry(int $id, TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('income_expense.approve'), 403);
        $entry = IncomeExpenseEntry::query()->with('category')->findOrFail($id);
        BranchContext::authorizeBranchAccess($entry->branch_id);
        if ($entry->status !== 'pending_approval') {
            return;
        }
        $tx = $this->postToLedger($txService, $entry->category, $entry->branch_id, $entry->type, $entry->entry_date->toDateString(), (string) $entry->amount, $entry->payment_mode, $entry->bank_account_id, $entry->wallet_id, $entry->party_name, $entry->description, $entry->entry_no);
        $entry->update(['status' => 'posted', 'financial_transaction_id' => $tx->id, 'approved_by' => auth()->id(), 'approved_at' => now()]);
        AuditService::log('approved', 'income_expense', "Approved & posted {$entry->entry_no}", $entry, $entry->entry_no);
        session()->flash('toast_success', "Entry {$entry->entry_no} approved and posted.");
    }

    public function rejectEntry(int $id): void
    {
        abort_unless(auth()->user()->can('income_expense.approve'), 403);
        $entry = IncomeExpenseEntry::query()->findOrFail($id);
        $entry->update(['status' => 'rejected', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        AuditService::log('updated', 'income_expense', "Rejected {$entry->entry_no}", $entry, $entry->entry_no);
    }

    private function postToLedger(TransactionService $txService, IncomeExpenseCategory $cat, int $branchId, string $type, string $date, string $amt, string $mode, ?int $bankId, ?int $walletId, ?string $party, string $desc, string $entryNo)
    {
        $moneyAccId = match ($mode) {
            'bank' => BankAccount::query()->findOrFail($bankId)->account_id,
            'wallet' => Wallet::query()->findOrFail($walletId)->account_id,
            default => TransactionService::accountByCode(TransactionService::ACC_CASH)->id,
        };
        $lines = $type === 'income'
            ? [['account_id' => $moneyAccId, 'debit' => $amt], ['account_id' => $cat->account_id, 'credit' => $amt]]
            : [['account_id' => $cat->account_id, 'debit' => $amt], ['account_id' => $moneyAccId, 'credit' => $amt]];

        return $txService->post([
            'branch_id' => $branchId,
            'transaction_type' => $type,
            'transaction_date' => $date,
            'description' => "[{$entryNo}] {$cat->name}: {$desc}",
            'payment_mode' => $mode,
            'lines' => $lines,
            'wallet_ledger' => ($mode === 'wallet' && $walletId) ? [
                'wallet_id' => $walletId,
                'entry_type' => $type === 'income' ? 'commission' : 'usage',
                'debit' => $type === 'income' ? $amt : '0.00',
                'credit' => $type === 'expense' ? $amt : '0.00',
                'description' => "{$entryNo}: {$desc}",
            ] : null,
            'receipt' => $type === 'income' ? [
                'receipt_type' => 'income',
                'payer_name' => $party ?: 'Walk-in',
                'amount' => $amt,
                'payment_mode' => $mode,
                'description' => "{$cat->name}: {$desc}",
            ] : null,
        ]);
    }

    public function render()
    {
        $entries = IncomeExpenseEntry::query()->forActiveBranch()->with('branch', 'category', 'creator', 'approver', 'financialTransaction.receipt')
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, fn ($q) => $q->where('entry_no', 'like', "%{$this->search}%")->orWhere('description', 'like', "%{$this->search}%")->orWhere('party_name', 'like', "%{$this->search}%"))
            ->orderByDesc('entry_date')->orderByDesc('id')
            ->paginate(12);

        $totalIncome = IncomeExpenseEntry::query()->forActiveBranch()->where('type', 'income')->where('status', 'posted')->sum('amount');
        $totalExpense = IncomeExpenseEntry::query()->forActiveBranch()->where('type', 'expense')->where('status', 'posted')->sum('amount');

        return view('livewire.income-expense.income-expense-manager', [
            'entries' => $entries,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'categories' => IncomeExpenseCategory::query()->where('type', $this->type)->where('is_active', true)->get(),
            'branches' => BranchContext::accessibleBranches(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
            'wallets' => Wallet::query()->where('is_active', true)->get(),
        ]);
    }
}
