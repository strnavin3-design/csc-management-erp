<?php

namespace Tests\Feature;

use App\Livewire\Aeps\AepsRegister;
use App\Livewire\Services\ServiceCatalog;
use App\Livewire\Services\ServiceOrders;
use App\Livewire\Tasks\WorkAssignments;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WorkAssignment;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_can_create_service_order_aeps_and_task(): void
    {
        $sa = User::query()->where('email', 'superadmin@cscerp.local')->firstOrFail();
        $operator = User::query()->where('email', 'operator@cscerp.local')->firstOrFail();
        $customer = Customer::query()->firstOrFail();
        $service = Service::query()->where('code', 'PAN-NEW')->firstOrFail();
        $wallet = Wallet::query()->where('branch_id', $customer->branch_id)->firstOrFail();

        // 1. Add Service
        Livewire::actingAs($sa)->test(ServiceCatalog::class)
            ->call('openCreate')
            ->assertSet('showModal', true)
            ->set('code', 'tst-new-01')
            ->set('name', 'Test Live Service')
            ->set('govt_fee', '')
            ->set('service_fee', '50')
            ->set('turnaround_days', '')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false)
            ->assertDispatched('toast');

        $this->assertDatabaseHas('services', ['code' => 'TST-NEW-01', 'govt_fee' => 0.00, 'service_fee' => 50.00]);

        // 2. Create Service Order
        Livewire::actingAs($sa)->test(ServiceOrders::class)
            ->call('openCreate')
            ->set('branch_id', $customer->branch_id)
            ->set('customer_id', $customer->id)
            ->set('service_id', $service->id)
            ->set('wallet_id', $wallet->id)
            ->set('payment_mode', 'cash')
            ->set('paid_amount', (string) ($service->govt_fee + $service->service_fee))
            ->call('createOrder')
            ->assertHasNoErrors()
            ->assertSet('showCreateModal', false)
            ->assertDispatched('toast');

        // 3. Record AEPS Manual Entry
        Livewire::actingAs($sa)->test(AepsRegister::class)
            ->call('openCreate')
            ->set('branch_id', $customer->branch_id)
            ->set('customer_name', 'Sita Devi')
            ->set('aadhaar_last4', '4821')
            ->set('bank_name', 'State Bank of India')
            ->set('transaction_type', 'withdrawal')
            ->set('rrn_utr', 'RRNTEST123456789')
            ->set('amount', '1000')
            ->set('customer_fee', '10')
            ->set('commission_earned', '')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false)
            ->assertDispatched('toast');

        $this->assertDatabaseHas('aeps_transactions', ['rrn_utr' => 'RRNTEST123456789', 'aadhaar_last4' => '4821']);

        // 4. Assign Task
        Livewire::actingAs($sa)->test(WorkAssignments::class)
            ->call('openCreate')
            ->set('branch_id', $customer->branch_id)
            ->set('title', 'Deliver PAN Card')
            ->set('assigned_to', $operator->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showCreateModal', false)
            ->assertDispatched('toast');

        $this->assertDatabaseHas('work_assignments', ['title' => 'Deliver PAN Card', 'assigned_to' => $operator->id]);
    }

    public function test_operator_can_create_order_aeps_and_self_assigned_task_only(): void
    {
        $operator = User::query()->where('email', 'operator@cscerp.local')->firstOrFail();
        $sa = User::query()->where('email', 'superadmin@cscerp.local')->firstOrFail();
        $customer = Customer::query()->where('branch_id', $operator->branch_id)->firstOrFail();
        $service = Service::query()->where('code', 'AYU-CRD')->firstOrFail();

        // Operator creates Service Order
        Livewire::actingAs($operator)->test(ServiceOrders::class)
            ->call('openCreate')
            ->set('customer_id', $customer->id)
            ->set('service_id', $service->id)
            ->set('payment_mode', 'cash')
            ->set('paid_amount', '40')
            ->call('createOrder')
            ->assertHasNoErrors()
            ->assertDispatched('toast');

        // Operator records AEPS manual entry
        Livewire::actingAs($operator)->test(AepsRegister::class)
            ->call('openCreate')
            ->set('customer_name', 'Mohan Lal')
            ->set('aadhaar_last4', '9182')
            ->set('bank_name', 'Bank of Baroda')
            ->set('transaction_type', 'deposit')
            ->set('rrn_utr', 'RRNOP1122334455')
            ->set('amount', '2000')
            ->set('customer_fee', '10')
            ->set('commission_earned', '5')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast');

        // Operator creates a self-task (even if payload tries assigning to someone else, server enforces self!)
        Livewire::actingAs($operator)->test(WorkAssignments::class)
            ->call('openCreate')
            ->set('title', 'Operator Follow-up Call')
            ->set('assigned_to', $sa->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast');

        $task = WorkAssignment::query()->where('title', 'Operator Follow-up Call')->firstOrFail();
        $this->assertSame($operator->id, $task->assigned_to);
    }

    public function test_validation_errors_fire_cleanly_on_missing_required_fields(): void
    {
        $sa = User::query()->where('email', 'superadmin@cscerp.local')->firstOrFail();

        Livewire::actingAs($sa)->test(ServiceCatalog::class)
            ->call('openCreate')
            ->set('code', '')
            ->set('name', '')
            ->call('save')
            ->assertHasErrors(['code', 'name']);

        Livewire::actingAs($sa)->test(ServiceOrders::class)
            ->call('openCreate')
            ->set('customer_id', null)
            ->set('service_id', null)
            ->call('createOrder')
            ->assertHasErrors(['customer_id', 'service_id']);

        Livewire::actingAs($sa)->test(AepsRegister::class)
            ->call('openCreate')
            ->set('aadhaar_last4', '123456')
            ->set('rrn_utr', '')
            ->call('save')
            ->assertHasErrors(['customer_name', 'aadhaar_last4', 'bank_name', 'rrn_utr']);

        Livewire::actingAs($sa)->test(WorkAssignments::class)
            ->call('openCreate')
            ->set('title', '')
            ->call('save')
            ->assertHasErrors(['title']);
    }
}
