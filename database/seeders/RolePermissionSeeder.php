<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Branches
            'branches.view', 'branches.manage',
            // Users & RBAC
            'users.view', 'users.manage',
            // Customers
            'customers.view', 'customers.manage', 'customers.ledger',
            // Cash & Closing
            'cash.view', 'cash.manage', 'cash.closing.submit', 'cash.closing.approve',
            // AEPS Manual Register
            'aeps.view', 'aeps.create', 'aeps.settle',
            // Loans & Finance Collections
            'loans.view', 'loans.create', 'loans.approve', 'loans.collect', 'finance.view', 'finance.manage',
            // Banking
            'banking.view', 'banking.manage', 'banking.reconcile',
            // CSC Services & Orders
            'services.view', 'services.manage', 'orders.view', 'orders.create', 'orders.manage',
            // Income & Expense
            'income_expense.view', 'income_expense.create', 'income_expense.approve',
            // Accounting & Journals
            'accounting.view', 'accounting.journal', 'accounting.reverse',
            // Wallets
            'wallets.view', 'wallets.manage',
            // Staff & Payroll
            'staff.view', 'staff.manage', 'attendance.manage', 'payroll.manage',
            // Tasks
            'tasks.view', 'tasks.manage', 'tasks.update_own',
            // Receipts & Reports
            'receipts.view', 'receipts.print', 'reports.view', 'reports.export',
            // Audit, Backups, Settings
            'audit.view', 'backups.manage', 'settings.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $roleMap = [
            'super_admin' => $permissions,
            'admin' => array_values(array_diff($permissions, ['backups.manage'])),
            'branch_manager' => [
                'branches.view', 'customers.view', 'customers.manage', 'customers.ledger',
                'cash.view', 'cash.manage', 'cash.closing.submit', 'cash.closing.approve',
                'aeps.view', 'aeps.create', 'aeps.settle',
                'loans.view', 'loans.create', 'loans.approve', 'loans.collect',
                'finance.view', 'finance.manage',
                'banking.view', 'banking.manage',
                'services.view', 'orders.view', 'orders.create', 'orders.manage',
                'income_expense.view', 'income_expense.create', 'income_expense.approve',
                'accounting.view', 'accounting.reverse',
                'wallets.view', 'wallets.manage',
                'staff.view', 'attendance.manage',
                'tasks.view', 'tasks.manage', 'tasks.update_own',
                'receipts.view', 'receipts.print', 'reports.view', 'reports.export',
                'audit.view',
            ],
            'accountant' => [
                'branches.view', 'customers.view', 'customers.ledger',
                'cash.view', 'cash.closing.approve',
                'aeps.view', 'aeps.settle',
                'loans.view', 'finance.view', 'finance.manage',
                'banking.view', 'banking.manage', 'banking.reconcile',
                'orders.view',
                'income_expense.view', 'income_expense.create', 'income_expense.approve',
                'accounting.view', 'accounting.journal', 'accounting.reverse',
                'wallets.view', 'wallets.manage',
                'staff.view', 'payroll.manage',
                'tasks.view', 'tasks.update_own',
                'receipts.view', 'receipts.print', 'reports.view', 'reports.export',
                'audit.view',
            ],
            'operator' => [
                'customers.view', 'customers.manage', 'customers.ledger',
                'aeps.view', 'aeps.create',
                'services.view', 'orders.view', 'orders.create', 'orders.manage',
                'wallets.view',
                'tasks.view', 'tasks.update_own',
                'receipts.view', 'receipts.print',
            ],
            'cashier' => [
                'customers.view', 'customers.ledger',
                'cash.view', 'cash.manage', 'cash.closing.submit',
                'loans.view', 'loans.collect',
                'finance.view', 'finance.manage',
                'orders.view',
                'income_expense.view', 'income_expense.create',
                'tasks.view', 'tasks.update_own',
                'receipts.view', 'receipts.print', 'reports.view',
            ],
            'field_staff' => [
                'customers.view', 'customers.manage',
                'loans.view', 'loans.collect',
                'finance.view', 'finance.manage',
                'tasks.view', 'tasks.update_own',
                'receipts.view', 'receipts.print',
            ],
        ];

        foreach ($roleMap as $roleName => $perms) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($perms);
        }
    }
}
