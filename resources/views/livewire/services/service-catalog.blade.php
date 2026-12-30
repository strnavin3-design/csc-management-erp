<div>
    <div class="page-header">
        <div><h1 class="page-title">CSC Service Catalog</h1><p class="text-muted small mb-0">Standard government fees, service charges, wallet flags, and turnaround SLAs.</p></div>
        @can('services.manage')<button type="button" wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Service</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search service or code...">
        <select wire:model.live="categoryFilter" class="form-select form-select-sm" style="max-width:220px;">
            <option value="">All Categories</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Service Name</th><th>Category</th><th class="text-end">Govt Fee</th><th class="text-end">Service Fee</th><th class="text-end">Total</th><th>Wallet</th><th>SLA</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($services as $s)
                    <tr wire:key="svc-{{ $s->id }}">
                        <td class="font-monospace small">{{ $s->code }}</td>
                        <td class="fw-semibold">{{ $s->name }}<div class="small text-muted">{{ $s->required_documents }}</div></td>
                        <td class="small">{{ $s->category?->name }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($s->govt_fee) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($s->service_fee) }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format(\App\Support\Money::add($s->govt_fee, $s->service_fee)) }}</td>
                        <td><span class="badge {{ $s->uses_wallet ? 'badge-soft-info' : 'badge-soft-secondary' }}">{{ $s->uses_wallet ? 'Yes' : 'No' }}</span></td>
                        <td class="small">{{ $s->turnaround_days }}d</td>
                        <td><span class="badge {{ $s->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $s->is_active ? 'Active' : 'Off' }}</span></td>
                        <td class="text-end">@can('services.manage')<button type="button" wire:click="openEdit({{ $s->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>@endcan</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No services found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $services->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Service' : 'Add Service' }}</h6><button type="button" wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save" novalidate>
                <div class="lw-modal-body row g-3">
                    @if($errors->any())
                        <div class="col-12">
                            <div class="alert alert-danger py-2 px-3 small mb-0">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 ps-3 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Code *</label><input wire:model="code" placeholder="e.g. PAN-NEW" class="form-control form-control-sm @error('code') is-invalid @enderror">@error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Service Name *</label><input wire:model="name" placeholder="e.g. New PAN Application" class="form-control form-control-sm @error('name') is-invalid @enderror">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Category *</label><select wire:model="service_category_id" class="form-select form-select-sm @error('service_category_id') is-invalid @enderror">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>@error('service_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Turnaround Days *</label><input type="number" min="1" wire:model="turnaround_days" class="form-control form-control-sm @error('turnaround_days') is-invalid @enderror">@error('turnaround_days')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Govt Fee (₹)</label><input type="number" step="0.01" min="0" wire:model="govt_fee" class="form-control form-control-sm @error('govt_fee') is-invalid @enderror">@error('govt_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">CSC Service Fee (₹)</label><input type="number" step="0.01" min="0" wire:model="service_fee" class="form-control form-control-sm @error('service_fee') is-invalid @enderror">@error('service_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label small fw-semibold">Required Documents</label><input wire:model="required_documents" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><div class="form-check"><input type="checkbox" wire:model="uses_wallet" class="form-check-input" id="swWal"><label class="form-check-label small" for="swWal">Deduct Govt Fee from Wallet</label></div></div>
                    <div class="col-md-6"><div class="form-check"><input type="checkbox" wire:model="is_active" class="form-check-input" id="swAct"><label class="form-check-label small" for="swAct">Active</label></div></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Save Service</span>
                        <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
