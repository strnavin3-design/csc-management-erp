<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ \App\Models\Setting::getValue('company_name', config('app.name')) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
@php
    $currentUser = auth()->user();
    $accessibleBranches = \App\Support\BranchContext::accessibleBranches($currentUser);
    $activeBranchId = \App\Support\BranchContext::activeBranchId($currentUser);
    $canAllBranches = \App\Support\BranchContext::canAccessAllBranches($currentUser);
    $companyName = \App\Models\Setting::getValue('company_name', 'CSC ERP');
@endphp

<div class="erp-shell">
    <div id="erpBackdrop" class="erp-backdrop"></div>

    <!-- Sidebar -->
    <aside id="erpSidebar" class="erp-sidebar">
        <a href="{{ route('dashboard') }}" class="erp-brand">
            <div class="erp-brand-icon"><i class="bi bi-building-check"></i></div>
            <div class="lh-sm">
                <div class="fw-bold" style="font-size: 0.84rem;">{{ $companyName }}</div>
                <div class="small text-info text-opacity-75" style="font-size: 0.68rem;">CSC ERP Suite</div>
            </div>
        </a>

        <nav class="py-2 flex-grow-1">
            <div class="erp-nav-section">Overview</div>
            <a href="{{ route('dashboard') }}" class="erp-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>

            @canany(['customers.view', 'orders.view', 'aeps.view', 'tasks.view'])
            <div class="erp-nav-section">Front Desk &amp; Services</div>
            @endcanany
            @can('customers.view')
            <a href="{{ route('customers.index') }}" class="erp-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Customers &amp; Ledger</span>
            </a>
            @endcan
            @can('orders.view')
            <a href="{{ route('services.orders') }}" class="erp-nav-link {{ request()->routeIs('services.orders*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i><span>CSC Service Orders</span>
            </a>
            @endcan
            @can('services.view')
            <a href="{{ route('services.catalog') }}" class="erp-nav-link {{ request()->routeIs('services.catalog') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i><span>Service Catalog</span>
            </a>
            @endcan
            @can('aeps.view')
            <a href="{{ route('aeps.index') }}" class="erp-nav-link {{ request()->routeIs('aeps.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i><span>AEPS Manual Register</span>
            </a>
            @endcan
            @can('receipts.view')
            <a href="{{ route('receipts.index') }}" class="erp-nav-link {{ request()->routeIs('receipts.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Receipts</span>
            </a>
            @endcan

            @canany(['loans.view', 'finance.view'])
            <div class="erp-nav-section">Loans &amp; Collections</div>
            @endcanany
            @can('loans.view')
            <a href="{{ route('loans.index') }}" class="erp-nav-link {{ request()->routeIs('loans.index', 'loans.show') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i><span>Own Customer Loans</span>
            </a>
            <a href="{{ route('loans.products') }}" class="erp-nav-link {{ request()->routeIs('loans.products') ? 'active' : '' }}">
                <i class="bi bi-sliders2"></i><span>Loan Products</span>
            </a>
            @endcan
            @can('finance.view')
            <a href="{{ route('finance.collections') }}" class="erp-nav-link {{ request()->routeIs('finance.collections') ? 'active' : '' }}">
                <i class="bi bi-collection"></i><span>Finance Co. Collections</span>
            </a>
            <a href="{{ route('finance.companies') }}" class="erp-nav-link {{ request()->routeIs('finance.companies') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i><span>Finance Companies</span>
            </a>
            @endcan

            @canany(['cash.view', 'banking.view', 'wallets.view', 'income_expense.view', 'accounting.view'])
            <div class="erp-nav-section">Finance &amp; Accounting</div>
            @endcanany
            @can('cash.view')
            <a href="{{ route('cash.book') }}" class="erp-nav-link {{ request()->routeIs('cash.book') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i><span>Cash Book &amp; Transfers</span>
            </a>
            <a href="{{ route('cash.closing') }}" class="erp-nav-link {{ request()->routeIs('cash.closing') ? 'active' : '' }}">
                <i class="bi bi-safe2"></i><span>Daily Cash Closing</span>
            </a>
            @endcan
            @can('banking.view')
            <a href="{{ route('banking.accounts') }}" class="erp-nav-link {{ request()->routeIs('banking.accounts') ? 'active' : '' }}">
                <i class="bi bi-bank"></i><span>Bank Accounts</span>
            </a>
            <a href="{{ route('banking.transactions') }}" class="erp-nav-link {{ request()->routeIs('banking.transactions') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i><span>Bank Book &amp; Recon</span>
            </a>
            @endcan
            @can('wallets.view')
            <a href="{{ route('wallets.index') }}" class="erp-nav-link {{ request()->routeIs('wallets.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-2-front"></i><span>Wallet Ledger</span>
            </a>
            @endcan
            @can('income_expense.view')
            <a href="{{ route('income-expense.index') }}" class="erp-nav-link {{ request()->routeIs('income-expense.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i><span>Income &amp; Expense</span>
            </a>
            @endcan
            @can('accounting.view')
            <a href="{{ route('accounting.coa') }}" class="erp-nav-link {{ request()->routeIs('accounting.coa') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i><span>Chart of Accounts</span>
            </a>
            <a href="{{ route('accounting.journals') }}" class="erp-nav-link {{ request()->routeIs('accounting.journals') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i><span>Journal Entries</span>
            </a>
            <a href="{{ route('accounting.trial-balance') }}" class="erp-nav-link {{ request()->routeIs('accounting.trial-balance') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-data"></i><span>Trial Balance &amp; P&amp;L</span>
            </a>
            @endcan

            @canany(['staff.view', 'tasks.view', 'reports.view'])
            <div class="erp-nav-section">Team &amp; Analytics</div>
            @endcanany
            @can('tasks.view')
            <a href="{{ route('tasks.index') }}" class="erp-nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i><span>Work Assignments</span>
            </a>
            @endcan
            @can('staff.view')
            <a href="{{ route('staff.index') }}" class="erp-nav-link {{ request()->routeIs('staff.index') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i><span>Staff &amp; Attendance</span>
            </a>
            @endcan
            @can('payroll.manage')
            <a href="{{ route('staff.payroll') }}" class="erp-nav-link {{ request()->routeIs('staff.payroll') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i><span>Payroll &amp; Salaries</span>
            </a>
            @endcan
            @can('reports.view')
            <a href="{{ route('reports.index') }}" class="erp-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Reports Center</span>
            </a>
            @endcan

            @canany(['branches.view', 'users.view', 'audit.view', 'backups.manage', 'settings.manage'])
            <div class="erp-nav-section">Administration</div>
            @endcanany
            @can('branches.view')
            <a href="{{ route('branches.index') }}" class="erp-nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i><span>Branches</span>
            </a>
            @endcan
            @can('users.view')
            <a href="{{ route('users.index') }}" class="erp-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i><span>Users &amp; Roles</span>
            </a>
            @endcan
            @can('audit.view')
            <a href="{{ route('audit.index') }}" class="erp-nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i><span>Audit Logs</span>
            </a>
            @endcan
            @can('backups.manage')
            <a href="{{ route('backups.index') }}" class="erp-nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                <i class="bi bi-database-down"></i><span>Backups</span>
            </a>
            @endcan
            @can('settings.manage')
            <a href="{{ route('settings.index') }}" class="erp-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i><span>Settings</span>
            </a>
            @endcan
        </nav>

        <div class="p-3 border-top border-white border-opacity-10 small text-white-50">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-info"></i>
                <span>No Biometrics / PIN / OTP</span>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="erp-main">
        <header class="erp-topbar">
            <div class="d-flex align-items-center gap-2">
                <button id="sidebarToggle" type="button" class="btn btn-sm btn-outline-secondary d-lg-none" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <form method="POST" action="{{ route('branch.switch') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <i class="bi bi-geo-alt-fill text-primary"></i>
                    <select name="branch_id" class="form-select form-select-sm" style="min-width: 190px; max-width: 260px;" onchange="this.form.submit()" {{ $accessibleBranches->count() <= 1 && ! $canAllBranches ? 'disabled' : '' }}>
                        @if($canAllBranches)
                            <option value="all" {{ $activeBranchId === null ? 'selected' : '' }}>All Branches (Consolidated)</option>
                        @endif
                        @foreach($accessibleBranches as $br)
                            <option value="{{ $br->id }}" {{ $activeBranchId === $br->id ? 'selected' : '' }}>
                                {{ $br->code }} — {{ $br->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                @livewire('notifications.notification-bell')

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 rounded-pill px-3 py-1" data-bs-toggle="dropdown" type="button">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:26px;height:26px;font-size:0.75rem;">
                            {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                        </span>
                        <span class="d-none d-md-inline text-start lh-sm">
                            <span class="d-block fw-semibold" style="font-size:0.8rem;">{{ $currentUser->name }}</span>
                            <span class="d-block text-muted" style="font-size:0.68rem;">{{ $currentUser->role_label }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold">{{ $currentUser->name }}</div>
                            <div class="small text-muted">{{ $currentUser->email }}</div>
                            <span class="badge badge-soft-primary mt-1">{{ $currentUser->role_label }}</span>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="bi bi-person-circle me-2"></i>My Profile &amp; Password</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifications</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="erp-content">
            @if(session('toast_success'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 small shadow-sm mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('toast_success') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('toast_error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small shadow-sm mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('toast_error') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

<!-- Livewire Global Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" id="erpToastContainer" style="z-index: 1090;"></div>

@livewireScripts
<script>
    (function () {
        function showErpToast(type, message) {
            const container = document.getElementById('erpToastContainer');
            if (!container || !message) return;
            const bg = type === 'error' ? 'bg-danger' : (type === 'warning' ? 'bg-warning text-dark' : 'bg-success');
            const icon = type === 'error' ? 'bi-exclamation-triangle-fill' : (type === 'warning' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill');
            const el = document.createElement('div');
            el.className = `toast align-items-center text-white ${bg} border-0 shadow`;
            el.setAttribute('role', 'alert');
            el.innerHTML = `<div class="d-flex"><div class="toast-body small fw-semibold"><i class="bi ${icon} me-2"></i>${String(message).replace(/</g, '&lt;')}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
            container.appendChild(el);
            if (window.bootstrap && window.bootstrap.Toast) {
                const t = new window.bootstrap.Toast(el, { delay: 4500 });
                t.show();
                el.addEventListener('hidden.bs.toast', () => el.remove());
            } else {
                setTimeout(() => el.remove(), 4500);
            }
        }
        window.showErpToast = showErpToast;
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                showErpToast(data?.type || 'success', data?.message || 'Action completed.');
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
