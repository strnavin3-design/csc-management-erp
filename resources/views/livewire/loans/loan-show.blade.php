<div>
    <div class="page-header">
        <div>
            <a href="{{ route('loans.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Loans</a>
            <h1 class="page-title mt-1">Loan {{ $l->loan_no }} — {{ $l->customer?->full_name }}</h1>
            <div class="small text-muted">{{ $l->product?->name }} · {{ $l->annual_interest_rate }}% {{ strtoupper($l->interest_type) }} · {{ $l->tenure_months }} months · {{ $l->branch?->name }}</div>
        </div>
        <span class="badge {{ $l->status === 'active' ? 'badge-soft-primary' : ($l->status === 'closed' ? 'badge-soft-success' : 'badge-soft-warning') }} fs-6 px-3 py-2">{{ strtoupper($l->status) }}</span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Principal</div><div class="kpi-value">{{ \App\Support\Money::format($l->principal_amount) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Monthly EMI</div><div class="kpi-value text-primary">{{ \App\Support\Money::format($l->emi_amount) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Principal Paid</div><div class="kpi-value text-success">{{ \App\Support\Money::format($l->principal_paid) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Outstanding Principal</div><div class="kpi-value text-danger">{{ \App\Support\Money::format($l->outstanding_principal) }}</div></div></div>
    </div>

    <div class="erp-card mb-4">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">EMI Amortization Schedule</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>#</th><th>Due Date</th><th class="text-end">Opening</th><th class="text-end">Principal</th><th class="text-end">Interest</th><th class="text-end">EMI</th><th class="text-end">Closing</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($l->schedules as $s)
                    <tr>
                        <td>{{ $s->installment_no }}</td>
                        <td class="text-nowrap small">{{ $s->due_date->format('d M Y') }}</td>
                        <td class="text-end tabular-nums small">{{ \App\Support\Money::format($s->opening_principal) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($s->principal_component) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($s->interest_component) }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($s->emi_amount) }}</td>
                        <td class="text-end tabular-nums small">{{ \App\Support\Money::format($s->closing_principal) }}</td>
                        <td><span class="badge {{ $s->status === 'paid' ? 'badge-soft-success' : ($s->status === 'overdue' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper($s->status) }}</span></td>
                        <td class="text-end">
                            @if($s->status !== 'paid' && $l->status === 'active')
                                @can('loans.collect')<button wire:click="openCollect({{ $s->id }})" class="btn btn-sm btn-success py-0 px-2">Collect EMI</button>@endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Schedule will be generated when the loan is disbursed.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="erp-card">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">Repayment History</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Receipt / Ref</th><th>Date</th><th class="text-end">Principal</th><th class="text-end">Interest</th><th class="text-end">Penalty</th><th class="text-end">Total</th><th>Mode</th><th>Collected By</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($l->repayments as $r)
                    <tr>
                        <td class="font-monospace small">{{ $r->repayment_no }}</td>
                        <td class="small">{{ $r->payment_date->format('d M Y') }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($r->principal_amount) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($r->interest_amount) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($r->penalty_amount) }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($r->total_amount) }}</td>
                        <td class="small">{{ strtoupper($r->payment_mode) }}</td>
                        <td class="small">{{ $r->collector?->name }}</td>
                        <td><span class="badge {{ $r->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($r->status) }}</span></td>
                        <td class="text-end">
                            @if($r->financialTransaction?->receipt)
                                <a href="{{ route('receipts.print', $r->financialTransaction->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No repayments collected yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showCollectModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Collect Loan EMI</h6><button wire:click="$set('showCollectModal', false)" class="btn-close"></button></div>
            <form wire:submit="collectPayment">
                <div class="lw-modal-body d-grid gap-2">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Payment Date *</label><input type="date" wire:model="payment_date" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Principal (₹)</label><input type="number" step="0.01" wire:model="principal_amount" class="form-control form-control-sm">@error('principal_amount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Interest (₹)</label><input type="number" step="0.01" wire:model="interest_amount" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Late Penalty (₹)</label><input type="number" step="0.01" wire:model="penalty_amount" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Mode</label><select wire:model.live="payment_mode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank Transfer</option></select></div>
                    @if($payment_mode === 'bank')
                    <div><label class="form-label small fw-semibold">Bank Account</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                    @endif
                    <div><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showCollectModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-success">Post Repayment</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
