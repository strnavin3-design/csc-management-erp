<div>
    <div class="page-header">
        <div><h1 class="page-title">Customers &amp; KYC Register</h1><p class="text-muted small mb-0">Privacy-safe profiles storing only masked Aadhaar (last 4 digits). Never store biometrics, PINs, or OTPs.</p></div>
        @can('customers.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-person-plus me-1"></i>Register Customer</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:300px;" placeholder="Search name, phone, code, last 4...">
        <select wire:model.live="kycFilter" class="form-select form-select-sm" style="max-width:170px;">
            <option value="">All KYC Status</option>
            <option value="verified">Verified</option>
            <option value="pending">Pending</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Customer Name</th><th>Phone</th><th>Aadhaar (Last 4)</th><th>Branch</th><th>KYC</th><th class="text-center">Orders / Loans</th><th class="text-end">Ledger Bal</th><th></th></tr></thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td class="font-monospace small">{{ $c->customer_code }}</td>
                        <td>
                            <a href="{{ route('customers.show', $c) }}" class="fw-semibold text-decoration-none">{{ $c->full_name }}</a>
                            <div class="small text-muted">{{ $c->village_city }}</div>
                        </td>
                        <td class="small">{{ $c->phone }}</td>
                        <td class="font-monospace small">{{ $c->aadhaar_last4 ? 'XXXX-' . $c->aadhaar_last4 : '-' }}</td>
                        <td class="small">{{ $c->branch?->code }}</td>
                        <td><span class="badge {{ $c->kyc_status === 'verified' ? 'badge-soft-success' : ($c->kyc_status === 'rejected' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper($c->kyc_status) }}</span></td>
                        <td class="text-center small">{{ $c->service_orders_count }} / {{ $c->loans_count }}</td>
                        <td class="text-end tabular-nums fw-semibold {{ \App\Support\Money::cmp($balances[$c->id] ?? '0', '0') > 0 ? 'text-danger' : 'text-success' }}">
                            {{ \App\Support\Money::format($balances[$c->id] ?? '0') }}
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('customers.show', $c) }}" class="btn btn-sm btn-outline-secondary" title="Open Ledger"><i class="bi bi-journal-text"></i></a>
                            @can('customers.manage')<button wire:click="openEdit({{ $c->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>@endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $customers->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-lg">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Customer' : 'Register Customer' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-12"><div class="compliance-banner py-2"><i class="bi bi-shield-check me-1"></i>Enter <strong>last 4 digits of Aadhaar ONLY</strong>. Full 12-digit Aadhaar, biometrics, PINs &amp; OTPs are blocked.</div></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Full Name *</label><input wire:model="full_name" class="form-control form-control-sm">@error('full_name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Father / Guardian Name</label><input wire:model="guardian_name" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Phone *</label><input wire:model="phone" class="form-control form-control-sm">@error('phone')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Alt Phone</label><input wire:model="alt_phone" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Email</label><input wire:model="email" type="email" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Aadhaar Last 4 Digits</label><input wire:model="aadhaar_last4" maxlength="4" placeholder="e.g. 4821" class="form-control form-control-sm font-monospace">@error('aadhaar_last4')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">PAN (Masked)</label><input wire:model="pan_masked" placeholder="ABXXX1234K" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">DOB</label><input type="date" wire:model="date_of_birth" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">KYC Status</label><select wire:model="kyc_status" class="form-select form-select-sm"><option value="pending">Pending</option><option value="verified">Verified</option><option value="rejected">Rejected</option></select></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Address</label><input wire:model="address" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Occupation</label><input wire:model="occupation" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Village / City</label><input wire:model="village_city" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">District</label><input wire:model="district" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">State</label><input wire:model="state" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Pincode</label><input wire:model="pincode" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Notes</label><textarea wire:model="notes" rows="2" class="form-control form-control-sm"></textarea></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
