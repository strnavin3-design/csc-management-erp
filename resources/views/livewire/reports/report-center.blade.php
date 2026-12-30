<div>
    <div class="page-header">
        <div><h1 class="page-title">Reports &amp; Exports Center</h1><p class="text-muted small mb-0">Live HTML preview with one-click PDF (DomPDF) and Excel (.xlsx) downloads for all 16 ERP reports.</p></div>
        @can('reports.export')
        <div class="d-flex gap-2">
            <a href="{{ route('reports.pdf', ['type' => $reportType, 'from' => $fromDate, 'to' => $toDate, 'branch_id' => $branchFilter, 'customer_id' => $customerId]) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
            <a href="{{ route('reports.excel', ['type' => $reportType, 'from' => $fromDate, 'to' => $toDate, 'branch_id' => $branchFilter, 'customer_id' => $customerId]) }}" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Download Excel (.xlsx)</a>
        </div>
        @endcan
    </div>

    <div class="erp-card p-3 mb-3 row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small fw-semibold mb-1">Report Type</label>
            <select wire:model.live="reportType" class="form-select form-select-sm">
                @foreach($catalog as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Branch</label>
            <select wire:model.live="branchFilter" class="form-select form-select-sm">
                @if($canAllBranches)<option value="all">All Branches</option>@endif
                @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><label class="form-label small fw-semibold mb-1">From Date</label><input type="date" wire:model.live="fromDate" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold mb-1">To Date</label><input type="date" wire:model.live="toDate" class="form-control form-control-sm"></div>
        @if($reportType === 'customer_ledger')
        <div class="col-md-4 mt-2"><label class="form-label small fw-semibold mb-1">Customer Filter</label>
            <select wire:model.live="customerId" class="form-select form-select-sm"><option value="">All Customers</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->customer_code }})</option>@endforeach</select>
        </div>
        @endif
    </div>

    <div class="erp-card">
        <div class="erp-card-header">
            <h6 class="fw-bold mb-0">{{ $report['title'] }}</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($report['summary'] as $k => $v)
                    <span class="badge badge-soft-primary px-2 py-1">{{ $k }}: {{ $v }}</span>
                @endforeach
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr>@foreach($report['headings'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse($report['rows'] as $row)
                    <tr>@foreach($row as $cIdx => $cell)<td class="small {{ $cIdx < 2 ? 'text-nowrap' : '' }}">{{ $cell }}</td>@endforeach</tr>
                    @empty
                    <tr><td colspan="{{ count($report['headings']) }}" class="text-center text-muted py-4">No records matched the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
