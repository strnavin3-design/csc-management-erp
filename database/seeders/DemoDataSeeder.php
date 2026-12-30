<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AepsTransaction;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Branch;
use App\Models\CashClosing;
use App\Models\CashClosingDenomination;
use App\Models\Customer;
use App\Models\FinanceCollection;
use App\Models\FinanceCompany;
use App\Models\IncomeExpenseCategory;
use App\Models\IncomeExpenseEntry;
use App\Models\Loan;
use App\Models\LoanProduct;
use App\Models\LoanRepayment;
use App\Models\LoanSchedule;
use App\Models\SalaryRecord;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderLog;
use App\Models\StaffAttendance;
use App\Models\StaffProfile;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WorkAssignment;
use App\Models\WorkAssignmentComment;
use App\Notifications\SystemAlertNotification;
use App\Services\LoanCalculator;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Guard so demo data doesn't duplicate on repeated seed runs
        if (Branch::query()->exists()) {
            return;
        }

        $txService = new TransactionService();

        // 1. Branches
        $hq = Branch::query()->create([
            'code' => 'HO-VNS',
            'name' => 'Varanasi Head Office',
            'csc_id' => 'CSC-UP-VNS-001',
            'phone' => '9876543210',
            'email' => 'ho@bharatsevacsc.in',
            'address' => 'Station Road, Main Market',
            'city' => 'Varanasi',
            'state' => 'Uttar Pradesh',
            'pincode' => '221001',
            'gstin' => '09AABCB1234F1Z5',
            'is_head_office' => true,
            'is_active' => true,
        ]);
        $br2 = Branch::query()->create([
            'code' => 'BR-MGL',
            'name' => 'Mughalsarai Branch',
            'csc_id' => 'CSC-UP-MGL-002',
            'phone' => '9876543211',
            'email' => 'mgl@bharatsevacsc.in',
            'address' => 'GT Road, Near Bus Stand',
            'city' => 'Chandauli',
            'state' => 'Uttar Pradesh',
            'pincode' => '232101',
            'is_head_office' => false,
            'is_active' => true,
        ]);
        $br3 = Branch::query()->create([
            'code' => 'BR-JNP',
            'name' => 'Jaunpur Kendra',
            'csc_id' => 'CSC-UP-JNP-003',
            'phone' => '9876543212',
            'email' => 'jnp@bharatsevacsc.in',
            'address' => 'Civil Lines Chowk',
            'city' => 'Jaunpur',
            'state' => 'Uttar Pradesh',
            'pincode' => '222001',
            'is_head_office' => false,
            'is_active' => true,
        ]);

        // 2. Users for all 7 roles
        $pw = Hash::make('Password@123');
        $usersSpec = [
            ['EMP-001', 'Rajesh Tiwari', 'superadmin@cscerp.local', '9800000001', $hq->id, 'super_admin', 'Managing Director', 45000],
            ['EMP-002', 'Anita Mishra', 'admin@cscerp.local', '9800000002', $hq->id, 'admin', 'Operations Admin', 35000],
            ['EMP-003', 'Vikas Dubey', 'manager@cscerp.local', '9800000003', $hq->id, 'branch_manager', 'Branch Manager (HO)', 28000],
            ['EMP-004', 'Suresh Agarwal', 'accountant@cscerp.local', '9800000004', $hq->id, 'accountant', 'Senior Accountant', 26000],
            ['EMP-005', 'Priya Singh', 'operator@cscerp.local', '9800000005', $hq->id, 'operator', 'CSC Operator', 16000],
            ['EMP-006', 'Deepak Gupta', 'cashier@cscerp.local', '9800000006', $hq->id, 'cashier', 'Counter Cashier', 15000],
            ['EMP-007', 'Manoj Yadav', 'field@cscerp.local', '9800000007', $hq->id, 'field_staff', 'Field Collection Officer', 14000],
            ['EMP-008', 'Neha Verma', 'manager.mgl@cscerp.local', '9800000008', $br2->id, 'branch_manager', 'Branch Manager (MGL)', 25000],
            ['EMP-009', 'Amit Patel', 'operator.mgl@cscerp.local', '9800000009', $br2->id, 'operator', 'CSC Operator (MGL)', 15000],
            ['EMP-010', 'Rohan Kumar', 'operator.jnp@cscerp.local', '9800000010', $br3->id, 'operator', 'CSC Operator (JNP)', 14500],
        ];

        $users = [];
        $staffProfiles = [];
        foreach ($usersSpec as [$code, $name, $email, $phone, $branchId, $role, $designation, $salary]) {
            $u = User::query()->create([
                'branch_id' => $branchId,
                'employee_code' => $code,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => $pw,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            $u->assignRole($role);
            $u->branches()->syncWithoutDetaching([$branchId]);
            $users[$role === 'branch_manager' && $branchId === $br2->id ? 'mgl_manager' : ($role === 'operator' && $branchId === $br2->id ? 'mgl_op' : ($role === 'operator' && $branchId === $br3->id ? 'jnp_op' : $role))] = $u;

            $staffProfiles[] = StaffProfile::query()->create([
                'user_id' => $u->id,
                'branch_id' => $branchId,
                'employee_code' => $code,
                'designation' => $designation,
                'joining_date' => now()->subMonths(rand(4, 24))->toDateString(),
                'base_salary' => $salary,
                'commission_rate' => $role === 'field_staff' ? 2.00 : ($role === 'operator' ? 1.00 : 0.00),
                'emergency_contact' => 'Family Contact',
                'emergency_phone' => '99000' . substr($phone, -5),
                'bank_name' => 'State Bank of India',
                'bank_account_last4' => substr($phone, -4),
                'status' => 'active',
            ]);
        }

        $superAdmin = $users['super_admin'];
        $operator = $users['operator'];
        $cashier = $users['cashier'];
        $fieldStaff = $users['field_staff'];
        $manager = $users['branch_manager'];

        // 3. Dedicated GL Accounts & Bank Accounts
        $bankControl = Account::query()->where('code', TransactionService::ACC_BANK_DEFAULT)->firstOrFail();
        $walletControl = Account::query()->where('code', TransactionService::ACC_WALLET_DEFAULT)->firstOrFail();
        $cashAcc = Account::query()->where('code', TransactionService::ACC_CASH)->firstOrFail();
        $capitalAcc = Account::query()->where('code', TransactionService::ACC_CAPITAL)->firstOrFail();

        $glBankHq = Account::query()->create(['code' => '1021', 'name' => 'SBI Current A/C - HO', 'type' => 'asset', 'subtype' => 'bank', 'parent_id' => $bankControl->id, 'branch_id' => $hq->id, 'is_system' => true, 'allow_manual_journal' => true]);
        $glBankMgl = Account::query()->create(['code' => '1022', 'name' => 'HDFC Current A/C - MGL', 'type' => 'asset', 'subtype' => 'bank', 'parent_id' => $bankControl->id, 'branch_id' => $br2->id, 'is_system' => true, 'allow_manual_journal' => true]);
        $glBankJnp = Account::query()->create(['code' => '1023', 'name' => 'PNB Current A/C - JNP', 'type' => 'asset', 'subtype' => 'bank', 'parent_id' => $bankControl->id, 'branch_id' => $br3->id, 'is_system' => true, 'allow_manual_journal' => true]);

        $bankHq = BankAccount::query()->create(['branch_id' => $hq->id, 'account_id' => $glBankHq->id, 'bank_name' => 'State Bank of India', 'account_holder' => 'Bharat Seva CSC HO', 'account_number' => '389100450128', 'ifsc_code' => 'SBIN0001234', 'branch_name' => 'Varanasi Main', 'account_type' => 'current', 'opening_balance' => 350000.00]);
        $bankMgl = BankAccount::query()->create(['branch_id' => $br2->id, 'account_id' => $glBankMgl->id, 'bank_name' => 'HDFC Bank', 'account_holder' => 'Bharat Seva CSC MGL', 'account_number' => '50200078912345', 'ifsc_code' => 'HDFC0002345', 'branch_name' => 'Mughalsarai', 'account_type' => 'current', 'opening_balance' => 150000.00]);
        $bankJnp = BankAccount::query()->create(['branch_id' => $br3->id, 'account_id' => $glBankJnp->id, 'bank_name' => 'Punjab National Bank', 'account_holder' => 'Bharat Seva CSC JNP', 'account_number' => '412000991234', 'ifsc_code' => 'PUNB0041200', 'branch_name' => 'Jaunpur Civil Lines', 'account_type' => 'current', 'opening_balance' => 90000.00]);

        // 4. Dedicated Wallets
        $glWalHq1 = Account::query()->create(['code' => '1031', 'name' => 'Digital Seva Wallet - HO', 'type' => 'asset', 'subtype' => 'wallet', 'parent_id' => $walletControl->id, 'branch_id' => $hq->id, 'is_system' => true]);
        $glWalHq2 = Account::query()->create(['code' => '1032', 'name' => 'PayNearby Wallet - HO', 'type' => 'asset', 'subtype' => 'wallet', 'parent_id' => $walletControl->id, 'branch_id' => $hq->id, 'is_system' => true]);
        $glWalMgl = Account::query()->create(['code' => '1033', 'name' => 'Digital Seva Wallet - MGL', 'type' => 'asset', 'subtype' => 'wallet', 'parent_id' => $walletControl->id, 'branch_id' => $br2->id, 'is_system' => true]);

        $walHq1 = Wallet::query()->create(['branch_id' => $hq->id, 'account_id' => $glWalHq1->id, 'name' => 'CSC Digital Seva Portal', 'provider' => 'Digital Seva', 'wallet_code' => 'WL-HO-DSC', 'low_balance_threshold' => 5000.00]);
        $walHq2 = Wallet::query()->create(['branch_id' => $hq->id, 'account_id' => $glWalHq2->id, 'name' => 'Utility Recharge Wallet', 'provider' => 'BBPS / PayNearby', 'wallet_code' => 'WL-HO-RCH', 'low_balance_threshold' => 3000.00]);
        $walMgl = Wallet::query()->create(['branch_id' => $br2->id, 'account_id' => $glWalMgl->id, 'name' => 'CSC Digital Seva (MGL)', 'provider' => 'Digital Seva', 'wallet_code' => 'WL-MGL-DSC', 'low_balance_threshold' => 4000.00]);

        // 5. Opening capital transactions (real double-entry postings!)
        $openDate = now()->subDays(25)->toDateString();
        $openingEntries = [
            [$hq->id, $cashAcc->id, 180000.00, 'Opening cash in hand - Varanasi Head Office'],
            [$hq->id, $glBankHq->id, 350000.00, 'Opening SBI Current A/C balance - HO'],
            [$br2->id, $cashAcc->id, 75000.00, 'Opening cash in hand - Mughalsarai Branch'],
            [$br2->id, $glBankMgl->id, 150000.00, 'Opening HDFC Current A/C balance - MGL'],
            [$br3->id, $cashAcc->id, 45000.00, 'Opening cash in hand - Jaunpur Kendra'],
            [$br3->id, $glBankJnp->id, 90000.00, 'Opening PNB Current A/C balance - JNP'],
        ];
        foreach ($openingEntries as [$bId, $assetId, $amt, $desc]) {
            $txService->post([
                'branch_id' => $bId,
                'transaction_type' => 'opening_balance',
                'transaction_date' => $openDate,
                'description' => $desc,
                'payment_mode' => 'internal',
                'created_by' => $superAdmin->id,
                'ignore_closing_lock' => true,
                'lines' => [
                    ['account_id' => $assetId, 'debit' => $amt, 'memo' => $desc],
                    ['account_id' => $capitalAcc->id, 'credit' => $amt, 'memo' => 'Owner capital contribution'],
                ],
            ]);
        }

        // Initial wallet top-ups from bank accounts
        $topups = [
            [$hq->id, $walHq1, $bankHq, 45000.00, now()->subDays(22)->toDateString()],
            [$hq->id, $walHq2, $bankHq, 20000.00, now()->subDays(22)->toDateString()],
            [$br2->id, $walMgl, $bankMgl, 25000.00, now()->subDays(20)->toDateString()],
        ];
        foreach ($topups as [$bId, $wal, $bank, $amt, $dt]) {
            $txService->post([
                'branch_id' => $bId,
                'transaction_type' => 'wallet_topup',
                'transaction_date' => $dt,
                'description' => "Wallet top-up to {$wal->name} from {$bank->bank_name}",
                'payment_mode' => 'bank',
                'created_by' => $superAdmin->id,
                'ignore_closing_lock' => true,
                'lines' => [
                    ['account_id' => $wal->account_id, 'debit' => $amt, 'memo' => 'Wallet load'],
                    ['account_id' => $bank->account_id, 'credit' => $amt, 'memo' => 'Bank transfer to wallet'],
                ],
                'wallet_ledger' => [
                    'wallet_id' => $wal->id,
                    'entry_type' => 'topup',
                    'debit' => $amt,
                    'description' => "Top-up via {$bank->bank_name}",
                ],
            ]);
        }

        // 6. Realistic Customers (strictly last-4 Aadhaar ONLY!)
        $custNames = [
            ['Ramesh Kumar Maurya', 'Shiv Prasad Maurya', '9839100001', '1234', 'ABCPM1234K', 'Lanka', $hq->id, 'verified'],
            ['Sunita Devi', 'Ram Lakhan', '9839100002', '5678', 'BXYPS5678L', 'Sigra', $hq->id, 'verified'],
            ['Mohammad Irfan', 'Abdul Kalam', '9839100003', '9012', 'CDQPI9012M', 'Madanpura', $hq->id, 'verified'],
            ['Geeta Pandey', 'Dinesh Pandey', '9839100004', '3456', null, 'Bhelupur', $hq->id, 'verified'],
            ['Sanjay Vishwakarma', 'Harish Vishwakarma', '9839100005', '7890', 'EFGPV7890N', 'Sarnath', $hq->id, 'pending'],
            ['Kamlesh Chauhan', 'Bhola Chauhan', '9839100006', '4321', null, 'Ramnagar', $hq->id, 'verified'],
            ['Pooja Srivastava', 'Alok Srivastava', '9839100007', '8765', 'GHIJS8765P', 'Mahmoorganj', $hq->id, 'verified'],
            ['Ashok Bind', 'Mangal Bind', '9839100008', '2468', null, 'Mughalsarai', $br2->id, 'verified'],
            ['Rekha Jaiswal', 'Prem Jaiswal', '9839100009', '1357', 'JKLMJ1357Q', 'Chandauli', $br2->id, 'verified'],
            ['Santosh Rajbhar', 'Nandlal Rajbhar', '9839100010', '9753', null, 'Ali Nagar', $br2->id, 'pending'],
            ['Meena Kumari', 'Raju Prasad', '9839100011', '6543', null, 'Civil Lines', $br3->id, 'verified'],
            ['Dharmendra Singh', 'Vijay Singh', '9839100012', '3141', 'NOPQS3141R', 'Line Bazar', $br3->id, 'verified'],
        ];
        $customers = [];
        foreach ($custNames as $i => [$name, $guardian, $phone, $last4, $pan, $area, $bId, $kyc]) {
            $customers[] = Customer::query()->create([
                'customer_code' => sprintf('CUST-2026-%04d', $i + 1),
                'branch_id' => $bId,
                'full_name' => $name,
                'guardian_name' => $guardian,
                'phone' => $phone,
                'village_city' => $area,
                'district' => $bId === $hq->id ? 'Varanasi' : ($bId === $br2->id ? 'Chandauli' : 'Jaunpur'),
                'state' => 'Uttar Pradesh',
                'pincode' => $bId === $hq->id ? '221005' : ($bId === $br2->id ? '232101' : '222001'),
                'aadhaar_last4' => $last4,
                'pan_masked' => $pan ? substr($pan, 0, 2) . 'XXX' . substr($pan, 5) : null,
                'occupation' => ['Shopkeeper', 'Farmer', 'Salaried', 'Homemaker', 'Driver', 'Tailor'][$i % 6],
                'kyc_status' => $kyc,
                'is_active' => true,
                'created_by' => $operator->id,
            ]);
        }

        // 7. CSC Service Orders (with real accounting, wallet deductions, customer ledger & receipts!)
        $services = Service::query()->get()->keyBy('code');
        $serviceFeeAcc = Account::query()->where('code', TransactionService::ACC_CSC_SERVICE_FEE)->firstOrFail();
        $custRecAcc = Account::query()->where('code', TransactionService::ACC_CUSTOMER_RECEIVABLE)->firstOrFail();

        $orderSeeds = [
            [$customers[0], 'PAN-NEW', $walHq1, 200.00, 'cash', 'completed', now()->subDays(12)->toDateString()],
            [$customers[1], 'CERT-INC', $walHq1, 100.00, 'cash', 'completed', now()->subDays(10)->toDateString()],
            [$customers[2], 'BILL-ELC', $walHq2, 20.00, 'cash', 'completed', now()->subDays(8)->toDateString()],
            [$customers[3], 'CERT-CST', $walHq1, 50.00, 'mixed', 'in_progress', now()->subDays(5)->toDateString()],
            [$customers[4], 'PAN-COR', $walHq1, 220.00, 'bank', 'submitted', now()->subDays(3)->toDateString()],
            [$customers[5], 'INS-MOT', $walHq2, 80.00, 'cash', 'completed', now()->subDays(2)->toDateString()],
            [$customers[6], 'AYU-CRD', $walHq1, 40.00, 'cash', 'pending', now()->toDateString()],
            [$customers[7], 'PAN-NEW', $walMgl, 200.00, 'cash', 'completed', now()->subDays(4)->toDateString()],
            [$customers[8], 'CERT-DOM', $walMgl, 100.00, 'cash', 'in_progress', now()->subDays(1)->toDateString()],
            [$customers[9], 'BILL-ELC', $walMgl, 0.00, 'credit', 'pending', now()->toDateString()],
        ];
        foreach ($orderSeeds as [$cust, $svcCode, $wal, $paid, $mode, $status, $dt]) {
            $svc = $services->get($svcCode);
            if (! $svc) {
                continue;
            }
            $total = Money::add($svc->govt_fee, $svc->service_fee);
            $paidStr = Money::normalize($paid);
            $dueStr = Money::sub($total, $paidStr);

            $lines = [];
            if (Money::isPositive($paidStr)) {
                $debitAccId = $mode === 'bank' ? $bankHq->account_id : $cashAcc->id;
                $lines[] = ['account_id' => $debitAccId, 'debit' => $paidStr, 'memo' => "Payment received for {$svc->name}"];
            }
            if (Money::isPositive($dueStr)) {
                $lines[] = ['account_id' => $custRecAcc->id, 'debit' => $dueStr, 'memo' => "Credit receivable from {$cust->full_name}"];
            }
            if ($svc->uses_wallet && Money::isPositive($svc->govt_fee)) {
                $lines[] = ['account_id' => $wal->account_id, 'credit' => $svc->govt_fee, 'memo' => "Portal wallet govt fee deduction"];
                $lines[] = ['account_id' => $serviceFeeAcc->id, 'credit' => $svc->service_fee, 'memo' => "CSC service fee income"];
            } else {
                $lines[] = ['account_id' => $serviceFeeAcc->id, 'credit' => $total, 'memo' => "CSC service fee income"];
            }

            $orderNo = ReferenceGenerator::next('ORD', str_replace('-', '', $dt));
            $tx = $txService->post([
                'branch_id' => $cust->branch_id,
                'transaction_type' => 'csc_order',
                'transaction_date' => $dt,
                'description' => "Service Order {$orderNo} - {$svc->name} ({$cust->full_name})",
                'payment_mode' => $mode,
                'created_by' => $operator->id,
                'ignore_closing_lock' => true,
                'lines' => $lines,
                'customer_ledger' => [
                    'customer_id' => $cust->id,
                    'entry_type' => 'service_order',
                    'debit' => $total,
                    'credit' => $paidStr,
                    'description' => "{$orderNo}: {$svc->name}",
                ],
                'wallet_ledger' => ($svc->uses_wallet && Money::isPositive($svc->govt_fee)) ? [
                    'wallet_id' => $wal->id,
                    'entry_type' => 'usage',
                    'credit' => $svc->govt_fee,
                    'description' => "Govt fee for {$orderNo} ({$svc->code})",
                ] : null,
                'receipt' => Money::isPositive($paidStr) ? [
                    'receipt_type' => 'service_order',
                    'payer_name' => $cust->full_name,
                    'payer_phone' => $cust->phone,
                    'amount' => $paidStr,
                    'payment_mode' => $mode,
                    'customer_id' => $cust->id,
                    'description' => "Order {$orderNo}: {$svc->name}",
                    'line_items' => [
                        ['label' => $svc->name . ' (Govt Fee)', 'amount' => (string) $svc->govt_fee],
                        ['label' => 'CSC Service Fee', 'amount' => (string) $svc->service_fee],
                    ],
                ] : null,
            ]);

            $order = ServiceOrder::query()->create([
                'order_no' => $orderNo,
                'branch_id' => $cust->branch_id,
                'customer_id' => $cust->id,
                'service_id' => $svc->id,
                'assigned_to' => $cust->branch_id === $hq->id ? $operator->id : $users['mgl_op']->id,
                'wallet_id' => $svc->uses_wallet ? $wal->id : null,
                'financial_transaction_id' => $tx->id,
                'order_date' => $dt,
                'expected_date' => now()->parse($dt)->addDays($svc->turnaround_days)->toDateString(),
                'application_ref' => 'ACK' . strtoupper(substr(md5($orderNo), 0, 8)),
                'govt_fee' => $svc->govt_fee,
                'service_fee' => $svc->service_fee,
                'total_amount' => $total,
                'paid_amount' => $paidStr,
                'due_amount' => $dueStr,
                'payment_mode' => $mode,
                'status' => $status,
                'created_by' => $operator->id,
            ]);
            ServiceOrderLog::query()->create([
                'service_order_id' => $order->id,
                'status' => $status,
                'note' => "Order recorded with payment mode {$mode}.",
                'created_by' => $operator->id,
                'created_at' => now()->parse($dt),
            ]);
        }

        // 8. AEPS Manual Register Entries (STRICTLY manual record keeping, last 4 digits ONLY!)
        $aepsSettleAcc = Account::query()->where('code', TransactionService::ACC_AEPS_SETTLEMENT)->firstOrFail();
        $aepsCommAcc = Account::query()->where('code', TransactionService::ACC_AEPS_COMMISSION)->firstOrFail();
        $aepsSeeds = [
            [$hq->id, $customers[0], 'State Bank of India', 'withdrawal', 5000.00, 10.00, 12.50, 'RRN630100112233', now()->subDays(6)->toDateString()],
            [$hq->id, $customers[1], 'Union Bank of India', 'withdrawal', 3000.00, 0.00, 9.00, 'RRN630100112234', now()->subDays(4)->toDateString()],
            [$hq->id, $customers[2], 'Bank of Baroda', 'deposit', 4000.00, 10.00, 8.00, 'RRN630100112235', now()->subDays(2)->toDateString()],
            [$hq->id, $customers[3], 'Punjab National Bank', 'withdrawal', 2000.00, 0.00, 6.00, 'RRN630100112236', now()->toDateString()],
            [$br2->id, $customers[7], 'HDFC Bank', 'withdrawal', 6000.00, 15.00, 15.00, 'RRN630100223344', now()->subDays(1)->toDateString()],
            [$br3->id, $customers[10], 'Bank of India', 'balance_inquiry', 0.00, 0.00, 0.00, 'RRN630100334455', now()->toDateString()],
        ];
        foreach ($aepsSeeds as [$bId, $cust, $bankName, $type, $amt, $fee, $comm, $rrn, $dt]) {
            $tx = null;
            $refNo = ReferenceGenerator::next('AEPS', str_replace('-', '', $dt));
            $amtStr = Money::normalize($amt);
            $feeStr = Money::normalize($fee);
            $commStr = Money::normalize($comm);
            $totalIncome = Money::add($feeStr, $commStr);

            if (Money::isPositive($amtStr) || Money::isPositive($totalIncome)) {
                $lines = [];
                if ($type === 'withdrawal') {
                    // Cash given to customer; settlement receivable from AEPS provider increases
                    $lines[] = ['account_id' => $aepsSettleAcc->id, 'debit' => Money::add($amtStr, $commStr), 'memo' => "AEPS settlement receivable ({$rrn})"];
                    if (Money::isPositive($feeStr)) {
                        $lines[] = ['account_id' => $cashAcc->id, 'debit' => $feeStr, 'memo' => 'AEPS customer service fee'];
                    }
                    $lines[] = ['account_id' => $cashAcc->id, 'credit' => $amtStr, 'memo' => 'Cash disbursed to customer'];
                    if (Money::isPositive($totalIncome)) {
                        $lines[] = ['account_id' => $aepsCommAcc->id, 'credit' => $totalIncome, 'memo' => 'AEPS commission & fee earned'];
                    }
                } elseif ($type === 'deposit') {
                    // Cash received from customer; settlement payable reduces receivable
                    $lines[] = ['account_id' => $cashAcc->id, 'debit' => Money::add($amtStr, $feeStr), 'memo' => 'Cash received for AEPS deposit'];
                    if (Money::isPositive($commStr)) {
                        $lines[] = ['account_id' => $aepsSettleAcc->id, 'debit' => $commStr, 'memo' => 'AEPS deposit commission receivable'];
                    }
                    $lines[] = ['account_id' => $aepsSettleAcc->id, 'credit' => $amtStr, 'memo' => "AEPS deposit settlement ({$rrn})"];
                    if (Money::isPositive($totalIncome)) {
                        $lines[] = ['account_id' => $aepsCommAcc->id, 'credit' => $totalIncome, 'memo' => 'AEPS commission & fee earned'];
                    }
                } else {
                    $lines[] = ['account_id' => $cashAcc->id, 'debit' => $feeStr, 'memo' => 'AEPS inquiry fee'];
                    $lines[] = ['account_id' => $aepsCommAcc->id, 'credit' => $feeStr, 'memo' => 'AEPS fee income'];
                }

                $tx = $txService->post([
                    'branch_id' => $bId,
                    'transaction_type' => 'aeps',
                    'transaction_date' => $dt,
                    'description' => "AEPS Manual {$type} ({$rrn}) - {$cust->full_name} [XXXX-{$cust->aadhaar_last4}]",
                    'payment_mode' => 'cash',
                    'created_by' => $operator->id,
                    'ignore_closing_lock' => true,
                    'lines' => $lines,
                    'receipt' => [
                        'receipt_type' => 'aeps',
                        'payer_name' => $cust->full_name,
                        'payer_phone' => $cust->phone,
                        'amount' => Money::isPositive($amtStr) ? $amtStr : $feeStr,
                        'payment_mode' => 'cash',
                        'customer_id' => $cust->id,
                        'description' => "Manual AEPS " . strtoupper($type) . " | Bank: {$bankName} | RRN: {$rrn} | Aadhaar: XXXX-{$cust->aadhaar_last4}",
                    ],
                ]);
            }

            AepsTransaction::query()->create([
                'reference_no' => $refNo,
                'branch_id' => $bId,
                'customer_id' => $cust->id,
                'financial_transaction_id' => $tx?->id,
                'transaction_date' => $dt,
                'customer_name' => $cust->full_name,
                'customer_phone' => $cust->phone,
                'aadhaar_last4' => $cust->aadhaar_last4,
                'bank_name' => $bankName,
                'transaction_type' => $type,
                'rrn_utr' => $rrn,
                'amount' => $amtStr,
                'customer_fee' => $feeStr,
                'commission_earned' => $commStr,
                'status' => 'recorded',
                'remarks' => 'Manual register entry — no biometric/PIN/OTP stored.',
                'operator_id' => $operator->id,
            ]);
        }

        // 9. Own Customer Loans + Real EMI Schedule + Paid Repayments + One Overdue
        $loanRecAcc = Account::query()->where('code', TransactionService::ACC_LOAN_RECEIVABLE)->firstOrFail();
        $loanIntAcc = Account::query()->where('code', TransactionService::ACC_LOAN_INTEREST)->firstOrFail();
        $loanFeeAcc = Account::query()->where('code', TransactionService::ACC_LOAN_FEE_PENALTY)->firstOrFail();
        $lpMicro = LoanProduct::query()->where('code', 'LP-MICRO')->firstOrFail();
        $lpAgri = LoanProduct::query()->where('code', 'LP-AGRI')->firstOrFail();

        $loanSpecs = [
            [$customers[0], $lpMicro, 30000.00, 12, now()->subMonths(2)->subDays(5)->toDateString(), 1, $bankHq],
            [$customers[2], $lpAgri, 24000.00, 12, now()->subMonths(1)->subDays(10)->toDateString(), 0, $bankHq],
            [$customers[7], $lpMicro, 20000.00, 10, now()->subDays(10)->toDateString(), 0, $bankMgl],
        ];
        $createdLoans = [];
        foreach ($loanSpecs as [$cust, $prod, $principal, $tenure, $disbDate, $paidCount, $bank]) {
            $firstEmi = now()->parse($disbDate)->addMonth()->toDateString();
            $calc = LoanCalculator::calculate($principal, $prod->annual_interest_rate, $tenure, $prod->interest_type, $prod->processing_fee_percent, $firstEmi);
            $loanNo = ReferenceGenerator::next('LN', str_replace('-', '', $disbDate));

            $lines = [
                ['account_id' => $loanRecAcc->id, 'debit' => $principal, 'memo' => "Loan disbursement {$loanNo}"],
                ['account_id' => $bank->account_id, 'credit' => Money::sub($principal, $calc['processing_fee']), 'memo' => 'Net loan disbursed'],
            ];
            if (Money::isPositive($calc['processing_fee'])) {
                $lines[] = ['account_id' => $loanFeeAcc->id, 'credit' => $calc['processing_fee'], 'memo' => 'Loan processing fee'];
            }

            $disbTx = $txService->post([
                'branch_id' => $cust->branch_id,
                'transaction_type' => 'loan_disbursement',
                'transaction_date' => $disbDate,
                'description' => "Loan Disbursement {$loanNo} to {$cust->full_name}",
                'payment_mode' => 'bank',
                'created_by' => $manager->id,
                'ignore_closing_lock' => true,
                'lines' => $lines,
                'customer_ledger' => [
                    'customer_id' => $cust->id,
                    'entry_type' => 'loan_disbursement',
                    'debit' => $principal,
                    'credit' => 0,
                    'description' => "Loan disbursed {$loanNo}",
                ],
                'receipt' => [
                    'receipt_type' => 'loan_disbursement',
                    'payer_name' => $cust->full_name,
                    'payer_phone' => $cust->phone,
                    'amount' => $principal,
                    'payment_mode' => 'bank',
                    'customer_id' => $cust->id,
                    'description' => "Loan Disbursement {$loanNo} (Processing Fee: " . Money::format($calc['processing_fee']) . ")",
                ],
            ]);

            $loan = Loan::query()->create([
                'loan_no' => $loanNo,
                'branch_id' => $cust->branch_id,
                'customer_id' => $cust->id,
                'loan_product_id' => $prod->id,
                'disbursement_transaction_id' => $disbTx->id,
                'bank_account_id' => $bank->id,
                'principal_amount' => $principal,
                'interest_type' => $prod->interest_type,
                'annual_interest_rate' => $prod->annual_interest_rate,
                'tenure_months' => $tenure,
                'processing_fee' => $calc['processing_fee'],
                'emi_amount' => $calc['emi_amount'],
                'total_interest' => $calc['total_interest'],
                'total_payable' => $calc['total_payable'],
                'disbursement_mode' => 'bank',
                'application_date' => now()->parse($disbDate)->subDays(3)->toDateString(),
                'disbursed_date' => $disbDate,
                'first_emi_date' => $firstEmi,
                'guarantor_name' => 'Local Guarantor',
                'guarantor_phone' => '9800099881',
                'purpose' => 'Shop expansion & working capital',
                'status' => 'active',
                'approved_by' => $manager->id,
                'created_by' => $manager->id,
            ]);

            foreach ($calc['schedules'] as $idx => $s) {
                $isPaid = $idx < $paidCount;
                $isOverdue = ! $isPaid && now()->parse($s['due_date'])->isPast();
                $sched = LoanSchedule::query()->create(array_merge($s, [
                    'loan_id' => $loan->id,
                    'paid_principal' => $isPaid ? $s['principal_component'] : 0,
                    'paid_interest' => $isPaid ? $s['interest_component'] : 0,
                    'status' => $isPaid ? 'paid' : ($isOverdue ? 'overdue' : 'pending'),
                    'paid_date' => $isPaid ? $s['due_date'] : null,
                ]));

                if ($isPaid) {
                    $repNo = ReferenceGenerator::next('REP', str_replace('-', '', $s['due_date']));
                    $repTx = $txService->post([
                        'branch_id' => $loan->branch_id,
                        'transaction_type' => 'loan_repayment',
                        'transaction_date' => $s['due_date'],
                        'description' => "EMI #{$s['installment_no']} received for {$loan->loan_no} ({$cust->full_name})",
                        'payment_mode' => 'cash',
                        'created_by' => $cashier->id,
                        'ignore_closing_lock' => true,
                        'lines' => [
                            ['account_id' => $cashAcc->id, 'debit' => $s['emi_amount'], 'memo' => 'EMI cash collected'],
                            ['account_id' => $loanRecAcc->id, 'credit' => $s['principal_component'], 'memo' => 'Principal recovery'],
                            ['account_id' => $loanIntAcc->id, 'credit' => $s['interest_component'], 'memo' => 'Interest income'],
                        ],
                        'customer_ledger' => [
                            'customer_id' => $cust->id,
                            'entry_type' => 'loan_repayment',
                            'debit' => 0,
                            'credit' => $s['principal_component'],
                            'description' => "EMI #{$s['installment_no']} principal ({$loan->loan_no})",
                        ],
                        'receipt' => [
                            'receipt_type' => 'loan_repayment',
                            'payer_name' => $cust->full_name,
                            'payer_phone' => $cust->phone,
                            'amount' => $s['emi_amount'],
                            'payment_mode' => 'cash',
                            'customer_id' => $cust->id,
                            'description' => "Loan {$loan->loan_no} EMI #{$s['installment_no']}",
                        ],
                    ]);
                    LoanRepayment::query()->create([
                        'repayment_no' => $repNo,
                        'loan_id' => $loan->id,
                        'loan_schedule_id' => $sched->id,
                        'branch_id' => $loan->branch_id,
                        'financial_transaction_id' => $repTx->id,
                        'payment_date' => $s['due_date'],
                        'total_amount' => $s['emi_amount'],
                        'principal_amount' => $s['principal_component'],
                        'interest_amount' => $s['interest_component'],
                        'penalty_amount' => 0,
                        'payment_mode' => 'cash',
                        'status' => 'posted',
                        'collected_by' => $cashier->id,
                    ]);
                    $loan->principal_paid = Money::add($loan->principal_paid, $s['principal_component']);
                    $loan->interest_paid = Money::add($loan->interest_paid, $s['interest_component']);
                    $loan->save();
                }
            }
            $createdLoans[] = $loan;
        }

        // 10. Partner Finance Company Collections & Remittance
        $finCommAcc = Account::query()->where('code', TransactionService::ACC_FINANCE_COMMISSION)->firstOrFail();
        $fc1 = FinanceCompany::query()->where('code', 'FC-01')->firstOrFail();
        $fc2 = FinanceCompany::query()->where('code', 'FC-02')->firstOrFail();

        $finColDate = now()->subDays(3)->toDateString();
        foreach ([[$fc1, 'Raju Yadav', 'SFN-44102', 4500.00], [$fc1, 'Vinod Kumar', 'SFN-44219', 3200.00], [$fc2, 'Kiran Devi', 'JMC-99812', 2800.00]] as [$fc, $bName, $lan, $amt]) {
            $comm = bcdiv(bcmul(Money::normalize($amt), Money::normalize($fc->commission_percent), 6), '100', 2);
            $colNo = ReferenceGenerator::next('FIN', str_replace('-', '', $finColDate));
            $tx = $txService->post([
                'branch_id' => $hq->id,
                'transaction_type' => 'finance_collection',
                'transaction_date' => $finColDate,
                'description' => "Finance Collection {$colNo} - {$fc->name} ({$bName}, {$lan})",
                'payment_mode' => 'cash',
                'created_by' => $fieldStaff->id,
                'ignore_closing_lock' => true,
                'lines' => [
                    ['account_id' => $cashAcc->id, 'debit' => Money::add($amt, $comm), 'memo' => 'Cash collected incl. commission'],
                    ['account_id' => $fc->payable_account_id, 'credit' => $amt, 'memo' => "Payable to {$fc->name}"],
                    ['account_id' => $finCommAcc->id, 'credit' => $comm, 'memo' => 'Collection commission earned'],
                ],
                'receipt' => [
                    'receipt_type' => 'finance_collection',
                    'payer_name' => $bName,
                    'amount' => $amt,
                    'payment_mode' => 'cash',
                    'description' => "{$fc->name} Loan A/C {$lan} Collection",
                ],
            ]);
            FinanceCollection::query()->create([
                'collection_no' => $colNo,
                'branch_id' => $hq->id,
                'finance_company_id' => $fc->id,
                'financial_transaction_id' => $tx->id,
                'entry_kind' => 'collection',
                'collection_date' => $finColDate,
                'borrower_name' => $bName,
                'loan_account_no' => $lan,
                'amount' => $amt,
                'commission_amount' => $comm,
                'payment_mode' => 'cash',
                'status' => 'posted',
                'created_by' => $fieldStaff->id,
            ]);
        }
        // Remit ₹4,000 to Surya FinCorp via bank
        $remitNo = ReferenceGenerator::next('REM', now()->subDay()->format('Ymd'));
        $remitTx = $txService->post([
            'branch_id' => $hq->id,
            'transaction_type' => 'finance_remittance',
            'transaction_date' => now()->subDay()->toDateString(),
            'description' => "Remittance {$remitNo} to {$fc1->name}",
            'payment_mode' => 'bank',
            'created_by' => $users['accountant']->id,
            'ignore_closing_lock' => true,
            'lines' => [
                ['account_id' => $fc1->payable_account_id, 'debit' => 4000.00, 'memo' => "Settlement paid to {$fc1->name}"],
                ['account_id' => $bankHq->account_id, 'credit' => 4000.00, 'memo' => 'Bank NEFT settlement'],
            ],
        ]);
        FinanceCollection::query()->create([
            'collection_no' => $remitNo,
            'branch_id' => $hq->id,
            'finance_company_id' => $fc1->id,
            'financial_transaction_id' => $remitTx->id,
            'bank_account_id' => $bankHq->id,
            'entry_kind' => 'remittance',
            'collection_date' => now()->subDay()->toDateString(),
            'amount' => 4000.00,
            'commission_amount' => 0,
            'payment_mode' => 'bank',
            'reference_utr' => 'NEFT261229004512',
            'status' => 'posted',
            'created_by' => $users['accountant']->id,
        ]);

        // 11. Bank Transactions (Cash deposit into bank)
        $btxRef = ReferenceGenerator::next('BNK', now()->subDays(5)->format('Ymd'));
        $btxFin = $txService->post([
            'branch_id' => $hq->id,
            'transaction_type' => 'bank_transaction',
            'transaction_date' => now()->subDays(5)->toDateString(),
            'description' => 'Cash deposited into SBI Current Account',
            'payment_mode' => 'cash',
            'created_by' => $cashier->id,
            'ignore_closing_lock' => true,
            'lines' => [
                ['account_id' => $bankHq->account_id, 'debit' => 25000.00, 'memo' => 'Cash deposit to SBI'],
                ['account_id' => $cashAcc->id, 'credit' => 25000.00, 'memo' => 'Cash withdrawn for bank deposit'],
            ],
        ]);
        BankTransaction::query()->create([
            'reference_no' => $btxRef,
            'branch_id' => $hq->id,
            'bank_account_id' => $bankHq->id,
            'financial_transaction_id' => $btxFin->id,
            'transaction_date' => now()->subDays(5)->toDateString(),
            'type' => 'deposit',
            'amount' => 25000.00,
            'utr_cheque_no' => 'CDMSBI00912',
            'counterparty' => 'Counter Cash Vault',
            'description' => 'Cash deposited into SBI Current Account',
            'reconciled_at' => now()->subDays(4),
            'reconciled_by' => $users['accountant']->id,
            'status' => 'posted',
            'created_by' => $cashier->id,
        ]);

        // 12. Operational Income & Expense Entries
        $ieCats = IncomeExpenseCategory::query()->get()->keyBy('name');
        $ieSeeds = [
            [$hq->id, 'Xerox & Lamination Income', 'income', 1450.00, 'cash', 'Walk-in Customers', 'Daily photocopy & lamination charges', now()->subDays(3)->toDateString()],
            [$hq->id, 'Office Rent', 'expense', 8500.00, 'bank', 'Shree Ram Complex', 'Monthly shop rent - Head Office', now()->subDays(15)->toDateString()],
            [$hq->id, 'Electricity Bill', 'expense', 2400.00, 'cash', 'PUVVNL Discom', 'Electricity bill for office', now()->subDays(9)->toDateString()],
            [$hq->id, 'Broadband / Internet', 'expense', 999.00, 'bank', 'JioFiber', 'High-speed office fiber internet', now()->subDays(7)->toDateString()],
            [$hq->id, 'Printer Toner & Paper', 'expense', 1250.00, 'cash', 'Kashi Stationers', 'A4 reams and laser toner refill', now()->subDays(2)->toDateString()],
            [$br2->id, 'Office Rent', 'expense', 6000.00, 'bank', 'Chandauli Plaza', 'Monthly rent - Mughalsarai Branch', now()->subDays(14)->toDateString()],
        ];
        foreach ($ieSeeds as [$bId, $catName, $type, $amt, $mode, $party, $desc, $dt]) {
            $cat = $ieCats->get($catName);
            $bank = $bId === $hq->id ? $bankHq : $bankMgl;
            $moneyAcc = $mode === 'bank' ? $bank->account_id : $cashAcc->id;
            $lines = $type === 'income'
                ? [['account_id' => $moneyAcc, 'debit' => $amt], ['account_id' => $cat->account_id, 'credit' => $amt]]
                : [['account_id' => $cat->account_id, 'debit' => $amt], ['account_id' => $moneyAcc, 'credit' => $amt]];

            $entryNo = ReferenceGenerator::next('IE', str_replace('-', '', $dt));
            $tx = $txService->post([
                'branch_id' => $bId,
                'transaction_type' => $type,
                'transaction_date' => $dt,
                'description' => "{$catName}: {$desc}",
                'payment_mode' => $mode,
                'created_by' => $users['accountant']->id,
                'ignore_closing_lock' => true,
                'lines' => $lines,
                'receipt' => $type === 'income' ? [
                    'receipt_type' => 'income',
                    'payer_name' => $party,
                    'amount' => $amt,
                    'payment_mode' => $mode,
                    'description' => $desc,
                ] : null,
            ]);
            IncomeExpenseEntry::query()->create([
                'entry_no' => $entryNo,
                'branch_id' => $bId,
                'category_id' => $cat->id,
                'financial_transaction_id' => $tx->id,
                'bank_account_id' => $mode === 'bank' ? $bank->id : null,
                'type' => $type,
                'entry_date' => $dt,
                'amount' => $amt,
                'payment_mode' => $mode,
                'party_name' => $party,
                'description' => $desc,
                'status' => 'posted',
                'approved_by' => $manager->id,
                'approved_at' => now()->parse($dt),
                'created_by' => $users['accountant']->id,
            ]);
        }

        // 13. Staff Attendance (today) & Previous Month Payroll Sample
        foreach ($staffProfiles as $sp) {
            StaffAttendance::query()->create([
                'staff_profile_id' => $sp->id,
                'branch_id' => $sp->branch_id,
                'attendance_date' => now()->toDateString(),
                'status' => 'present',
                'check_in' => '09:30:00',
                'marked_by' => $manager->id,
            ]);
        }
        $lastMonth = now()->subMonth()->format('Y-m');
        $salExpAcc = Account::query()->where('code', TransactionService::ACC_SALARY_EXPENSE)->firstOrFail();
        $opSp = $staffProfiles[4]; // Priya Singh
        $payNo = ReferenceGenerator::next('PAY', str_replace('-', '', $lastMonth));
        $salTx = $txService->post([
            'branch_id' => $opSp->branch_id,
            'transaction_type' => 'salary_payment',
            'transaction_date' => now()->subDays(10)->toDateString(),
            'description' => "Salary paid to {$opSp->user->name} for {$lastMonth}",
            'payment_mode' => 'bank',
            'created_by' => $users['accountant']->id,
            'ignore_closing_lock' => true,
            'lines' => [
                ['account_id' => $salExpAcc->id, 'debit' => 16500.00, 'memo' => "Staff salary {$lastMonth}"],
                ['account_id' => $bankHq->account_id, 'credit' => 16500.00, 'memo' => 'Salary NEFT transfer'],
            ],
        ]);
        SalaryRecord::query()->create([
            'payroll_no' => $payNo,
            'staff_profile_id' => $opSp->id,
            'branch_id' => $opSp->branch_id,
            'financial_transaction_id' => $salTx->id,
            'bank_account_id' => $bankHq->id,
            'salary_month' => $lastMonth,
            'base_salary' => 16000.00,
            'commission_bonus' => 500.00,
            'deductions' => 0.00,
            'net_salary' => 16500.00,
            'present_days' => 26,
            'absent_days' => 0,
            'payment_mode' => 'bank',
            'payment_date' => now()->subDays(10)->toDateString(),
            'status' => 'paid',
            'created_by' => $users['accountant']->id,
        ]);

        // 14. Yesterday's Approved Daily Cash Closing (with denomination breakdown!)
        $yday = now()->subDay()->toDateString();
        $summary = TransactionService::dailyCashSummary($hq->id, $yday);
        $closing = CashClosing::query()->create([
            'closing_no' => ReferenceGenerator::next('CLS', str_replace('-', '', $yday)),
            'branch_id' => $hq->id,
            'closing_date' => $yday,
            'opening_balance' => $summary['opening'],
            'total_inflow' => $summary['inflow'],
            'total_outflow' => $summary['outflow'],
            'expected_closing' => $summary['closing'],
            'physical_counted' => $summary['closing'],
            'variance' => 0.00,
            'status' => 'approved',
            'remarks' => 'Tallied accurately with physical cash box.',
            'manager_notes' => 'Verified and approved.',
            'submitted_by' => $cashier->id,
            'submitted_at' => now()->subDay()->setTime(19, 30),
            'approved_by' => $manager->id,
            'approved_at' => now()->subDay()->setTime(20, 0),
        ]);
        $rem = (int) floor((float) $summary['closing']);
        foreach ([500, 200, 100, 50, 20, 10, 5, 2, 1] as $denom) {
            $cnt = intdiv($rem, $denom);
            $rem -= $cnt * $denom;
            CashClosingDenomination::query()->create([
                'cash_closing_id' => $closing->id,
                'denomination' => $denom,
                'count' => $cnt,
                'subtotal' => $cnt * $denom,
            ]);
        }

        // 15. Work Assignments
        $tasks = [
            ['Collect overdue EMI from Mohammad Irfan', 'field_collection', $fieldStaff->id, $customers[2]->id, $createdLoans[1]->id, 'high', 'pending', now()->addDays(1)->toDateString()],
            ['Complete KYC verification for Sanjay Vishwakarma', 'kyc_verification', $operator->id, $customers[4]->id, null, 'medium', 'in_progress', now()->addDays(2)->toDateString()],
            ['Deliver completed PAN Card to Ramesh Kumar Maurya', 'document_delivery', $fieldStaff->id, $customers[0]->id, null, 'low', 'completed', now()->subDay()->toDateString()],
            ['Deposit excess counter cash into SBI Current A/C', 'bank_deposit', $cashier->id, null, null, 'urgent', 'pending', now()->toDateString()],
        ];
        foreach ($tasks as $idx => [$title, $type, $assigneeId, $custId, $loanId, $prio, $status, $due]) {
            $t = WorkAssignment::query()->create([
                'task_no' => ReferenceGenerator::next('TSK'),
                'branch_id' => $hq->id,
                'title' => $title,
                'description' => "Assigned operational task: {$title}. Update status upon completion.",
                'task_type' => $type,
                'assigned_to' => $assigneeId,
                'assigned_by' => $manager->id,
                'customer_id' => $custId,
                'loan_id' => $loanId,
                'priority' => $prio,
                'status' => $status,
                'due_date' => $due,
                'completed_at' => $status === 'completed' ? now()->subDay() : null,
            ]);
            if ($idx === 1) {
                WorkAssignmentComment::query()->create([
                    'work_assignment_id' => $t->id,
                    'user_id' => $operator->id,
                    'comment' => 'Called customer; address proof copy requested for tomorrow morning.',
                ]);
            }
        }

        // 16. Initial useful notifications
        $superAdmin->notify(new SystemAlertNotification(
            'Welcome to CSC ERP',
            'All double-entry ledgers, multi-branch accounts, and compliance rules are live and balanced.',
            'success',
            route('accounting.trial-balance'),
            $hq->id
        ));
        $fieldStaff->notify(new SystemAlertNotification(
            'New Field Collection Assigned',
            'Please collect overdue EMI from Mohammad Irfan (Loan ' . $createdLoans[1]->loan_no . ').',
            'info',
            route('tasks.index'),
            $hq->id
        ));
    }
}
