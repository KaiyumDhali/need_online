<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Finish Good Wise Stock Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th,
        .data-table td {
            border: 0.5px solid #ddd;
            padding: 3px 5px;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-transform: uppercase;
            text-align: center;
            border: 0.5px solid #ccc;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .font-weight-bold {
            font-weight: bold;
        }
        .pdf_title {
            text-transform: uppercase;
            font-size: 14px;
            border: 1px solid #333;
            display: inline-block;
            padding: 2px 8px;
            margin: 0;
        }
        .title-wrap {
            text-align: center;
            margin: 2px 0 6px 0;
        }
        .title-wrap p {
            margin: 3px 0 0 0;
        }
        a {
            color: inherit;
            text-decoration: none;
        }
    </style>
</head>

<body style="font-size:10px">
    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="title-wrap">
        <h5 class="pdf_title">
           Date Wise Stock Report
        </h5>

        @if ($data['start_date'] == $data['end_date'])
            <p>{{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }}</p>
        @else
            <p>Form {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Warehouse</th>
                <th>Category</th>
                <th>Sub Category</th>
                <th>Product Type</th>
                <th>Unit</th>
                <th>Previous Qty</th>
                <th>In Qty</th>
                <th>Total Qty</th>
                <th>Out Qty</th>
                <th>BAL QTY</th>
                <th>Purchase Price</th>
                <th>Total Value</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalStockValue = 0;
            @endphp
            @foreach ($stockReportFinishGoodWise as $key => $stock)
                @php
                    $product_stock = $stock->TotQty - $stock->OutQty;
                    $finishProductWiseStockValue = $product_stock * $stock->purchase_price;
                    $totalStockValue += $finishProductWiseStockValue;
                @endphp
                <tr>
                    <td class="text-center">{{ $stock->id }}</td>
                    <td class="text-left">{{ $stock->product_name }}</td>
                    <td class="text-center">{{ $stock->warehouse_name ?? 'All Warehouse' }}</td>
                    <td class="text-center">{{ $stock->category_name ?? '' }}</td>
                    <td class="text-center">{{ $stock->sub_category_name ?? '' }}</td>
                    <td class="text-center">{{ $stock->type_name }}</td>
                    <td class="text-center">{{ $stock->unit_name }}</td>
                    <td class="text-right">{{ $stock->PreQty }}</td>
                    <td class="text-right">{{ $stock->InQty }}</td>
                    <td class="text-right">{{ $stock->TotQty }}</td>
                    <td class="text-right">{{ $stock->OutQty }}</td>
                    <td class="text-right">{{ $product_stock }}</td>
                    <td class="text-right">{{ $stock->purchase_price ?? 0 }}</td>
                    <td class="text-right">{{ number_format($finishProductWiseStockValue, 2) }}</td>
                </tr>
            @endforeach

            <!-- Total row -->
            <tr>
                <td colspan="13" class="text-right font-weight-bold">Total Stock Value:</td>
                <td class="text-right font-weight-bold">{{ number_format($totalStockValue, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- include footer --}}
    @include('pages.pdf.partials.footer_pdf')

</body>

</html>