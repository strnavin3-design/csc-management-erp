<div>
    <div class="page-header">
        <div><h1 class="page-title">Immutable Audit Logs</h1><p class="text-muted small mb-0">Tamper-evident log of logins, transactions, reversals, approvals, exports, prints, and backups.</p></div>
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search description or ref...">
        <select wire:model.live="actionFilter" class="form-select form-select-sm" style="max-width:160px;">
            <option value="">All Actions</option>
            @foreach(['created','updated','reversed','approved','login','logout','exported','printed','backup'] as $act)
                <option value="{{ $act }}">{{ strtoupper($act) }}</option>
            @endforeach
        </select>
        <select wire:model.live="moduleFilter" class="form-select form-select-sm" style="max-width:180px;">
            <option value="">All Modules</option>
            @foreach($modules as $m)<option value="{{ $m }}">{{ strtoupper(str_replace('_', ' ', $m)) }}</option>@endforeach
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Timestamp</th><th>User</th><th>Branch</th><th>Action</th><th>Module</th><th>Ref</th><th>Description</th><th>IP</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="small text-nowrap font-monospace">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                        <td class="small fw-semibold">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="small">{{ $log->branch?->code ?? 'ALL' }}</td>
                        <td><span class="badge {{ $log->action === 'reversed' ? 'badge-soft-danger' : ($log->action === 'approved' ? 'badge-soft-success' : 'badge-soft-info') }}">{{ strtoupper($log->action) }}</span></td>
                        <td class="small">{{ $log->module }}</td>
                        <td class="font-monospace small">{{ $log->reference_no ?? '-' }}</td>
                        <td class="small">{{ $log->description }}</td>
                        <td class="small font-monospace text-muted">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No audit entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $logs->links() }}</div>
    </div>
</div>
