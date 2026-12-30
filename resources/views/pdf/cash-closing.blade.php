<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Cash Closing {{ $closing->closing_no }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11.5px; color: #1e293b; padding: 18px; }
        h2 { margin: 0 0 4px; color: #0f2e4a; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 9px; }
        th { background: #0f2e4a; color: #fff; text-align: left; }
        .right { text-align: right; }
        .sum-box td { font-weight: bold; background: #f8fafc; }
    </style>
</head>
<body>
    <h2>{{ $companyName }} — Daily Cash Closing Sheet</h2>
    <div style="color:#64748b;margin-bottom:10px;">
        Branch: <strong>{{ $closing->branch?->name }} ({{ $closing->branch?->code }})</strong> |
        Closing No: <strong>{{ $closing->closing_no }}</strong> |
        Date: <strong>{{ $closing->closing_date->format('d M Y') }}</strong> |
        Status: <strong>{{ strtoupper($closing->status) }}</strong>
    </div>

    <table>
        <tr><th>Opening Cash</th><th>Total Cash Inflow</th><th>Total Cash Outflow</th><th>Expected Closing</th><th>Physical Counted</th><th>Variance</th></tr>
        <tr class="sum-box">
            <td class="right">{{ \App\Support\Money::format($closing->opening_balance) }}</td>
            <td class="right">{{ \App\Support\Money::format($closing->total_inflow) }}</td>
            <td class="right">{{ \App\Support\Money::format($closing->total_outflow) }}</td>
            <td class="right">{{ \App\Support\Money::format($closing->expected_closing) }}</td>
            <td class="right">{{ \App\Support\Money::format($closing->physical_counted) }}</td>
            <td class="right">{{ \App\Support\Money::format($closing->variance) }}</td>
        </tr>
    </table>

    <h3 style="margin-top:20px;color:#0f2e4a;">Currency Denomination Breakdown</h3>
    <table>
        <thead><tr><th>Denomination</th><th class="right">Count</th><th class="right">Subtotal (INR)</th></tr></thead>
        <tbody>
            @foreach($closing->denominations as $d)
            <tr>
                <td>₹{{ $d->denomination }}</td>
                <td class="right">{{ $d->count }}</td>
                <td class="right">{{ \App\Support\Money::format($d->subtotal) }}</td>
            </tr>
            @endforeach
            <tr class="sum-box">
                <td colspan="2">Total Physical Cash Counted</td>
                <td class="right">{{ \App\Support\Money::format($closing->physical_counted) }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:14px;"><strong>Cashier Remarks:</strong> {{ $closing->remarks ?? '-' }}</p>
    <p><strong>Manager Notes:</strong> {{ $closing->manager_notes ?? '-' }}</p>
    <table style="border:none;margin-top:42px;">
        <tr>
            <td style="border:none;text-align:center;">Submitted By: {{ $closing->submitter?->name }}<br><small>{{ $closing->submitted_at?->format('d M Y, h:i A') }}</small></td>
            <td style="border:none;text-align:center;">Approved By: {{ $closing->approver?->name ?? 'Pending' }}<br><small>{{ $closing->approved_at?->format('d M Y, h:i A') }}</small></td>
        </tr>
    </table>
</body>
</html>
