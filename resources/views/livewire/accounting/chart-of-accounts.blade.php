<div>
    <div class="page-header">
        <div><h1 class="page-title">Chart of Accounts</h1><p class="text-muted small mb-0">Double-entry general ledger accounts with real-time posted balances.</p></div>
        @can('accounting.journal')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add GL Account</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search code or account name...">
        <select wire:model.live="typeFilter" class="form-select form-select-sm" style="max-width:170px;">
            <option value="">All Types</option><option value="asset">Asset</option><option value="liability">Liability</option><option value="equity">Equity</option><option value="income">Income</option><option value="expense">Expense</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Account Name</th><th>Type</th><th>Subtype</th><th>Manual Journal</th><th class="text-end">Live Balance</th></tr></thead>
                <tbody>
                    @foreach($accounts as $a)
                    <tr>
                        <td class="font-monospace fw-semibold">{{ $a->code }}</td>
                        <td class="fw-semibold">{{ $a->name }} @if($a->is_system)<span class="badge badge-soft-secondary ms-1">SYS</span>@endif</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper($a->type) }}</span></td>
                        <td class="small text-muted">{{ $a->subtype ?? '-' }}</td>
                        <td class="small">{{ $a->allow_manual_journal ? 'Allowed' : 'System Only' }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($balances[$a->id] ?? '0') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Add GL Account</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body d-grid gap-2">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Code *</label><input wire:model="code" class="form-control form-control-sm">@error('code')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Name *</label><input wire:model="name" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Type *</label><select wire:model="type" class="form-select form-select-sm"><option value="asset">Asset</option><option value="liability">Liability</option><option value="equity">Equity</option><option value="income">Income</option><option value="expense">Expense</option></select></div>
                    <div><label class="form-label small fw-semibold">Subtype</label><input wire:model="subtype" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Description</label><textarea wire:model="description" rows="2" class="form-control form-control-sm"></textarea></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
