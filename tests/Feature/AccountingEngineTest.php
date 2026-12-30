<?php

namespace Tests\Feature;

use App\Exceptions\AccountingException;
use App\Exceptions\ImmutableRecordException;
use App\Models\Account;
use App\Models\Branch;
use App\Models\CashClosing;
use App\Models\Customer;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\User;
use App\Models\Wallet;
use App\Services\ReportService;
use App\Services\TransactionService;
use App\Support\Money;
use Database\Seeders\ChartOfAccountsSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingEngineTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;
    private User $admin;
    private TransactionService $tx;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ChartOfAccountsSeeder::class);
        $this->seed(MasterDataSeeder::class);

        $this->branch = Branch::query()->create([
            'code' => 'T-HO',
            'name' => 'Test HQ',
            'is_head_office' => true,
            'is_active' => true,
        ]);

        $this->admin = User::query()->create([
            'branch_id' => $this->branch->id,
            'name' => 'Test Super Admin',
            'email' => 'sa@test.local',
            'password' => 'Password@123',
            'is_active' => true,
        ]);
        $this->admin->assignRole('super_admin');
        $this->actingAs($this->admin);
        $this->tx = new TransactionService();
    }

    public function test_unbalanced_journal_entry_is_rejected(): void
    {
        $cash = TransactionService::accountByCode(TransactionService::ACC_CASH);
        $cap = TransactionService::accountByCode(TransactionService::ACC_CAPITAL);

        $this->expectException(AccountingException::class);
        $this->tx->post([
            'branch_id' => $this->branch->id,
            'transaction_type' => 'manual_journal',
            'transaction_date' => now()->toDateString(),
            'description' => 'Unbalanced test entry',
            'lines' => [
                ['account_id' => $cash->id, 'debit' => '500.00'],
                ['account_id' => $cap->id, 'credit' => '499.99'],
            ],
        ]);
    }

    public function test_posted_records_are_immutable_against_update_and_delete(): void
    {
        $cash = TransactionService::accountByCode(TransactionService::ACC_CASH);
        $cap = TransactionService::accountByCode(TransactionService::ACC_CAPITAL);

        $tx = $this->tx->post([
            'branch_id' => $this->branch->id,
            'transaction_type' => 'opening_balance',
            'transaction_date' => now()->toDateString(),
            'description' => 'Initial capital',
            'lines' => [
                ['account_id' => $cash->id, 'debit' => '10000.00'],
                ['account_id' => $cap->id, 'credit' => '10000.00'],
            ],
        ]);

        try {
            $tx->update(['description' => 'Tampered']);
            $this->fail('FinancialTransaction update must throw ImmutableRecordException.');
        } catch (ImmutableRecordException) {
            $this->assertTrue(true);
        }

        try {
            JournalEntry::query()->first()->delete();
            $this->fail('JournalEntry delete must throw ImmutableRecordException.');
        } catch (ImmutableRecordException) {
            $this->assertTrue(true);
        }

        try {
            JournalLine::query()->first()->delete();
            $this->fail('JournalLine delete must throw ImmutableRecordException.');
        } catch (ImmutableRecordException) {
            $this->assertTrue(true);
        }
    }

    public function test_reversal_creates_mirror_entries_and_zeros_balances(): void
    {
        $cash = TransactionService::accountByCode(TransactionService::ACC_CASH);
        $income = TransactionService::accountByCode(TransactionService::ACC_CSC_SERVICE_FEE);
        $cust = Customer::query()->create([
            'customer_code' => 'CUST-T1',
            'branch_id' => $this->branch->id,
            'full_name' => 'Raju Test',
            'phone' => '9999999991',
            'kyc_status' => 'verified',
        ]);

        $orig = $this->tx->post([
            'branch_id' => $this->branch->id,
            'transaction_type' => 'csc_order',
            'transaction_date' => now()->toDateString(),
            'description' => 'Test Order',
            'payment_mode' => 'cash',
            'lines' => [
                ['account_id' => $cash->id, 'debit' => '250.00'],
                ['account_id' => $income->id, 'credit' => '250.00'],
            ],
            'customer_ledger' => [
                'customer_id' => $cust->id,
                'entry_type' => 'service_order',
                'debit' => '250.00',
                'credit' => '0.00',
            ],
            'receipt' => [
                'receipt_type' => 'service_order',
                'payer_name' => $cust->full_name,
                'amount' => '250.00',
                'payment_mode' => 'cash',
                'customer_id' => $cust->id,
            ],
        ]);

        $this->assertSame('250.00', TransactionService::cashBalance($this->branch->id));
        $this->assertSame('250.00', $cust->currentBalance());

        $rev = $this->tx->reverse($orig, 'Customer cancelled order before filing');

        $this->assertSame('reversed', $orig->fresh()->status);
        $this->assertSame('reversed', $orig->receipt->fresh()->status);
        $this->assertSame('reversal', $rev->transaction_type);
        $this->assertSame('0.00', TransactionService::cashBalance($this->branch->id));
        $this->assertSame('0.00', $cust->currentBalance());

        $tb = ReportService::trialBalance($this->branch->id);
        $this->assertTrue($tb['is_balanced']);
    }

    public function test_daily_cash_closing_lock_blocks_backdated_cash_entry(): void
    {
        $cash = TransactionService::accountByCode(TransactionService::ACC_CASH);
        $cap = TransactionService::accountByCode(TransactionService::ACC_CAPITAL);
        $closedDate = now()->subDay()->toDateString();

        CashClosing::query()->create([
            'closing_no' => 'CLS-LOCK-1',
            'branch_id' => $this->branch->id,
            'closing_date' => $closedDate,
            'opening_balance' => '0.00',
            'total_inflow' => '0.00',
            'total_outflow' => '0.00',
            'expected_closing' => '0.00',
            'physical_counted' => '0.00',
            'variance' => '0.00',
            'status' => 'approved',
            'submitted_by' => $this->admin->id,
            'approved_by' => $this->admin->id,
        ]);

        $this->expectException(AccountingException::class);
        $this->tx->post([
            'branch_id' => $this->branch->id,
            'transaction_type' => 'opening_balance',
            'transaction_date' => $closedDate,
            'description' => 'Attempted backdated cash entry',
            'payment_mode' => 'cash',
            'lines' => [
                ['account_id' => $cash->id, 'debit' => '500.00'],
                ['account_id' => $cap->id, 'credit' => '500.00'],
            ],
        ]);
    }

    public function test_wallet_prevents_negative_overdraft(): void
    {
        $walGl = Account::query()->create(['code' => '1099', 'name' => 'Test Wallet', 'type' => 'asset', 'subtype' => 'wallet']);
        $wallet = Wallet::query()->create([
            'branch_id' => $this->branch->id,
            'account_id' => $walGl->id,
            'name' => 'Test Wallet',
            'provider' => 'Digital Seva',
            'wallet_code' => 'WL-T1',
            'low_balance_threshold' => '100.00',
        ]);
        $exp = TransactionService::accountByCode(TransactionService::ACC_MISC_EXPENSE);

        $this->expectException(AccountingException::class);
        $this->tx->post([
            'branch_id' => $this->branch->id,
            'transaction_type' => 'wallet_usage',
            'transaction_date' => now()->toDateString(),
            'description' => 'Attempt overdraft',
            'lines' => [
                ['account_id' => $exp->id, 'debit' => '500.00'],
                ['account_id' => $walGl->id, 'credit' => '500.00'],
            ],
            'wallet_ledger' => [
                'wallet_id' => $wallet->id,
                'entry_type' => 'usage',
                'credit' => '500.00',
            ],
        ]);
    }
}
