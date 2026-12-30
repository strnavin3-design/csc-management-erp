<div>
    <div class="page-header">
        <div><h1 class="page-title">Bank Accounts</h1><p class="text-muted small mb-0">Dedicated GL asset accounts linked to each bank account.</p></div>
        @can('banking.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Bank Account</button>@endcan
    </div>

    <div class="row g-3">
        @foreach($accounts as $a)
        <div class="col-md-6 col-xl-4">
            <div class="erp-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="fw-bold">{{ $a->bank_name }}</div>
                        <div class="small text-muted">{{ $a->account_holder }} · {{ $a->branch?->code }}</div>
                    </div>
                    <span class="badge {{ $a->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($a->account_type) }}</span>
                </div>
                <div class="font-monospace small text-muted mb-3">A/C: {{ $a->masked_number }} @if($a->ifsc_code)| IFSC: {{ $a->ifsc_code }}@endif</div>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <div class="kpi-label">Live GL Balance</div>
                        <div class="fs-4 fw-bold text-success tabular-nums">{{ \App\Support\Money::format($balances[$a->id] ?? '0') }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('banking.transactions') }}" class="btn btn-sm btn-outline-secondary">Book</a>
                        @can('banking.manage')<button wire:click="openEdit({{ $a->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>@endcan
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Bank Account' : 'Add Bank Account' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-6"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Account Type *</label><select wire:model="account_type" class="form-select form-select-sm"><option value="current">Current</option><option value="savings">Savings</option><option value="od">Overdraft</option><option value="settlement">Settlement</option></select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Bank Name *</label><input wire:model="bank_name" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Account Holder *</label><input wire:model="account_holder" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Account Number *</label><input wire:model="account_number" class="form-control form-control-sm" {{ $editingId ? 'disabled' : '' }}></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">IFSC Code</label><input wire:model="ifsc_code" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Bank Branch</label><input wire:model="branch_name" class="form-control form-control-sm"></div>
                    @if(!$editingId)<div class="col-md-6"><label class="form-label small fw-semibold">Opening Balance (₹)</label><input type="number" step="0.01" wire:model="opening_balance" class="form-control form-control-sm"></div>@endif
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
