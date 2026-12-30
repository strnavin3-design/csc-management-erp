<?php

namespace App\Livewire\Customers;

use App\Models\Branch;
use App\Models\Customer;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Support\BranchContext;
use App\Support\ComplianceGuard;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Customers')]
class CustomerList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $kycFilter = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public ?int $branch_id = null;
    public string $full_name = '';
    public string $guardian_name = '';
    public string $phone = '';
    public string $alt_phone = '';
    public string $email = '';
    public ?string $date_of_birth = null;
    public string $gender = 'male';
    public string $address = '';
    public string $village_city = '';
    public string $district = '';
    public string $state = '';
    public string $pincode = '';
    public string $aadhaar_last4 = '';
    public string $pan_masked = '';
    public string $occupation = '';
    public string $kyc_status = 'pending';
    public string $notes = '';
    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('customers.manage'), 403);
        $this->reset([
            'editingId', 'full_name', 'guardian_name', 'phone', 'alt_phone', 'email',
            'date_of_birth', 'address', 'village_city', 'district', 'state', 'pincode',
            'aadhaar_last4', 'pan_masked', 'occupation', 'notes',
        ]);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->gender = 'male';
        $this->kyc_status = 'pending';
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('customers.manage'), 403);
        $c = Customer::query()->findOrFail($id);
        BranchContext::authorizeBranchAccess($c->branch_id);

        $this->editingId = $c->id;
        $this->branch_id = $c->branch_id;
        $this->full_name = $c->full_name;
        $this->guardian_name = (string) $c->guardian_name;
        $this->phone = $c->phone;
        $this->alt_phone = (string) $c->alt_phone;
        $this->email = (string) $c->email;
        $this->date_of_birth = $c->date_of_birth?->format('Y-m-d');
        $this->gender = (string) ($c->gender ?: 'male');
        $this->address = (string) $c->address;
        $this->village_city = (string) $c->village_city;
        $this->district = (string) $c->district;
        $this->state = (string) $c->state;
        $this->pincode = (string) $c->pincode;
        $this->aadhaar_last4 = (string) $c->aadhaar_last4;
        $this->pan_masked = (string) $c->pan_masked;
        $this->occupation = (string) $c->occupation;
        $this->kyc_status = $c->kyc_status;
        $this->notes = (string) $c->notes;
        $this->is_active = $c->is_active;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('customers.manage'), 403);
        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $validated = $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'alt_phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female,other'],
            'address' => ['nullable', 'string', 'max:500'],
            'village_city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:12'],
            'aadhaar_last4' => ['nullable', 'regex:/^\d{4}$/'],
            'pan_masked' => ['nullable', 'string', 'max:20'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'kyc_status' => ['required', 'in:pending,verified,rejected'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ], [
            'aadhaar_last4.regex' => 'Only the last 4 digits of Aadhaar may be stored (never enter full 12-digit Aadhaar).',
        ]);

        ComplianceGuard::assertNoForbiddenSensitiveFields($validated);
        $validated['aadhaar_last4'] = ComplianceGuard::sanitizeAadhaarLast4($validated['aadhaar_last4'] ?? null);
        $validated['date_of_birth'] = $validated['date_of_birth'] ?: null;

        if ($this->editingId) {
            $customer = Customer::query()->findOrFail($this->editingId);
            BranchContext::authorizeBranchAccess($customer->branch_id);
            $customer->update($validated);
            AuditService::log('updated', 'customers', "Updated customer {$customer->customer_code}", $customer, $customer->customer_code);
            session()->flash('toast_success', 'Customer updated successfully.');
        } else {
            $validated['customer_code'] = ReferenceGenerator::next('CUST', now()->format('Y'));
            $validated['created_by'] = auth()->id();
            $customer = Customer::query()->create($validated);
            AuditService::log('created', 'customers', "Created customer {$customer->customer_code} ({$customer->full_name})", $customer, $customer->customer_code);
            session()->flash('toast_success', "Customer {$customer->customer_code} registered.");
        }

        $this->showModal = false;
    }

    public function render()
    {
        $customers = Customer::query()->forActiveBranch()->with('branch')
            ->withCount(['serviceOrders', 'loans'])
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub
                ->where('full_name', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")
                ->orWhere('customer_code', 'like', "%{$this->search}%")
                ->orWhere('aadhaar_last4', 'like', "%{$this->search}%")))
            ->when($this->kycFilter, fn ($q) => $q->where('kyc_status', $this->kycFilter))
            ->orderByDesc('id')
            ->paginate(12);

        $balances = [];
        foreach ($customers as $c) {
            $balances[$c->id] = $c->currentBalance();
        }

        return view('livewire.customers.customer-list', [
            'customers' => $customers,
            'balances' => $balances,
            'branches' => BranchContext::accessibleBranches(),
        ]);
    }
}
