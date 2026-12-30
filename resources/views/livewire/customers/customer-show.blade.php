<div>
    <div class="page-header">
        <div>
            <a href="{{ route('customers.index') }}" class="small text-decoration-none text-muted"><i class="bi bi-arrow-left"></i> Back to Customers</a>
            <h1 class="page-title mt-1">{{ $c->full_name }} <span class="badge badge-soft-secondary fs-6 align-middle">{{ $c->customer_code }}</span></h1>
            <div class="small text-muted">{{ $c->phone }} · {{ $c->branch?->name }} · Aadhaar: {{ $c->aadhaar_last4 ? 'XXXX-XXXX-' . $c->aadhaar_last4 : 'N/A' }}</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('customers.ledger')
                <button wire:click="openPayment('receive')" class="btn btn-sm btn-success"><i class="bi bi-arrow-down-circle me-1"></i>Receive Payment</button>
                <button wire:click="openPayment('refund')" class="btn btn-sm btn-outline-warning"><i class="bi bi-arrow-up-circle me-1"></i>Refund / Advance</button>
                <a href="{{ route('customers.statement.pdf', $c) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Statement PDF</a>
            @endcan
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Ledger Balance</div><div class="kpi-value {{ \App\Support\Money::cmp($balance, '0') > 0 ? 'text-danger' : 'text-success' }}">{{ \App\Support\Money::format($balance) }}</div><div class="small text-muted">{{ \App\Support\Money::cmp($balance, '0') > 0 ? 'Receivable Due' : 'Clear / Advance' }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Service Orders</div><div class="kpi-value">{{ $c->serviceOrders->count() }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Loans</div><div class="kpi-value">{{ $c->loans->count() }}</div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">AEPS Entries</div><div class="kpi-value">{{ $c->aepsTransactions->count() }}</div></div></div>
    </div>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><button wire:click="$set('activeTab','ledger')" class="nav-link {{ $activeTab === 'ledger' ? 'active fw-semibold' : '' }}">Customer Ledger</button></li>
        <li class="nav-item"><button wire:click="$set('activeTab','orders')" class="nav-link {{ $activeTab === 'orders' ? 'active fw-semibold' : '' }}">Service Orders ({{ $c->serviceOrders->count() }})</button></li>
        <li class="nav-item"><button wire:click="$set('activeTab','loans')" class="nav-link {{ $activeTab === 'loans' ? 'active fw-semibold' : '' }}">Loans ({{ $c->loans->count() }})</button></li>
        <li class="nav-item"><button wire:click="$set('activeTab','docs')" class="nav-link {{ $activeTab === 'docs' ? 'active fw-semibold' : '' }}">Documents ({{ $c->documents->count() }})</button></li>
    </ul>

    @if($activeTab === 'ledger')
    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Ref No</th><th>Type</th><th>Description</th><th class="text-end">Debit (Dr)</th><th class="text-end">Credit (Cr)</th><th class="text-end">Running Bal</th></tr></thead>
                <tbody>
                    @forelse($c->ledgerEntries as $e)
                    <tr>
                        <td class="text-nowrap">{{ $e->entry_date->format('d M Y') }}</td>
                        <td class="font-monospace small">{{ $e->reference_no }}</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper(str_replace('_', ' ', $e->entry_type)) }}</span></td>
                        <td>{{ $e->description }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::isPositive($e->debit) ? \App\Support\Money::format($e->debit) : '-' }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::isPositive($e->credit) ? \App\Support\Money::format($e->credit) : '-' }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($e->running_balance) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No ledger activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @elseif($activeTab === 'orders')
    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Order No</th><th>Date</th><th>Service</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($c->serviceOrders as $o)
                    <tr>
                        <td class="font-monospace">{{ $o->order_no }}</td>
                        <td>{{ $o->order_date->format('d M Y') }}</td>
                        <td>{{ $o->service?->name }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($o->total_amount) }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::format($o->paid_amount) }}</td>
                        <td class="text-end tabular-nums text-danger">{{ \App\Support\Money::format($o->due_amount) }}</td>
                        <td><span class="badge badge-soft-info">{{ strtoupper($o->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No service orders.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @elseif($activeTab === 'loans')
    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Loan No</th><th>Product</th><th class="text-end">Principal</th><th class="text-end">EMI</th><th class="text-end">Outstanding</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($c->loans as $l)
                    <tr>
                        <td class="font-monospace">{{ $l->loan_no }}</td>
                        <td>{{ $l->product?->name }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($l->principal_amount) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($l->emi_amount) }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($l->outstanding_principal) }}</td>
                        <td><span class="badge badge-soft-primary">{{ strtoupper($l->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('loans.show', $l) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No loans recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="row g-3">
        <div class="col-md-5">
            <div class="erp-card p-3">
                <h6 class="fw-bold mb-3">Upload KYC / Supporting Document</h6>
                <div class="small text-muted mb-2">PDF/JPG/PNG up to 5MB. Do NOT upload biometric data.</div>
                <form wire:submit="uploadDocument" class="d-grid gap-2">
                    <select wire:model="docType" class="form-select form-select-sm">
                        <option value="address_proof">Address Proof (Masked)</option>
                        <option value="photo">Customer Photo</option>
                        <option value="pan_copy">PAN Copy</option>
                        <option value="income_cert">Income Certificate</option>
                        <option value="application_form">Signed Application Form</option>
                        <option value="other">Other</option>
                    </select>
                    <input wire:model="docTitle" placeholder="Document Title *" class="form-control form-control-sm">@error('docTitle')<div class="text-danger small">{{ $message }}</div>@enderror
                    <input type="file" wire:model="docFile" class="form-control form-control-sm">@error('docFile')<div class="text-danger small">{{ $message }}</div>@enderror
                    <button class="btn btn-erp btn-sm">Upload Securely</button>
                </form>
            </div>
        </div>
        <div class="col-md-7">
            <div class="erp-card">
                <div class="table-responsive">
                    <table class="table table-erp">
                        <thead><tr><th>Title</th><th>Type</th><th>Uploaded By</th><th></th></tr></thead>
                        <tbody>
                            @forelse($c->documents as $doc)
                            <tr>
                                <td class="fw-semibold">{{ $doc->title }}<div class="small text-muted">{{ $doc->original_name }}</div></td>
                                <td><span class="badge badge-soft-secondary">{{ strtoupper(str_replace('_', ' ', $doc->document_type)) }}</span></td>
                                <td class="small">{{ $doc->uploader?->name }}</td>
                                <td class="text-end"><a href="{{ route('customers.documents.download', $doc) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No documents uploaded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($showPaymentModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $payDirection === 'receive' ? 'Receive Customer Payment' : 'Refund / Pay Advance' }}</h6><button wire:click="$set('showPaymentModal', false)" class="btn-close"></button></div>
            <form wire:submit="postPayment">
                <div class="lw-modal-body d-grid gap-3">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="payDate" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Amount (₹) *</label><input type="number" step="0.01" wire:model="payAmount" class="form-control form-control-sm">@error('payAmount')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Payment Mode *</label><select wire:model.live="payMode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank Transfer</option></select></div>
                    @if($payMode === 'bank')
                    <div><label class="form-label small fw-semibold">Bank Account *</label><select wire:model="payBankId" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select></div>
                    @endif
                    <div><label class="form-label small fw-semibold">Description *</label><textarea wire:model="payDescription" rows="2" class="form-control form-control-sm"></textarea></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showPaymentModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp">Post Entry</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
