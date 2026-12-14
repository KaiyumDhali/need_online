<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product Type Summary Report</title>
    <style>
        @page { margin: 20px 24px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }
        .header {
            text-align: center;
            margin-bottom: 6px;
        }
        .header h2 {
            margin: 0 0 2px 0;
            font-size: 16px;
        }
        .header .range {
            font-size: 11px;
            color: #555;
        }
        .filters {
            font-size: 9px;
            color: #555;
            text-align: center;
            margin-bottom: 10px;
        }

        /* Scoped to .report-table only, so it doesn't leak into
           header_pdf / footer_pdf partial tables */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }
        .report-table th,
        .report-table td {
            border: 1px solid #999;
            padding: 3px 5px;
        }
        .report-table thead th {
            background: #ddd;
            font-weight: bold;
            text-align: center;
        }
        .report-table td.text-end { text-align: right; }
        .report-table td.text-start { text-align: left; }
        .report-table td.text-center { text-align: center; }

        .row-date-header td {
            background: #2c2c2a;
            color: #ffffff;
            font-weight: bold;
            padding: 4px 6px;
        }
        .row-date-total td {
            background: #FAEEDA;
            font-weight: bold;
            color: #633806;
        }
        .row-grand-total td {
            background: #D3D1C7;
            font-weight: bold;
            color: #2C2C2A;
        }
        .text-disc { color: #A32D2D; }
        .text-final { color: #27500A; font-weight: bold; }

        .footer {
            margin-top: 14px;
            font-size: 8px;
            color: #888;
            text-align: right;
        }
    </style>
</head>
<body>
    @include('pages.pdf.partials.header_pdf')

    <div class="header">
        <h2>Product Type Summary Report</h2>
        <div class="range">{{ \Carbon\Carbon::parse($from_date)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to_date)->format('d M Y') }}</div>
    </div>

    @if(!empty($filterLabels))
        <div class="filters">{{ implode(' | ', $filterLabels) }}</div>
    @endif

    <table class="report-table">
        <thead>
            <tr>
                <th style="width:40%; text-align:left;">Product Type</th>
                <th style="width:20%;">Total Qty</th>
                <th style="width:20%;">Discount</th>
                <th style="width:20%;">Total Amount</th>
            </tr>
        </thead>
        <tbody>

@php
    $grouped = collect($sales)->groupBy(function ($item) {
        return \Carbon\Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty    = 0;
    $grandDiscount = 0;
    $grandAmount = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    <tr class="row-date-header">
        <td colspan="4">Date : {{ $date }}</td>
    </tr>

    @php
        $typeGroups = $dateRows->groupBy('product_type_id');

        $dateQty    = 0;
        $dateDiscount = 0;
        $dateAmount = 0;
    @endphp

    @foreach($typeGroups as $typeId => $rows)
        @php
            $tQty    = $rows->sum('quantity');
            $tDiscount = $rows->sum('stock_out_discount');
            $tAmount = $rows->sum('total_amount');
            $tName   = $rows->first()->product_type_name;
        @endphp
        <tr>
            <td class="text-start">{{ $tName }}</td>
            <td class="text-end">{{ number_format($tQty, 2) }}</td>
            <td class="text-end text-disc">{{ number_format($tDiscount, 2) }}</td>
            <td class="text-end text-final">{{ number_format($tAmount, 2) }}</td>
        </tr>

        @php
            $dateQty    += $tQty;
            $dateDiscount += $tDiscount;
            $dateAmount += $tAmount;
        @endphp
    @endforeach

    <tr class="row-date-total">
        <td class="text-end">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">{{ number_format($dateDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateAmount, 2) }}</td>
    </tr>

    @php
        $grandQty    += $dateQty;
        $grandDiscount += $dateDiscount;
        $grandAmount += $dateAmount;
    @endphp

@empty
    <tr>
        <td colspan="4" class="text-center">No sales data found.</td>
    </tr>
@endforelse

            <tr class="row-grand-total">
                <td class="text-end">Grand Total :</td>
                <td class="text-end">{{ number_format($grandQty, 2) }}</td>
                <td class="text-end">{{ number_format($grandDiscount, 2) }}</td>
                <td class="text-end text-final">{{ number_format($grandAmount, 2) }}</td>
            </tr>

        </tbody>
    </table>

    <div class="footer">Generated: {{ now()->format('d M Y, h:i A') }}</div>
    @include('pages.pdf.partials.footer_pdf')
</body>
</html>