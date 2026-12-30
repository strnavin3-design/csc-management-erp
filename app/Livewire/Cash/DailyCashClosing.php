<?php

namespace App\Livewire\Cash;

use App\Models\CashClosing;
use App\Models\CashClosingDenomination;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Daily Cash Closing')]
class DailyCashClosing extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public ?int $branch_id = null;
    public string $closing_date = '';
    public string $remarks = '';

    /** @var array<int, int|string> */
    public array $counts = [
        500 => 0,
        200 => 0,
        100 => 0,
        50 => 0,
        20 => 0,
        10 => 0,
        5 => 0,
        2 => 0,
        1 => 0,
    ];

    public bool $showReviewModal = false;
    public ?int $reviewClosingId = null;
    public string $managerNotes = '';

    public function mount(): void
    {
        $this->branch_id = BranchContext::requiredBranchId();
        $this->closing_date = now()->toDateString();
    }

    public function getPhysicalTotalProperty(): string
    {
        $total = '0.00';
        foreach ($this->counts as $denom => $cnt) {
            $c = max(0, (int) $cnt);
            $total = Money::add($total, bcmul((string) $denom, (string) $c, 2));
        }

        return $total;
    }

    public function submitClosing(): void
    {
        abort_unless(auth()->user()->can('cash.closing.submit'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'closing_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $exists = CashClosing::query()
            ->where('branch_id', $this->branch_id)
            ->whereDate('closing_date', $this->closing_date)
            ->exists();
        if ($exists) {
            $this->addError('closing_date', 'A cash closing record already exists for this branch and date.');
            return;
        }

        $summary = TransactionService::dailyCashSummary((int) $this->branch_id, $this->closing_date);
        $physical = $this->physicalTotal;
        $variance = Money::sub($physical, $summary['closing']);

        $closing = CashClosing::query()->create([
            'closing_no' => ReferenceGenerator::next('CLS', str_replace('-', '', $this->closing_date)),
            'branch_id' => (int) $this->branch_id,
            'closing_date' => $this->closing_date,
            'opening_balance' => $summary['opening'],
            'total_inflow' => $summary['inflow'],
            'total_outflow' => $summary['outflow'],
            'expected_closing' => $summary['closing'],
            'physical_counted' => $physical,
            'variance' => $variance,
            'status' => 'submitted',
            'remarks' => $this->remarks ?: null,
            'submitted_by' => auth()->id(),
            'submitted_at' => now(),
        ]);

        foreach ($this->counts as $denom => $cnt) {
            $c = max(0, (int) $cnt);
            CashClosingDenomination::query()->create([
                'cash_closing_id' => $closing->id,
                'denomination' => (int) $denom,
                'count' => $c,
                'subtotal' => bcmul((string) $denom, (string) $c, 2),
            ]);
        }

        AuditService::log('created', 'cash_closing', "Submitted daily cash closing {$closing->closing_no} (Variance: " . Money::format($variance) . ')', $closing, $closing->closing_no);

        if (! Money::isZero($variance)) {
            $managers = User::role(['super_admin', 'admin', 'branch_manager'])->get();
            foreach ($managers as $m) {
                $m->notify(new SystemAlertNotification(
                    "Cash Closing Variance: {$closing->closing_no}",
                    "Branch variance of " . Money::format($variance) . " reported on {$this->closing_date}.",
                    'warning',
                    route('cash.closing'),
                    $closing->branch_id
                ));
            }
        }

        $this->remarks = '';
        session()->flash('toast_success', "Daily cash closing {$closing->closing_no} submitted for approval.");
    }

    public function openReview(int $id): void
    {
        abort_unless(auth()->user()->can('cash.closing.approve'), 403);
        $this->reviewClosingId = $id;
        $this->managerNotes = '';
        $this->showReviewModal = true;
    }

    public function decideClosing(string $decision): void
    {
        abort_unless(auth()->user()->can('cash.closing.approve'), 403);
        if (! in_array($decision, ['approved', 'rejected'], true)) {
            return;
        }
        $closing = CashClosing::query()->findOrFail($this->reviewClosingId);
        BranchContext::authorizeBranchAccess($closing->branch_id);

        $closing->update([
            'status' => $decision,
            'manager_notes' => $this->managerNotes ?: null,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        AuditService::log('approved', 'cash_closing', "Cash closing {$closing->closing_no} marked {$decision}", $closing, $closing->closing_no);
        $this->showReviewModal = false;
        session()->flash('toast_success', "Closing {$closing->closing_no} {$decision}." . ($decision === 'approved' ? ' Cash entries for this date are now locked.' : ''));
    }

    public function render()
    {
        $summary = $this->branch_id && $this->closing_date
            ? TransactionService::dailyCashSummary((int) $this->branch_id, $this->closing_date)
            : ['opening' => '0.00', 'inflow' => '0.00', 'outflow' => '0.00', 'closing' => '0.00'];

        $closings = CashClosing::query()->forActiveBranch()
            ->with(['branch', 'submitter', 'approver', 'denominations'])
            ->orderByDesc('closing_date')->orderByDesc('id')
            ->paginate(10);

        $reviewClosing = $this->reviewClosingId ? CashClosing::query()->with('branch', 'denominations', 'submitter')->find($this->reviewClosingId) : null;

        return view('livewire.cash.daily-cash-closing', [
            'summary' => $summary,
            'physicalTotal' => $this->physicalTotal,
            'variance' => Money::sub($this->physicalTotal, $summary['closing']),
            'closings' => $closings,
            'reviewClosing' => $reviewClosing,
            'branches' => BranchContext::accessibleBranches(),
        ]);
    }
}
