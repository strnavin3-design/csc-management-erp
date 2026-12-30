<div>
    <div class="page-header">
        <div><h1 class="page-title">CSC Service Orders</h1><p class="text-muted small mb-0">Orders automatically post double-entry journals, deduct portal wallets, update customer ledgers, and generate receipts.</p></div>
        @can('orders.create')<button type="button" wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>New Service Order</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search order no, ACK ref, customer...">
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:170px;">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="submitted">Submitted</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
            <option value="refunded">Refunded</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Order No</th><th>Date</th><th>Customer</th><th>Service</th><th>Ack Ref</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($orders as $o)
                    <tr wire:key="ord-{{ $o->id }}">
                        <td><div class="font-monospace small fw-semibold">{{ $o->order_no }}</div><div class="small text-muted">{{ $o->branch?->code }}</div></td>
                        <td class="small text-nowrap">{{ $o->order_date->format('d M Y') }}</td>
                        <td><a href="{{ route('customers.show', $o->customer_id) }}" class="fw-semibold text-decoration-none">{{ $o->customer?->full_name }}</a></td>
                        <td class="small">{{ $o->service?->name }}</td>
                        <td class="font-monospace small">{{ $o->application_ref ?? '-' }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($o->total_amount) }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::format($o->paid_amount) }}</td>
                        <td class="text-end tabular-nums {{ \App\Support\Money::isPositive($o->due_amount) ? 'text-danger fw-semibold' : 'text-muted' }}">{{ \App\Support\Money::format($o->due_amount) }}</td>
                        <td><span class="badge {{ $o->status === 'completed' ? 'badge-soft-success' : ($o->status === 'cancelled' || $o->status === 'refunded' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper(str_replace('_', ' ', $o->status)) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($o->financialTransaction?->receipt)
                                <a href="{{ route('receipts.print', $o->financialTransaction->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print Receipt"><i class="bi bi-printer"></i></a>
                            @endif
                            @can('orders.manage')<button type="button" wire:click="openStatus({{ $o->id }})" class="btn btn-sm btn-outline-primary" title="Update Status & Timeline"><i class="bi bi-pencil-square"></i></button>@endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No service orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $orders->links() }}</div>
    </div>

    @if($showCreateModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-lg">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Create CSC Service Order</h6><button type="button" wire:click="$set('showCreateModal', false)" class="btn-close"></button></div>
            <form wire:submit="createOrder" novalidate>
                <div class="lw-modal-body row g-3">
                    @if($errors->any())
                        <div class="col-12">
                            <div class="alert alert-danger py-2 px-3 small mb-0">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 ps-3 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model.live="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select>@error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Order Date *</label><input type="date" wire:model="order_date" class="form-control form-control-sm @error('order_date') is-invalid @enderror">@error('order_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assign Operator</label><select wire:model="assigned_to" class="form-select form-select-sm">@foreach($staffUsers as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Customer *</label><select wire:model="customer_id" class="form-select form-select-sm @error('customer_id') is-invalid @enderror"><option value="">-- Select Customer --</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>@endforeach</select>@error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Service *</label><select wire:model.live="service_id" class="form-select form-select-sm @error('service_id') is-invalid @enderror"><option value="">-- Select Service --</option>@foreach($services as $s)<option value="{{ $s->id }}">{{ $s->name }} (₹{{ $s->govt_fee + $s->service_fee }})</option>@endforeach</select>@error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Govt Fee (₹)</label><input type="number" step="0.01" min="0" wire:model.live="govt_fee" class="form-control form-control-sm @error('govt_fee') is-invalid @enderror">@error('govt_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Service Fee (₹)</label><input type="number" step="0.01" min="0" wire:model.live="service_fee" class="form-control form-control-sm @error('service_fee') is-invalid @enderror">@error('service_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Discount (₹)</label><input type="number" step="0.01" min="0" wire:model.live="discount" class="form-control form-control-sm @error('discount') is-invalid @enderror">@error('discount')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Paid Now (₹)</label><input type="number" step="0.01" min="0" wire:model="paid_amount" class="form-control form-control-sm @error('paid_amount') is-invalid @enderror" {{ $payment_mode === 'credit' ? 'disabled' : '' }}>@error('paid_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

                    <div class="col-12">
                        <div class="bg-light border rounded px-3 py-2 small d-flex flex-wrap justify-content-between gap-2">
                            <span>Total Payable: <strong class="text-primary fs-6">{{ \App\Support\Money::format($computedTotal) }}</strong></span>
                            <span>Balance Due (Customer Ledger): <strong class="{{ \App\Support\Money::cmp($computedTotal, is_numeric($paid_amount) ? $paid_amount : '0') > 0 && $payment_mode !== 'cash' ? 'text-danger' : 'text-muted' }}">{{ \App\Support\Money::format(\App\Support\Money::sub($computedTotal, $payment_mode === 'credit' ? '0' : (is_numeric($paid_amount) ? $paid_amount : '0'))) }}</strong></span>
                        </div>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Payment Mode</label><select wire:model.live="payment_mode" class="form-select form-select-sm"><option value="cash">Cash</option><option value="bank">Bank Transfer</option><option value="mixed">Mixed (Partial)</option><option value="credit">Full Credit (Ledger Due)</option></select></div>
                    @if($payment_mode === 'bank')
                    <div class="col-md-4"><label class="form-label small fw-semibold">Bank Account *</label><select wire:model="bank_account_id" class="form-select form-select-sm @error('bank_account_id') is-invalid @enderror"><option value="">-- Select Bank --</option>@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ $b->masked_number }})</option>@endforeach</select>@error('bank_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    @endif
                    <div class="col-md-4"><label class="form-label small fw-semibold">Portal Wallet</label><select wire:model="wallet_id" class="form-select form-select-sm @error('wallet_id') is-invalid @enderror"><option value="">-- None --</option>@foreach($wallets as $w)<option value="{{ $w->id }}">{{ $w->name }} ({{ $w->wallet_code }})</option>@endforeach</select>@error('wallet_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Ack / Portal Ref</label><input wire:model="application_ref" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showCreateModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp" wire:loading.attr="disabled" wire:target="createOrder">
                        <span wire:loading.remove wire:target="createOrder">Create Order &amp; Post</span>
                        <span wire:loading wire:target="createOrder"><span class="spinner-border spinner-border-sm me-1"></span>Posting...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showStatusModal && $selectedOrder)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Order {{ $selectedOrder->order_no }} — Status &amp; Timeline</h6><button type="button" wire:click="$set('showStatusModal', false)" class="btn-close"></button></div>
            <div class="lw-modal-body">
                <form wire:submit="updateStatus" class="row g-2 mb-3" novalidate>
                    <div class="col-md-5"><label class="form-label small fw-semibold">Status</label><select wire:model="newStatus" class="form-select form-select-sm"><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="submitted">Submitted</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option><option value="refunded">Refunded</option></select></div>
                    <div class="col-md-7"><label class="form-label small fw-semibold">Ack / Application Ref</label><input wire:model="newAppRef" class="form-control form-control-sm"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Progress Note *</label><input wire:model="statusNote" class="form-control form-control-sm @error('statusNote') is-invalid @enderror">@error('statusNote')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12 text-end"><button type="submit" class="btn btn-sm btn-erp" wire:loading.attr="disabled" wire:target="updateStatus">Update Status</button></div>
                </form>
                <hr>
                <h6 class="small fw-bold text-muted text-uppercase">Timeline History</h6>
                <div class="d-grid gap-2">
                    @foreach($selectedOrder->logs as $log)
                    <div class="border rounded p-2 small bg-light">
                        <span class="badge badge-soft-info me-1">{{ strtoupper($log->status) }}</span>
                        <strong>{{ $log->creator?->name }}</strong> · <span class="text-muted">{{ $log->created_at?->format('d M Y, h:i A') }}</span>
                        <div class="mt-1">{{ $log->note }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
