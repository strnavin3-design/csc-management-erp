<?php

namespace App\Livewire\Customers;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Services\AuditService;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Customer Details & Ledger')]
class CustomerShow extends Component
{
    use WithFileUploads;

    public Customer $customer;
    public string $activeTab = 'ledger';

    // Payment / Advance Modal
    public bool $showPaymentModal = false;
    public string $payDirection = 'receive'; // receive (Cr customer) or refund (Dr customer)
    public string $payAmount = '';
    public string $payMode = 'cash';
    public ?int $payBankId = null;
    public string $payDate = '';
    public string $payDescription = '';

    // Document Upload
    public string $docType = 'address_proof';
    public string $docTitle = '';
    public $docFile;

    public function mount(Customer $customer): void
    {
        BranchContext::authorizeBranchAccess($customer->branch_id);
        $this->customer = $customer;
        $this->payDate = now()->toDateString();
        $this->payBankId = BankAccount::query()->where('branch_id', $customer->branch_id)->value('id')
            ?? BankAccount::query()->value('id');
    }

    public function openPayment(string $direction = 'receive'): void
    {
        abort_unless(auth()->user()->can('customers.ledger'), 403);
        $this->payDirection = $direction;
        $this->payAmount = '';
        $this->payMode = 'cash';
        $this->payDate = now()->toDateString();
        $this->payDescription = $direction === 'receive'
            ? "Customer payment received from {$this->customer->full_name}"
            : "Advance refund paid to {$this->customer->full_name}";
        $this->resetValidation();
        $this->showPaymentModal = true;
    }

    public function postPayment(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('customers.ledger'), 403);
        $this->validate([
            'payAmount' => ['required', 'numeric', 'min:1'],
            'payMode' => ['required', 'in:cash,bank'],
            'payBankId' => ['required_if:payMode,bank', 'nullable', 'exists:bank_accounts,id'],
            'payDate' => ['required', 'date'],
            'payDescription' => ['required', 'string', 'max:400'],
        ]);

        try {
            $amt = Money::normalize($this->payAmount);
            $moneyAccId = $this->payMode === 'bank'
                ? BankAccount::query()->findOrFail($this->payBankId)->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;
            $custRecId = TransactionService::accountByCode(TransactionService::ACC_CUSTOMER_RECEIVABLE)->id;

            if ($this->payDirection === 'receive') {
                $lines = [
                    ['account_id' => $moneyAccId, 'debit' => $amt, 'memo' => 'Customer payment received'],
                    ['account_id' => $custRecId, 'credit' => $amt, 'memo' => "Settled {$this->customer->customer_code}"],
                ];
                $ledger = [
                    'customer_id' => $this->customer->id,
                    'entry_type' => 'payment_received',
                    'debit' => 0,
                    'credit' => $amt,
                    'description' => $this->payDescription,
                ];
            } else {
                $lines = [
                    ['account_id' => $custRecId, 'debit' => $amt, 'memo' => "Refund to {$this->customer->customer_code}"],
                    ['account_id' => $moneyAccId, 'credit' => $amt, 'memo' => 'Cash/bank refund'],
                ];
                $ledger = [
                    'customer_id' => $this->customer->id,
                    'entry_type' => 'advance_refund',
                    'debit' => $amt,
                    'credit' => 0,
                    'description' => $this->payDescription,
                ];
            }

            $tx = $txService->post([
                'branch_id' => $this->customer->branch_id,
                'transaction_type' => 'customer_payment',
                'transaction_date' => $this->payDate,
                'description' => $this->payDescription,
                'payment_mode' => $this->payMode,
                'source_type' => Customer::class,
                'source_id' => $this->customer->id,
                'lines' => $lines,
                'customer_ledger' => $ledger,
                'receipt' => [
                    'receipt_type' => 'customer_payment',
                    'payer_name' => $this->customer->full_name,
                    'payer_phone' => $this->customer->phone,
                    'amount' => $amt,
                    'payment_mode' => $this->payMode,
                    'customer_id' => $this->customer->id,
                    'description' => $this->payDescription,
                ],
            ]);

            $this->showPaymentModal = false;
            session()->flash('toast_success', "Entry posted ({$tx->reference_no}) and receipt generated.");
        } catch (AccountingException $e) {
            $this->addError('payAmount', $e->getMessage());
        }
    }

    public function uploadDocument(): void
    {
        abort_unless(auth()->user()->can('customers.manage'), 403);
        $this->validate([
            'docType' => ['required', 'in:address_proof,photo,pan_copy,income_cert,application_form,other'],
            'docTitle' => ['required', 'string', 'max:150'],
            'docFile' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:' . config('csc.max_upload_kb', 5120)],
        ]);

        $path = $this->docFile->store("customer_docs/{$this->customer->id}", 'local');
        $doc = CustomerDocument::query()->create([
            'customer_id' => $this->customer->id,
            'document_type' => $this->docType,
            'title' => $this->docTitle,
            'file_path' => $path,
            'original_name' => $this->docFile->getClientOriginalName(),
            'mime_type' => $this->docFile->getMimeType(),
            'file_size' => $this->docFile->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        AuditService::log('created', 'customers', "Uploaded document '{$doc->title}' for {$this->customer->customer_code}", $doc, $this->customer->customer_code, branchId: $this->customer->branch_id);
        $this->reset(['docTitle', 'docFile']);
        session()->flash('toast_success', 'Document uploaded securely.');
    }

    public function render()
    {
        $customer = $this->customer->fresh([
            'branch',
            'documents.uploader',
            'ledgerEntries.financialTransaction',
            'serviceOrders.service',
            'loans.product',
            'aepsTransactions',
            'receipts',
        ]);

        return view('livewire.customers.customer-show', [
            'c' => $customer,
            'balance' => $customer->currentBalance(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
