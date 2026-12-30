<div>
    <div class="page-header">
        <div><h1 class="page-title">Own Customer Loans</h1><p class="text-muted small mb-0">Full loan lifecycle: application, live EMI preview, disbursement journal, schedule &amp; recovery.</p></div>
        @can('loans.create')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>New Loan Application</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search loan no or customer...">
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:160px;">
            <option value="">All Status</option><option value="pending">Pending</option><option value="active">Active</option><option value="closed">Closed</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Loan No</th><th>Customer</th><th>Product</th><th class="text-end">Principal</th><th class="text-end">EMI</th><th class="text-end">Paid</th><th class="text-end">Outstanding</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($loans as $l)
                    <tr>
                        <td><div class="font-monospace small fw-semibold">{{ $l->loan_no }}</div><div class="small text-muted">{{ $l->branch?->code }}</div></td>
                        <td><a href="{{ route('customers.show', $l->customer_id) }}" class="fw-semibold text-decoration-none">{{ $l->customer?->full_name }}</a></td>
                        <td class="small">{{ $l->product?->name }} ({{ $l->annual_interest_rate }}%)</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($l->principal_amount) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($l->emi_amount) }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::format($l->principal_paid) }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($l->outstanding_principal) }}</td>
                        <td><span class="badge {{ $l->status === 'active' ? 'badge-soft-primary' : ($l->status === 'closed' ? 'badge-soft-success' : 'badge-soft-warning') }}">{{ strtoupper($l->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($l->status === 'pending')
                                @can('loans.approve')<button wire:click="disburseLoan({{ $l->id }})" wire:confirm="Disburse this loan and post accounting entries?" class="btn btn-sm btn-success py-0 px-2">Disburse</button>@endcan
                            @endif
                            <a href="{{ route('loans.show', $l) }}" class="btn btn-sm btn-outline-primary">Open</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No loans found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $loans->links() }}</div>
    </div>

    @if($showCreateModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-lg">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">New Loan Application</h6><button wire:click="$set('showCreateModal', false)" class="btn-close"></button></div>
            <form wire:submit="createLoan">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer *</label><select wire:model="customer_id" class="form-select form-select-sm"><option value="">-- Select --</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>@endforeach</select>@error('customer_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Loan Product *</label><select wire:model.live="loan_product_id" class="form-select form-select-sm">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ $p->annual_interest_rate }}% {{ $p->interest_type }})</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Principal (₹) *</label><input type="number" step="0.01" wire:model.live="principal_amount" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Tenure (Mos) *</label><input type="number" wire:model.live="tenure_months" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">App Date</label><input type="date" wire:model="application_date" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">First EMI Date</label><input type="date" wire:model="first_emi_date" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Disbursement Mode</label><select wire:model.live="disbursement_mode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank Transfer</option></select></div>
                    @if($disbursement_mode === 'bank')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Bank Account</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Guarantor Name</label><input wire:model="guarantor_name" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Guarantor Phone</label><input wire:model="guarantor_phone" class="form-control form-control-sm"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Purpose</label><input wire:model="purpose" class="form-control form-control-sm"></div>

                    @if($preview)
                    <div class="col-12">
                        <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded p-3 d-flex flex-wrap justify-content-between gap-3 small">
                            <div>Monthly EMI: <strong class="fs-6 text-primary">{{ \App\Support\Money::format($preview['emi_amount']) }}</strong></div>
                            <div>Total Interest: <strong>{{ \App\Support\Money::format($preview['total_interest']) }}</strong></div>
                            <div>Total Payable: <strong>{{ \App\Support\Money::format($preview['total_payable']) }}</strong></div>
                            <div>Processing Fee: <strong>{{ \App\Support\Money::format($preview['processing_fee']) }}</strong></div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showCreateModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Submit Application</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
