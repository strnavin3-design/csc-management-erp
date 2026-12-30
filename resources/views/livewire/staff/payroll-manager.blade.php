<div>
    <div class="page-header">
        <div><h1 class="page-title">Payroll &amp; Salary Payments</h1><p class="text-muted small mb-0">Generate monthly salary payouts automatically posted to Salary Expense GL (5010).</p></div>
        @can('payroll.manage')<button wire:click="openGenerate" class="btn btn-erp btn-sm"><i class="bi bi-cash-stack me-1"></i>Process Salary</button>@endcan
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Payroll No</th><th>Month</th><th>Staff</th><th>Branch</th><th class="text-center">P / A</th><th class="text-end">Base</th><th class="text-end">Bonus</th><th class="text-end">Deduct</th><th class="text-end">Net Paid</th><th>Mode</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($records as $r)
                    <tr>
                        <td class="font-monospace small">{{ $r->payroll_no }}</td>
                        <td class="font-monospace">{{ $r->salary_month }}</td>
                        <td class="fw-semibold">{{ $r->staffProfile?->user?->name }}</td>
                        <td class="small">{{ $r->branch?->code }}</td>
                        <td class="text-center small">{{ $r->present_days }} / {{ $r->absent_days }}</td>
                        <td class="text-end tabular-nums">{{ \App\Support\Money::format($r->base_salary) }}</td>
                        <td class="text-end tabular-nums text-success">{{ \App\Support\Money::format($r->commission_bonus) }}</td>
                        <td class="text-end tabular-nums text-danger">{{ \App\Support\Money::format($r->deductions) }}</td>
                        <td class="text-end tabular-nums fw-bold">{{ \App\Support\Money::format($r->net_salary) }}</td>
                        <td class="small">{{ strtoupper($r->payment_mode) }}</td>
                        <td><span class="badge {{ $r->status === 'paid' ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ strtoupper($r->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="text-center text-muted py-4">No salary records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $records->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog modal-sm">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">Process &amp; Pay Salary</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="createAndPay">
                <div class="lw-modal-body d-grid gap-2">
                    @include('partials.modal-errors')
                    <div><label class="form-label small fw-semibold">Staff *</label><select wire:model="staff_profile_id" class="form-select form-select-sm">@foreach($staffList as $s)<option value="{{ $s->id }}">{{ $s->user?->name }} (₹{{ $s->base_salary }})</option>@endforeach</select>@error('staff_profile_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Salary Month *</label><input type="month" wire:model="salaryMonth" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Commission / Bonus (₹)</label><input type="number" step="0.01" wire:model="commission_bonus" class="form-control form-control-sm"></div>
                    <div><label class="form-label small fw-semibold">Deductions (₹)</label><input type="number" step="0.01" wire:model="deductions" class="form-control form-control-sm">@error('deductions')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Payment Mode</label><select wire:model.live="payment_mode" class="form-select form-select-sm"><option value="bank">Bank Transfer</option><option value="cash">Cash</option></select></div>
                    @if($payment_mode === 'bank')
                    <div><label class="form-label small fw-semibold">Bank Account</label><select wire:model="bank_account_id" class="form-select form-select-sm">@foreach($bankAccounts as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                    @endif
                    <div><label class="form-label small fw-semibold">Remarks</label><input wire:model="remarks" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-success">Pay &amp; Post GL</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
