<div>
    <div class="page-header">
        <div><h1 class="page-title">Loan Products</h1><p class="text-muted small mb-0">Configure flat and reducing-balance loan schemes for own customer lending.</p></div>
        @can('loans.approve')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Product</button>@endcan
    </div>

    <div class="row g-3">
        @foreach($products as $p)
        <div class="col-md-6 col-xl-4">
            <div class="erp-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div><div class="fw-bold">{{ $p->name }}</div><div class="font-monospace small text-muted">{{ $p->code }}</div></div>
                    <span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($p->interest_type) }}</span>
                </div>
                <p class="small text-muted mb-3">{{ $p->description }}</p>
                <div class="row g-2 small mb-3">
                    <div class="col-6"><span class="text-muted">Rate:</span> <strong>{{ $p->annual_interest_rate }}% p.a.</strong></div>
                    <div class="col-6"><span class="text-muted">Tenure:</span> <strong>{{ $p->default_tenure_months }} mos</strong></div>
                    <div class="col-6"><span class="text-muted">Proc. Fee:</span> <strong>{{ $p->processing_fee_percent }}%</strong></div>
                    <div class="col-6"><span class="text-muted">Late Fee:</span> <strong>{{ $p->late_fee_percent }}%</strong></div>
                    <div class="col-12"><span class="text-muted">Range:</span> <strong>{{ \App\Support\Money::format($p->min_amount) }} – {{ \App\Support\Money::format($p->max_amount) }}</strong></div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">{{ $p->loans_count }} loans</span>
                    @can('loans.approve')<button wire:click="openEdit({{ $p->id }})" class="btn btn-sm btn-outline-primary">Edit</button>@endcan
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Product' : 'New Loan Product' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Code *</label><input wire:model="code" class="form-control form-control-sm"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Product Name *</label><input wire:model="name" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Interest Type</label><select wire:model="interest_type" class="form-select form-select-sm"><option value="reducing">Reducing Balance</option><option value="flat">Flat Rate</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Annual Rate (%)</label><input type="number" step="0.01" wire:model="annual_interest_rate" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Default Tenure (mos)</label><input type="number" wire:model="default_tenure_months" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Proc. Fee (%)</label><input type="number" step="0.01" wire:model="processing_fee_percent" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Late Fee (%)</label><input type="number" step="0.01" wire:model="late_fee_percent" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Min Amount</label><input type="number" step="0.01" wire:model="min_amount" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Max Amount</label><input type="number" step="0.01" wire:model="max_amount" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea wire:model="description" rows="2" class="form-control form-control-sm"></textarea></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
