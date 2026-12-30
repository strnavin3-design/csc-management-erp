<div>
    <div class="page-header">
        <div><h1 class="page-title">Cash Book &amp; Branch Transfers</h1><p class="text-muted small mb-0">GL-backed Cash in Hand (Account 1010) movement log and inter-branch cash transfers.</p></div>
        @can('cash.manage')<button wire:click="openTransfer" class="btn btn-erp btn-sm"><i class="bi bi-arrow-left-right me-1"></i>Branch Cash Transfer</button>@endcan
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Live Cash in Hand</div><div class="kpi-value text-primary">{{ \App\Support\Money::format($currentCash) }}</div></div></div>
        @if($todaySummary)
        <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Today Opening</div><div class="kpi-value">{{ \App\Support\Money::format($todaySummary['opening']) }}</div></div></div>
        <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Today Inflow (Dr)</div><div class="kpi-value text-success">{{ \App\Support\Money::format($todaySummary['inflow']) }}</div></div></div>
        <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Today Outflow (Cr)</div><div class="kpi-value text-danger">{{ \App\Support\Money::format($todaySummary['outflow']) }}</div></div></div>
        @endif
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2 align-items-center">
        <span class="small text-muted fw-semibold">Filter Dates:</span>
        <input type="date" wire:model.live="fromDate" class="form-control form-control-sm" style="max-width:160px;">
        <span class="small text-muted">to</span>
        <input type="date" wire:model.live="toDate" class="form-control form-control-sm" style="max-width:160px;">
        <a href="{{ route('cash.closing') }}" class="btn btn-sm btn-outline-primary ms-auto"><i class="bi bi-safe2 me-1"></i>Go to Daily Cash Closing</a>
    </div>

    <div class="erp-card mb-3">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">Cash Ledger Movements</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref / Journal</th><th>Branch</th><th>Particulars</th><th class="text-end">Inflow (Dr)</th><th class="text-end">Outflow (Cr)</th></tr></thead>
                <tbody>
                    @forelse($lines as $l)
                    <tr>
                        <td class="text-nowrap small">{{ $l->journalEntry?->entry_date?->format('d M Y') }}</td>
                        <td><div class="font-monospace small">{{ $l->journalEntry?->financialTransaction?->reference_no }}</div><div class="small text-muted">{{ $l->journalEntry?->entry_no }}</div></td>
                        <td class="small">{{ $l->branch?->code }}</td>
                        <td class="small">{{ $l->memo ?: $l->journalEntry?->narration }}</td>
                        <td class="text-end tabular-nums text-success fw-semibold">{{ \App\Support\Money::isPositive($l->debit) ? \App\Support\Money::format($l->debit) : '-' }}</td>
                        <td class="text-end tabular-nums text-danger fw-semibold">{{ \App\Support\Money::isPositive($l->credit) ? \App\Support\Money::format($l->credit) : '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No cash transactions in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $lines->links() }}</div>
    </div>

    @if($transfers->count())
    <div class="erp-card">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">Recent Branch-to-Branch Cash Transfers</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Transfer No</th><th>Date</th><th>From</th><th>To</th><th>Carrier</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($transfers as $tr)
                    <tr>
                        <td class="font-monospace small">{{ $tr->transfer_no }}</td>
                        <td class="small">{{ $tr->transfer_date->format('d M Y') }}</td>
                        <td>{{ $tr->fromBranch?->code }}</td>
                        <td>{{ $tr->toBranch?->code }}</td>
                        <td class="small">{{ $tr->handed_over_to ?? '-' }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($tr->amount) }}</td>
                        <td><span class="badge {{ $tr->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($tr->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($showTransferModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Branch Cash Transfer</h6><button wire:click="$set('showTransferModal', false)" class="btn-close"></button></div>
            <form wire:submit="postTransfer">
                <div class="lw-modal-body d-grid gap-3">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">From Branch *</label><select wire:model="from_branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div><label class="form-label small fw-semibold">To Branch *</label><select wire:model="to_branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select>@error('to_branch_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="transfer_date" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model="amount" class="form-control form-control-sm">@error('amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Handed Over To / Carrier</label><input wire:model="handed_over_to" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showTransferModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Post Transfer</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
