<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $receipt->receipt_no }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #1e293b; font-size: 12px; margin: 0; padding: 24px; }
        .box { border: 1.5px solid #0f2e4a; border-radius: 6px; padding: 20px; }
        .header { border-bottom: 2px solid #0f2e4a; padding-bottom: 12px; margin-bottom: 16px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: top; }
        .header-right { display: table-cell; vertical-align: top; text-align: right; }
        .brand { font-size: 18px; font-weight: bold; color: #0f2e4a; }
        .muted { color: #64748b; font-size: 10.5px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .valid { background: #dcfce7; color: #166534; }
        .reversed { background: #fee2e2; color: #991b1b; }
        table.meta { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        table.meta td { padding: 4px 0; font-size: 11.5px; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.items th { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 11px; }
        table.items td { border: 1px solid #cbd5e1; padding: 8px; font-size: 11.5px; }
        .right { text-align: right; }
        .total-row td { font-weight: bold; background: #f8fafc; font-size: 13px; }
        .footer { margin-top: 22px; border-top: 1px dashed #94a3b8; padding-top: 10px; font-size: 10px; color: #475569; }
        .sigs { display: table; width: 100%; margin-top: 38px; font-size: 11px; }
        .sig-cell { display: table-cell; width: 50%; text-align: center; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body @if(!empty($autoPrint)) onload="window.print()" @endif>
<div class="no-print" style="margin-bottom:12px;text-align:right;">
    <button onclick="window.print()" style="padding:6px 14px;cursor:pointer;">Print Receipt</button>
    <a href="{{ route('receipts.pdf', ['receipt' => $receipt->id, 'format' => 'a4']) }}" style="margin-left:8px;">Download PDF</a>
</div>
<div class="box">
    <div class="header">
        <div class="header-left">
            <div class="brand">{{ $companyName }}</div>
            <div class="muted">{{ $tagline }}</div>
            <div style="margin-top:4px;font-size:11px;">
                <strong>{{ $receipt->branch?->name }}</strong> ({{ $receipt->branch?->code }})<br>
                {{ $receipt->branch?->address }}, {{ $receipt->branch?->city }} {{ $receipt->branch?->pincode }}<br>
                Phone: {{ $receipt->branch?->phone }} @if($gstin) | GSTIN: {{ $gstin }} @endif
            </div>
        </div>
        <div class="header-right">
            <div style="font-size:15px;font-weight:bold;color:#0e6ba8;">PAYMENT RECEIPT</div>
            <div style="font-size:12px;margin-top:4px;"><strong>{{ $receipt->receipt_no }}</strong></div>
            <div class="muted">Date: {{ $receipt->receipt_date->format('d M Y') }}</div>
            <div style="margin-top:6px;">
                <span class="badge {{ $receipt->status === 'valid' ? 'valid' : 'reversed' }}">{{ strtoupper($receipt->status) }}</span>
            </div>
        </div>
    </div>

    <table class="meta">
        <tr>
            <td style="width:55%;">
                <strong>Received From / Payer:</strong> {{ $receipt->payer_name }}<br>
                @if($receipt->payer_phone) <strong>Phone:</strong> {{ $receipt->payer_phone }}<br> @endif
                @if($receipt->customer) <strong>Customer ID:</strong> {{ $receipt->customer->customer_code }}<br> @endif
            </td>
            <td style="width:45%;text-align:right;">
                <strong>Type:</strong> {{ strtoupper(str_replace('_', ' ', $receipt->receipt_type)) }}<br>
                <strong>Payment Mode:</strong> {{ strtoupper($receipt->payment_mode) }}<br>
                <strong>Txn Ref:</strong> {{ $receipt->financialTransaction?->reference_no }}<br>
                <strong>Verify Code:</strong> <code>{{ $receipt->verification_code }}</code>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:70%;">Particulars / Description</th>
                <th class="right" style="width:30%;">Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($receipt->line_items))
                @foreach($receipt->line_items as $item)
                <tr>
                    <td>{{ $item['label'] }}</td>
                    <td class="right">{{ \App\Support\Money::format($item['amount'], true) }}</td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td>{{ $receipt->description }}</td>
                    <td class="right">{{ \App\Support\Money::format($receipt->amount, true) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total Amount</td>
                <td class="right">{{ \App\Support\Money::format($receipt->amount, true) }}</td>
            </tr>
        </tbody>
    </table>

    @if($receipt->status === 'reversed')
        <div style="background:#fee2e2;color:#991b1b;padding:8px 10px;border-radius:4px;font-weight:bold;margin-top:10px;">
            THIS RECEIPT HAS BEEN REVERSED AND IS NO LONGER VALID.
        </div>
    @endif

    <div class="sigs">
        <div class="sig-cell">
            <div style="border-top:1px solid #64748b;display:inline-block;width:160px;padding-top:4px;">Customer Signature</div>
        </div>
        <div class="sig-cell">
            <div style="border-top:1px solid #64748b;display:inline-block;width:180px;padding-top:4px;">Authorized Signatory ({{ $receipt->creator?->name }})</div>
        </div>
    </div>

    <div class="footer">
        {{ $footer }}<br>
        Generated: {{ now()->format('d M Y, h:i A') }} | Print Count: {{ $receipt->print_count }} | System Ref: {{ $receipt->verification_code }}
    </div>
</div>
</body>
</html>
