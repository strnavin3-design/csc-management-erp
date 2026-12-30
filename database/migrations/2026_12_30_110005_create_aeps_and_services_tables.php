<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AEPS MANUAL RECORD KEEPING ONLY — NEVER store biometrics, PINs, OTPs, or full Aadhaar!
        Schema::create('aeps_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->foreignId('financial_transaction_id')->nullable()->constrained('financial_transactions')->restrictOnDelete();
            $table->date('transaction_date');
            $table->string('customer_name', 150);
            $table->string('customer_phone', 20)->nullable();
            $table->char('aadhaar_last4', 4); // Last 4 digits ONLY — strict compliance
            $table->string('bank_name', 120);
            $table->enum('transaction_type', ['withdrawal', 'deposit', 'balance_inquiry', 'mini_statement']);
            $table->string('rrn_utr', 60)->unique();
            $table->decimal('amount', 15, 2)->default(0.00);
            $table->decimal('customer_fee', 15, 2)->default(0.00);
            $table->decimal('commission_earned', 15, 2)->default(0.00);
            $table->enum('status', ['recorded', 'settled', 'reversed'])->default('recorded');
            $table->string('remarks', 500)->nullable();
            $table->foreignId('operator_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'transaction_date']);
            $table->index(['transaction_type', 'status']);
            $table->index('aadhaar_last4');
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')->constrained('service_categories')->restrictOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->decimal('govt_fee', 15, 2)->default(0.00);
            $table->decimal('service_fee', 15, 2)->default(0.00);
            $table->boolean('uses_wallet')->default(true);
            $table->unsignedInteger('turnaround_days')->default(1);
            $table->string('required_documents', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['service_category_id', 'is_active']);
        });

        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->foreignId('financial_transaction_id')->nullable()->constrained('financial_transactions')->restrictOnDelete();
            $table->date('order_date');
            $table->date('expected_date')->nullable();
            $table->string('application_ref', 80)->nullable();
            $table->decimal('govt_fee', 15, 2)->default(0.00);
            $table->decimal('service_fee', 15, 2)->default(0.00);
            $table->decimal('discount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->decimal('due_amount', 15, 2)->default(0.00);
            $table->enum('payment_mode', ['cash', 'bank', 'credit', 'mixed'])->default('cash');
            $table->enum('status', ['pending', 'in_progress', 'submitted', 'completed', 'cancelled', 'refunded'])->default('pending');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'order_date']);
            $table->index(['customer_id', 'status']);
            $table->index(['assigned_to', 'status']);
        });

        Schema::create('service_order_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->cascadeOnDelete();
            $table->string('status', 30);
            $table->string('note', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->index('service_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_order_logs');
        Schema::dropIfExists('service_orders');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
        Schema::dropIfExists('aeps_transactions');
    }
};
