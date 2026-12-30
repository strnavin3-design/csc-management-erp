<div>
    <div class="page-header">
        <div><h1 class="page-title">Finance Company Collections</h1><p class="text-muted small mb-0">Collect third-party NBFC/MFI EMIs and record settlement remittances cleanly through double-entry payables.</p></div>
        @can('finance.manage')
        <div class="d-flex gap-2">
            <button wire:click="openCreate('collection')" class="btn btn-sm btn-erp"><i class="bi bi-arrow-down-circle me-1"></i>Record Collection</button>
            <button wire:click="openCreate('remittance')" class="btn btn-sm btn-outline-danger"><i class="bi bi-send me-1"></i>Remit Settlement</button>
        </div>
        @endcan
    </div>

    <div class="row g-3 mb-3">
        @foreach($companies as $c)
        <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">{{ $c->name }} Payable</div><div class="kpi-value text-danger">{{ \App\Support\Money::format($payables[$c->id] ?? '0') }}</div><div class="small text-muted">Commission: {{ $c->commission_percent }}%</div></div></div>
        @endforeach
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:250px;" placeholder="Search ref, borrower, loan A/C...">
        <select wire:model.live="companyFilter" class="form-select form-select-sm" style="max-width:220px;"><option value="">All Companies</option>@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        <select wire:model.live="kindFilter" class="form-select form-select-sm" style="max-width:160px;"><option value="">All Kinds</option><option value="collection">Collections</option><option value="remittance">Remittances</option></select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref No</th><th>Company</th><th>Kind</th><th>Borrower / Loan A/C</th><th class="text-end">Amount</th><th class="text-end">Commission</th><th>Mode</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($items as $i)
                    <tr>
                        <td class="small text-nowrap">{{ $i->collection_date->format('d M Y') }}</td>
                        <td class="font-monospace small">{{ $i->collection_no }}</td>
                        <td class="small fw-semibold">{{ $i->company?->name }}</td>
                        <td><span class="badge {{ $i->entry_kind === 'collection' ? 'badge-soft-success' : 'badge-soft-warning' }}">{{ strtoupper($i->entry_kind) }}</span></td>
                        <td class="small">{{ $i->borrower_name ?? 'Settlement Payout' }}<div class="text-muted">{{ $i->loan_account_no ?? $i->reference_utr }}</div></td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($i->amount) }}</td>
                        <td class="text-end tabular-nums text-success small">{{ \App\Support\Money::format($i->commission_amount) }}</td>
                        <td class="small">{{ strtoupper($i->payment_mode) }}</td>
                        <td><span class="badge {{ $i->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($i->status) }}</span></td>
                        <td class="text-end">@if($i->financialTransaction?->receipt)<a href="{{ route('receipts.print', $i->financialTransaction->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $items->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $entry_kind === 'collection' ? 'Record Finance Co. Collection' : 'Remit Settlement to Finance Company' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Company *</label><select wire:model="finance_company_id" class="form-select form-select-sm">@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="collection_date" class="form-control form-control-sm"></div>
                    @if($entry_kind === 'collection')
                    <div class="col-md-6"><label class="form-label small fw-semibold">Borrower Name *</label><input wire:model="borrower_name" class="form-control form-control-sm">@error('borrower_name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Loan Account No *</label><input wire:model="loan_account_no" class="form-control form-control-sm">@error('loan_account_no')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model.live="amount" class="form-control form-control-sm">@error('amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    @if($entry_kind === 'collection')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Commission (₹)</label><input type="number" step="0.01" wire:model="commission_amount" class="form-control form-control-sm"></div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Payment Mode</label><select wire:model.live="payment_mode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank</option></select></div>
                    @if($payment_mode === 'bank')
                    <div class="col-md-6"><label class="form-label small fw-semibold">Bank Account</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">UTR / Reference</label><input wire:model="reference_utr" class="form-control form-control-sm"></div>
                    @endif
                    <div class="col-12"><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Post Entry</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
