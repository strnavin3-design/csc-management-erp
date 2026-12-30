<div>
    <div class="page-header">
        <div><h1 class="page-title">Staff &amp; Daily Attendance</h1><p class="text-muted small mb-0">Manage employee profiles, salaries, and daily attendance tracking.</p></div>
        @can('staff.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-person-plus me-1"></i>Add Staff Profile</button>@endcan
    </div>

    <div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills nav-sm">
            <li class="nav-item"><button wire:click="$set('tab','directory')" class="nav-link py-1 {{ $tab === 'directory' ? 'active' : '' }}">Directory</button></li>
            <li class="nav-item"><button wire:click="$set('tab','attendance')" class="nav-link py-1 {{ $tab === 'attendance' ? 'active' : '' }}">Attendance Sheet</button></li>
        </ul>
        @if($tab === 'attendance')
        <input type="date" wire:model.live="attendanceDate" class="form-control form-control-sm" style="max-width:170px;">
        @endif
    </div>

    @if($tab === 'directory')
    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Emp Code</th><th>Name / Role</th><th>Designation</th><th>Branch</th><th>Joined</th><th class="text-end">Base Salary</th><th class="text-end">Comm %</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($staff as $sp)
                    <tr>
                        <td class="font-monospace small">{{ $sp->employee_code }}</td>
                        <td><div class="fw-semibold">{{ $sp->user?->name }}</div><div class="small text-muted">{{ $sp->user?->role_label }}</div></td>
                        <td class="small">{{ $sp->designation }}</td>
                        <td class="small">{{ $sp->branch?->code }}</td>
                        <td class="small">{{ $sp->joining_date->format('d M Y') }}</td>
                        <td class="text-end tabular-nums fw-semibold">{{ \App\Support\Money::format($sp->base_salary) }}</td>
                        <td class="text-end small">{{ $sp->commission_rate }}%</td>
                        <td><span class="badge {{ $sp->status === 'active' ? 'badge-soft-success' : 'badge-soft-warning' }}">{{ strtoupper($sp->status) }}</span></td>
                        <td class="text-end">@can('staff.manage')<button wire:click="openEdit({{ $sp->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>@endcan</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="erp-card">
        <div class="erp-card-header"><h6 class="fw-bold mb-0">Attendance for {{ \Carbon\Carbon::parse($attendanceDate)->format('d M Y') }}</h6></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Staff</th><th>Branch</th><th>Current Status</th><th>Mark Attendance</th></tr></thead>
                <tbody>
                    @foreach($staff as $sp)
                    @php $att = $attendanceMap->get($sp->id); @endphp
                    <tr>
                        <td><strong>{{ $sp->user?->name }}</strong><div class="small text-muted">{{ $sp->employee_code }} · {{ $sp->designation }}</div></td>
                        <td class="small">{{ $sp->branch?->code }}</td>
                        <td>
                            @if($att)
                                <span class="badge {{ $att->status === 'present' ? 'badge-soft-success' : ($att->status === 'absent' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ strtoupper(str_replace('_', ' ', $att->status)) }}</span>
                            @else
                                <span class="badge badge-soft-secondary">NOT MARKED</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @can('attendance.manage')
                                <div class="btn-group btn-group-sm">
                                    <button wire:click="markAttendance({{ $sp->id }}, 'present')" class="btn {{ $att?->status === 'present' ? 'btn-success' : 'btn-outline-success' }}">P</button>
                                    <button wire:click="markAttendance({{ $sp->id }}, 'half_day')" class="btn {{ $att?->status === 'half_day' ? 'btn-warning' : 'btn-outline-warning' }}">HD</button>
                                    <button wire:click="markAttendance({{ $sp->id }}, 'absent')" class="btn {{ $att?->status === 'absent' ? 'btn-danger' : 'btn-outline-danger' }}">A</button>
                                    <button wire:click="markAttendance({{ $sp->id }}, 'leave')" class="btn {{ $att?->status === 'leave' ? 'btn-info' : 'btn-outline-info' }}">L</button>
                                </div>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit Staff Profile' : 'Add Staff Profile' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    @if(!$editingId)
                    <div class="col-md-6"><label class="form-label small fw-semibold">User Account *</label><select wire:model="user_id" class="form-select form-select-sm"><option value="">-- Select User --</option>@foreach($unlinkedUsers as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach</select></div>
                    @endif
                    <div class="col-md-6"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Emp Code *</label><input wire:model="employee_code" class="form-control form-control-sm"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Designation *</label><input wire:model="designation" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Joining Date</label><input type="date" wire:model="joining_date" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Base Salary (₹)</label><input type="number" step="0.01" wire:model="base_salary" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Commission %</label><input type="number" step="0.01" wire:model="commission_rate" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Emergency Contact</label><input wire:model="emergency_contact" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Emergency Phone</label><input wire:model="emergency_phone" class="form-control form-control-sm"></div>
                </div>
                <div class="lw-modal-footer"><button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button><button type="submit" class="btn btn-sm btn-erp">Save</button></div>
            </form>
        </div>
    </div>
    @endif
</div>
