<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Customer Statement {{ $customer->customer_code }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10.5px; color: #1e293b; padding: 14px; }
        h2 { margin: 0 0 4px; color: #0f2e4a; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #0f2e4a; color: #fff; padding: 6px 7px; text-align: left; font-size: 9.5px; }
        td { border: 1px solid #cbd5e1; padding: 5px 7px; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>{{ $companyName }} — Customer Ledger Statement</h2>
    <div style="margin-bottom:10px;color:#475569;">
        <strong>{{ $customer->full_name }}</strong> ({{ $customer->customer_code }}) | Phone: {{ $customer->phone }} |
        Branch: {{ $customer->branch?->name }} |
        Aadhaar: {{ $customer->aadhaar_last4 ? 'XXXX-XXXX-' . $customer->aadhaar_last4 : 'N/A' }} |
        <strong>Closing Balance: {{ \App\Support\Money::format($balance) }}</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Type</th>
                <th>Description</th>
                <th class="right">Debit (Dr)</th>
                <th class="right">Credit (Cr)</th>
                <th class="right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customer->ledgerEntries as $e)
            <tr>
                <td>{{ $e->entry_date->format('d-m-Y') }}</td>
                <td>{{ $e->reference_no }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $e->entry_type)) }}</td>
                <td>{{ $e->description }}</td>
                <td class="right">{{ \App\Support\Money::format($e->debit) }}</td>
                <td class="right">{{ \App\Support\Money::format($e->credit) }}</td>
                <td class="right"><strong>{{ \App\Support\Money::format($e->running_balance) }}</strong></td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">No ledger entries recorded.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;font-size:9px;color:#64748b;">
        Positive balance indicates receivable due from customer; negative balance indicates advance credit.
        Generated on {{ now()->format('d M Y, h:i A') }}.
    </div>
</body>
</html>
