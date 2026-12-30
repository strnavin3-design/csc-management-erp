<div>
    <div class="page-header">
        <div><h1 class="page-title">Users &amp; Role Access (RBAC)</h1><p class="text-muted small mb-0">Manage staff accounts, roles, and branch access scopes.</p></div>
        @can('users.manage')<button wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-person-plus me-1"></i>Add User</button>@endcan
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search name, email, code...">
        <select wire:model.live="roleFilter" class="form-select form-select-sm" style="max-width:190px;">
            <option value="">All Roles</option>
            @foreach($roles as $r)<option value="{{ $r->name }}">{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>@endforeach
        </select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Role</th><th>Primary Branch</th><th>Last Login</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td class="font-monospace small">{{ $u->employee_code ?? '-' }}</td>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td class="small">{{ $u->email }}</td>
                        <td><span class="badge badge-soft-primary">{{ $u->role_label }}</span></td>
                        <td class="small">{{ $u->branch?->name ?? '-' }}</td>
                        <td class="small text-muted">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td><span class="badge {{ $u->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end text-nowrap">
                            @can('users.manage')
                                <button wire:click="openEdit({{ $u->id }})" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                <button wire:click="toggleActive({{ $u->id }})" class="btn btn-sm btn-outline-secondary" title="Toggle Active"><i class="bi bi-power"></i></button>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $users->links() }}</div>
    </div>

    @if($showModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $editingId ? 'Edit User' : 'Create User' }}</h6><button wire:click="$set('showModal', false)" class="btn-close"></button></div>
            <form wire:submit="save">
                <div class="lw-modal-body row g-3">
                    @include('partials.modal-errors')
                    <div class="col-md-8"><label class="form-label small fw-semibold">Full Name *</label><input wire:model="name" class="form-control form-control-sm">@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Employee Code</label><input wire:model="employee_code" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input wire:model="email" type="email" class="form-control form-control-sm">@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Phone</label><input wire:model="phone" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Role *</label>
                        <select wire:model="role" class="form-select form-select-sm">
                            @foreach($roles as $r)<option value="{{ $r->name }}">{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>@endforeach
                        </select>@error('role')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Primary Branch *</label>
                        <select wire:model="branch_id" class="form-select form-select-sm">
                            @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Password {{ $editingId ? '(leave blank to keep)' : '*' }}</label><input wire:model="password" type="password" class="form-control form-control-sm">@error('password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" wire:model="is_active" class="form-check-input" id="uActive"><label class="form-check-label small" for="uActive">Account Active</label></div></div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp">Save User</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
