<div>
    <div class="page-header">
        <div><h1 class="page-title">Wallet Ledger</h1><p class="text-muted small mb-0">Track CSC Digital Seva, BBPS, and recharge wallets with live running balances and low-balance alerts.</p></div>
        @can('wallets.manage')<button wire:click="openCreateWallet" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Wallet</button>@endcan
    </div>

    <div class="row g-3 mb-4">
        @foreach($wallets as $w)
        @php $bal = $balances[$w->id] ?? '0.00'; $low = \App\Support\Money::cmp($bal, $w->low_balance_threshold) <= 0; @endphp
        <div class="col-md-6 col-xl-4">
            <div class="erp-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div>
                        <div class="fw-bold">{{ $w->name }}</div>
                        <div class="small text-muted">{{ $w->provider }} · {{ $w->wallet_code }} · {{ $w->branch?->code }}</div>
                    </div>
                    @if($low)<span class="badge badge-soft-danger">LOW</span>@else<span class="badge badge-soft-success">OK</span>@endif
                </div>
                <div class="fs-4 fw-bold tabular-nums my-2 {{ $low ? 'text-danger' : 'text-primary' }}">{{ \App\Support\Money::format($bal) }}</div>
                <div class="small text-muted mb-3">Alert threshold: {{ \App\Support\Money::format($w->low_balance_threshold) }}</div>
                <div class="d-flex flex-wrap gap-1">
                    <button wire:click="$set('selectedWalletId', {{ $w->id }})" class="btn btn-sm btn-outline-secondary">Filter Ledger</button>
                    @can('wallets.manage')
                        <button wire:click="openTxn({{ $w->id }}, 'topup')" class="btn btn-sm btn-success">Top-up</button>
                        <button wire:click="openTxn({{ $w->id }}, 'usage')" class="btn btn-sm btn-outline-danger">Usage</button>
                        <button wire:click="openTxn({{ $w->id }}, 'commission')" class="btn btn-sm btn-outline-info">Comm.</button>
                    @endcan
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="erp-card">
        <div class="erp-card-header">
            <h6 class="fw-bold mb-0">Immutable Wallet Ledger Entries</h6>
            @if($selectedWalletId)<button wire:click="$set('selectedWalletId', null)" class="btn btn-sm btn-outline-secondary">Show All Wallets</button>@endif
        </div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref</th><th>Wallet</th><th>Type</th><th>Description</th><th class="text-end">In (Dr)</th><th class="text-end">Out (Cr)</th><th class="text-end">Balance</th></tr></thead>
                <tbody>
                    @forelse($ledger as $e)
                    <tr>
                        <td class="small text-nowrap">{{ $e->entry_date->format('d M Y') }}</td>
                        <td class="font-monospace small">{{ $e->reference_no }}</td>
                        <td class="small fw-semibold">{{ $e->wallet?->wallet_code }}</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper($e->entry_type) }}</span></td>
                        <td class="small">{{ $e->description }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::isPositive($e->debit) ? \App\Support\Money::format($e->debit) : '-' }}</td>
                        <td class="text-end tabular-nums text-danger">{{ \App\Support\Money::isPositive($e->credit) ? \App\Support\Money::format($e->credit) : '-' }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($e->running_balance) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No wallet ledger entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $ledger->links() }}</div>
    </div>

    @if($showWalletModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Add Wallet</h6><button wire:click="$set('showWalletModal', false)" class="btn-close"></button></div>
            <form wire:submit="saveWallet">
                <div class="lw-modal-body d-grid gap-2">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div><label class="form-label small fw-semibold">Wallet Name *</label><input wire:model="name" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Provider *</label><input wire:model="provider" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Code *</label><input wire:model="wallet_code" class="form-control form-control-sm" placeholder="WL-HO-01">@error('wallet_code')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Low Alert Threshold (₹)</label><input type="number" step="0.01" wire:model="low_balance_threshold" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showWalletModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif

    @if($showTxnModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Wallet {{ ucfirst($txn_type) }}</h6><button wire:click="$set('showTxnModal', false)" class="btn-close"></button></div>
            <form wire:submit="postTxn">
                <div class="lw-modal-body d-grid gap-2">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="txn_date" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model="txn_amount" class="form-control form-control-sm">@error('txn_amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    @if($txn_type === 'topup')
                    <div><label class="form-label small fw-semibold">Funding Source</label><select wire:model.live="txn_mode" class="form-select form-select-sm"><option value="bank">Bank Account</option><option value="cash">Cash in Hand</option></select></div>
                    @if($txn_mode === 'bank')
                    <div><label class="form-label small fw-semibold">Bank Account</label><select wire:model="txn_bank_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select></div>
                    @endif
                    @endif
                    <div><label class="form-label small fw-semibold">Description *</label><textarea wire:model="txn_description" rows="2" class="form-control form-control-sm"></textarea></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showTxnModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Post Entry</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
