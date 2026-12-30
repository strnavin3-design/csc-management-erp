<?php

namespace App\Livewire\Branches;

use App\Models\Branch;
use App\Services\AuditService;
use App\Services\TransactionService;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Branches')]
class BranchManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $code = '';
    public string $name = '';
    public string $csc_id = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $city = '';
    public string $state = '';
    public string $pincode = '';
    public string $gstin = '';
    public bool $is_head_office = false;
    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('branches.manage'), 403);
        $this->reset(['editingId', 'code', 'name', 'csc_id', 'phone', 'email', 'address', 'city', 'state', 'pincode', 'gstin', 'is_head_office']);
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('branches.manage'), 403);
        $b = Branch::query()->findOrFail($id);
        $this->editingId = $b->id;
        $this->code = $b->code;
        $this->name = $b->name;
        $this->csc_id = (string) $b->csc_id;
        $this->phone = (string) $b->phone;
        $this->email = (string) $b->email;
        $this->address = (string) $b->address;
        $this->city = (string) $b->city;
        $this->state = (string) $b->state;
        $this->pincode = (string) $b->pincode;
        $this->gstin = (string) $b->gstin;
        $this->is_head_office = $b->is_head_office;
        $this->is_active = $b->is_active;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('branches.manage'), 403);

        $data = $this->validate([
            'code' => ['required', 'string', 'max:20', 'unique:branches,code,' . ($this->editingId ?? 'NULL')],
            'name' => ['required', 'string', 'max:150'],
            'csc_id' => ['nullable', 'string', 'max:50', 'unique:branches,csc_id,' . ($this->editingId ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:12'],
            'gstin' => ['nullable', 'string', 'max:20'],
            'is_head_office' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $branch = Branch::query()->findOrFail($this->editingId);
            $old = $branch->toArray();
            $branch->update($data);
            AuditService::log('updated', 'branches', "Updated branch {$branch->code}", $branch, $branch->code, $old, $data, $branch->id);
            session()->flash('toast_success', 'Branch updated successfully.');
        } else {
            $branch = Branch::query()->create($data);
            AuditService::log('created', 'branches', "Created branch {$branch->code}", $branch, $branch->code, null, $data, $branch->id);
            session()->flash('toast_success', 'Branch created successfully.');
        }

        $this->showModal = false;
    }

    public function render()
    {
        $branches = Branch::query()
            ->withCount(['customers', 'users'])
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%")->orWhere('city', 'like', "%{$this->search}%")))
            ->orderByDesc('is_head_office')
            ->orderBy('name')
            ->paginate(12);

        $cashBalances = [];
        foreach ($branches as $b) {
            $cashBalances[$b->id] = TransactionService::cashBalance($b->id);
        }

        return view('livewire.branches.branch-manager', compact('branches', 'cashBalances'));
    }
}
