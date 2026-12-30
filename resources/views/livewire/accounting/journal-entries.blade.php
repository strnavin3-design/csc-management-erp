<div>
    <div class="page-header">
        <div><h1 class="page-title">Journal Entries (Immutable Ledger)</h1><p class="text-muted small mb-0">Every financial movement posts a balanced double-entry journal. Posted entries cannot be edited or deleted — only reversed.</p></div>
        @can('accounting.journal')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>New Manual Journal</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:280px;" placeholder="Search journal no, txn ref, narration...">
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:160px;">
            <option value="">All Status</option><option value="posted">Posted</option><option value="reversed">Reversed</option>
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Date</th><th>Journal / Ref</th><th>Branch</th><th>Narration</th><th class="text-end">Total Dr</th><th class="text-end">Total Cr</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($journals as $j)
                    <tr>
                        <td class="small text-nowrap">{{ $j->entry_date->format('d M Y') }}</td>
                        <td><div class="font-monospace small fw-semibold">{{ $j->entry_no }}</div><div class="small text-muted">{{ $j->financialTransaction?->reference_no }}</div></td>
                        <td class="small">{{ $j->branch?->code }}</td>
                        <td class="small">{{ $j->narration }}<div class="text-muted">By {{ $j->creator?->name }}</div></td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($j->total_debit) }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($j->total_credit) }}</td>
                        <td><span class="badge {{ $j->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($j->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <button wire:click="viewDetail({{ $j->id }})" class="btn btn-sm btn-outline-secondary" title="View Lines"><i class="bi bi-eye"></i></button>
                            @if($j->status === 'posted' && $j->financialTransaction?->transaction_type !== 'reversal')
                                @can('accounting.reverse')<button wire:click="openReverse({{ $j->financial_transaction_id }})" class="btn btn-sm btn-outline-danger" title="Reverse Transaction"><i class="bi bi-arrow-counterclockwise"></i></button>@endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No journal entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $journals->links() }}</div>
    </div>

    @if($showCreateModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-xl">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Post Manual Double-Entry Journal</h6><button wire:click="$set('showCreateModal', false)" class="btn-close"></button></div>
            <form wire:submit="postJournal">
                <div class="lw-modal-body">
                    @include('partials.modal-errors')
                    <div class="row g-3 mb-3">
                        <div class="col-md-3"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                        <div class="col-md-3"><label class="form-label small fw-semibold">Date *</label><input type="date" wire:model="entry_date" class="form-control form-control-sm"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Narration *</label><input wire:model="narration" class="form-control form-control-sm" placeholder="Reason for manual adjustment">@error('narration')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    </div>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light"><tr><th style="width:38%;">Account</th><th>Memo</th><th style="width:140px;">Debit (₹)</th><th style="width:140px;">Credit (₹)</th><th style="width:44px;"></th></tr></thead>
                        <tbody>
                            @foreach($lines as $idx => $line)
                            <tr>
                                <td><select wire:model="lines.{{ $idx }}.account_id" class="form-select form-select-sm"><option value="">-- Select Account --</option>@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }}</option>@endforeach</select></td>
                                <td><input wire:model="lines.{{ $idx }}.memo" class="form-control form-control-sm"></td>
                                <td><input type="number" step="0.01" wire:model.live="lines.{{ $idx }}.debit" class="form-control form-control-sm text-end"></td>
                                <td><input type="number" step="0.01" wire:model.live="lines.{{ $idx }}.credit" class="form-control form-control-sm text-end"></td>
                                <td><button type="button" wire:click="removeLine({{ $idx }})" class="btn btn-sm btn-outline-danger py-0"><i class="bi bi-x"></i></button></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="2"><button type="button" wire:click="addLine" class="btn btn-sm btn-outline-primary">+ Add Line</button></td>
                                <td class="text-end tabular-nums">{{ \App\Support\Money::format($draftDr) }}</td>
                                <td class="text-end tabular-nums">{{ \App\Support\Money::format($draftCr) }}</td>
                                <td>@if(\App\Support\Money::equals($draftDr, $draftCr) && \App\Support\Money::isPositive($draftDr))<i class="bi bi-check-circle-fill text-success"></i>@else<i class="bi bi-exclamation-circle-fill text-danger"></i>@endif</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showCreateModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Post Balanced Journal</button></div>
            </form>
        </div>
    </div>
    @endif

    @if($showDetailModal && $detailJournal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-lg">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Journal {{ $detailJournal->entry_no }}</h6><button wire:click="$set('showDetailModal', false)" class="btn-close"></button></div>
            <div class="lw-modal-body">
                    @include('partials.modal-errors')
                <p class="small mb-2"><strong>Date:</strong> {{ $detailJournal->entry_date->format('d M Y') }} | <strong>Ref:</strong> <code>{{ $detailJournal->financialTransaction?->reference_no }}</code> | <strong>Status:</strong> {{ strtoupper($detailJournal->status) }}</p>
                <p class="small text-muted">{{ $detailJournal->narration }}</p>
                <table class="table table-sm table-bordered">
                    <thead class="table-light"><tr><th>Account</th><th>Branch</th><th>Memo</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
                    <tbody>
                        @foreach($detailJournal->lines as $l)
                        <tr>
                            <td><strong>{{ $l->account?->code }}</strong> — {{ $l->account?->name }}</td>
                            <td class="small">{{ $l->branch?->code }}</td>
                            <td class="small">{{ $l->memo }}</td>
                            <td class="text-end tabular-nums">{{ \App\Support\Money::isPositive($l->debit) ? \App\Support\Money::format($l->debit) : '-' }}</td>
                            <td class="text-end tabular-nums">{{ \App\Support\Money::isPositive($l->credit) ? \App\Support\Money::format($l->credit) : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="fw-bold table-light"><td colspan="3">Totals</td><td class="text-end tabular-nums">{{ \App\Support\Money::format($detailJournal->total_debit) }}</td><td class="text-end tabular-nums">{{ \App\Support\Money::format($detailJournal->total_credit) }}</td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($showReverseModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0 text-danger">Reverse Transaction</h6><button wire:click="$set('showReverseModal', false)" class="btn-close"></button></div>
            <form wire:submit="confirmReverse">
                <div class="lw-modal-body">
                    @include('partials.modal-errors')
                    <p class="small text-muted">Creates an atomic mirror reversal entry across GL, customer ledger, wallet ledger, and marks the original reversed.</p>
                    <label class="form-label small fw-semibold">Reason *</label>
                    <textarea wire:model="reverseReason" rows="3" class="form-control form-control-sm"></textarea>
                    @error('reverseReason')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showReverseModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-danger">Post Reversal</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
