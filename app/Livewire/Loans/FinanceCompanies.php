<?php

namespace App\Livewire\Loans;

use App\Models\Account;
use App\Models\FinanceCompany;
use App\Services\AuditService;
use App\Services\TransactionService;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Finance Companies')]
class FinanceCompanies extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $code = '';
    public string $name = '';
    public string $contact_person = '';
    public string $phone = '';
    public string $email = '';
    public string $commission_percent = '1.00';
    public string $address = '';
    public bool $is_active = true;

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('finance.manage'), 403);
        $this->reset(['editingId', 'code', 'name', 'contact_person', 'phone', 'email', 'address']);
        $this->commission_percent = '1.00';
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('finance.manage'), 403);
        $fc = FinanceCompany::query()->findOrFail($id);
        $this->editingId = $fc->id;
        $this->code = $fc->code;
        $this->name = $fc->name;
        $this->contact_person = (string) $fc->contact_person;
        $this->phone = (string) $fc->phone;
        $this->email = (string) $fc->email;
        $this->commission_percent = (string) $fc->commission_percent;
        $this->address = (string) $fc->address;
        $this->is_active = $fc->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('finance.manage'), 403);
        $data = $this->validate([
            'code' => ['required', 'string', 'max:25', 'unique:finance_companies,code,' . ($this->editingId ?? 'NULL')],
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'commission_percent' => ['required', 'numeric', 'min:0', 'max:20'],
            'address' => ['nullable', 'string', 'max:400'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $fc = FinanceCompany::query()->findOrFail($this->editingId);
            $fc->update($data);
            AuditService::log('updated', 'finance', "Updated finance company {$fc->code}", $fc, $fc->code);
        } else {
            $parent = TransactionService::accountByCode(TransactionService::ACC_FINANCE_PAYABLE_DEFAULT);
            $glCode = (string) (2104 + FinanceCompany::query()->count());
            while (Account::query()->where('code', $glCode)->exists()) {
                $glCode = (string) ((int) $glCode + 1);
            }
            $gl = Account::query()->create([
                'code' => $glCode,
                'name' => "Payable - {$this->name}",
                'type' => 'liability',
                'subtype' => 'payable',
                'parent_id' => $parent->id,
                'is_system' => true,
                'allow_manual_journal' => false,
            ]);
            $data['payable_account_id'] = $gl->id;
            $fc = FinanceCompany::query()->create($data);
            AuditService::log('created', 'finance', "Added finance company {$fc->code}", $fc, $fc->code);
        }

        $this->showModal = false;
        session()->flash('toast_success', 'Finance company saved.');
    }

    public function render()
    {
        $branchId = BranchContext::activeBranchId();
        $companies = FinanceCompany::query()->with('payableAccount')->withCount('collections')->orderBy('name')->get();
        $payables = [];
        foreach ($companies as $c) {
            $payables[$c->id] = $c->pendingPayable($branchId);
        }

        return view('livewire.loans.finance-companies', compact('companies', 'payables'));
    }
}
