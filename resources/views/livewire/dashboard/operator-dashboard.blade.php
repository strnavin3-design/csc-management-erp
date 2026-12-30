<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-muted small mb-0">{{ auth()->user()->role_label }} Workbench — {{ auth()->user()->branch?->name }}</p>
        </div>
        <span class="badge badge-soft-primary px-3 py-2">{{ now()->format('l, d M Y') }}</span>
    </div>

    <div class="compliance-banner mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-shield-exclamation fs-5"></i>
        <span><strong>Compliance Reminder:</strong> Never collect or enter Aadhaar biometrics, fingerprints, PINs, or OTPs. AEPS entries are manual record-keeping only (last 4 digits of Aadhaar only).</span>
    </div>

    <!-- Quick Action Tiles -->
    <div class="row g-3 mb-4">
        @can('orders.create')
        <div class="col-6 col-md-3">
            <a href="{{ route('services.orders') }}" class="text-decoration-none">
                <div class="kpi-card text-center py-4">
                    <i class="bi bi-bag-plus fs-2 text-primary d-block mb-2"></i>
                    <div class="fw-bold text-dark">New Service Order</div>
                    <div class="small text-muted">PAN, Cert, Bills &amp; more</div>
                </div>
            </a>
        </div>
        @endcan
        @can('aeps.create')
        <div class="col-6 col-md-3">
            <a href="{{ route('aeps.index') }}" class="text-decoration-none">
                <div class="kpi-card text-center py-4">
                    <i class="bi bi-journal-plus fs-2 text-success d-block mb-2"></i>
                    <div class="fw-bold text-dark">AEPS Manual Entry</div>
                    <div class="small text-muted">Log withdrawal / deposit</div>
                </div>
            </a>
        </div>
        @endcan
        @can('loans.collect')
        <div class="col-6 col-md-3">
            <a href="{{ route('loans.index') }}" class="text-decoration-none">
                <div class="kpi-card text-center py-4">
                    <i class="bi bi-cash-coin fs-2 text-warning d-block mb-2"></i>
                    <div class="fw-bold text-dark">EMI Collection</div>
                    <div class="small text-muted">Own &amp; finance loans</div>
                </div>
            </a>
        </div>
        @endcan
        @can('receipts.view')
        <div class="col-6 col-md-3">
            <a href="{{ route('receipts.index') }}" class="text-decoration-none">
                <div class="kpi-card text-center py-4">
                    <i class="bi bi-printer fs-2 text-info d-block mb-2"></i>
                    <div class="fw-bold text-dark">Print Receipts</div>
                    <div class="small text-muted">A4 &amp; 80mm thermal</div>
                </div>
            </a>
        </div>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="erp-card p-3"><div class="kpi-label">Branch Cash in Hand</div><div class="kpi-value text-primary">{{ \App\Support\Money::format($cashBalance) }}</div></div></div>
        <div class="col-md-4"><div class="erp-card p-3"><div class="kpi-label">Open CSC Orders</div><div class="kpi-value">{{ $openOrders }}</div></div></div>
        <div class="col-md-4"><div class="erp-card p-3"><div class="kpi-label">Today's AEPS Volume</div><div class="kpi-value text-success">{{ \App\Support\Money::format($todayAepsVolume) }}</div></div></div>
    </div>

    <div class="erp-card">
        <div class="erp-card-header">
            <h6 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-primary"></i>My Assigned Tasks</h6>
            <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">Open Task Board</a>
        </div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Task No</th><th>Title</th><th>Customer</th><th>Priority</th><th>Due Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($pendingTasks as $t)
                    <tr>
                        <td class="font-monospace small">{{ $t->task_no }}</td>
                        <td class="fw-semibold">{{ $t->title }}</td>
                        <td>{{ $t->customer?->full_name ?? '-' }}</td>
                        <td><span class="badge {{ $t->priority === 'urgent' ? 'badge-soft-danger' : 'badge-soft-info' }}">{{ strtoupper($t->priority) }}</span></td>
                        <td>{{ $t->due_date?->format('d M Y') ?? '-' }}</td>
                        <td><span class="badge badge-soft-warning">{{ strtoupper(str_replace('_', ' ', $t->status)) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No pending tasks assigned to you.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
