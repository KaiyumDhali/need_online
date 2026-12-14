<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sale Summary Report</title>
    <style>
        /* Dompdf only supports a limited CSS subset — no flex/grid, keep it table-based */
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

        .sub-label {
            display: block;
            font-size: 8px;
            color: #888;
            font-weight: normal;
        }
        .row-date-total .sub-label { color: #633806; }
        .row-grand-total .sub-label { color: #2C2C2A; }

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
@auth
    @php
        $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['factory_address'] = $companySetting->factory_address;
        $data['company_mobile'] = $companySetting->company_mobile;
        $data['company_logo_one'] = $companySetting->company_logo_two;
        $imagePath = public_path(Storage::url($data['company_logo_one']));
        $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
    @endphp
@endauth

<style>
    .pdf-header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
        border: none;
    }
    .pdf-header-table td {
        vertical-align: middle;
        padding: 0;
        border: none;
    }
    .pdf-header-logo {
        width: 90px;
        text-align: center;
    }
    .pdf-header-logo img {
        height: 60px;
        max-width: 85px;
    }
    .pdf-header-info {
        text-align: center;
    }
    .pdf-header-info h5 {
        margin: 0 0 2px 0;
        text-transform: uppercase;
        font-size: 15px;
    }
    .pdf-header-info p {
        margin: 0;
        font-size: 10px;
        line-height: 1.4;
    }
    .pdf-header-spacer {
        width: 90px;
    }
</style>

<table class="pdf-header-table">
    <tr>
        <td class="pdf-header-logo">
            <img src="{{ $imageDataUri }}" alt="{{ $data['company_name'] }}">
        </td>
        <td class="pdf-header-info">
            <h5>{{ $data['company_name'] }}</h5>
            <p>
                {{ $data['company_address'] }}
                @if (!empty($data['factory_address']))
                    <br>{{ $data['factory_address'] }}
                @endif
                <br>{{ $data['company_mobile'] }}
            </p>
        </td>
        <td class="pdf-header-spacer"></td>
    </tr>
</table>
<hr style="border: 0; border-top: 1px solid #333; margin: 6px 0 10px 0;">
    <div class="header">
        <h2>Sale Summary Report</h2>
        <div class="range">{{ \Carbon\Carbon::parse($from_date)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to_date)->format('d M Y') }}</div>
    </div>

    @if(!empty($filterLabels))
        <div class="filters">{{ implode(' | ', $filterLabels) }}</div>
    @endif

    <table class="report-table">
        <thead>
            <tr>
                <th style="width:28%; text-align:left;">Product</th>
                <th style="width:10%;">Qty</th>
                <th style="width:16%;">Purchase Price<span class="sub-label">Total Purchase</span></th>
                <th style="width:14%;">Avg Unit Price</th>
                <th style="width:12%;">Gross Total</th>
                <th style="width:10%;">Discount</th>
                <th style="width:10%;">Net Total</th>
            </tr>
        </thead>
        <tbody>

@php
    $grouped = collect($sales)->groupBy(function ($item) {
        return \Carbon\Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty      = 0;
    $grandGross    = 0;
    $grandDiscount = 0;
    $grandNet      = 0;
    $grandPurchase = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    <tr class="row-date-header">
        <td colspan="7">Date : {{ $date }}</td>
    </tr>

    @php
        $productGroups = $dateRows->groupBy('product_id');

        $dateQty      = 0;
        $dateGross    = 0;
        $dateDiscount = 0;
        $dateNet      = 0;
        $datePurchase = 0;
    @endphp

    @foreach($productGroups as $productId => $rows)
        @php
            $pQty         = $rows->sum('quantity');
            $pPurchase    = $rows->sum(fn($r) => $r->quantity * $r->purchase_price);
            $pAvgPurchase = $pQty > 0 ? $pPurchase / $pQty : 0;
            $pGross       = $rows->sum(fn($r) => $r->quantity * $r->unit_price);
            $pDiscount    = $rows->sum('stock_out_discount');
            $pNet         = $rows->sum('total_amount');
            $pAvgPrice    = $pQty > 0 ? $pGross / $pQty : 0;
            $pName        = $rows->first()->product_name;
        @endphp
        <tr>
            <td class="text-start">{{ $pName }}</td>
            <td class="text-end">{{ number_format($pQty, 2) }}</td>
            <td class="text-end">
                {{ number_format($pAvgPurchase, 2) }}
                <span class="sub-label">{{ number_format($pPurchase, 2) }}</span>
            </td>
            <td class="text-end">{{ number_format($pAvgPrice, 2) }}</td>
            <td class="text-end">{{ number_format($pGross, 2) }}</td>
            <td class="text-end text-disc">{{ number_format($pDiscount, 2) }}</td>
            <td class="text-end text-final">{{ number_format($pNet, 2) }}</td>
        </tr>

        @php
            $dateQty      += $pQty;
            $datePurchase += $pPurchase;
            $dateGross    += $pGross;
            $dateDiscount += $pDiscount;
            $dateNet      += $pNet;
        @endphp
    @endforeach

    <tr class="row-date-total">
        <td class="text-end">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">
            —
            <span class="sub-label">{{ number_format($datePurchase, 2) }}</span>
        </td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateGross, 2) }}</td>
        <td class="text-end">{{ number_format($dateDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateNet, 2) }}</td>
    </tr>

    @php
        $grandQty      += $dateQty;
        $grandPurchase += $datePurchase;
        $grandGross    += $dateGross;
        $grandDiscount += $dateDiscount;
        $grandNet      += $dateNet;
    @endphp

@empty
    <tr>
        <td colspan="7" class="text-center">No sales data found.</td>
    </tr>
@endforelse

            <tr class="row-grand-total">
                <td class="text-end">Grand Total :</td>
                <td class="text-end">{{ number_format($grandQty, 2) }}</td>
                <td class="text-end">
                    —
                    <span class="sub-label">{{ number_format($grandPurchase, 2) }}</span>
                </td>
                <td class="text-end">—</td>
                <td class="text-end">{{ number_format($grandGross, 2) }}</td>
                <td class="text-end">{{ number_format($grandDiscount, 2) }}</td>
                <td class="text-end text-final">{{ number_format($grandNet, 2) }}</td>
            </tr>

        </tbody>
    </table>

    <div class="footer">Generated: {{ now()->format('d M Y, h:i A') }}</div>

</body>
</html>