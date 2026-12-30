<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 30)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->string('full_name', 150);
            $table->string('guardian_name', 150)->nullable();
            $table->string('phone', 20);
            $table->string('alt_phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->string('village_city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 12)->nullable();
            // Compliance: ONLY last 4 digits of Aadhaar are allowed. Never full Aadhaar, biometrics, PINs, or OTPs.
            $table->char('aadhaar_last4', 4)->nullable();
            $table->string('pan_masked', 20)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'is_active']);
            $table->index('phone');
            $table->index('full_name');
        });

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('document_type', 50); // address_proof, photo, pan_copy, income_cert, application_form, other
            $table->string('title', 150);
            $table->string('file_path', 500);
            $table->string('original_name', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('customer_id');
        });

        Schema::create('customer_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->date('entry_date');
            $table->string('reference_no', 40);
            $table->string('entry_type', 50); // service_order, payment_received, advance_refund, loan_disbursement, loan_repayment, adjustment, reversal
            $table->string('description', 500);
            $table->decimal('debit', 15, 2)->default(0.00);  // Customer owes more
            $table->decimal('credit', 15, 2)->default(0.00); // Customer paid / credited
            $table->decimal('running_balance', 15, 2);       // Positive = Receivable from customer, Negative = Advance/Credit
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['customer_id', 'entry_date', 'id']);
            $table->index(['branch_id', 'entry_date']);
            $table->index('financial_transaction_id');
        });

        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no', 40)->unique();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('financial_transaction_id')->constrained('financial_transactions')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('receipt_type', 50); // service_order, aeps, loan_repayment, loan_disbursement, finance_collection, customer_payment, income
            $table->string('payer_name', 150);
            $table->string('payer_phone', 25)->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('payment_mode', 30);
            $table->date('receipt_date');
            $table->string('description', 500);
            $table->json('line_items')->nullable();
            $table->unsignedInteger('print_count')->default(0);
            $table->timestamp('last_printed_at')->nullable();
            $table->string('verification_code', 32)->unique();
            $table->enum('status', ['valid', 'reversed'])->default('valid');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['branch_id', 'receipt_date']);
            $table->index(['customer_id', 'receipt_date']);
            $table->index('receipt_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('customer_ledger_entries');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
    }
};
