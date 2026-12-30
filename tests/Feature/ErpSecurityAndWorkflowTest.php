<?php

namespace Tests\Feature;

use App\Services\BackupService;
use App\Services\ReportService;
use App\Support\ComplianceGuard;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ErpSecurityAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_compliance_guard_blocks_biometrics_pins_otps_and_full_aadhaar(): void
    {
        foreach (['biometric', 'fingerprint', 'otp', 'pin', 'mpin', 'aadhaar_full'] as $key) {
            try {
                ComplianceGuard::assertNoForbiddenSensitiveFields([$key => 'secret']);
                $this->fail("Expected ValidationException for forbidden key '{$key}'.");
            } catch (ValidationException) {
                $this->assertTrue(true);
            }
        }

        $this->assertSame('4821', ComplianceGuard::sanitizeAadhaarLast4('4821'));

        $this->expectException(ValidationException::class);
        ComplianceGuard::sanitizeAadhaarLast4('123456789012');
    }

    public function test_seeded_demo_database_is_perfectly_balanced(): void
    {
        $tb = ReportService::trialBalance();
        $bs = ReportService::balanceSheet();

        $this->assertTrue($tb['is_balanced'], "Trial Balance out of balance: Dr={$tb['total_debit']} Cr={$tb['total_credit']}");
        $this->assertTrue($bs['is_balanced'], "Balance Sheet out of balance: A={$bs['total_assets']} L+E={$bs['total_liabilities_and_equity']}");
    }

    public function test_role_based_access_control_restricts_operator_from_admin_routes(): void
    {
        $operator = \App\Models\User::query()->where('email', 'operator@cscerp.local')->firstOrFail();

        $this->actingAs($operator)->get(route('dashboard'))->assertOk();
        $this->actingAs($operator)->get(route('services.orders'))->assertOk();
        $this->actingAs($operator)->get(route('aeps.index'))->assertOk();
        $this->actingAs($operator)->get(route('receipts.index'))->assertOk();

        // Operator MUST be blocked from Super Admin / Admin / Accountant routes
        $this->actingAs($operator)->get(route('backups.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('settings.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('users.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('accounting.journals'))->assertForbidden();
        $this->actingAs($operator)->get(route('staff.payroll'))->assertForbidden();
    }

    public function test_super_admin_can_access_all_core_routes_and_exports(): void
    {
        $sa = \App\Models\User::query()->where('email', 'superadmin@cscerp.local')->firstOrFail();

        foreach ([
            'dashboard', 'branches.index', 'users.index', 'customers.index',
            'services.catalog', 'services.orders', 'aeps.index', 'receipts.index',
            'loans.index', 'loans.products', 'finance.companies', 'finance.collections',
            'cash.book', 'cash.closing', 'banking.accounts', 'banking.transactions',
            'wallets.index', 'income-expense.index', 'accounting.coa',
            'accounting.journals', 'accounting.trial-balance', 'staff.index',
            'staff.payroll', 'tasks.index', 'reports.index', 'audit.index',
            'backups.index', 'settings.index', 'notifications.index', 'profile',
        ] as $routeName) {
            $this->actingAs($sa)->get(route($routeName))->assertOk();
        }

        // PDF & Excel exports
        $this->actingAs($sa)->get(route('reports.pdf', ['type' => 'trial_balance']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($sa)->get(route('reports.excel', ['type' => 'day_book']))
            ->assertOk();

        // Printable receipt
        $receipt = \App\Models\Receipt::query()->firstOrFail();
        $this->actingAs($sa)->get(route('receipts.print', $receipt))->assertOk();
        $this->actingAs($sa)->get(route('receipts.pdf', $receipt))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_database_backup_creates_verified_sql_file(): void
    {
        $sa = \App\Models\User::query()->where('email', 'superadmin@cscerp.local')->firstOrFail();
        $backup = BackupService::createDatabaseBackup('PHPUnit verification backup', $sa->id);

        $this->assertGreaterThan(100, $backup->size_bytes);
        $this->assertNotEmpty($backup->sha256);
        $this->assertDatabaseHas('backups', ['id' => $backup->id, 'status' => 'completed']);
    }
}
