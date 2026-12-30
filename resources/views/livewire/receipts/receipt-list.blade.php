<div>
    <div class="page-header">
        <div><h1 class="page-title">Receipts Register</h1><p class="text-muted small mb-0">Printable A4 &amp; 80mm thermal receipts with unique verification codes and reprint audit tracking.</p></div>
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:280px;" placeholder="Search receipt no, payer, verify code...">
        <select wire:model.live="typeFilter" class="form-select form-select-sm" style="max-width:200px;">
            <option value="">All Receipt Types</option>
            <option value="service_order">Service Order</option>
            <option value="aeps">AEPS Manual</option>
            <option value="loan_repayment">Loan Repayment</option>
            <option value="loan_disbursement">Loan Disbursement</option>
            <option value="finance_collection">Finance Collection</option>
            <option value="customer_payment">Customer Payment</option>
            <option value="income">Income</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Receipt No</th><th>Date</th><th>Payer</th><th>Type</th><th>Mode</th><th class="text-end">Amount</th><th>Verify Code</th><th>Prints</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($receipts as $r)
                    <tr>
                        <td class="font-monospace small fw-semibold">{{ $r->receipt_no }}</td>
                        <td class="small text-nowrap">{{ $r->receipt_date->format('d M Y') }}</td>
                        <td><div class="fw-semibold">{{ $r->payer_name }}</div><div class="small text-muted">{{ $r->branch?->code }}</div></td>
                        <td><span class="badge badge-soft-info">{{ strtoupper(str_replace('_', ' ', $r->receipt_type)) }}</span></td>
                        <td class="small">{{ strtoupper($r->payment_mode) }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($r->amount) }}</td>
                        <td class="font-monospace small">{{ $r->verification_code }}</td>
                        <td class="small text-center">{{ $r->print_count }}</td>
                        <td><span class="badge {{ $r->status === 'valid' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($r->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('receipts.print', ['receipt' => $r->id, 'format' => 'a4']) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Print A4">A4</a>
                            <a href="{{ route('receipts.print', ['receipt' => $r->id, 'format' => 'thermal']) }}" target="_blank" class="btn btn-sm btn-outline-dark py-0 px-2" title="80mm Thermal">80mm</a>
                            <a href="{{ route('receipts.pdf', ['receipt' => $r->id, 'format' => 'a4']) }}" class="btn btn-sm btn-outline-danger py-0 px-2" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No receipts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $receipts->links() }}</div>
    </div>
</div>
