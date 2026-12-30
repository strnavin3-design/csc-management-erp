<?php

namespace App\Livewire\Loans;

use App\Models\LoanProduct;
use App\Services\AuditService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Loan Products')]
class LoanProducts extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $code = '';
    public string $name = '';
    public string $interest_type = 'reducing';
    public string $annual_interest_rate = '18.00';
    public string $processing_fee_percent = '1.00';
    public string $late_fee_percent = '2.00';
    public string $min_amount = '5000.00';
    public string $max_amount = '100000.00';
    public int $default_tenure_months = 12;
    public string $description = '';
    public bool $is_active = true;

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('loans.approve'), 403);
        $this->reset(['editingId', 'code', 'name', 'description']);
        $this->interest_type = 'reducing';
        $this->annual_interest_rate = '18.00';
        $this->processing_fee_percent = '1.00';
        $this->late_fee_percent = '2.00';
        $this->min_amount = '5000.00';
        $this->max_amount = '100000.00';
        $this->default_tenure_months = 12;
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('loans.approve'), 403);
        $p = LoanProduct::query()->findOrFail($id);
        $this->editingId = $p->id;
        $this->code = $p->code;
        $this->name = $p->name;
        $this->interest_type = $p->interest_type;
        $this->annual_interest_rate = (string) $p->annual_interest_rate;
        $this->processing_fee_percent = (string) $p->processing_fee_percent;
        $this->late_fee_percent = (string) $p->late_fee_percent;
        $this->min_amount = (string) $p->min_amount;
        $this->max_amount = (string) $p->max_amount;
        $this->default_tenure_months = $p->default_tenure_months;
        $this->description = (string) $p->description;
        $this->is_active = $p->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('loans.approve'), 403);
        $data = $this->validate([
            'code' => ['required', 'string', 'max:25', 'unique:loan_products,code,' . ($this->editingId ?? 'NULL')],
            'name' => ['required', 'string', 'max:120'],
            'interest_type' => ['required', 'in:flat,reducing'],
            'annual_interest_rate' => ['required', 'numeric', 'min:0', 'max:60'],
            'processing_fee_percent' => ['required', 'numeric', 'min:0', 'max:20'],
            'late_fee_percent' => ['required', 'numeric', 'min:0', 'max:20'],
            'min_amount' => ['required', 'numeric', 'min:100'],
            'max_amount' => ['required', 'numeric', 'gt:min_amount'],
            'default_tenure_months' => ['required', 'integer', 'min:1', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $p = LoanProduct::query()->findOrFail($this->editingId);
            $p->update($data);
            AuditService::log('updated', 'loans', "Updated loan product {$p->code}", $p, $p->code);
        } else {
            $p = LoanProduct::query()->create($data);
            AuditService::log('created', 'loans', "Created loan product {$p->code}", $p, $p->code);
        }

        $this->showModal = false;
        session()->flash('toast_success', 'Loan product saved.');
    }

    public function render()
    {
        return view('livewire.loans.loan-products', [
            'products' => LoanProduct::query()->withCount('loans')->orderBy('name')->get(),
        ]);
    }
}
