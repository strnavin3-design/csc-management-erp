<?php

namespace App\Livewire\Receipts;

use App\Models\Receipt;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Receipts')]
class ReceiptList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $typeFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $receipts = Receipt::query()->forActiveBranch()->with('branch', 'creator', 'financialTransaction')
            ->when($this->search, fn ($q) => $q->where('receipt_no', 'like', "%{$this->search}%")->orWhere('payer_name', 'like', "%{$this->search}%")->orWhere('verification_code', 'like', "%{$this->search}%"))
            ->when($this->typeFilter, fn ($q) => $q->where('receipt_type', $this->typeFilter))
            ->orderByDesc('receipt_date')->orderByDesc('id')
            ->paginate(15);

        return view('livewire.receipts.receipt-list', compact('receipts'));
    }
}
