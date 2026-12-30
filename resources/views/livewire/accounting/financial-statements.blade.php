<div>
    <div class="page-header">
        <div><h1 class="page-title">Financial Statements</h1><p class="text-muted small mb-0">Real-time Trial Balance, Profit &amp; Loss, and Balance Sheet compiled directly from posted journals.</p></div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.pdf', ['type' => $tab === 'pnl' ? 'profit_loss' : $tab, 'from' => $fromDate, 'to' => $toDate, 'branch_id' => $branchId ?? 'all']) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
            <a href="{{ route('reports.excel', ['type' => $tab === 'pnl' ? 'profit_loss' : $tab, 'from' => $fromDate, 'to' => $toDate, 'branch_id' => $branchId ?? 'all']) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        </div>
    </div>

    <div class="erp-card p-3 mb-3 d-flex flex-wrap gap-3 align-items-center justify-content-between">
        <ul class="nav nav-pills nav-sm">
            <li class="nav-item"><button wire:click="$set('tab','trial_balance')" class="nav-link py-1 {{ $tab === 'trial_balance' ? 'active' : '' }}">Trial Balance</button></li>
            <li class="nav-item"><button wire:click="$set('tab','pnl')" class="nav-link py-1 {{ $tab === 'pnl' ? 'active' : '' }}">Profit &amp; Loss</button></li>
            <li class="nav-item"><button wire:click="$set('tab','balance_sheet')" class="nav-link py-1 {{ $tab === 'balance_sheet' ? 'active' : '' }}">Balance Sheet</button></li>
        </ul>
        <div class="d-flex gap-2 align-items-center">
            @if($tab === 'pnl')<input type="date" wire:model.live="fromDate" class="form-control form-control-sm">@endif
            <span class="small text-muted text-nowrap">{{ $tab === 'pnl' ? 'to' : 'As of:' }}</span>
            <input type="date" wire:model.live="toDate" class="form-control form-control-sm">
        </div>
    </div>

    @if($tab === 'trial_balance')
    <div class="erp-card">
        <div class="erp-card-header">
            <h6 class="fw-bold mb-0">Trial Balance (As of {{ $toDate }})</h6>
            <span class="badge {{ $tb['is_balanced'] ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $tb['is_balanced'] ? 'BALANCED (Dr = Cr)' : 'OUT OF BALANCE' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Account Name</th><th>Type</th><th class="text-end">Debit (₹)</th><th class="text-end">Credit (₹)</th></tr></thead>
                <tbody>
                    @foreach($tb['rows'] as $r)
                    <tr>
                        <td class="font-monospace">{{ $r['code'] }}</td>
                        <td class="fw-semibold">{{ $r['name'] }}</td>
                        <td><span class="badge badge-soft-secondary">{{ strtoupper($r['type']) }}</span></td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::isPositive($r['debit']) ? \App\Support\Money::format($r['debit']) : '-' }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::isPositive($r['credit']) ? \App\Support\Money::format($r['credit']) : '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="3">Grand Totals</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($tb['total_debit']) }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($tb['total_credit']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @elseif($tab === 'pnl')
    <div class="row g-3">
        <div class="col-md-6">
            <div class="erp-card h-100">
                <div class="erp-card-header"><h6 class="fw-bold mb-0 text-success">Income</h6><strong>{{ \App\Support\Money::format($pnl['total_income']) }}</strong></div>
                <table class="table table-erp"><tbody>@forelse($pnl['incomes'] as $r)<tr><td class="font-monospace small">{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($r['amount']) }}</td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-3">No income.</td></tr>@endforelse</tbody></table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="erp-card h-100">
                <div class="erp-card-header"><h6 class="fw-bold mb-0 text-danger">Expenses</h6><strong>{{ \App\Support\Money::format($pnl['total_expense']) }}</strong></div>
                <table class="table table-erp"><tbody>@forelse($pnl['expenses'] as $r)<tr><td class="font-monospace small">{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($r['amount']) }}</td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-3">No expenses.</td></tr>@endforelse</tbody></table>
            </div>
        </div>
        <div class="col-12">
            <div class="erp-card p-3 d-flex justify-content-between align-items-center bg-light">
                <h5 class="fw-bold mb-0">Net Profit / (Loss)</h5>
                <h4 class="fw-bold mb-0 tabular-nums {{ \App\Support\Money::cmp($pnl['net_profit'], '0') >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Money::format($pnl['net_profit']) }}</h4>
            </div>
        </div>
    </div>
    @else
    <div class="row g-3">
        <div class="col-12">
            <div class="d-flex justify-content-end"><span class="badge {{ $bs['is_balanced'] ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $bs['is_balanced'] ? 'BALANCED (Assets = Liabilities + Equity)' : 'CHECK BALANCE' }}</span></div>
        </div>
        <div class="col-md-6">
            <div class="erp-card h-100">
                <div class="erp-card-header"><h6 class="fw-bold mb-0 text-primary">Assets</h6><strong>{{ \App\Support\Money::format($bs['total_assets']) }}</strong></div>
                <table class="table table-erp"><tbody>@foreach($bs['assets'] as $r)<tr><td class="font-monospace small">{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($r['amount']) }}</td></tr>@endforeach</tbody></table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="erp-card mb-3">
                <div class="erp-card-header"><h6 class="fw-bold mb-0 text-danger">Liabilities</h6><strong>{{ \App\Support\Money::format($bs['total_liabilities']) }}</strong></div>
                <table class="table table-erp"><tbody>@forelse($bs['liabilities'] as $r)<tr><td class="font-monospace small">{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($r['amount']) }}</td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-3">No liabilities.</td></tr>@endforelse</tbody></table>
            </div>
            <div class="erp-card">
                <div class="erp-card-header"><h6 class="fw-bold mb-0 text-success">Equity</h6><strong>{{ \App\Support\Money::format($bs['total_equity']) }}</strong></div>
                <table class="table table-erp"><tbody>@foreach($bs['equity'] as $r)<tr><td class="font-monospace small">{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($r['amount']) }}</td></tr>@endforeach</tbody></table>
                <div class="p-3 bg-light border-top d-flex justify-content-between fw-bold"><span>Total Liabilities + Equity</span><span class="tabular-nums">{{ \App\Support\Money::format($bs['total_liabilities_and_equity']) }}</span></div>
            </div>
        </div>
    </div>
    @endif
</div>
