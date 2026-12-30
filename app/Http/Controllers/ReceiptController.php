<?php

namespace App\Http\Controllers;

use App\Models\CashClosing;
use App\Models\Customer;
use App\Models\Receipt;
use App\Models\Setting;
use App\Services\AuditService;
use App\Support\BranchContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function print(Receipt $receipt, Request $request): View
    {
        BranchContext::authorizeBranchAccess($receipt->branch_id);

        $receipt->increment('print_count');
        $receipt->update(['last_printed_at' => now()]);

        AuditService::log(
            action: 'printed',
            module: 'receipts',
            description: "Printed receipt {$receipt->receipt_no} (format: " . ($request->query('format', 'a4')) . ')',
            auditable: $receipt,
            referenceNo: $receipt->receipt_no,
            branchId: $receipt->branch_id
        );

        $format = $request->query('format', 'a4') === 'thermal' ? 'thermal' : 'a4';
        $receipt->load(['branch', 'customer', 'creator', 'financialTransaction']);

        return view($format === 'thermal' ? 'pdf.receipt-thermal' : 'pdf.receipt-a4', [
            'receipt' => $receipt,
            'companyName' => Setting::getValue('company_name', config('app.name')),
            'tagline' => Setting::getValue('company_tagline', ''),
            'gstin' => Setting::getValue('company_gstin', ''),
            'footer' => Setting::getValue('receipt_footer', ''),
            'autoPrint' => true,
        ]);
    }

    public function pdf(Receipt $receipt, Request $request): Response
    {
        BranchContext::authorizeBranchAccess($receipt->branch_id);

        $receipt->increment('print_count');
        $receipt->update(['last_printed_at' => now()]);

        $format = $request->query('format', 'a4') === 'thermal' ? 'thermal' : 'a4';
        $receipt->load(['branch', 'customer', 'creator', 'financialTransaction']);

        $view = $format === 'thermal' ? 'pdf.receipt-thermal' : 'pdf.receipt-a4';
        $pdf = Pdf::loadView($view, [
            'receipt' => $receipt,
            'companyName' => Setting::getValue('company_name', config('app.name')),
            'tagline' => Setting::getValue('company_tagline', ''),
            'gstin' => Setting::getValue('company_gstin', ''),
            'footer' => Setting::getValue('receipt_footer', ''),
            'autoPrint' => false,
        ]);

        if ($format === 'thermal') {
            $pdf->setPaper([0, 0, 226.77, 600], 'portrait'); // 80mm thermal paper
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        AuditService::log('exported', 'receipts', "Downloaded PDF receipt {$receipt->receipt_no}", $receipt, $receipt->receipt_no, branchId: $receipt->branch_id);

        return $pdf->download("Receipt-{$receipt->receipt_no}.pdf");
    }

    public function cashClosingPdf(CashClosing $closing): Response
    {
        BranchContext::authorizeBranchAccess($closing->branch_id);
        $closing->load(['branch', 'denominations', 'submitter', 'approver']);

        $pdf = Pdf::loadView('pdf.cash-closing', [
            'closing' => $closing,
            'companyName' => Setting::getValue('company_name', config('app.name')),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("CashClosing-{$closing->closing_no}.pdf");
    }

    public function customerStatementPdf(Customer $customer): Response
    {
        BranchContext::authorizeBranchAccess($customer->branch_id);
        $customer->load(['branch', 'ledgerEntries' => fn ($q) => $q->orderBy('entry_date')->orderBy('id')]);

        $pdf = Pdf::loadView('pdf.customer-statement', [
            'customer' => $customer,
            'companyName' => Setting::getValue('company_name', config('app.name')),
            'balance' => $customer->currentBalance(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("Statement-{$customer->customer_code}.pdf");
    }
}
