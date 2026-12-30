# CSC Management System ERP

A production-ready, multi-branch **Common Service Centre (CSC) Management System ERP** built with **Laravel 13**, **PHP 8.3**, **MySQL 8.0**, **Livewire 4**, and **Bootstrap 5.3**.

## Key Compliance & Accounting Principles
- **No Biometrics, PINs, or OTPs:** Strictly prohibited and blocked by `App\Support\ComplianceGuard`. Only the **last 4 digits of Aadhaar** may be recorded.
- **AEPS Manual Record-Keeping Only:** No live banking/biometric execution is performed. Operators log completed portal entries using unique RRN/UTR references.
- **Central Atomic Transaction Engine:** Every financial entry passes through `App\Services\TransactionService` inside `DB::transaction()` with `bcmath` precision (scale 2).
- **Double-Entry Integrity:** Enforces `Total Debit === Total Credit > 0` on every journal entry.
- **Immutable Posted Records:** `FinancialTransaction`, `JournalEntry`, `JournalLine`, `CustomerLedgerEntry`, `WalletLedgerEntry`, and `AuditLog` block deletes and unauthorized updates at the Eloquent model level.
- **Atomic Reversal Workflow:** Corrections post balanced mirror reversal entries (`REV-...`) across GL, Customer Ledger, Wallet Ledger, and receipts while preserving full audit history.
- **Daily Cash Closing Lock:** Once a manager approves a branch's daily cash closing, backdated cash entries for that branch/date are rejected.

## Complete Modules
1. **Multi-Branch & RBAC** — 7 roles (`super_admin`, `admin`, `branch_manager`, `accountant`, `operator`, `cashier`, `field_staff`) with branch isolation and topbar switcher.
2. **Role-Aware Dashboards** — Executive Dashboard (live GL KPIs + Chart.js trends) & Operator/Field Workbench.
3. **Customers & Customer Ledger** — KYC-safe profiles, masked Aadhaar (last 4 only), secure document uploads, live running balance, receive/refund posting, PDF statement.
4. **CSC Service Catalog & Orders** — Service lifecycle logs, automatic portal wallet govt fee deduction, partial/full/credit payments, receipts.
5. **AEPS Manual Transaction Register** — RRN/UTR uniqueness, settlement marking, fee/commission accounting, reversals, receipts.
6. **Own Customer Loans** — Flat & reducing balance EMI products, live schedule preview, disbursement journals, EMI principal/interest/penalty splits, overdue tracking, auto-closure.
7. **Finance Company Collections** — Third-party NBFC/MFI borrower collections with dedicated liability payable GL accounts, commissions, and remittances.
8. **Cash Management & Daily Cash Closing** — GL-backed Cash Book, branch-to-branch cash transfers, ₹500–₹1 denomination calculator, variance alert, manager approval lock, PDF sheet.
9. **Banking & Reconciliation** — Bank account master (dedicated GL accounts), deposit/withdrawal/transfer/charge/interest entries, statement reconciliation toggle.
10. **Wallet Ledger** — Multi-provider portal wallets, top-ups, usage, commissions, low-balance notifications.
11. **Income & Expense** — Categorized postings, bill attachments, approval threshold workflow.
12. **Double-Entry Accounting** — Chart of Accounts, immutable Journal Entries, manual balanced journals, reversals, live Trial Balance, Profit & Loss, and Balance Sheet.
13. **Staff, Attendance & Payroll** — Employee profiles, daily attendance sheet, monthly salary payout journals.
14. **Work Assignments** — Field/office tasks, priorities, notifications, comment threads.
15. **Receipts** — Unified sequential receipts (`RCP-...`) with verification codes, print counters, A4 & 80mm thermal printable/PDF views.
16. **Reports & Exports Center** — 16 live reports with one-click **PDF (DomPDF)** and **Excel (.xlsx)** downloads.
17. **Notifications, Audit Logs, Backups & Settings** — Real-time alert bell, immutable audit trail, SHA-256 verified SQL backups stored outside public webroot, configurable system settings.

## Demo Credentials (Local Development Only)
Password for all demo accounts: `Password@123`

| Role | Email | Branch |
|---|---|---|
| Super Admin | `superadmin@cscerp.local` | All Branches (HQ: HO-VNS) |
| Admin | `admin@cscerp.local` | All Branches |
| Branch Manager | `manager@cscerp.local` | Varanasi Head Office |
| Accountant | `accountant@cscerp.local` | Varanasi Head Office |
| Operator | `operator@cscerp.local` | Varanasi Head Office |
| Cashier | `cashier@cscerp.local` | Varanasi Head Office |
| Field Staff | `field@cscerp.local` | Varanasi Head Office |
| Branch Manager (MGL) | `manager.mgl@cscerp.local` | Mughalsarai Branch |
| Operator (MGL) | `operator.mgl@cscerp.local` | Mughalsarai Branch |
| Operator (JNP) | `operator.jnp@cscerp.local` | Jaunpur Kendra |

> **Security Note:** Set `CSC_DEMO_CREDENTIALS_VISIBLE=false` in `.env` and change/remove all demo accounts before deploying to production.

## Running Tests
```bash
php artisan test
```
Tests run against the dedicated MySQL `csc_erp_test` database configured in `phpunit.xml`.
