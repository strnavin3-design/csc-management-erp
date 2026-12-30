<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->restrictOnDelete(); // GL asset account
            $table->string('bank_name', 150);
            $table->string('account_holder', 150);
            $table->string('account_number', 50);
            $table->string('ifsc_code', 20)->nullable();
            $table->string('branch_name', 150)->nullable();
            $table->enum('account_type', ['current', 'savings', 'od', 'settlement'])->default('current');
            $table->decimal('opening_balance', 15, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['bank_name', 'account_number']);
            $table->index(['branch_id', 'is_active']);
        });

        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->date('transaction_date');
            $table->enum('type', ['deposit', 'withdrawal', 'transfer_in', 'transfer_out', 'charge', 'interest', 'adjustment']);
            $table->decimal('amount', 15, 2);
            $table->string('utr_cheque_no', 80)->nullable();
            $table->string('counterparty', 150)->nullable();
            $table->string('description', 500);
            $table->timestamp('reconciled_at')->nullable();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['posted', 'reversed'])->default('posted');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['bank_account_id', 'transaction_date']);
            $table->index(['branch_id', 'transaction_date']);
        });

        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->restrictOnDelete(); // GL asset account
            $table->string('name', 120);
            $table->string('provider', 100); // Digital Seva, PayNearby, Spice Money, Recharge, AEPS Settlement
            $table->string('wallet_code', 40)->unique();
            $table->decimal('low_balance_threshold', 15, 2)->default(2000.00);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'is_active']);
        });

        Schema::create('wallet_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained('wallets')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->date('entry_date');
            $table->string('reference_no', 40);
            $table->enum('entry_type', ['topup', 'usage', 'commission', 'refund', 'adjustment', 'reversal']);
            $table->decimal('debit', 15, 2)->default(0.00);  // Increase wallet balance (Asset Dr)
            $table->decimal('credit', 15, 2)->default(0.00); // Decrease wallet balance (Asset Cr)
            $table->decimal('running_balance', 15, 2);
            $table->string('description', 500);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['wallet_id', 'entry_date', 'id']);
            $table->index(['branch_id', 'entry_date']);
        });

        Schema::create('cash_closings', function (Blueprint $table) {
            $table->id();
            $table->string('closing_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->date('closing_date');
            $table->decimal('opening_balance', 15, 2)->default(0.00);
            $table->decimal('total_inflow', 15, 2)->default(0.00);
            $table->decimal('total_outflow', 15, 2)->default(0.00);
            $table->decimal('expected_closing', 15, 2)->default(0.00);
            $table->decimal('physical_counted', 15, 2)->default(0.00);
            $table->decimal('variance', 15, 2)->default(0.00); // physical - expected
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('submitted');
            $table->text('remarks')->nullable();
            $table->text('manager_notes')->nullable();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'closing_date']);
            $table->index(['status', 'closing_date']);
        });

        Schema::create('cash_closing_denominations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_closing_id')->constrained('cash_closings')->cascadeOnDelete();
            $table->unsignedInteger('denomination'); // 500, 200, 100, 50, 20, 10, 5, 2, 1
            $table->unsignedInteger('count')->default(0);
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->timestamps();

            $table->unique(['cash_closing_id', 'denomination']);
        });

        Schema::create('cash_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_no', 40)->unique();
            $table->foreignId('from_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('to_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->date('transfer_date');
            $table->decimal('amount', 15, 2);
            $table->string('handed_over_to', 150)->nullable();
            $table->string('remarks', 500)->nullable();
            $table->enum('status', ['posted', 'reversed'])->default('posted');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['from_branch_id', 'transfer_date']);
            $table->index(['to_branch_id', 'transfer_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_transfers');
        Schema::dropIfExists('cash_closing_denominations');
        Schema::dropIfExists('cash_closings');
        Schema::dropIfExists('wallet_ledger_entries');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('bank_transactions');
        Schema::dropIfExists('bank_accounts');
    }
};
