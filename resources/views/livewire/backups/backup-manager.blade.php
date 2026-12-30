<div>
    <div class="page-header">
        <div><h1 class="page-title">Database Backup Manager</h1><p class="text-muted small mb-0">Generate SHA-256 verified SQL backups stored securely outside the public web root.</p></div>
    </div>

    <div class="erp-card p-3 mb-4">
        <form wire:submit="createBackup" class="row g-2 align-items-end">
            <div class="col-md-8"><label class="form-label small fw-semibold mb-1">Backup Notes (Optional)</label><input wire:model="notes" placeholder="e.g., Pre-month-end closing backup" class="form-control form-control-sm"></div>
            <div class="col-md-4"><button type="submit" class="btn btn-erp btn-sm w-100"><i class="bi bi-database-add me-1"></i>Create SQL Backup Now</button></div>
        </form>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Filename</th><th>Driver</th><th>Size</th><th>SHA-256 Checksum</th><th>Created By</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    @forelse($backups as $b)
                    <tr>
                        <td class="font-monospace small fw-semibold">{{ $b->filename }}<div class="text-muted fw-normal">{{ $b->notes }}</div></td>
                        <td><span class="badge badge-soft-info">{{ strtoupper($b->driver) }}</span></td>
                        <td class="small">{{ $b->human_size }}</td>
                        <td class="font-monospace small text-muted">{{ substr((string)$b->sha256, 0, 16) }}…</td>
                        <td class="small">{{ $b->creator?->name ?? 'System' }}</td>
                        <td class="small text-nowrap">{{ $b->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('backups.download', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                            <button wire:click="deleteBackup({{ $b->id }})" wire:confirm="Delete this backup file?" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No backups created yet. Click "Create SQL Backup Now" above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
