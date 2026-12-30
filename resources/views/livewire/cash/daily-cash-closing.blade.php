<div>
    <div class="page-header">
        <div><h1 class="page-title">Daily Cash Closing</h1><p class="text-muted small mb-0">Denomination-wise physical cash count, variance check, and manager approval lock.</p></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="erp-card p-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-calculator me-2 text-primary"></i>Submit Cash Closing Count</h6>
                <div class="row g-2 mb-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Branch *</label><select wire:model.live="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Closing Date *</label><input type="date" wire:model.live="closing_date" class="form-control form-control-sm">@error('closing_date')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light"><tr><th>Denomination</th><th style="width:140px;">Count</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>
                            @foreach([500,200,100,50,20,10,5,2,1] as $d)
                            <tr>
                                <td class="fw-semibold">₹{{ $d }}</td>
                                <td><input type="number" min="0" wire:model.live="counts.{{ $d }}" class="form-control form-control-sm text-end tabular-nums"></td>
                                <td class="text-end tabular-nums">{{ \App\Support\Money::format(bcmul((string)$d, (string)max(0, (int)($counts[$d] ?? 0)), 2)) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mb-3"><label class="form-label small fw-semibold">Cashier Remarks</label><input wire:model="remarks" class="form-control form-control-sm" placeholder="Note any shortage/excess explanation..."></div>

                @can('cash.closing.submit')
                    <button wire:click="submitClosing" class="btn btn-erp w-100"><i class="bi bi-check2-circle me-1"></i>Submit Daily Cash Closing</button>
                @endcan
            </div>
        </div>

        <div class="col-lg-5">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-check me-2 text-primary"></i>Reconciliation Summary</h6>
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between p-2 bg-light rounded"><span>Opening Cash</span><strong class="tabular-nums">{{ \App\Support\Money::format($summary['opening']) }}</strong></div>
                    <div class="d-flex justify-content-between p-2 bg-success bg-opacity-10 rounded"><span>+ Today Inflow</span><strong class="tabular-nums text-success">{{ \App\Support\Money::format($summary['inflow']) }}</strong></div>
                    <div class="d-flex justify-content-between p-2 bg-danger bg-opacity-10 rounded"><span>− Today Outflow</span><strong class="tabular-nums text-danger">{{ \App\Support\Money::format($summary['outflow']) }}</strong></div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between p-2 bg-primary bg-opacity-10 rounded"><span class="fw-semibold">Expected Book Closing</span><strong class="tabular-nums text-primary fs-6">{{ \App\Support\Money::format($summary['closing']) }}</strong></div>
                    <div class="d-flex justify-content-between p-2 bg-light border rounded"><span class="fw-semibold">Physical Counted Cash</span><strong class="tabular-nums fs-6">{{ \App\Support\Money::format($physicalTotal) }}</strong></div>
                    <div class="d-flex justify-content-between p-3 rounded {{ \App\Support\Money::isZero($variance) ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                        <span class="fw-bold">Variance (Physical − Book)</span>
                        <strong class="tabular-nums fs-5">{{ \App\Support\Money::format($variance) }}</strong>
                    </div>
                </div>
                <div class="small text-muted mt-3">
                    <i class="bi bi-lock me-1"></i> Once a Manager approves a daily cash closing, no backdated cash entries can be posted for that branch and date.
                </div>
            </div>
        </div>
    </div>

    <div class="erp-card">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">Cash Closing History</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Closing No</th><th>Date</th><th>Branch</th><th class="text-end">Expected</th><th class="text-end">Physical</th><th class="text-end">Variance</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($closings as $cl)
                    <tr>
                        <td class="font-monospace small fw-semibold">{{ $cl->closing_no }}</td>
                        <td class="small">{{ $cl->closing_date->format('d M Y') }}</td>
                        <td class="small">{{ $cl->branch?->code }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($cl->expected_closing) }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($cl->physical_counted) }}</td>
                        <td class="text-end tabular-nums {{ \App\Support\Money::isZero($cl->variance) ? 'text-success' : 'text-danger fw-bold' }}">{{ \App\Support\Money::format($cl->variance) }}</td>
                        <td><span class="badge {{ $cl->status === 'approved' ? 'badge-soft-success' : ($cl->status === 'rejected' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper($cl->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('cash.closing.pdf', $cl) }}" class="btn btn-sm btn-outline-danger" title="PDF Sheet"><i class="bi bi-file-earmark-pdf"></i></a>
                            @if($cl->status === 'submitted')
                                @can('cash.closing.approve')<button wire:click="openReview({{ $cl->id }})" class="btn btn-sm btn-outline-primary">Review</button>@endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No closings recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $closings->links() }}</div>
    </div>

    @if($showReviewModal && $reviewClosing)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Review {{ $reviewClosing->closing_no }}</h6><button wire:click="$set('showReviewModal', false)" class="btn-close"></button></div>
            <div class="lw-modal-body">
                    @include('partials.modal-errors')
                <div class="small mb-2">Expected: <strong>{{ \App\Support\Money::format($reviewClosing->expected_closing) }}</strong> | Physical: <strong>{{ \App\Support\Money::format($reviewClosing->physical_counted) }}</strong></div>
                <div class="small mb-3">Variance: <strong class="{{ \App\Support\Money::isZero($reviewClosing->variance) ? 'text-success' : 'text-danger' }}">{{ \App\Support\Money::format($reviewClosing->variance) }}</strong></div>
                <label class="form-label small fw-semibold">Manager Notes</label>
                <textarea wire:model="managerNotes" rows="3" class="form-control form-control-sm"></textarea>
            </div>
            <div class="lw-modal-footer">
                <button wire:click="decideClosing('rejected')" class="btn btn-sm btn-outline-danger">Reject</button>
                <button wire:click="decideClosing('approved')" class="btn btn-sm btn-success">Approve &amp; Lock Date</button>
            </div>
        </div>
    </div>
    @endif
</div>
