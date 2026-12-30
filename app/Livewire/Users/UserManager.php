<?php

namespace App\Livewire\Users;

use App\Models\Branch;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Title('Users & Roles')]
class UserManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $roleFilter = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $employee_code = '';
    public string $email = '';
    public string $phone = '';
    public ?int $branch_id = null;
    public array $assigned_branches = [];
    public string $role = 'operator';
    public string $password = '';
    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);
        $this->reset(['editingId', 'name', 'employee_code', 'email', 'phone', 'password', 'assigned_branches']);
        $this->branch_id = Branch::query()->orderByDesc('is_head_office')->value('id');
        $this->assigned_branches = $this->branch_id ? [$this->branch_id] : [];
        $this->role = 'operator';
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);
        $u = User::query()->with('roles', 'branches')->findOrFail($id);
        $this->editingId = $u->id;
        $this->name = $u->name;
        $this->employee_code = (string) $u->employee_code;
        $this->email = $u->email;
        $this->phone = (string) $u->phone;
        $this->branch_id = $u->branch_id;
        $this->assigned_branches = $u->branches->pluck('id')->map(fn ($v) => (int) $v)->all();
        $this->role = $u->roles->first()?->name ?? 'operator';
        $this->password = '';
        $this->is_active = $u->is_active;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'employee_code' => ['nullable', 'string', 'max:30', 'unique:users,employee_code,' . ($this->editingId ?? 'NULL')],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . ($this->editingId ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:25'],
            'branch_id' => ['required', 'exists:branches,id'],
            'role' => ['required', 'exists:roles,name'],
            'is_active' => ['boolean'],
        ];
        $rules['password'] = $this->editingId
            ? ['nullable', 'string', 'min:8']
            : ['required', 'string', 'min:8'];

        $this->validate($rules);

        // Prevent non-super-admin from granting super_admin
        if ($this->role === 'super_admin' && ! auth()->user()->hasRole('super_admin')) {
            $this->addError('role', 'Only a Super Admin can assign the Super Admin role.');
            return;
        }

        $payload = [
            'name' => $this->name,
            'employee_code' => $this->employee_code ?: null,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'branch_id' => $this->branch_id,
            'is_active' => $this->is_active,
        ];
        if ($this->password !== '') {
            $payload['password'] = Hash::make($this->password);
        }

        if ($this->editingId) {
            $user = User::query()->findOrFail($this->editingId);
            $user->update($payload);
            $action = 'updated';
        } else {
            $user = User::query()->create($payload);
            $action = 'created';
        }

        $user->syncRoles([$this->role]);
        $branchIds = array_unique(array_merge([(int) $this->branch_id], array_map('intval', $this->assigned_branches)));
        $user->branches()->sync($branchIds);

        AuditService::log($action, 'users', ucfirst($action) . " user {$user->email} with role {$this->role}", $user, $user->employee_code);
        session()->flash('toast_success', 'User saved successfully.');
        $this->showModal = false;
    }

    public function toggleActive(int $id): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);
        if ($id === auth()->id()) {
            session()->flash('toast_error', 'You cannot deactivate your own account.');
            return;
        }
        $user = User::query()->findOrFail($id);
        $user->update(['is_active' => ! $user->is_active]);
        AuditService::log('updated', 'users', ($user->is_active ? 'Activated' : 'Deactivated') . " user {$user->email}", $user);
    }

    public function render()
    {
        $users = User::query()->with('branch', 'roles')
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%")->orWhere('employee_code', 'like', "%{$this->search}%")))
            ->when($this->roleFilter, fn ($q) => $q->role($this->roleFilter))
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.users.user-manager', [
            'users' => $users,
            'branches' => Branch::query()->orderBy('name')->get(),
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }
}
