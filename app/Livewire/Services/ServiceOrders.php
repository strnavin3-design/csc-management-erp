<?php

namespace App\Livewire\Services;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderLog;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('CSC Service Orders')]
class ServiceOrders extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $statusFilter = '';

    public bool $showCreateModal = false;
    public bool $showStatusModal = false;
    public ?int $selectedOrderId = null;

    // Create form
    public ?int $branch_id = null;
    public ?int $customer_id = null;
    public ?int $service_id = null;
    public ?int $assigned_to = null;
    public ?int $wallet_id = null;
    public ?int $bank_account_id = null;
    public string $order_date = '';
    public string $govt_fee = '0.00';
    public string $service_fee = '0.00';
    public string $discount = '0.00';
    public string $paid_amount = '0.00';
    public string $payment_mode = 'cash';
    public string $application_ref = '';
    public string $remarks = '';

    // Status update
    public string $newStatus = 'in_progress';
    public string $statusNote = '';
    public string $newAppRef = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedBranchId($value): void
    {
        if ($value) {
            $bId = (int) $value;
            $this->wallet_id = Wallet::query()->where('branch_id', $bId)->where('is_active', true)->value('id')
                ?? Wallet::query()->where('is_active', true)->value('id');
            $this->bank_account_id = BankAccount::query()->where('branch_id', $bId)->where('is_active', true)->value('id')
                ?? BankAccount::query()->where('is_active', true)->value('id');
        }
    }

    public function updatedServiceId($value): void
    {
        if ($value && ($svc = Service::query()->find($value))) {
            $this->govt_fee = (string) $svc->govt_fee;
            $this->service_fee = (string) $svc->service_fee;
            $this->discount = '0.00';
            $total = Money::add($svc->govt_fee, $svc->service_fee);
            $this->paid_amount = $this->payment_mode === 'credit' ? '0.00' : $total;
            if (! $svc->uses_wallet) {
                $this->wallet_id = null;
            } elseif (! $this->wallet_id) {
                $this->wallet_id = Wallet::query()->where('branch_id', $this->branch_id)->where('is_active', true)->value('id')
                    ?? Wallet::query()->where('is_active', true)->value('id');
            }
        }
    }

    public function updatedPaymentMode($value): void
    {
        $total = $this->computedTotal;
        if ($value === 'credit') {
            $this->paid_amount = '0.00';
        } elseif (in_array($value, ['cash', 'bank'], true) && Money::isZero($this->paid_amount)) {
            $this->paid_amount = $total;
        }
    }

    public function getComputedTotalProperty(): string
    {
        $g = is_numeric($this->govt_fee) ? $this->govt_fee : '0';
        $s = is_numeric($this->service_fee) ? $this->service_fee : '0';
        $d = is_numeric($this->discount) ? $this->discount : '0';
        $t = Money::sub(Money::add($g, $s), $d);

        return Money::cmp($t, '0') < 0 ? '0.00' : $t;
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('orders.create'), 403);
        $this->reset(['customer_id', 'service_id', 'application_ref', 'remarks']);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->assigned_to = auth()->id();
        $this->order_date = now()->toDateString();
        $this->wallet_id = Wallet::query()->where('branch_id', $this->branch_id)->where('is_active', true)->value('id')
            ?? Wallet::query()->where('is_active', true)->value('id');
        $this->bank_account_id = BankAccount::query()->where('branch_id', $this->branch_id)->where('is_active', true)->value('id')
            ?? BankAccount::query()->where('is_active', true)->value('id');
        $this->govt_fee = '0.00';
        $this->service_fee = '0.00';
        $this->discount = '0.00';
        $this->paid_amount = '0.00';
        $this->payment_mode = 'cash';
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function createOrder(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('orders.create'), 403);

        // Normalize blank numeric inputs safely
        $this->govt_fee = trim($this->govt_fee) === '' ? '0.00' : $this->govt_fee;
        $this->service_fee = trim($this->service_fee) === '' ? '0.00' : $this->service_fee;
        $this->discount = trim($this->discount) === '' ? '0.00' : $this->discount;
        $this->paid_amount = trim($this->paid_amount) === '' ? '0.00' : $this->paid_amount;

        // Normalize empty selects to null
        $this->wallet_id = $this->wallet_id ?: null;
        $this->bank_account_id = $this->bank_account_id ?: null;
        $this->assigned_to = $this->assigned_to ?: auth()->id();

        $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id' => ['required', 'exists:services,id'],
            'order_date' => ['required', 'date'],
            'govt_fee' => ['required', 'numeric', 'min:0'],
            'service_fee' => ['required', 'numeric', 'min:0'],
            'discount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_mode' => ['required', 'in:cash,bank,credit,mixed'],
            'wallet_id' => ['nullable', 'exists:wallets,id'],
            'bank_account_id' => ['required_if:payment_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'application_ref' => ['nullable', 'string', 'max:80'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_id.required' => 'Please select a customer.',
            'service_id.required' => 'Please select a CSC service.',
            'bank_account_id.required_if' => 'Select a bank account for bank transfer payments.',
        ]);

        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $svc = Service::query()->findOrFail($this->service_id);
        $cust = Customer::query()->findOrFail($this->customer_id);
        $govt = Money::normalize($this->govt_fee);
        $sFee = Money::normalize($this->service_fee);
        $disc = Money::normalize($this->discount);
        $total = Money::sub(Money::add($govt, $sFee), $disc);

        if (Money::cmp($total, '0') < 0) {
            $this->addError('discount', 'Discount cannot exceed total fees.');
            return;
        }

        if (! Money::isPositive($total)) {
            $this->addError('service_fee', 'Total order amount must be greater than ₹0.00.');
            return;
        }

        $paid = $this->payment_mode === 'credit' ? '0.00' : Money::normalize($this->paid_amount);
        if (Money::cmp($paid, $total) > 0) {
            $this->addError('paid_amount', 'Paid amount cannot exceed total payable (' . Money::format($total) . ').');
            return;
        }
        $due = Money::sub($total, $paid);

        if ($svc->uses_wallet && Money::isPositive($govt) && ! $this->wallet_id) {
            $this->addError('wallet_id', 'Select a portal wallet for government fee deduction.');
            return;
        }

        try {
            $cashAccId = TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $custRecId = TransactionService::accountByCode(TransactionService::ACC_CUSTOMER_RECEIVABLE)->id;
            $svcIncId = TransactionService::accountByCode(TransactionService::ACC_CSC_SERVICE_FEE)->id;
            $wallet = ($svc->uses_wallet && $this->wallet_id) ? Wallet::query()->findOrFail($this->wallet_id) : null;

            $lines = [];
            if (Money::isPositive($paid)) {
                $debitAcc = $this->payment_mode === 'bank' && $this->bank_account_id
                    ? BankAccount::query()->findOrFail($this->bank_account_id)->account_id
                    : $cashAccId;
                $lines[] = ['account_id' => $debitAcc, 'debit' => $paid, 'memo' => "Order payment from {$cust->full_name}"];
            }
            if (Money::isPositive($due)) {
                $lines[] = ['account_id' => $custRecId, 'debit' => $due, 'memo' => "Customer due ({$cust->customer_code})"];
            }

            if ($wallet && Money::isPositive($govt)) {
                $netSvcIncome = Money::sub($sFee, $disc);
                $lines[] = ['account_id' => $wallet->account_id, 'credit' => $govt, 'memo' => "Portal wallet govt fee"];
                if (Money::isPositive($netSvcIncome)) {
                    $lines[] = ['account_id' => $svcIncId, 'credit' => $netSvcIncome, 'memo' => 'CSC service fee income'];
                }
            } else {
                $lines[] = ['account_id' => $svcIncId, 'credit' => $total, 'memo' => 'CSC service fee income'];
            }

            $orderNo = ReferenceGenerator::next('ORD', str_replace('-', '', $this->order_date));
            $tx = $txService->post([
                'branch_id' => (int) $this->branch_id,
                'transaction_type' => 'csc_order',
                'transaction_date' => $this->order_date,
                'description' => "Service Order {$orderNo} - {$svc->name} ({$cust->full_name})",
                'payment_mode' => $this->payment_mode,
                'lines' => $lines,
                'customer_ledger' => [
                    'customer_id' => $cust->id,
                    'entry_type' => 'service_order',
                    'debit' => $total,
                    'credit' => $paid,
                    'description' => "{$orderNo}: {$svc->name}",
                ],
                'wallet_ledger' => ($wallet && Money::isPositive($govt)) ? [
                    'wallet_id' => $wallet->id,
                    'entry_type' => 'usage',
                    'credit' => $govt,
                    'description' => "Govt fee for {$orderNo} ({$svc->code})",
                ] : null,
                'receipt' => Money::isPositive($paid) ? [
                    'receipt_type' => 'service_order',
                    'payer_name' => $cust->full_name,
                    'payer_phone' => $cust->phone,
                    'amount' => $paid,
                    'payment_mode' => $this->payment_mode,
                    'customer_id' => $cust->id,
                    'description' => "Order {$orderNo}: {$svc->name}",
                    'line_items' => [
                        ['label' => $svc->name . ' (Govt Fee)', 'amount' => $govt],
                        ['label' => 'CSC Service Fee', 'amount' => $sFee],
                        ...(Money::isPositive($disc) ? [['label' => 'Discount', 'amount' => '-' . $disc]] : []),
                    ],
                ] : null,
            ]);

            $order = ServiceOrder::query()->create([
                'order_no' => $orderNo,
                'branch_id' => (int) $this->branch_id,
                'customer_id' => $cust->id,
                'service_id' => $svc->id,
                'assigned_to' => $this->assigned_to ?: auth()->id(),
                'wallet_id' => $wallet?->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'financial_transaction_id' => $tx->id,
                'order_date' => $this->order_date,
                'expected_date' => now()->parse($this->order_date)->addDays($svc->turnaround_days)->toDateString(),
                'application_ref' => $this->application_ref ?: null,
                'govt_fee' => $govt,
                'service_fee' => $sFee,
                'discount' => $disc,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_mode' => $this->payment_mode,
                'status' => 'pending',
                'remarks' => $this->remarks ?: null,
                'created_by' => auth()->id(),
            ]);

            ServiceOrderLog::query()->create([
                'service_order_id' => $order->id,
                'status' => 'pending',
                'note' => 'Order created and posted to accounting ledger.',
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);

            $this->showCreateModal = false;
            $msg = "Service order {$orderNo} created & posted.";
            session()->flash('toast_success', $msg);
            $this->dispatch('toast', type: 'success', message: $msg);
        } catch (AccountingException $e) {
            $this->addError('paid_amount', $e->getMessage());
            $this->dispatch('toast', type: 'error', message: $e->getMessage());
        }
    }

    public function openStatus(int $orderId): void
    {
        abort_unless(auth()->user()->can('orders.manage'), 403);
        $order = ServiceOrder::query()->findOrFail($orderId);
        BranchContext::authorizeBranchAccess($order->branch_id);
        $this->selectedOrderId = $order->id;
        $this->newStatus = $order->status;
        $this->newAppRef = (string) $order->application_ref;
        $this->statusNote = '';
        $this->resetValidation();
        $this->showStatusModal = true;
    }

    public function updateStatus(): void
    {
        abort_unless(auth()->user()->can('orders.manage'), 403);
        $this->validate([
            'newStatus' => ['required', 'in:pending,in_progress,submitted,completed,cancelled,refunded'],
            'statusNote' => ['required', 'string', 'max:400'],
            'newAppRef' => ['nullable', 'string', 'max:80'],
        ]);

        $order = ServiceOrder::query()->findOrFail($this->selectedOrderId);
        BranchContext::authorizeBranchAccess($order->branch_id);

        $old = $order->status;
        $order->update([
            'status' => $this->newStatus,
            'application_ref' => $this->newAppRef ?: $order->application_ref,
        ]);

        ServiceOrderLog::query()->create([
            'service_order_id' => $order->id,
            'status' => $this->newStatus,
            'note' => $this->statusNote,
            'created_by' => auth()->id(),
            'created_at' => now(),
        ]);

        AuditService::log('updated', 'orders', "Order {$order->order_no} status changed {$old} -> {$this->newStatus}", $order, $order->order_no);
        $this->showStatusModal = false;
        $msg = "Order {$order->order_no} updated to " . strtoupper(str_replace('_', ' ', $this->newStatus)) . '.';
        session()->flash('toast_success', $msg);
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function render()
    {
        $orders = ServiceOrder::query()->forActiveBranch()
            ->with(['branch', 'customer', 'service', 'assignee', 'financialTransaction.receipt', 'logs.creator'])
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub
                ->where('order_no', 'like', "%{$this->search}%")
                ->orWhere('application_ref', 'like', "%{$this->search}%")
                ->orWhereHas('customer', fn ($c) => $c->where('full_name', 'like', "%{$this->search}%")->orWhere('phone', 'like', "%{$this->search}%"))))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('order_date')->orderByDesc('id')
            ->paginate(12);

        $selectedOrder = $this->selectedOrderId ? ServiceOrder::query()->with('logs.creator', 'customer', 'service')->find($this->selectedOrderId) : null;

        return view('livewire.services.service-orders', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'computedTotal' => $this->computedTotal,
            'branches' => BranchContext::accessibleBranches(),
            'customers' => Customer::query()->forActiveBranch()->where('is_active', true)->orderBy('full_name')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'wallets' => Wallet::query()->where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->orderBy('bank_name')->get(),
            'staffUsers' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
