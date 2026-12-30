@extends('layouts.guest', ['title' => 'Sign In'])

@section('content')
<div class="login-page">
    <div class="login-card row g-0">
        <div class="col-lg-5 login-aside d-none d-lg-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="erp-brand-icon" style="width:46px;height:46px;font-size:1.4rem;">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-white">{{ \App\Models\Setting::getValue('company_name', 'CSC ERP Suite') }}</h4>
                        <small class="text-info text-opacity-75">Multi-Branch Operations &amp; Accounting</small>
                    </div>
                </div>
                <h5 class="fw-semibold text-white mt-4 mb-3">Complete Double-Entry ERP for Common Service Centres</h5>
                <ul class="list-unstyled small text-white-50 d-grid gap-2">
                    <li><i class="bi bi-check2-circle text-info me-2"></i>Atomic double-entry accounting &amp; reversal workflows</li>
                    <li><i class="bi bi-check2-circle text-info me-2"></i>Customer ledger, loans &amp; finance co. collections</li>
                    <li><i class="bi bi-check2-circle text-info me-2"></i>AEPS manual register (no biometrics/PIN/OTP stored)</li>
                    <li><i class="bi bi-check2-circle text-info me-2"></i>Daily cash closing, wallets, banking &amp; GST-ready reports</li>
                    <li><i class="bi bi-check2-circle text-info me-2"></i>7 role-based access levels with branch isolation</li>
                </ul>
            </div>
            <div class="border-top border-white border-opacity-10 pt-3 small text-white-50">
                <i class="bi bi-shield-lock text-info me-1"></i> Secured with immutable audit logs &amp; strict RBAC.
            </div>
        </div>

        <div class="col-lg-7 p-4 p-sm-5">
            <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                <div class="erp-brand-icon"><i class="bi bi-building-check"></i></div>
                <div class="fw-bold fs-5 text-dark">CSC ERP Suite</div>
            </div>

            <h3 class="fw-bold mb-1" style="color: var(--erp-navy);">Sign In</h3>
            <p class="text-muted small mb-4">Enter your authorized staff credentials to access your branch workbench.</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@cscerp.local" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input id="password" type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                    </div>
                    <span class="small text-muted"><i class="bi bi-shield-check text-success"></i> HTTPS Ready</span>
                </div>

                <button type="submit" class="btn btn-erp w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to ERP
                </button>
            </form>

            @if(config('csc.demo_credentials_visible'))
            <div class="mt-4 pt-3 border-top">
                <div class="small fw-semibold text-muted mb-2">Demo Accounts <span class="fw-normal">(Password: <code>Password@123</code>)</span></div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach([
                        ['Super Admin', 'superadmin@cscerp.local'],
                        ['Admin', 'admin@cscerp.local'],
                        ['Branch Mgr', 'manager@cscerp.local'],
                        ['Accountant', 'accountant@cscerp.local'],
                        ['Operator', 'operator@cscerp.local'],
                        ['Cashier', 'cashier@cscerp.local'],
                        ['Field Staff', 'field@cscerp.local'],
                    ] as [$label, $mail])
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:0.73rem;"
                            onclick="document.getElementById('email').value='{{ $mail }}';document.getElementById('password').value='Password@123';">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
