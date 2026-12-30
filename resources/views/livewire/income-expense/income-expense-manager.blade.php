<div>
    <div class="page-header">
        <div><h1 class="page-title">Income &amp; Expense Register</h1><p class="text-muted small mb-0">Operational income and expenses with manager approval workflow above configured threshold.</p></div>
        @can('income_expense.create')
        <div class="d-flex gap-2">
            <button wire:click="openCreate('income')" class="btn btn-sm btn-success"><i class="bi bi-plus-lg me-1"></i>Add Income</button>
            <button wire:click="openCreate('expense')" class="btn btn-sm btn-danger"><i class="bi bi-dash-lg me-1"></i>Add Expense</button>
        </div>
        @endcan
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Posted Income</div><div class="kpi-value text-success">{{ \App\Support\Money::format($totalIncome) }}</div></div></div>
        <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Posted Expenses</div><div class="kpi-value text-danger">{{ \App\Support\Money::format($totalExpense) }}</div></div></div>
        <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Net Operational</div><div class="kpi-value text-primary">{{ \App\Support\Money::format(\App\Support\Money::sub($totalIncome, $totalExpense)) }}</div></div></div>
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:250px;" placeholder="Search entry, party, description...">
        <select wire:model.live="typeFilter" class="form-select form-select-sm" style="max-width:150px;"><option value="">All Types</option><option value="income">Income</option><option value="expense">Expense</option></select>
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:170px;"><option value="">All Status</option><option value="pending_approval">Pending Approval</option><option value="posted">Posted</option><option value="rejected">Rejected</option><option value="reversed">Reversed</option></select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Entry No</th><th>Type</th><th>Category</th><th>Party / Desc</th><th>Mode</th><th class="text-end">Amount</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($entries as $e)
                    <tr>
                        <td class="small text-nowrap">{{ $e->entry_date->format('d M Y') }}</td>
                        <td class="font-monospace small">{{ $e->entry_no }}</td>
                        <td><span class="badge {{ $e->type === 'income' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($e->type) }}</span></td>
                        <td class="small fw-semibold">{{ $e->category?->name }}</td>
                        <td class="small"><div>{{ $e->description }}</div><div class="text-muted">{{ $e->party_name }} {{ $e->bill_reference ? '· Bill: ' . $e->bill_reference : '' }}</div></td>
                        <td class="small">{{ strtoupper($e->payment_mode) }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($e->amount) }}</td>
                        <td><span class="badge {{ $e->status === 'posted' ? 'badge-soft-success' : ($e->status === 'pending_approval' ? 'badge-soft-warning' : 'badge-soft-danger') }}">{{ strtoupper(str_replace('_', ' ', $e->status)) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($e->financialTransaction?->receipt)
                                <a href="{{ route('receipts.print', $e->financialTransaction->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                            @endif
                            @if($e->status === 'pending_approval')
                                @can('income_expense.approve')
                                    <button wire:click="approveEntry({{ $e->id }})" class="btn btn-sm btn-success py-0 px-2">Approve</button>
                                    <button wire:click="rejectEntry({{ $e->id }})" class="btn btn-sm btn-outline-danger py-0 px-2">Reject</button>
                                @endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No income or expense entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $entries->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Record {{ ucfirst($type) }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Type *</label><select wire:model.live="type" class="form-select form-select-sm"><option value="income">Income</option><option value="expense">Expense</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="entry_date" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Category *</label><select wire:model="category_id" class="form-select form-select-sm">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model="amount" class="form-control form-control-sm">@error('amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Payment Mode</label><select wire:model.live="payment_mode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank</option><option value="wallet">Wallet</option></select></div>
                    @if($payment_mode === 'bank')
                    <div class="col-md-8"><label class="form-label small fw-semibold">Bank Account *</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select></div>
                    @elseif($payment_mode === 'wallet')
                    <div class="col-md-8"><label class="form-label small fw-semibold">Wallet *</label><select wire:model="wallet_id" class="form-select form-select-sm">@foreach($wallets as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
                    @else
                    <div class="col-md-8"></div>
                    @endif
                    <div class="col-md-6"><label class="form-label small fw-semibold">Vendor / Payer</label><input wire:model="party_name" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Bill / Invoice Ref</label><input wire:model="bill_reference" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Description *</label><input wire:model="description" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Bill Attachment (PDF/Image)</label><input type="file" wire:model="attachment" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save Entry</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
