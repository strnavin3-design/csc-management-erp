<?php

namespace App\Livewire\Banking;

use App\Models\Account;
use App\Models\BankAccount;
use App\Services\AuditService;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Bank Accounts')]
class BankAccountsManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;

    public ?int $branch_id = null;
    public string $bank_name = '';
    public string $account_holder = '';
    public string $account_number = '';
    public string $ifsc_code = '';
    public string $branch_name = '';
    public string $account_type = 'current';
    public string $opening_balance = '0.00';
    public bool $is_active = true;

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('banking.manage'), 403);
        $this->reset(['editingId', 'bank_name', 'account_holder', 'account_number', 'ifsc_code', 'branch_name']);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->account_type = 'current';
        $this->opening_balance = '0.00';
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('banking.manage'), 403);
        $b = BankAccount::query()->findOrFail($id);
        BranchContext::authorizeBranchAccess($b->branch_id);
        $this->editingId = $b->id;
        $this->branch_id = $b->branch_id;
        $this->bank_name = $b->bank_name;
        $this->account_holder = $b->account_holder;
        $this->account_number = $b->account_number;
        $this->ifsc_code = (string) $b->ifsc_code;
        $this->branch_name = (string) $b->branch_name;
        $this->account_type = $b->account_type;
        $this->is_active = $b->is_active;
        $this->showModal = true;
    }

    public function save(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('banking.manage'), 403);
        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'bank_name' => ['required', 'string', 'max:150'],
            'account_holder' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:50'],
            'ifsc_code' => ['nullable', 'string', 'max:20'],
            'branch_name' => ['nullable', 'string', 'max:150'],
            'account_type' => ['required', 'in:current,savings,od,settlement'],
            'opening_balance' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $ba = BankAccount::query()->findOrFail($this->editingId);
            $ba->update([
                'bank_name' => $this->bank_name,
                'account_holder' => $this->account_holder,
                'ifsc_code' => $this->ifsc_code ?: null,
                'branch_name' => $this->branch_name ?: null,
                'account_type' => $this->account_type,
                'is_active' => $this->is_active,
            ]);
            AuditService::log('updated', 'banking', "Updated bank account {$ba->bank_name} ({$ba->masked_number})", $ba);
        } else {
            $parent = TransactionService::accountByCode(TransactionService::ACC_BANK_DEFAULT);
            $nextCode = (string) (1024 + BankAccount::query()->count() + rand(1, 99));
            while (Account::query()->where('code', $nextCode)->exists()) {
                $nextCode = (string) ((int) $nextCode + 1);
            }

            $gl = Account::query()->create([
                'code' => $nextCode,
                'name' => "{$this->bank_name} - " . substr($this->account_number, -4),
                'type' => 'asset',
                'subtype' => 'bank',
                'parent_id' => $parent->id,
                'branch_id' => $this->branch_id,
                'is_system' => true,
            ]);

            $ba = BankAccount::query()->create([
                'branch_id' => $this->branch_id,
                'account_id' => $gl->id,
                'bank_name' => $this->bank_name,
                'account_holder' => $this->account_holder,
                'account_number' => $this->account_number,
                'ifsc_code' => $this->ifsc_code ?: null,
                'branch_name' => $this->branch_name ?: null,
                'account_type' => $this->account_type,
                'opening_balance' => Money::normalize($this->opening_balance),
                'is_active' => $this->is_active,
            ]);

            if (Money::isPositive($this->opening_balance)) {
                $cap = TransactionService::accountByCode(TransactionService::ACC_CAPITAL);
                $txService->post([
                    'branch_id' => (int) $this->branch_id,
                    'transaction_type' => 'opening_balance',
                    'transaction_date' => now()->toDateString(),
                    'description' => "Opening balance for {$this->bank_name} ({$ba->masked_number})",
                    'payment_mode' => 'bank',
                    'lines' => [
                        ['account_id' => $gl->id, 'debit' => $this->opening_balance],
                        ['account_id' => $cap->id, 'credit' => $this->opening_balance],
                    ],
                ]);
            }
            AuditService::log('created', 'banking', "Added bank account {$ba->bank_name} ({$ba->masked_number})", $ba);
        }

        $this->showModal = false;
        session()->flash('toast_success', 'Bank account saved.');
    }

    public function render()
    {
        $accounts = BankAccount::query()->forActiveBranch()->with('branch', 'glAccount')->orderBy('bank_name')->get();
        $balances = [];
        foreach ($accounts as $a) {
            $balances[$a->id] = $a->currentBalance();
        }

        return view('livewire.banking.bank-accounts-manager', [
            'accounts' => $accounts,
            'balances' => $balances,
            'branches' => BranchContext::accessibleBranches(),
        ]);
    }
}
