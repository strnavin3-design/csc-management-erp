<?php

namespace App\Livewire\Accounting;

use App\Models\Account;
use App\Services\AuditService;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Chart of Accounts')]
class ChartOfAccounts extends Component
{
    public string $typeFilter = '';
    public string $search = '';
    public bool $showModal = false;

    public string $code = '';
    public string $name = '';
    public string $type = 'expense';
    public string $subtype = '';
    public string $description = '';

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('accounting.journal'), 403);
        $this->reset(['code', 'name', 'subtype', 'description']);
        $this->type = 'expense';
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('accounting.journal'), 403);
        $data = $this->validate([
            'code' => ['required', 'string', 'max:25', 'unique:accounts,code'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:asset,liability,equity,income,expense'],
            'subtype' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:400'],
        ]);
        $data['is_system'] = false;
        $data['allow_manual_journal'] = true;
        $data['is_active'] = true;

        $acc = Account::query()->create($data);
        AuditService::log('created', 'accounting', "Created GL account {$acc->code} - {$acc->name}", $acc, $acc->code);
        $this->showModal = false;
        session()->flash('toast_success', 'Account added to Chart of Accounts.');
    }

    public function render()
    {
        $branchId = BranchContext::activeBranchId();
        $accounts = Account::query()
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->search, fn ($q) => $q->where('code', 'like', "%{$this->search}%")->orWhere('name', 'like', "%{$this->search}%"))
            ->orderBy('code')
            ->get();

        $balances = [];
        foreach ($accounts as $a) {
            $balances[$a->id] = $a->balance($branchId);
        }

        return view('livewire.accounting.chart-of-accounts', compact('accounts', 'balances'));
    }
}
