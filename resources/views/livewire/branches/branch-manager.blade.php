<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Branch Management</h1>
            <p class="text-muted small mb-0">Multi-branch centers with live cash balances and staff counts.</p>
        </div>
        @can('branches.manage')
            <button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Branch</button>
        @endcan
    </div>

    <div class="erp-card mb-3 p-3">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:320px;" placeholder="Search branch name, code, city...">
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead>
                    <tr><th>Code</th><th>Branch Name</th><th>CSC ID</th><th>Location</th><th>Phone</th><th class="text-center">Users</th><th class="text-center">Customers</th><th class="text-end">Cash in Hand</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($branches as $b)
                    <tr>
                        <td class="font-monospace fw-semibold">{{ $b->code }} @if($b->is_head_office)<span class="badge badge-soft-primary ms-1">HQ</span>@endif</td>
                        <td class="fw-semibold">{{ $b->name }}</td>
                        <td class="small">{{ $b->csc_id ?? '-' }}</td>
                        <td class="small">{{ $b->city }}{{ $b->state ? ', ' . $b->state : '' }}</td>
                        <td class="small">{{ $b->phone ?? '-' }}</td>
                        <td class="text-center">{{ $b->users_count }}</td>
                        <td class="text-center">{{ $b->customers_count }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($cashBalances[$b->id] ?? '0') }}</td>
                        <td><span class="badge {{ $b->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $b->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            @can('branches.manage')
                                <button wire:click="openEdit({{ $b->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No branches found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $branches->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header">
                <h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Branch' : 'Add New Branch' }}</h6>
                <button wire:click="$set('showModal', false)" class="btn-close"></button>
            </div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch Code *</label><input wire:model="code" class="form-control form-control-sm">@error('code')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Branch Name *</label><input wire:model="name" class="form-control form-control-sm">@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">CSC ID</label><input wire:model="csc_id" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">GSTIN</label><input wire:model="gstin" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Phone</label><input wire:model="phone" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input wire:model="email" type="email" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Address</label><input wire:model="address" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">City</label><input wire:model="city" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">State</label><input wire:model="state" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Pincode</label><input wire:model="pincode" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><div class="form-check"><input type="checkbox" wire:model="is_head_office" class="form-check-input" id="chkHo"><label class="form-check-label small" for="chkHo">Head Office</label></div></div>
                    <div class="col-md-6"><div class="form-check"><input type="checkbox" wire:model="is_active" class="form-check-input" id="chkAct"><label class="form-check-label small" for="chkAct">Active</label></div></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp">Save Branch</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
