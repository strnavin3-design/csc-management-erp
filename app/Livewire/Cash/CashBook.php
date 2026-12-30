<?php

namespace App\Livewire\Cash;

use App\Exceptions\AccountingException;
use App\Models\Branch;
use App\Models\CashTransfer;
use App\Models\JournalLine;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Cash Book & Transfers')]
class CashBook extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $fromDate = '';
    public string $toDate = '';
    public bool $showTransferModal = false;

    public ?int $from_branch_id = null;
    public ?int $to_branch_id = null;
    public string $transfer_date = '';
    public string $amount = '';
    public string $handed_over_to = '';
    public string $remarks = '';

    public function mount(): void
    {
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->toDateString();
        $this->transfer_date = now()->toDateString();
    }

    public function openTransfer(): void
    {
        abort_unless(auth()->user()->can('cash.manage'), 403);
        $this->from_branch_id = BranchContext::requiredBranchId();
        $this->to_branch_id = Branch::query()->where('id', '!=', $this->from_branch_id)->value('id');
        $this->transfer_date = now()->toDateString();
        $this->reset(['amount', 'handed_over_to', 'remarks']);
        $this->resetValidation();
        $this->showTransferModal = true;
    }

    public function postTransfer(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('cash.manage'), 403);
        $this->validate([
            'from_branch_id' => ['required', 'exists:branches,id'],
            'to_branch_id' => ['required', 'exists:branches,id', 'different:from_branch_id'],
            'transfer_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:1'],
            'handed_over_to' => ['nullable', 'string', 'max:150'],
            'remarks' => ['nullable', 'string', 'max:400'],
        ]);
        BranchContext::authorizeBranchAccess((int) $this->from_branch_id);

        try {
            $amt = Money::normalize($this->amount);
            $cashAccId = TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $fromBranch = Branch::query()->findOrFail($this->from_branch_id);
            $toBranch = Branch::query()->findOrFail($this->to_branch_id);
            $trNo = ReferenceGenerator::next('CTR', str_replace('-', '', $this->transfer_date));

            $tx = $txService->post([
                'branch_id' => $fromBranch->id,
                'transaction_type' => 'cash_transfer',
                'transaction_date' => $this->transfer_date,
                'description' => "Cash Transfer {$trNo}: {$fromBranch->code} → {$toBranch->code}" . ($this->remarks ? " ({$this->remarks})" : ''),
                'payment_mode' => 'cash',
                'lines' => [
                    ['account_id' => $cashAccId, 'branch_id' => $toBranch->id, 'debit' => $amt, 'memo' => "Received from {$fromBranch->code}"],
                    ['account_id' => $cashAccId, 'branch_id' => $fromBranch->id, 'credit' => $amt, 'memo' => "Sent to {$toBranch->code}"],
                ],
            ]);

            CashTransfer::query()->create([
                'transfer_no' => $trNo,
                'from_branch_id' => $fromBranch->id,
                'to_branch_id' => $toBranch->id,
                'financial_transaction_id' => $tx->id,
                'transfer_date' => $this->transfer_date,
                'amount' => $amt,
                'handed_over_to' => $this->handed_over_to ?: null,
                'remarks' => $this->remarks ?: null,
                'status' => 'posted',
                'created_by' => auth()->id(),
            ]);

            $this->showTransferModal = false;
            session()->flash('toast_success', "Cash transfer {$trNo} posted atomically.");
        } catch (AccountingException $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function render()
    {
        $branchId = BranchContext::activeBranchId();
        $cashAccId = TransactionService::accountByCode(TransactionService::ACC_CASH)->id;

        $lines = JournalLine::query()
            ->with(['journalEntry.financialTransaction', 'branch'])
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_lines.account_id', $cashAccId)
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($this->fromDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '>=', $this->fromDate))
            ->when($this->toDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $this->toDate))
            ->orderByDesc('journal_entries.entry_date')
            ->orderByDesc('journal_lines.id')
            ->select('journal_lines.*')
            ->paginate(15);

        $transfers = CashTransfer::query()
            ->with(['fromBranch', 'toBranch', 'creator'])
            ->when($branchId, fn ($q) => $q->where(fn ($s) => $s->where('from_branch_id', $branchId)->orWhere('to_branch_id', $branchId)))
            ->orderByDesc('transfer_date')->orderByDesc('id')
            ->limit(10)->get();

        return view('livewire.cash.cash-book', [
            'lines' => $lines,
            'transfers' => $transfers,
            'currentCash' => TransactionService::cashBalance($branchId),
            'todaySummary' => $branchId ? TransactionService::dailyCashSummary($branchId, now()->toDateString()) : null,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
