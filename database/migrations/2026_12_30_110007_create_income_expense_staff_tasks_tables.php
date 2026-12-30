<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('income_expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->enum('type', ['income', 'expense']);
            $table->foreignId('account_id')->constrained('accounts')->restrictOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['name', 'type']);
        });

        Schema::create('income_expense_entries', function (Blueprint $table) {
            $table->id();
            $table->string('entry_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('income_expense_categories')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->nullable()->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->foreignId('wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->date('entry_date');
            $table->decimal('amount', 15, 2);
            $table->enum('payment_mode', ['cash', 'bank', 'wallet'])->default('cash');
            $table->string('party_name', 150)->nullable();
            $table->string('bill_reference', 80)->nullable();
            $table->string('attachment_path', 500)->nullable();
            $table->string('description', 500);
            $table->enum('status', ['pending_approval', 'posted', 'rejected', 'reversed'])->default('posted');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'type', 'entry_date']);
            $table->index(['status', 'entry_date']);
        });

        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->string('employee_code', 30)->unique();
            $table->string('designation', 100);
            $table->date('joining_date');
            $table->decimal('base_salary', 15, 2)->default(0.00);
            $table->decimal('commission_rate', 5, 2)->default(0.00);
            $table->string('emergency_contact', 100)->nullable();
            $table->string('emergency_phone', 25)->nullable();
            $table->text('address')->nullable();
            $table->string('bank_name', 120)->nullable();
            $table->string('bank_account_last4', 10)->nullable();
            $table->enum('status', ['active', 'on_leave', 'resigned', 'terminated'])->default('active');
            $table->timestamps();
            $table->index(['branch_id', 'status']);
        });

        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->date('attendance_date');
            $table->enum('status', ['present', 'absent', 'half_day', 'leave', 'holiday'])->default('present');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('remarks', 255)->nullable();
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['staff_profile_id', 'attendance_date']);
            $table->index(['branch_id', 'attendance_date']);
        });

        Schema::create('salary_records', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_no', 40)->unique();
            $table->foreignId('staff_profile_id')->constrained('staff_profiles')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->nullable()->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->char('salary_month', 7); // YYYY-MM
            $table->decimal('base_salary', 15, 2);
            $table->decimal('commission_bonus', 15, 2)->default(0.00);
            $table->decimal('deductions', 15, 2)->default(0.00);
            $table->decimal('net_salary', 15, 2);
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('absent_days')->default(0);
            $table->enum('payment_mode', ['cash', 'bank'])->default('bank');
            $table->date('payment_date')->nullable();
            $table->enum('status', ['draft', 'paid', 'reversed'])->default('draft');
            $table->string('remarks', 500)->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['staff_profile_id', 'salary_month']);
            $table->index(['branch_id', 'salary_month']);
        });

        Schema::create('work_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('task_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('task_type', 50)->default('general'); // field_collection, kyc_verification, document_delivery, service_followup, bank_deposit, audit, general
            $table->foreignId('assigned_to')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('service_order_id')->nullable()->constrained('service_orders')->nullOnDelete();
            $table->foreignId('loan_id')->nullable()->constrained('loans')->nullOnDelete();
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index(['assigned_to', 'status']);
            $table->index(['due_date', 'status']);
        });

        Schema::create('work_assignment_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_assignment_id')->constrained('work_assignments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('comment');
            $table->timestamps();
            $table->index('work_assignment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_assignment_comments');
        Schema::dropIfExists('work_assignments');
        Schema::dropIfExists('salary_records');
        Schema::dropIfExists('staff_attendances');
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('income_expense_entries');
        Schema::dropIfExists('income_expense_categories');
    }
};
