<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Assets
            ['code' => TransactionService::ACC_CASH, 'name' => 'Cash in Hand', 'type' => 'asset', 'subtype' => 'cash', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_BANK_DEFAULT, 'name' => 'Bank Accounts Control', 'type' => 'asset', 'subtype' => 'bank', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_WALLET_DEFAULT, 'name' => 'CSC & Portal Wallets Control', 'type' => 'asset', 'subtype' => 'wallet', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_CUSTOMER_RECEIVABLE, 'name' => 'Customer Receivables', 'type' => 'asset', 'subtype' => 'receivable', 'is_system' => true, 'allow_manual_journal' => false],
            ['code' => TransactionService::ACC_LOAN_RECEIVABLE, 'name' => 'Own Loan Portfolio Receivable', 'type' => 'asset', 'subtype' => 'receivable', 'is_system' => true, 'allow_manual_journal' => false],
            ['code' => TransactionService::ACC_AEPS_SETTLEMENT, 'name' => 'AEPS Settlement Receivable', 'type' => 'asset', 'subtype' => 'receivable', 'is_system' => true, 'allow_manual_journal' => true],

            // Liabilities
            ['code' => TransactionService::ACC_CUSTOMER_DEPOSIT, 'name' => 'Customer Advance / Deposits', 'type' => 'liability', 'subtype' => 'payable', 'is_system' => true, 'allow_manual_journal' => false],
            ['code' => TransactionService::ACC_FINANCE_PAYABLE_DEFAULT, 'name' => 'Finance Company Collection Payable', 'type' => 'liability', 'subtype' => 'payable', 'is_system' => true, 'allow_manual_journal' => false],
            ['code' => TransactionService::ACC_INTER_BRANCH, 'name' => 'Inter-Branch Clearing Account', 'type' => 'liability', 'subtype' => 'clearing', 'is_system' => true, 'allow_manual_journal' => false],

            // Equity
            ['code' => TransactionService::ACC_CAPITAL, 'name' => 'Owner / Business Capital', 'type' => 'equity', 'subtype' => 'capital', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_RETAINED_EARNINGS, 'name' => 'Retained Earnings', 'type' => 'equity', 'subtype' => 'retained_earnings', 'is_system' => true, 'allow_manual_journal' => true],

            // Income
            ['code' => TransactionService::ACC_CSC_SERVICE_FEE, 'name' => 'CSC Service Fee Income', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_AEPS_COMMISSION, 'name' => 'AEPS Commission & Fee Income', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_LOAN_INTEREST, 'name' => 'Loan Interest Income', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_LOAN_FEE_PENALTY, 'name' => 'Loan Processing & Late Fee Income', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_FINANCE_COMMISSION, 'name' => 'Finance Collection Commission', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_OTHER_INCOME, 'name' => 'Other Operating Income', 'type' => 'income', 'subtype' => 'revenue', 'is_system' => true, 'allow_manual_journal' => true],

            // Expenses
            ['code' => TransactionService::ACC_SALARY_EXPENSE, 'name' => 'Staff Salaries & Wages', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_RENT_EXPENSE, 'name' => 'Office Rent', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_UTILITIES_EXPENSE, 'name' => 'Electricity, Internet & Utilities', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_OFFICE_EXPENSE, 'name' => 'Printing, Stationery & Supplies', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_TRAVEL_EXPENSE, 'name' => 'Field Travel & Conveyance', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_BANK_CHARGES, 'name' => 'Bank Charges & Fees', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
            ['code' => TransactionService::ACC_MISC_EXPENSE, 'name' => 'Miscellaneous Expense', 'type' => 'expense', 'subtype' => 'operating_expense', 'is_system' => true, 'allow_manual_journal' => true],
        ];

        foreach ($accounts as $data) {
            Account::query()->firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
