<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Executive Dashboard</h1>
            <p class="text-muted small mb-0">Live balances derived directly from posted double-entry journal ledgers.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('orders.create')
                <a href="{{ route('services.orders') }}" class="btn btn-sm btn-erp"><i class="bi bi-plus-lg me-1"></i>New Order</a>
            @endcan
            @can('aeps.create')
                <a href="{{ route('aeps.index') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-journal-text me-1"></i>AEPS Entry</a>
            @endcan
            @can('cash.view')
                <a href="{{ route('cash.closing') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-safe2 me-1"></i>Cash Closing: <strong class="text-uppercase">{{ $todayClosingStatus }}</strong></a>
            @endcan
        </div>
    </div>

    <!-- Primary Financial KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="kpi-label">Cash in Hand</div>
                    <div class="kpi-value text-primary">{{ \App\Support\Money::format($cashBalance) }}</div>
                    <div class="small text-muted mt-1">Counter Vault (GL 1010)</div>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="kpi-label">Bank Balance</div>
                    <div class="kpi-value text-success">{{ \App\Support\Money::format($bankBalance) }}</div>
                    <div class="small text-muted mt-1">All active bank accounts</div>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-bank"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="kpi-label">Wallet Balance</div>
                    <div class="kpi-value" style="color:#0d9488;">{{ \App\Support\Money::format($walletBalance) }}</div>
                    <div class="small mt-1 {{ $lowWallets > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        {{ $lowWallets > 0 ? "{$lowWallets} wallet(s) low" : 'All wallets healthy' }}
                    </div>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-credit-card-2-front"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="kpi-label">Month Net Profit</div>
                    <div class="kpi-value {{ \App\Support\Money::cmp($pnlMonth['net_profit'], '0') >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ \App\Support\Money::format($pnlMonth['net_profit']) }}
                    </div>
                    <div class="small text-muted mt-1">Inc {{ \App\Support\Money::format($pnlMonth['total_income']) }}</div>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
        </div>
    </div>

    <!-- Operational KPI Strip -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('aeps.index') }}" class="text-decoration-none">
                <div class="erp-card p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Today AEPS Volume</div>
                        <div class="fs-5 fw-bold text-dark tabular-nums">{{ \App\Support\Money::format($todayAepsVolume) }}</div>
                    </div>
                    <i class="bi bi-journal-text fs-3 text-primary opacity-50"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('services.orders') }}" class="text-decoration-none">
                <div class="erp-card p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Open CSC Orders</div>
                        <div class="fs-5 fw-bold text-dark tabular-nums">{{ $openOrders }}</div>
                    </div>
                    <i class="bi bi-bag-check fs-3 text-info opacity-50"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('loans.index') }}" class="text-decoration-none">
                <div class="erp-card p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Active Loans / Overdue</div>
                        <div class="fs-5 fw-bold text-dark tabular-nums">{{ $activeLoans }} <span class="text-danger fs-6">/ {{ $overdueEmis }} EMI</span></div>
                    </div>
                    <i class="bi bi-cash-coin fs-3 text-warning opacity-50"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('customers.index') }}" class="text-decoration-none">
                <div class="erp-card p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Active Customers</div>
                        <div class="fs-5 fw-bold text-dark tabular-nums">{{ $customerCount }}</div>
                    </div>
                    <i class="bi bi-people fs-3 text-success opacity-50"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="erp-card h-100">
                <div class="erp-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>7-Day Income vs Expense Trend</h6>
                    <span class="badge badge-soft-info">Posted GL Entries</span>
                </div>
                <div class="p-3" style="height: 280px;">
                    <canvas id="incomeExpenseChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="erp-card h-100">
                <div class="erp-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i>Service Order Pipeline</h6>
                </div>
                <div class="p-3 d-flex align-items-center justify-content-center" style="height: 280px;">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions & Tasks -->
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="erp-card">
                <div class="erp-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-journal-check me-2 text-primary"></i>Recent Posted Transactions</h6>
                    @can('accounting.view')
                        <a href="{{ route('accounting.journals') }}" class="btn btn-sm btn-outline-primary">View Journals</a>
                    @endcan
                </div>
                <div class="table-responsive">
                    <table class="table table-erp">
                        <thead>
                            <tr><th>Date</th><th>Ref No</th><th>Type</th><th>Description</th><th class="text-end">Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $t)
                            <tr>
                                <td class="text-nowrap">{{ $t->transaction_date->format('d M') }}</td>
                                <td class="font-monospace small">{{ $t->reference_no }}</td>
                                <td><span class="badge badge-soft-secondary">{{ strtoupper(str_replace('_', ' ', $t->transaction_type)) }}</span></td>
                                <td class="text-truncate" style="max-width:240px;">{{ $t->description }}</td>
                                <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($t->amount) }}</td>
                                <td><span class="badge {{ $t->status === 'posted' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($t->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No transactions recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="erp-card h-100">
                <div class="erp-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-primary"></i>Open Work Assignments</h6>
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary">All Tasks</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($pendingTasks as $task)
                    <div class="list-group-item px-3 py-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="fw-semibold small">{{ $task->title }}</div>
                            <span class="badge {{ $task->priority === 'urgent' ? 'badge-soft-danger' : ($task->priority === 'high' ? 'badge-soft-warning' : 'badge-soft-info') }}">{{ strtoupper($task->priority) }}</span>
                        </div>
                        <div class="small text-muted mt-1">
                            {{ $task->assignee?->name }} · Due {{ $task->due_date?->format('d M') ?? 'N/A' }}
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted small">All assigned tasks are completed!</div>
                    @endforelse
                </div>
                @if($pendingExpenses > 0)
                <div class="p-3 border-top bg-warning bg-opacity-10 small">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                    <strong>{{ $pendingExpenses }}</strong> expense(s) awaiting approval.
                    <a href="{{ route('income-expense.index') }}" class="fw-semibold">Review</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx1 = document.getElementById('incomeExpenseChart');
            if (ctx1 && window.Chart) {
                new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [
                            { label: 'Income (₹)', data: @json($chartIncome), backgroundColor: '#0e6ba8', borderRadius: 5 },
                            { label: 'Expense (₹)', data: @json($chartExpense), backgroundColor: '#f59e0b', borderRadius: 5 }
                        ]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
                });
            }
            const ctx2 = document.getElementById('orderStatusChart');
            if (ctx2 && window.Chart) {
                new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'In Progress', 'Submitted', 'Completed'],
                        datasets: [{
                            data: @json(array_values($orderStatusData)),
                            backgroundColor: ['#f59e0b', '#0e6ba8', '#0d9488', '#16a34a']
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                });
            }
        });
    </script>
    @endpush
</div>
