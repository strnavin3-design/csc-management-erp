<?php

namespace App\Livewire\Services;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\AuditService;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('CSC Service Catalog')]
class ServiceCatalog extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $categoryFilter = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public ?int $service_category_id = null;
    public string $code = '';
    public string $name = '';
    public string $govt_fee = '0.00';
    public string $service_fee = '50.00';
    public bool $uses_wallet = true;
    public int|string $turnaround_days = 3;
    public string $required_documents = '';
    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('services.manage'), 403);
        $this->reset(['editingId', 'code', 'name', 'required_documents']);
        $this->service_category_id = ServiceCategory::query()->orderBy('sort_order')->value('id');
        $this->govt_fee = '0.00';
        $this->service_fee = '50.00';
        $this->uses_wallet = true;
        $this->turnaround_days = 3;
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('services.manage'), 403);
        $s = Service::query()->findOrFail($id);
        $this->editingId = $s->id;
        $this->service_category_id = $s->service_category_id;
        $this->code = $s->code;
        $this->name = $s->name;
        $this->govt_fee = (string) $s->govt_fee;
        $this->service_fee = (string) $s->service_fee;
        $this->uses_wallet = $s->uses_wallet;
        $this->turnaround_days = $s->turnaround_days;
        $this->required_documents = (string) $s->required_documents;
        $this->is_active = $s->is_active;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('services.manage'), 403);

        // Normalize blank numeric fields safely
        $this->code = strtoupper(trim($this->code));
        $this->name = trim($this->name);
        $this->govt_fee = trim($this->govt_fee) === '' ? '0.00' : $this->govt_fee;
        $this->service_fee = trim($this->service_fee) === '' ? '0.00' : $this->service_fee;
        $this->turnaround_days = trim((string) $this->turnaround_days) === '' ? 1 : (int) $this->turnaround_days;

        $data = $this->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'code' => ['required', 'string', 'max:30', 'unique:services,code,' . ($this->editingId ?? 'NULL')],
            'name' => ['required', 'string', 'max:150'],
            'govt_fee' => ['required', 'numeric', 'min:0'],
            'service_fee' => ['required', 'numeric', 'min:0'],
            'uses_wallet' => ['boolean'],
            'turnaround_days' => ['required', 'integer', 'min:1'],
            'required_documents' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $data['govt_fee'] = Money::normalize($data['govt_fee']);
        $data['service_fee'] = Money::normalize($data['service_fee']);

        if ($this->editingId) {
            $svc = Service::query()->findOrFail($this->editingId);
            $svc->update($data);
            AuditService::log('updated', 'services', "Updated service {$svc->code}", $svc, $svc->code);
            $msg = "Service {$svc->code} updated successfully.";
        } else {
            $svc = Service::query()->create($data);
            AuditService::log('created', 'services', "Created service {$svc->code}", $svc, $svc->code);
            $msg = "Service {$svc->code} added to catalog.";
        }

        $this->showModal = false;
        session()->flash('toast_success', $msg);
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function render()
    {
        return view('livewire.services.service-catalog', [
            'services' => Service::query()->with('category')->withCount('orders')
                ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%"))
                ->when($this->categoryFilter, fn ($q) => $q->where('service_category_id', $this->categoryFilter))
                ->orderBy('service_category_id')->orderBy('name')
                ->paginate(15),
            'categories' => ServiceCategory::query()->orderBy('sort_order')->get(),
        ]);
    }
}
