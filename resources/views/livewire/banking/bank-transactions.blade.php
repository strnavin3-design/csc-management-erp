<div>
    <div class="page-header">
        <div><h1 class="page-title">Bank Book &amp; Reconciliation</h1><p class="text-muted small mb-0">Cash deposits, withdrawals, bank-to-bank transfers, bank charges, and statement reconciliation.</p></div>
        @can('banking.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>New Bank Entry</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:250px;" placeholder="Search ref, UTR, description...">
        <select wire:model.live="bankFilter" class="form-select form-select-sm" style="max-width:240px;">
            <option value="">All Bank Accounts</option>
            @foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref / UTR</th><th>Bank</th><th>Type</th><th>Description</th><th class="text-end">Amount</th><th>Reconciled</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($entries as $t)
                    <tr>
                        <td class="small text-nowrap">{{ $t->transaction_date->format('d M Y') }}</td>
                        <td><div class="font-monospace small">{{ $t->reference_no }}</div><div class="small text-muted">{{ $t->utr_cheque_no ?? '-' }}</div></td>
                        <td class="small fw-semibold">{{ $t->bankAccount?->bank_name }}</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper(str_replace('_', ' ', $t->type)) }}</span></td>
                        <td class="small">{{ $t->description }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($t->amount) }}</td>
                        <td>
                            @can('banking.reconcile')
                                <button wire:click="toggleReconcile({{ $t->id }})" class="btn btn-sm {{ $t->reconciled_at ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2">
                                    {{ $t->reconciled_at ? 'Reconciled' : 'Mark Recon' }}
                                </button>
                            @else
                                <span class="badge {{ $t->reconciled_at ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $t->reconciled_at ? 'Yes' : 'No' }}</span>
                            @endcan
                        </td>
                        <td><span class="badge {{ $t->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($t->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No bank transactions recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $entries->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Post Bank Transaction</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="postEntry">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-6"><label class="form-label small fw-semibold">Bank Account *</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Transaction Type *</label><select wire:model.live="type" class="form-select form-select-sm"><option value="deposit">Cash Deposit (Dr Bank / Cr Cash)</option><option value="withdrawal">Cash Withdrawal (Dr Cash / Cr Bank)</option><option value="transfer_out">Transfer to Another Bank</option><option value="charge">Bank Charge / Fee</option><option value="interest">Interest Received</option></select></div>
                    @if($type === 'transfer_out')
                    <div class="col-12"><label class="form-label small fw-semibold">Destination Bank *</label><select wire:model="target_bank_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select>@error('target_bank_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="transaction_date" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model="amount" class="form-control form-control-sm">@error('amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">UTR / Cheque No</label><input wire:model="utr_cheque_no" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Counterparty</label><input wire:model="counterparty" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Description *</label><input wire:model="description" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Post Entry</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
