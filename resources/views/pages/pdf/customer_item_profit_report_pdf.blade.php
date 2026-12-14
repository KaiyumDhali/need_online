<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Wise Profit Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>
</head>
<body style="font-size: 12px;">
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        <h5 class="pdf_title">Customer & Item Wise Profit Report</h5>
        @if ($from_date == $to_date)
            <p>{{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }}</p>
        @else
            <p>From {{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }} to
               {{ \Carbon\Carbon::parse($to_date)->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <table class="table table-bordered table-sm table-striped table-hover">
        <thead class="text-center report-header">
            <tr>
                <th >C.ID</th>
                <th>Customer Name</th>
                <th>Product</th>
                <th class="text-end">Total Sales Qty</th>
                <th class="text-end">AVG Purchase Price</th>
                <th class="text-end">Total Purchase Amount</th>
                <th class="text-end">AVG Sales Price</th>
                <th class="text-end">Total Sales Amount</th>
                <th class="text-end">Total Profit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sum_qty = $sum_pur_amt = $sum_sale_amt = $av_pur_amt = $av_sale_amt = $sum_profit = 0;
            @endphp
            @forelse ($report as $row)
                <tr>
                    <td >{{ $row->customer_id }}</td>
                    <td>{{ $row->customer_name }}</td>
                    <td>{{ $row->product_name }}</td>
                    <td style="text-align: right;">{{ number_format($row->total_sales_qty, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($row->avg_purchase_price, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($row->total_purchase_amount, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($row->avg_sales_price, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($row->total_sales_amount, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($row->total_profit, 2) }}</td>
                </tr>
                @php
                    $sum_qty += $row->total_sales_qty;
                    $sum_pur_amt += $row->total_purchase_amount;
                    $sum_sale_amt += $row->total_sales_amount;
                    $av_pur_amt += $row->avg_purchase_price;
                    $av_sale_amt += $row->avg_sales_price;
                    $sum_profit += $row->total_profit;
                @endphp
            @empty
                <tr>
                    <td colspan="9" class="text-center">No data found.</td>
                </tr>
            @endforelse

            <tr>
                <td colspan="3" style="text-align: right;"class="text-right font-weight-bold">Total</td>
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($sum_qty, 2) }}</td>
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($av_pur_amt, 2) }}</td>               
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($sum_pur_amt, 2) }}</td>
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($av_sale_amt, 2) }}</td>          
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($sum_sale_amt, 2) }}</td>
                <td style="text-align: right;"class="text-end font-weight-bold">{{ number_format($sum_profit, 2) }}</td>
            </tr>
        </tbody>
    </table>

    @include('pages.pdf.partials.footer_pdf')
</body>
</html>
