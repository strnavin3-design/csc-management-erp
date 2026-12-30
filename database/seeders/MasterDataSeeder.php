<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\FinanceCompany;
use App\Models\IncomeExpenseCategory;
use App\Models\LoanProduct;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // System settings
        $settings = [
            ['general', 'company_name', 'Bharat Seva CSC Kendra Network', 'string', 'Organization display name'],
            ['general', 'company_tagline', 'Trusted Digital Seva, Banking & Financial Services', 'string', 'Printed on receipts and headers'],
            ['general', 'company_phone', '+91 98765 43210', 'string', 'Support contact phone'],
            ['general', 'company_email', 'info@bharatsevacsc.in', 'string', 'Support contact email'],
            ['general', 'company_address', 'Station Road, Main Market, Varanasi, Uttar Pradesh - 221001', 'string', 'Head office address'],
            ['general', 'company_gstin', '09AABCB1234F1Z5', 'string', 'GSTIN registration number'],
            ['general', 'csc_network_id', 'CSC-UP-VNS-HQ001', 'string', 'Primary CSC network ID'],
            ['finance', 'currency_symbol', '₹', 'string', 'Currency symbol'],
            ['finance', 'fiscal_year_start', '04-01', 'string', 'Financial year start (MM-DD)'],
            ['finance', 'expense_approval_threshold', '10000.00', 'decimal', 'Expenses above this amount require manager approval'],
            ['finance', 'low_wallet_threshold', '2000.00', 'decimal', 'Default low wallet balance alert'],
            ['receipts', 'receipt_footer', 'Thank you for visiting! Keep this receipt for future reference. AEPS records are manual entries only.', 'string', 'Footer printed on receipts'],
            ['compliance', 'aeps_notice', 'Manual Record Keeping Only — Not live banking execution. Never store Aadhaar biometrics, PINs, or OTPs.', 'string', 'AEPS compliance notice'],
        ];

        foreach ($settings as [$group, $key, $value, $type, $desc]) {
            Setting::setValue($key, $value, $group, $type, $desc);
        }

        // Service categories & catalog
        $catalog = [
            'Identity & Certificates' => [
                ['PAN-NEW', 'New PAN Card Application', 107.00, 93.00, true, 7, 'Photo, Address Proof, DOB Proof'],
                ['PAN-COR', 'PAN Card Correction', 107.00, 113.00, true, 10, 'Existing PAN Copy, Correction Proof'],
                ['CERT-INC', 'Income Certificate', 30.00, 70.00, true, 7, 'Self Declaration, Ration Card/ID'],
                ['CERT-CST', 'Caste Certificate', 30.00, 70.00, true, 7, 'Family Proof, Self Declaration'],
                ['CERT-DOM', 'Domicile Certificate', 30.00, 70.00, true, 7, 'Address Proof, Photo'],
                ['VOT-UPD', 'Voter ID Assist / Correction', 0.00, 60.00, false, 15, 'Address Proof, Age Proof'],
            ],
            'Utility & Bill Payments' => [
                ['BILL-ELC', 'Electricity Bill Payment', 0.00, 20.00, true, 1, 'Consumer Number / Bill Copy'],
                ['BILL-WTR', 'Water / Gas Bill Payment', 0.00, 20.00, true, 1, 'Account / Customer ID'],
                ['MOB-RCH', 'Mobile / DTH Recharge', 0.00, 5.00, true, 1, 'Mobile / Subscriber ID'],
            ],
            'Govt Schemes & Registration' => [
                ['PMK-REG', 'PM-Kisan Registration / KYC Assist', 0.00, 50.00, false, 3, 'Land Record, Bank Passbook'],
                ['AYU-CRD', 'Ayushman Bharat Card Print', 0.00, 40.00, true, 1, 'Family ID / Ration Card'],
                ['ESH-REG', 'e-Shram Card Registration', 0.00, 40.00, false, 1, 'Bank Account Details, Phone'],
            ],
            'Travel, Insurance & Printing' => [
                ['INS-MOT', 'Two-Wheeler Insurance Renewal', 0.00, 80.00, true, 1, 'RC Copy, Previous Policy'],
                ['TRV-RLY', 'Railway / Bus Ticket Assistance', 0.00, 40.00, true, 1, 'Passenger Details'],
                ['DOC-PRT', 'Scanning, Lamination & Printing', 0.00, 30.00, false, 1, 'Original Document'],
            ],
        ];

        $sort = 1;
        foreach ($catalog as $catName => $services) {
            $cat = ServiceCategory::query()->firstOrCreate(
                ['slug' => str()->slug($catName)],
                ['name' => $catName, 'sort_order' => $sort++, 'is_active' => true]
            );
            foreach ($services as [$code, $name, $govtFee, $serviceFee, $usesWallet, $days, $docs]) {
                Service::query()->firstOrCreate(
                    ['code' => $code],
                    [
                        'service_category_id' => $cat->id,
                        'name' => $name,
                        'govt_fee' => $govtFee,
                        'service_fee' => $serviceFee,
                        'uses_wallet' => $usesWallet,
                        'turnaround_days' => $days,
                        'required_documents' => $docs,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Loan Products
        $loanProducts = [
            ['LP-MICRO', 'Micro Business Loan', 'reducing', 18.00, 1.50, 2.00, 5000, 100000, 12, 'Short-term working capital loan for local shopkeepers and micro-entrepreneurs.'],
            ['LP-AGRI', 'Agri & Seasonal Support Loan', 'flat', 14.00, 1.00, 1.50, 10000, 150000, 12, 'Flat-interest seasonal assistance loan for farmers.'],
            ['LP-PERS', 'Personal Emergency Loan', 'reducing', 20.00, 2.00, 2.50, 3000, 50000, 6, 'Quick personal loan with flexible monthly EMIs.'],
        ];
        foreach ($loanProducts as [$code, $name, $type, $rate, $pf, $lf, $min, $max, $tenure, $desc]) {
            LoanProduct::query()->firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'interest_type' => $type,
                    'annual_interest_rate' => $rate,
                    'processing_fee_percent' => $pf,
                    'late_fee_percent' => $lf,
                    'min_amount' => $min,
                    'max_amount' => $max,
                    'default_tenure_months' => $tenure,
                    'description' => $desc,
                    'is_active' => true,
                ]
            );
        }

        // Income / Expense Categories
        $ieCategories = [
            ['Xerox & Lamination Income', 'income', TransactionService::ACC_OTHER_INCOME],
            ['Form Filling & Typing', 'income', TransactionService::ACC_CSC_SERVICE_FEE],
            ['Portal Incentive / Bonus', 'income', TransactionService::ACC_OTHER_INCOME],
            ['Office Rent', 'expense', TransactionService::ACC_RENT_EXPENSE],
            ['Electricity Bill', 'expense', TransactionService::ACC_UTILITIES_EXPENSE],
            ['Broadband / Internet', 'expense', TransactionService::ACC_UTILITIES_EXPENSE],
            ['Printer Toner & Paper', 'expense', TransactionService::ACC_OFFICE_EXPENSE],
            ['Field Staff Travel', 'expense', TransactionService::ACC_TRAVEL_EXPENSE],
            ['Bank Charges', 'expense', TransactionService::ACC_BANK_CHARGES],
            ['Tea, Refreshments & Misc', 'expense', TransactionService::ACC_MISC_EXPENSE],
        ];
        foreach ($ieCategories as [$name, $type, $accCode]) {
            $acc = Account::query()->where('code', $accCode)->firstOrFail();
            IncomeExpenseCategory::query()->firstOrCreate(
                ['name' => $name, 'type' => $type],
                ['account_id' => $acc->id, 'is_active' => true]
            );
        }

        // Partner Finance Companies (each gets a dedicated liability GL sub-account!)
        $parentPayable = Account::query()->where('code', TransactionService::ACC_FINANCE_PAYABLE_DEFAULT)->firstOrFail();
        $partners = [
            ['FC-01', 'Surya FinCorp NBFC', '2101', 'Mahesh Verma', '9820011223', 'collections@suryafincorp.example', 1.25],
            ['FC-02', 'Janata MicroCredit Ltd', '2102', 'Kavita Sharma', '9820044556', 'ops@janatamicro.example', 1.50],
            ['FC-03', 'Gramin Vikas Finance', '2103', 'Rakesh Yadav', '9820077889', 'desk@graminvikas.example', 1.00],
        ];
        foreach ($partners as [$code, $name, $glCode, $contact, $phone, $email, $comm]) {
            $gl = Account::query()->firstOrCreate(
                ['code' => $glCode],
                [
                    'name' => "Payable - {$name}",
                    'type' => 'liability',
                    'subtype' => 'payable',
                    'parent_id' => $parentPayable->id,
                    'is_system' => true,
                    'allow_manual_journal' => false,
                    'is_active' => true,
                ]
            );
            FinanceCompany::query()->firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'contact_person' => $contact,
                    'phone' => $phone,
                    'email' => $email,
                    'commission_percent' => $comm,
                    'payable_account_id' => $gl->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
