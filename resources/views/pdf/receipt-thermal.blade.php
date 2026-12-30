<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Thermal Receipt {{ $receipt->receipt_no }}</title>
    <style>
        body { font-family: DejaVu Sans Mono, monospace; font-size: 9.5px; width: 72mm; margin: 0 auto; padding: 6px; color: #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body @if(!empty($autoPrint)) onload="window.print()" @endif>
<div class="no-print center" style="margin-bottom:8px;">
    <button onclick="window.print()">Print 80mm Receipt</button>
</div>
<div class="center">
    <div class="bold" style="font-size:11px;">{{ $companyName }}</div>
    <div>{{ $receipt->branch?->name }} ({{ $receipt->branch?->code }})</div>
    <div>Ph: {{ $receipt->branch?->phone }}</div>
    @if($gstin)<div>GSTIN: {{ $gstin }}</div>@endif
</div>
<div class="divider"></div>
<table>
    <tr><td class="bold">Receipt:</td><td class="right">{{ $receipt->receipt_no }}</td></tr>
    <tr><td>Date:</td><td class="right">{{ $receipt->receipt_date->format('d/m/Y') }}</td></tr>
    <tr><td>Mode:</td><td class="right">{{ strtoupper($receipt->payment_mode) }}</td></tr>
    <tr><td>Status:</td><td class="right bold">{{ strtoupper($receipt->status) }}</td></tr>
    <tr><td>Payer:</td><td class="right">{{ $receipt->payer_name }}</td></tr>
</table>
<div class="divider"></div>
<div>{{ $receipt->description }}</div>
@if(!empty($receipt->line_items))
<table style="margin-top:4px;">
    @foreach($receipt->line_items as $item)
    <tr><td>{{ $item['label'] }}</td><td class="right">{{ \App\Support\Money::format($item['amount'], true) }}</td></tr>
    @endforeach
</table>
@endif
<div class="divider"></div>
<table>
    <tr class="bold" style="font-size:11px;">
        <td>TOTAL</td>
        <td class="right">{{ \App\Support\Money::format($receipt->amount, true) }}</td>
    </tr>
</table>
<div class="divider"></div>
<div class="center" style="font-size:8.5px;">
    Ref: {{ $receipt->financialTransaction?->reference_no }}<br>
    Code: {{ $receipt->verification_code }}<br>
    By: {{ $receipt->creator?->name }}<br>
    <br>{{ $footer }}
</div>
</body>
</html>
