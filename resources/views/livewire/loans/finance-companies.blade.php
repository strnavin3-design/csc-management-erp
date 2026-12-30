<div>
    <div class="page-header">
        <div><h1 class="page-title">Partner Finance Companies</h1><p class="text-muted small mb-0">NBFC / MFI partners with dedicated payable GL liability accounts.</p></div>
        @can('finance.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Company</button>@endcan
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Company Name</th><th>Contact</th><th>GL Account</th><th class="text-end">Commission</th><th class="text-end">Pending Payable</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($companies as $c)
                    <tr>
                        <td class="font-monospace small">{{ $c->code }}</td>
                        <td class="fw-semibold">{{ $c->name }}</td>
                        <td class="small">{{ $c->contact_person }}<div class="text-muted">{{ $c->phone }}</div></td>
                        <td class="font-monospace small">{{ $c->payableAccount?->code }}</td>
                        <td class="text-end tabular-nums">{{ $c->commission_percent }}%</td>
                        <td class="text-end tabular-nums fw-bold text-danger">{{ \App\Support\Money::format($payables[$c->id] ?? '0') }}</td>
                        <td><span class="badge {{ $c->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $c->is_active ? 'Active' : 'Off' }}</span></td>
                        <td class="text-end">@can('finance.manage')<button wire:click="openEdit({{ $c->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>@endcan</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Company' : 'Add Finance Company' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Code *</label><input wire:model="code" class="form-control form-control-sm"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Company Name *</label><input wire:model="name" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Contact Person</label><input wire:model="contact_person" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Phone</label><input wire:model="phone" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Commission (%)</label><input type="number" step="0.01" wire:model="commission_percent" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Email</label><input wire:model="email" type="email" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Address</label><input wire:model="address" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
