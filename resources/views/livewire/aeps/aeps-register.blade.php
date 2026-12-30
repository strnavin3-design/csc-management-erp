<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">AEPS Manual Transaction Register</h1>
            <p class="text-muted small mb-0">Double-entry manual accounting register for AEPS entries completed on your authorized banking portal.</p>
        </div>
        @can('aeps.create')<button type="button" wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>Record AEPS Entry</button>@endcan
    </div>

    <div class="compliance-banner mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><strong>MANUAL RECORD-KEEPING ONLY — NOT LIVE BANKING EXECUTION.</strong> Do NOT store Aadhaar biometrics, fingerprints, iris scans, PINs, OTPs, or full 12-digit Aadhaar numbers. Only the <strong>last 4 digits</strong> are permitted.</div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Today Entries</div><div class="kpi-value">{{ $todayStats->cnt ?? 0 }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Today Withdrawals</div><div class="kpi-value text-primary">{{ \App\Support\Money::format($todayStats->wd ?? 0) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Today Deposits</div><div class="kpi-value text-success">{{ \App\Support\Money::format($todayStats->dp ?? 0) }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Today Fee &amp; Comm.</div><div class="kpi-value" style="color:#0d9488;">{{ \App\Support\Money::format($todayStats->inc ?? 0) }}</div></div></div>
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:290px;" placeholder="Search ref, RRN, customer, bank...">
        <select wire:model.live="typeFilter" class="form-select form-select-sm" style="max-width:170px;">
            <option value="">All Types</option>
            <option value="withdrawal">Withdrawal</option>
            <option value="deposit">Deposit</option>
            <option value="balance_inquiry">Balance Inquiry</option>
            <option value="mini_statement">Mini Statement</option>
        </select>
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:150px;">
            <option value="">All Status</option>
            <option value="recorded">Recorded</option>
            <option value="settled">Settled</option>
            <option value="reversed">Reversed</option>
        </select>
        <input type="date" wire:model.live="dateFilter" class="form-control form-control-sm" style="max-width:160px;">
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref / RRN</th><th>Customer</th><th>Aadhaar</th><th>Bank</th><th>Type</th><th class="text-end">Amount</th><th class="text-end">Fee+Comm</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($entries as $a)
                    <tr wire:key="aeps-{{ $a->id }}">
                        <td class="text-nowrap small">{{ $a->transaction_date->format('d M Y') }}</td>
                        <td><div class="font-monospace small fw-semibold">{{ $a->reference_no }}</div><div class="small text-muted">RRN: {{ $a->rrn_utr }}</div></td>
                        <td><div class="fw-semibold">{{ $a->customer_name }}</div><div class="small text-muted">{{ $a->branch?->code }} · {{ $a->operator?->name }}</div></td>
                        <td class="font-monospace small">XXXX-{{ $a->aadhaar_last4 }}</td>
                        <td class="small">{{ $a->bank_name }}</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper(str_replace('_', ' ', $a->transaction_type)) }}</span></td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($a->amount) }}</td>
                        <td class="text-end tabular-nums text-success small">{{ \App\Support\Money::format(\App\Support\Money::add($a->customer_fee, $a->commission_earned)) }}</td>
                        <td><span class="badge {{ $a->status === 'settled' ? 'badge-soft-success' : ($a->status === 'reversed' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper($a->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($a->financialTransaction?->receipt)
                                <a href="{{ route('receipts.print', $a->financialTransaction->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print Receipt"><i class="bi bi-printer"></i></a>
                            @endif
                            @if($a->status === 'recorded')
                                @can('aeps.settle')<button type="button" wire:click="markSettled({{ $a->id }})" class="btn btn-sm btn-outline-success" title="Mark Settled"><i class="bi bi-check2"></i></button>@endcan
                                @can('accounting.reverse')<button type="button" wire:click="openReverse({{ $a->id }})" class="btn btn-sm btn-outline-danger" title="Reverse"><i class="bi bi-arrow-counterclockwise"></i></button>@endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No AEPS manual entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $entries->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-lg">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Record Manual AEPS Transaction</h6><button type="button" wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save" novalidate>
                <div class="lw-modal-body row g-3">
                    <div class="col-12"><div class="compliance-banner py-2">Manual log only. Enter RRN/UTR from your bank portal and <strong>last 4 digits of Aadhaar only</strong>. Never enter biometrics, PIN, or OTP.</div></div>
                    @if($errors->any())
                        <div class="col-12">
                            <div class="alert alert-danger py-2 px-3 small mb-0">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 ps-3 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select>@error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Transaction Date *</label><input type="date" wire:model="transaction_date" class="form-control form-control-sm @error('transaction_date') is-invalid @enderror">@error('transaction_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Link Customer (Optional)</label><select wire:model.live="customer_id" class="form-select form-select-sm"><option value="">-- Walk-in --</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>@endforeach</select></div>
                    <div class="col-md-5"><label class="form-label small fw-semibold">Customer Name *</label><input wire:model="customer_name" class="form-control form-control-sm @error('customer_name') is-invalid @enderror">@error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Phone</label><input wire:model="customer_phone" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Aadhaar Last 4 *</label><input wire:model="aadhaar_last4" maxlength="4" placeholder="4821" class="form-control form-control-sm font-monospace @error('aadhaar_last4') is-invalid @enderror">@error('aadhaar_last4')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Bank Name *</label><input wire:model="bank_name" placeholder="State Bank of India" class="form-control form-control-sm @error('bank_name') is-invalid @enderror">@error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Type *</label><select wire:model.live="transaction_type" class="form-select form-select-sm"><option value="withdrawal">Cash Withdrawal</option><option value="deposit">Cash Deposit</option><option value="balance_inquiry">Balance Inquiry</option><option value="mini_statement">Mini Statement</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">RRN / UTR Reference *</label><input wire:model="rrn_utr" placeholder="Unique bank ref" class="form-control form-control-sm font-monospace @error('rrn_utr') is-invalid @enderror">@error('rrn_utr')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Amount (₹)</label><input type="number" step="0.01" min="0" wire:model.live="amount" class="form-control form-control-sm @error('amount') is-invalid @enderror">@error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer Fee (₹)</label><input type="number" step="0.01" min="0" wire:model.live="customer_fee" class="form-control form-control-sm @error('customer_fee') is-invalid @enderror">@error('customer_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Portal Commission (₹)</label><input type="number" step="0.01" min="0" wire:model.live="commission_earned" class="form-control form-control-sm @error('commission_earned') is-invalid @enderror">@error('commission_earned')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12">
                        <div class="bg-light border rounded px-3 py-2 small d-flex flex-wrap justify-content-between gap-2">
                            <span>Cash Impact: <strong>{{ $transaction_type === 'withdrawal' ? 'Pay out ' . \App\Support\Money::format(is_numeric($amount) ? $amount : 0) : ($transaction_type === 'deposit' ? 'Receive ' . \App\Support\Money::format(is_numeric($amount) ? $amount : 0) : 'Fee only') }}</strong></span>
                            <span>Total Earned (Fee + Comm): <strong class="text-success">{{ \App\Support\Money::format(\App\Support\Money::add(is_numeric($customer_fee) ? $customer_fee : 0, is_numeric($commission_earned) ? $commission_earned : 0)) }}</strong></span>
                        </div>
                    </div>
                    <div class="col-12"><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Post Manual Entry</span>
                        <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>Posting...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showReverseModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0 text-danger">Reverse AEPS Entry</h6><button type="button" wire:click="$set('showReverseModal', false)" class="btn-close"></button></div>
            <form wire:submit="confirmReverse" novalidate>
                <div class="lw-modal-body">
                    <p class="small text-muted">This posts a balanced mirror reversal journal entry without deleting audit history.</p>
                    <label class="form-label small fw-semibold">Reversal Reason *</label>
                    <textarea wire:model="reverseReason" rows="3" class="form-control form-control-sm @error('reverseReason') is-invalid @enderror"></textarea>
                    @error('reverseReason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showReverseModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger" wire:loading.attr="disabled" wire:target="confirmReverse">Confirm Reversal</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
