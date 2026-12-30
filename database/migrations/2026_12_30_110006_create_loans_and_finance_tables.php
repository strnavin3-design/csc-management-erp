<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 25)->unique();
            $table->string('name', 120);
            $table->enum('interest_type', ['flat', 'reducing'])->default('reducing');
            $table->decimal('annual_interest_rate', 6, 2); // e.g., 18.00%
            $table->decimal('processing_fee_percent', 6, 2)->default(1.00);
            $table->decimal('late_fee_percent', 6, 2)->default(2.00);
            $table->decimal('min_amount', 15, 2)->default(1000.00);
            $table->decimal('max_amount', 15, 2)->default(200000.00);
            $table->unsignedInteger('default_tenure_months')->default(12);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('loan_product_id')->constrained('loan_products')->restrictOnDelete();
            $table->foreignId('disbursement_transaction_id')->nullable()->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->decimal('principal_amount', 15, 2);
            $table->enum('interest_type', ['flat', 'reducing'])->default('reducing');
            $table->decimal('annual_interest_rate', 6, 2);
            $table->unsignedInteger('tenure_months');
            $table->decimal('processing_fee', 15, 2)->default(0.00);
            $table->decimal('emi_amount', 15, 2);
            $table->decimal('total_interest', 15, 2);
            $table->decimal('total_payable', 15, 2);
            $table->decimal('principal_paid', 15, 2)->default(0.00);
            $table->decimal('interest_paid', 15, 2)->default(0.00);
            $table->decimal('penalty_paid', 15, 2)->default(0.00);
            $table->enum('disbursement_mode', ['cash', 'bank'])->default('cash');
            $table->date('application_date');
            $table->date('disbursed_date')->nullable();
            $table->date('first_emi_date')->nullable();
            $table->string('guarantor_name', 150)->nullable();
            $table->string('guarantor_phone', 20)->nullable();
            $table->string('purpose', 255)->nullable();
            $table->enum('status', ['pending', 'approved', 'active', 'closed', 'rejected', 'defaulted'])->default('pending');
            $table->text('remarks')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index(['customer_id', 'status']);
        });

        Schema::create('loan_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->unsignedInteger('installment_no');
            $table->date('due_date');
            $table->decimal('opening_principal', 15, 2);
            $table->decimal('principal_component', 15, 2);
            $table->decimal('interest_component', 15, 2);
            $table->decimal('emi_amount', 15, 2);
            $table->decimal('closing_principal', 15, 2);
            $table->decimal('paid_principal', 15, 2)->default(0.00);
            $table->decimal('paid_interest', 15, 2)->default(0.00);
            $table->decimal('penalty_charged', 15, 2)->default(0.00);
            $table->decimal('paid_penalty', 15, 2)->default(0.00);
            $table->enum('status', ['pending', 'partial', 'paid', 'overdue'])->default('pending');
            $table->date('paid_date')->nullable();
            $table->timestamps();

            $table->unique(['loan_id', 'installment_no']);
            $table->index(['status', 'due_date']);
        });

        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();
            $table->string('repayment_no', 40)->unique();
            $table->foreignId('loan_id')->constrained('loans')->restrictOnDelete();
            $table->foreignId('loan_schedule_id')->nullable()->constrained('loan_schedules')->nullOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->date('payment_date');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_amount', 15, 2);
            $table->decimal('penalty_amount', 15, 2)->default(0.00);
            $table->enum('payment_mode', ['cash', 'bank'])->default('cash');
            $table->string('remarks', 500)->nullable();
            $table->enum('status', ['posted', 'reversed'])->default('posted');
            $table->foreignId('collected_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['loan_id', 'payment_date']);
            $table->index(['branch_id', 'payment_date']);
        });

        Schema::create('finance_companies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 25)->unique();
            $table->string('name', 150);
            $table->string('contact_person', 120)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('email', 150)->nullable();
            $table->decimal('commission_percent', 6, 2)->default(1.00);
            $table->foreignId('payable_account_id')->constrained('accounts')->restrictOnDelete();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('finance_collections', function (Blueprint $table) {
            $table->id();
            $table->string('collection_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('finance_company_id')->constrained('finance_companies')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->enum('entry_kind', ['collection', 'remittance'])->default('collection');
            $table->date('collection_date');
            $table->string('borrower_name', 150)->nullable();
            $table->string('borrower_phone', 25)->nullable();
            $table->string('loan_account_no', 80)->nullable();
            $table->decimal('amount', 15, 2);
            $table->decimal('commission_amount', 15, 2)->default(0.00);
            $table->enum('payment_mode', ['cash', 'bank'])->default('cash');
            $table->string('reference_utr', 80)->nullable();
            $table->string('remarks', 500)->nullable();
            $table->enum('status', ['posted', 'reversed'])->default('posted');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['finance_company_id', 'entry_kind', 'collection_date'], 'fc_company_kind_date_idx');
            $table->index(['branch_id', 'collection_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_collections');
        Schema::dropIfExists('finance_companies');
        Schema::dropIfExists('loan_repayments');
        Schema::dropIfExists('loan_schedules');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('loan_products');
    }
};
