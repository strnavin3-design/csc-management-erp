<?php

namespace App\Livewire\Wallets;

use App\Exceptions\AccountingException;
use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Wallet;
use App\Models\WalletLedgerEntry;
use App\Services\AuditService;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Wallet Ledger')]
class WalletManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public ?int $selectedWalletId = null;
    public bool $showWalletModal = false;
    public bool $showTxnModal = false;

    // Wallet create
    public ?int $branch_id = null;
    public string $name = '';
    public string $provider = 'Digital Seva';
    public string $wallet_code = '';
    public string $low_balance_threshold = '2000.00';

    // Top-up / Usage / Commission
    public ?int $txn_wallet_id = null;
    public string $txn_type = 'topup'; // topup, usage, commission, refund
    public string $txn_mode = 'bank'; // bank, cash
    public ?int $txn_bank_id = null;
    public string $txn_date = '';
    public string $txn_amount = '';
    public string $txn_description = '';

    public function openCreateWallet(): void
    {
        abort_unless(auth()->user()->can('wallets.manage'), 403);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->reset(['name', 'wallet_code']);
        $this->provider = 'Digital Seva';
        $this->low_balance_threshold = '2000.00';
        $this->showWalletModal = true;
    }

    public function saveWallet(): void
    {
        abort_unless(auth()->user()->can('wallets.manage'), 403);
        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:120'],
            'provider' => ['required', 'string', 'max:100'],
            'wallet_code' => ['required', 'string', 'max:40', 'unique:wallets,wallet_code'],
            'low_balance_threshold' => ['required', 'numeric', 'min:0'],
        ]);

        $parent = TransactionService::accountByCode(TransactionService::ACC_WALLET_DEFAULT);
        $code = (string) (1034 + Wallet::query()->count());
        while (Account::query()->where('code', $code)->exists()) {
            $code = (string) ((int) $code + 1);
        }
        $gl = Account::query()->create([
            'code' => $code,
            'name' => "Wallet - {$this->name}",
            'type' => 'asset',
            'subtype' => 'wallet',
            'parent_id' => $parent->id,
            'branch_id' => $this->branch_id,
            'is_system' => true,
        ]);

        $w = Wallet::query()->create([
            'branch_id' => $this->branch_id,
            'account_id' => $gl->id,
            'name' => $this->name,
            'provider' => $this->provider,
            'wallet_code' => strtoupper($this->wallet_code),
            'low_balance_threshold' => Money::normalize($this->low_balance_threshold),
            'is_active' => true,
        ]);

        AuditService::log('created', 'wallets', "Created wallet {$w->name} ({$w->wallet_code})", $w, $w->wallet_code);
        $this->showWalletModal = false;
        session()->flash('toast_success', 'Wallet created.');
    }

    public function openTxn(int $walletId, string $type = 'topup'): void
    {
        abort_unless(auth()->user()->can('wallets.manage'), 403);
        $this->txn_wallet_id = $walletId;
        $this->txn_type = $type;
        $this->txn_mode = 'bank';
        $this->txn_bank_id = BankAccount::query()->forActiveBranch()->value('id') ?? BankAccount::query()->value('id');
        $this->txn_date = now()->toDateString();
        $this->reset(['txn_amount', 'txn_description']);
        $this->resetValidation();
        $this->showTxnModal = true;
    }

    public function postTxn(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('wallets.manage'), 403);
        $this->validate([
            'txn_wallet_id' => ['required', 'exists:wallets,id'],
            'txn_type' => ['required', 'in:topup,usage,commission,refund'],
            'txn_mode' => ['required', 'in:cash,bank'],
            'txn_bank_id' => ['required_if:txn_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'txn_date' => ['required', 'date'],
            'txn_amount' => ['required', 'numeric', 'min:0.01'],
            'txn_description' => ['required', 'string', 'max:400'],
        ]);

        $wallet = Wallet::query()->findOrFail($this->txn_wallet_id);
        BranchContext::authorizeBranchAccess($wallet->branch_id);

        try {
            $amt = Money::normalize($this->txn_amount);
            $moneyAccId = $this->txn_mode === 'bank'
                ? BankAccount::query()->findOrFail($this->txn_bank_id)->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $miscExpId = TransactionService::accountByCode(TransactionService::ACC_MISC_EXPENSE)->id;
            $otherIncId = TransactionService::accountByCode(TransactionService::ACC_OTHER_INCOME)->id;

            [$lines, $dr, $cr] = match ($this->txn_type) {
                'topup' => [[['account_id' => $wallet->account_id, 'debit' => $amt], ['account_id' => $moneyAccId, 'credit' => $amt]], $amt, '0.00'],
                'commission' => [[['account_id' => $wallet->account_id, 'debit' => $amt], ['account_id' => $otherIncId, 'credit' => $amt]], $amt, '0.00'],
                'refund' => [[['account_id' => $wallet->account_id, 'debit' => $amt], ['account_id' => $miscExpId, 'credit' => $amt]], $amt, '0.00'],
                'usage' => [[['account_id' => $miscExpId, 'debit' => $amt], ['account_id' => $wallet->account_id, 'credit' => $amt]], '0.00', $amt],
            };

            $tx = $txService->post([
                'branch_id' => $wallet->branch_id,
                'transaction_type' => $this->txn_type === 'topup' ? 'wallet_topup' : 'wallet_usage',
                'transaction_date' => $this->txn_date,
                'description' => "Wallet {$this->txn_type} ({$wallet->wallet_code}): {$this->txn_description}",
                'payment_mode' => $this->txn_mode,
                'lines' => $lines,
                'wallet_ledger' => [
                    'wallet_id' => $wallet->id,
                    'entry_type' => $this->txn_type,
                    'debit' => $dr,
                    'credit' => $cr,
                    'description' => $this->txn_description,
                ],
            ]);

            $this->showTxnModal = false;
            session()->flash('toast_success', "Wallet transaction {$tx->reference_no} posted.");
        } catch (AccountingException $e) {
            $this->addError('txn_amount', $e->getMessage());
        }
    }

    public function render()
    {
        $wallets = Wallet::query()->forActiveBranch()->with('branch')->orderBy('name')->get();
        $balances = [];
        foreach ($wallets as $w) {
            $balances[$w->id] = $w->currentBalance();
        }

        $ledger = WalletLedgerEntry::query()->forActiveBranch()->with('wallet', 'creator')
            ->when($this->selectedWalletId, fn ($q) => $q->where('wallet_id', $this->selectedWalletId))
            ->orderByDesc('entry_date')->orderByDesc('id')
            ->paginate(15);

        return view('livewire.wallets.wallet-manager', [
            'wallets' => $wallets,
            'balances' => $balances,
            'ledger' => $ledger,
            'branches' => BranchContext::accessibleBranches(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
