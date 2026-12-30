<?php

namespace App\Livewire\Aeps;

use App\Exceptions\AccountingException;
use App\Models\AepsTransaction;
use App\Models\Customer;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\ComplianceGuard;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('AEPS Manual Register')]
class AepsRegister extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $typeFilter = '';
    public string $statusFilter = '';
    public string $dateFilter = '';

    public bool $showModal = false;
    public bool $showReverseModal = false;
    public ?int $reversingId = null;
    public string $reverseReason = '';

    public ?int $branch_id = null;
    public ?int $customer_id = null;
    public string $transaction_date = '';
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $aadhaar_last4 = '';
    public string $bank_name = '';
    public string $transaction_type = 'withdrawal';
    public string $rrn_utr = '';
    public string $amount = '0.00';
    public string $customer_fee = '0.00';
    public string $commission_earned = '0.00';
    public string $remarks = '';

    public function mount(): void
    {
        $this->transaction_date = now()->toDateString();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCustomerId($value): void
    {
        if ($value) {
            $c = Customer::query()->find($value);
            if ($c) {
                $this->customer_name = $c->full_name;
                $this->customer_phone = $c->phone;
                $this->aadhaar_last4 = (string) $c->aadhaar_last4;
            }
        }
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('aeps.create'), 403);
        $this->reset(['customer_id', 'customer_name', 'customer_phone', 'aadhaar_last4', 'bank_name', 'rrn_utr', 'remarks']);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->transaction_date = now()->toDateString();
        $this->transaction_type = 'withdrawal';
        $this->amount = '0.00';
        $this->customer_fee = '0.00';
        $this->commission_earned = '0.00';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('aeps.create'), 403);

        // Normalize blank numeric fields and whitespace safely
        $this->customer_id = $this->customer_id ?: null;
        $this->aadhaar_last4 = trim($this->aadhaar_last4);
        $this->rrn_utr = trim($this->rrn_utr);
        $this->customer_name = trim($this->customer_name);
        $this->bank_name = trim($this->bank_name);
        $this->amount = trim($this->amount) === '' ? '0.00' : $this->amount;
        $this->customer_fee = trim($this->customer_fee) === '' ? '0.00' : $this->customer_fee;
        $this->commission_earned = trim($this->commission_earned) === '' ? '0.00' : $this->commission_earned;

        $validated = $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'transaction_date' => ['required', 'date'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'aadhaar_last4' => ['required', 'regex:/^\d{4}$/'],
            'bank_name' => ['required', 'string', 'max:120'],
            'transaction_type' => ['required', 'in:withdrawal,deposit,balance_inquiry,mini_statement'],
            'rrn_utr' => ['required', 'string', 'max:60', 'unique:aeps_transactions,rrn_utr'],
            'amount' => ['required', 'numeric', 'min:0'],
            'customer_fee' => ['required', 'numeric', 'min:0'],
            'commission_earned' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ], [
            'aadhaar_last4.required' => 'Enter the last 4 digits of Aadhaar (e.g., 4821).',
            'aadhaar_last4.regex' => 'Enter ONLY the last 4 digits of Aadhaar (e.g., 4821). Biometrics, PINs, OTPs & full Aadhaar are strictly forbidden.',
            'rrn_utr.unique' => 'This RRN / UTR reference has already been recorded.',
        ]);

        BranchContext::authorizeBranchAccess((int) $this->branch_id);
        ComplianceGuard::assertNoForbiddenSensitiveFields($validated);

        $amtStr = Money::normalize($this->amount);
        $feeStr = Money::normalize($this->customer_fee);
        $commStr = Money::normalize($this->commission_earned);

        if (in_array($this->transaction_type, ['withdrawal', 'deposit'], true) && ! Money::isPositive($amtStr)) {
            $this->addError('amount', 'Withdrawal / deposit amount must be greater than ₹0.00.');
            return;
        }

        try {
            $tx = null;
            $refNo = ReferenceGenerator::next('AEPS', str_replace('-', '', $this->transaction_date));
            $totalIncome = Money::add($feeStr, $commStr);

            if (Money::isPositive($amtStr) || Money::isPositive($totalIncome)) {
                $cashAccId = TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
                $settleAccId = TransactionService::accountByCode(TransactionService::ACC_AEPS_SETTLEMENT)->id;
                $commAccId = TransactionService::accountByCode(TransactionService::ACC_AEPS_COMMISSION)->id;
                $lines = [];

                if ($this->transaction_type === 'withdrawal') {
                    $lines[] = ['account_id' => $settleAccId, 'debit' => Money::add($amtStr, $commStr), 'memo' => "AEPS settlement ({$this->rrn_utr})"];
                    if (Money::isPositive($feeStr)) {
                        $lines[] = ['account_id' => $cashAccId, 'debit' => $feeStr, 'memo' => 'AEPS customer fee'];
                    }
                    $lines[] = ['account_id' => $cashAccId, 'credit' => $amtStr, 'memo' => 'Cash disbursed'];
                    if (Money::isPositive($totalIncome)) {
                        $lines[] = ['account_id' => $commAccId, 'credit' => $totalIncome, 'memo' => 'AEPS commission & fee'];
                    }
                } elseif ($this->transaction_type === 'deposit') {
                    $lines[] = ['account_id' => $cashAccId, 'debit' => Money::add($amtStr, $feeStr), 'memo' => 'Cash collected for deposit'];
                    if (Money::isPositive($commStr)) {
                        $lines[] = ['account_id' => $settleAccId, 'debit' => $commStr, 'memo' => 'AEPS commission receivable'];
                    }
                    $lines[] = ['account_id' => $settleAccId, 'credit' => $amtStr, 'memo' => "AEPS deposit settlement ({$this->rrn_utr})"];
                    if (Money::isPositive($totalIncome)) {
                        $lines[] = ['account_id' => $commAccId, 'credit' => $totalIncome, 'memo' => 'AEPS commission & fee'];
                    }
                } else {
                    if (Money::isPositive($feeStr)) {
                        $lines[] = ['account_id' => $cashAccId, 'debit' => $feeStr, 'memo' => 'Inquiry fee'];
                    }
                    if (Money::isPositive($commStr)) {
                        $lines[] = ['account_id' => $settleAccId, 'debit' => $commStr, 'memo' => 'Inquiry commission'];
                    }
                    $lines[] = ['account_id' => $commAccId, 'credit' => $totalIncome, 'memo' => 'AEPS inquiry income'];
                }

                $tx = $txService->post([
                    'branch_id' => (int) $this->branch_id,
                    'transaction_type' => 'aeps',
                    'transaction_date' => $this->transaction_date,
                    'description' => "AEPS Manual {$this->transaction_type} ({$this->rrn_utr}) - {$this->customer_name} [XXXX-{$this->aadhaar_last4}]",
                    'payment_mode' => 'cash',
                    'lines' => $lines,
                    'receipt' => [
                        'receipt_type' => 'aeps',
                        'payer_name' => $this->customer_name,
                        'payer_phone' => $this->customer_phone ?: null,
                        'amount' => Money::isPositive($amtStr) ? $amtStr : $totalIncome,
                        'payment_mode' => 'cash',
                        'customer_id' => $this->customer_id,
                        'description' => "Manual AEPS " . strtoupper(str_replace('_', ' ', $this->transaction_type)) . " | {$this->bank_name} | RRN: {$this->rrn_utr} | Aadhaar: XXXX-{$this->aadhaar_last4}",
                    ],
                ]);
            }

            $record = AepsTransaction::query()->create([
                'reference_no' => $refNo,
                'branch_id' => (int) $this->branch_id,
                'customer_id' => $this->customer_id,
                'financial_transaction_id' => $tx?->id,
                'transaction_date' => $this->transaction_date,
                'customer_name' => $this->customer_name,
                'customer_phone' => $this->customer_phone ?: null,
                'aadhaar_last4' => $this->aadhaar_last4,
                'bank_name' => $this->bank_name,
                'transaction_type' => $this->transaction_type,
                'rrn_utr' => $this->rrn_utr,
                'amount' => $amtStr,
                'customer_fee' => $feeStr,
                'commission_earned' => $commStr,
                'status' => 'recorded',
                'remarks' => $this->remarks ?: null,
                'operator_id' => auth()->id(),
            ]);

            AuditService::log('created', 'aeps', "Recorded manual AEPS {$record->reference_no} (RRN: {$record->rrn_utr})", $record, $record->reference_no);
            $this->showModal = false;
            $msg = "Manual AEPS entry {$record->reference_no} posted.";
            session()->flash('toast_success', $msg);
            $this->dispatch('toast', type: 'success', message: $msg);
        } catch (AccountingException $e) {
            $this->addError('amount', $e->getMessage());
            $this->dispatch('toast', type: 'error', message: $e->getMessage());
        }
    }

    public function markSettled(int $id): void
    {
        abort_unless(auth()->user()->can('aeps.settle'), 403);
        $rec = AepsTransaction::query()->findOrFail($id);
        BranchContext::authorizeBranchAccess($rec->branch_id);
        if ($rec->status !== 'recorded') {
            return;
        }
        $rec->update(['status' => 'settled']);
        AuditService::log('updated', 'aeps', "Marked AEPS {$rec->reference_no} as settled", $rec, $rec->reference_no);
        $msg = "AEPS {$rec->reference_no} marked settled.";
        session()->flash('toast_success', $msg);
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function openReverse(int $id): void
    {
        abort_unless(auth()->user()->can('accounting.reverse'), 403);
        $this->reversingId = $id;
        $this->reverseReason = '';
        $this->resetValidation();
        $this->showReverseModal = true;
    }

    public function confirmReverse(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('accounting.reverse'), 403);
        $this->validate(['reverseReason' => ['required', 'string', 'min:5', 'max:300']]);
        $rec = AepsTransaction::query()->with('financialTransaction')->findOrFail($this->reversingId);
        BranchContext::authorizeBranchAccess($rec->branch_id);

        try {
            if ($rec->financialTransaction) {
                $txService->reverse($rec->financialTransaction, $this->reverseReason);
            } else {
                $rec->update(['status' => 'reversed']);
            }
            $this->showReverseModal = false;
            $msg = "AEPS {$rec->reference_no} reversed atomically.";
            session()->flash('toast_success', $msg);
            $this->dispatch('toast', type: 'success', message: $msg);
        } catch (AccountingException $e) {
            $this->addError('reverseReason', $e->getMessage());
            $this->dispatch('toast', type: 'error', message: $e->getMessage());
        }
    }

    public function render()
    {
        $entries = AepsTransaction::query()->forActiveBranch()->with('branch', 'operator', 'financialTransaction.receipt')
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub
                ->where('reference_no', 'like', "%{$this->search}%")
                ->orWhere('rrn_utr', 'like', "%{$this->search}%")
                ->orWhere('customer_name', 'like', "%{$this->search}%")
                ->orWhere('bank_name', 'like', "%{$this->search}%")))
            ->when($this->typeFilter, fn ($q) => $q->where('transaction_type', $this->typeFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->dateFilter, fn ($q) => $q->whereDate('transaction_date', $this->dateFilter))
            ->orderByDesc('transaction_date')->orderByDesc('id')
            ->paginate(12);

        $today = now()->toDateString();
        $todayStats = AepsTransaction::query()->forActiveBranch()
            ->whereDate('transaction_date', $today)
            ->where('status', '!=', 'reversed')
            ->selectRaw("COALESCE(SUM(CASE WHEN transaction_type='withdrawal' THEN amount ELSE 0 END),0) as wd, COALESCE(SUM(CASE WHEN transaction_type='deposit' THEN amount ELSE 0 END),0) as dp, COALESCE(SUM(customer_fee + commission_earned),0) as inc, COUNT(*) as cnt")
            ->first();

        return view('livewire.aeps.aeps-register', [
            'entries' => $entries,
            'todayStats' => $todayStats,
            'branches' => BranchContext::accessibleBranches(),
            'customers' => Customer::query()->forActiveBranch()->where('is_active', true)->orderBy('full_name')->get(),
        ]);
    }
}
