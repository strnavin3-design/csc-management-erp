<?php

namespace App\Livewire\Accounting;

use App\Exceptions\AccountingException;
use App\Models\Account;
use App\Models\FinancialTransaction;
use App\Models\JournalEntry;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Journal Entries')]
class JournalEntries extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $statusFilter = '';

    public bool $showCreateModal = false;
    public bool $showDetailModal = false;
    public bool $showReverseModal = false;

    public ?int $detailId = null;
    public ?int $reversingTxId = null;
    public string $reverseReason = '';

    public ?int $branch_id = null;
    public string $entry_date = '';
    public string $narration = '';
    /** @var array<int, array{account_id: string, debit: string, credit: string, memo: string}> */
    public array $lines = [];

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('accounting.journal'), 403);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->entry_date = now()->toDateString();
        $this->narration = '';
        $this->lines = [
            ['account_id' => '', 'debit' => '0.00', 'credit' => '0.00', 'memo' => ''],
            ['account_id' => '', 'debit' => '0.00', 'credit' => '0.00', 'memo' => ''],
        ];
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function addLine(): void
    {
        $this->lines[] = ['account_id' => '', 'debit' => '0.00', 'credit' => '0.00', 'memo' => ''];
    }

    public function removeLine(int $idx): void
    {
        if (count($this->lines) > 2) {
            unset($this->lines[$idx]);
            $this->lines = array_values($this->lines);
        }
    }

    public function postJournal(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('accounting.journal'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'entry_date' => ['required', 'date'],
            'narration' => ['required', 'string', 'min:5', 'max:450'],
            'lines' => ['required', 'array', 'min:2'],
            'lines.*.account_id' => ['required', 'exists:accounts,id'],
        ]);

        try {
            $tx = $txService->post([
                'branch_id' => (int) $this->branch_id,
                'transaction_type' => 'manual_journal',
                'transaction_date' => $this->entry_date,
                'description' => $this->narration,
                'payment_mode' => 'internal',
                'lines' => $this->lines,
            ]);

            $this->showCreateModal = false;
            session()->flash('toast_success', "Manual journal posted atomically ({$tx->reference_no}).");
        } catch (AccountingException $e) {
            $this->addError('narration', $e->getMessage());
        }
    }

    public function viewDetail(int $journalId): void
    {
        $this->detailId = $journalId;
        $this->showDetailModal = true;
    }

    public function openReverse(int $txId): void
    {
        abort_unless(auth()->user()->can('accounting.reverse'), 403);
        $this->reversingTxId = $txId;
        $this->reverseReason = '';
        $this->resetValidation();
        $this->showReverseModal = true;
    }

    public function confirmReverse(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('accounting.reverse'), 403);
        $this->validate(['reverseReason' => ['required', 'string', 'min:5', 'max:350']]);
        $tx = FinancialTransaction::query()->findOrFail($this->reversingTxId);
        BranchContext::authorizeBranchAccess($tx->branch_id);

        try {
            $rev = $txService->reverse($tx, $this->reverseReason);
            $this->showReverseModal = false;
            session()->flash('toast_success', "Transaction reversed cleanly with {$rev->reference_no}.");
        } catch (AccountingException $e) {
            $this->addError('reverseReason', $e->getMessage());
        }
    }

    public function render()
    {
        $journals = JournalEntry::query()->forActiveBranch()
            ->with(['branch', 'creator', 'financialTransaction', 'lines.account'])
            ->when($this->search, fn ($q) => $q->where('entry_no', 'like', "%{$this->search}%")->orWhere('narration', 'like', "%{$this->search}%")->orWhereHas('financialTransaction', fn ($t) => $t->where('reference_no', 'like', "%{$this->search}%")))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('entry_date')->orderByDesc('id')
            ->paginate(15);

        $detailJournal = $this->detailId ? JournalEntry::query()->with(['lines.account', 'lines.branch', 'financialTransaction.reverser', 'creator'])->find($this->detailId) : null;

        $draftDr = '0.00';
        $draftCr = '0.00';
        foreach ($this->lines as $l) {
            $draftDr = Money::add($draftDr, is_numeric($l['debit'] ?? null) ? $l['debit'] : '0');
            $draftCr = Money::add($draftCr, is_numeric($l['credit'] ?? null) ? $l['credit'] : '0');
        }

        return view('livewire.accounting.journal-entries', [
            'journals' => $journals,
            'detailJournal' => $detailJournal,
            'draftDr' => $draftDr,
            'draftCr' => $draftCr,
            'branches' => BranchContext::accessibleBranches(),
            'accounts' => Account::query()->where('is_active', true)->where('allow_manual_journal', true)->orderBy('code')->get(),
        ]);
    }
}
