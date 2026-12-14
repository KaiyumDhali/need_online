<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Stock Report</title>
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
            border: 0.5px solid #ccc;
            padding: 3px 5px;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-transform: uppercase;
            text-align: center;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-center { text-align: center; }
        .text-left   { text-align: left; }
        .text-right  { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .title-wrap {
            text-align: center;
            margin: 2px 0 6px 0;
        }
        .title-wrap h5 {
            text-transform: uppercase;
            font-size: 14px;
            margin: 0;
        }
        .title-wrap p {
            margin: 3px 0 0 0;
        }
    </style>
</head>
<body>
    {{-- header with logo --}}
    @include('pages.pdf.partials.header_pdf')
    <div class="title-wrap">
        <h5>Stock Report</h5>
        <p>Generated: {{ $data['generated_at'] }}</p>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>SL</th>
                <th>P.ID</th>
               
                <th>Warehouse</th>
                  <th>Product Type</th>
                <th>Category</th>
                <th>Sub Category</th>
              
                 <th>Product Name</th>
                <th>Unit</th>
                <th>Qty</th>
                <th>Purchase Price</th>
                <th>Sale Price</th>
                <th>Total Stock Value</th>
                <th>Tentative Sale Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stockReportSimple as $key => $stock)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="text-center">{{ $stock->product_id }}</td>
                     <td class="text-center">{{ $stock->warehouse_name }}</td>
                     <td class="text-center">{{ $stock->type_name }}</td>
                    <td class="text-center">{{ $stock->category_name ?? '' }}</td>
                    <td class="text-center">{{ $stock->sub_category_name ?? '' }}</td>
                   <td class="text-left">{{ $stock->product_name }}</td>
                    <td class="text-center">{{ $stock->unit_name }}</td>
                    <td class="text-right">{{ number_format($stock->qty, 2) }}</td>
                    <td class="text-right">{{ number_format($stock->purchase_price, 2) }}</td>
                    <td class="text-right">{{ number_format($stock->sale_price, 2) }}</td>
                    <td class="text-right">{{ number_format($stock->total_stock_value, 2) }}</td>
                    <td class="text-right">{{ number_format($stock->tentative_sale_value, 2) }}</td>
                </tr>
            @endforeach
            <!-- Total row -->
            <tr>
                <td colspan="8" class="text-right font-weight-bold">Total:</td>
                <td class="text-right font-weight-bold">{{ number_format($totalQty, 2) }}</td>
                <td class="text-right font-weight-bold"></td>
                <td class="text-right font-weight-bold"></td>
                <td class="text-right font-weight-bold">{{ number_format($totalStockValue, 2) }}</td>
                <td class="text-right font-weight-bold">{{ number_format($totalSaleValue, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>