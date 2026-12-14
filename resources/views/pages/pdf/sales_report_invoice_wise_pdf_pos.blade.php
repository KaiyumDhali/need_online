@php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri =
        'data:' .
        mime_content_type($imagePath) .
        ';base64,' .
        base64_encode(file_get_contents($imagePath));
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>POS Invoice</title>

    <style>
        @page {
    size: 80mm 297mm;
    margin: 0;
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 80mm;
            font-family: Arial, sans-serif;
            font-size: 8px;
            color: black;
            background: #fff;
           
        }

        .wrapper {
            width: 76mm;
            margin: 0 auto;
            padding: 2mm;
        }

        .center {
            text-align: center;
        }

       .right {
    text-align: right !important;
}

        .bold {
            font-weight: bold;
        }

        .logo {
            width: 60px;
            margin-bottom: 3px;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 16px;
        }

        .company-info {
            font-size: 9px;
            line-height: 12px;
        }

        .invoice-title {
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
            text-transform: uppercase;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            font-size: 9px;
            padding: 1px 0;
            vertical-align: top;
        }

        .product-table th {
            border-bottom: 1px dashed #000;
            padding: 3px 0;
            font-size: 9px;
            text-align: left;
        }

        .product-table td {
            padding: 3px 0;
            font-size: 9px;
            vertical-align: top;
        }

        .product-table .right {
            white-space: nowrap;
        }

        .totals-table td {
            padding: 2px 0;
            font-size: 10px;
        }

        .grand-total {
            font-size: 11px;
            font-weight: bold;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }

        .double-line {
            border-bottom: 2px double #000;
            padding-bottom: 1px;
            display: inline-block;
        }

        .note-section {
            margin-top: 5px;
            font-size: 9px;
            line-height: 13px;
        }

        .footer {
            text-align: center;
            margin-top: 8px;
            padding-top: 5px;
            border-top: 1px dashed #000;
            font-size: 8px;
            line-height: 12px;
        }

        .item-name {
            width: 34%;
        }

        .qty-col {
            width: 12%;
        }

        .price-col {
            width: 18%;
        }

        .discount-col {
            width: 16%;
        }

        .total-col {
            width: 20%;
        }

        .logo {
    width: 120px;   /* 60px থেকে বাড়াও */
    height: auto;
    image-rendering: crisp-edges;
}



@media print {
    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    * {
        -webkit-font-smoothing: none;
        -moz-osx-font-smoothing: grayscale;
    }
}
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- COMPANY INFO -->
        <div class="center">
            <img src="{{ $imageDataUri }}" class="logo">

            <div class="company-name">
                {{ $data['company_name'] }}
            </div>

            <div class="company-info">
                {{ $data['company_address'] ?? '' }}<br>
                Mobile: {{ $data['company_mobile'] ?? '' }}<br>
                Email: {{ $data['company_email'] ?? '' }}
            </div>

            <div class="invoice-title">
                SALES INVOICE
            </div>
        </div>

        <div class="line"></div>

        <!-- INVOICE INFO -->
        <table class="info-table">
            <tr>
                <td>
                    <span class="bold">Invoice:</span>
                    {{ $stocks[0]->invoice_no }}
                </td>

                  <td class="right">
                        <span class="bold">Date:</span>
                        {{ date('d-m-Y h:i A', strtotime($stocks[0]->stock_date)) }}
                    </td>
            </tr>

            <tr>
                <td colspan="2">
                    <span class="bold">Customer:</span>
                    {{ $stocks[0]->customer_finance_account->account_name }}
                </td>
            </tr>

            <tr>
                <td>
                    <span class="bold">Mobile:</span>
                    {{ $stocks[0]->customer_finance_account->account_mobile }}
                </td>

                <td class="right">
                    <span class="bold">Sold By:</span>
                    {{ $done_by }}
                </td>
            </tr>
        </table>

        <div class="line"></div>

        <!-- PRODUCT TABLE -->
        <table class="product-table">

            <thead>
                <tr>
                    <th class="item-name">Item</th>
                    <th class="right qty-col">Qty</th>
                    <th class="right price-col">Price</th>
                    <th class="right discount-col">Dis</th>
                    <th class="right total-col">Total</th>
                </tr>
            </thead>

            <tbody>
                <span style="display: none;">{{ $initialTotal = 0, $initialDiscount = 0 }}</span>
               @foreach ($stocks as $stock)

                    <tr>
                        <td>
                            {{ $stock->product->product_name }}
                        </td>

                        <td class="right">
                            {{ $stock->stock_out_quantity }}
                        </td>

                        <td class="right">
                            {{ formatCurrency($stock->stock_out_unit_price) }}
                        </td>

                        <td class="right">
                            {{ formatCurrency($stock->stock_out_discount) }}
                        </td>

                        <td class="right">
                            {{ formatCurrency($productTotal = $stock->stock_out_total_amount) }}
                        </td>
                        <span
                       
                        style="display: none;">{{ $initialTotal = $initialTotal + $productTotal, $initialDiscount = $initialDiscount + $stock->stock_out_discount }}</span>
                    </tr>
                @endforeach

            </tbody>
        </table>

        <div class="line"></div>

        <!-- TOTAL SECTION -->
    

        <table class="totals-table">

            <tr>
                <td>Subtotal</td>
                <td class="right bold">
                    {{ formatCurrency($initialTotal) }}
                </td>
            </tr>
            @php
    $invoiceDiscount = $stocks->first()->invoice_discount_actual ?? 0;
    $grandTotal = $initialTotal - $invoiceDiscount;
@endphp
            <!-- <tr>
                <td>Discount</td>
                <td class="right">
                    {{ formatCurrency($stocks->first()->inv_discount ?? 0) }}
                </td>
            </tr> -->
            <tr>
                <td>Invoice Discount</td>
                <td class="right">
                    {{ formatCurrency($stocks->first()->invoice_discount_actual ?? 0) }}
                </td>
            </tr>

            <tr class="grand-total">
                <td>Net Total</td>
                <td class="right">
                    {{ formatCurrency($grandTotal) }}
                </td>
            </tr>
@php
    $invoiceNo = $stocks[0]->invoice_no;

    // Invoice Net Amount
    $subTotal = $initialTotal;

    $invoiceDiscount = $stocks->first()->invoice_discount_actual ?? 0;
    $receivedAmount = $stocks->first()->received_amount ?? 0;

    $netAmount = $subTotal - $invoiceDiscount;

    // এই invoice এ customer কত payment করেছে
    $paidAmount = \App\Models\FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('balance_type', 'Dr')
        ->whereNotNull('payment_type')
        ->sum('amount');

    // Due
    $dueAmount = $netAmount - $receivedAmount;
@endphp
            <tr>
                <td>Paid</td>
                <td class="right">
                    {{ formatCurrency($receivedAmount) }}
                </td>
            </tr>

            <tr>
                <td class="bold"> {{ $dueAmount < 0 ? 'Return' : 'Due' }}</td>
                <td class="right bold">
                    <span class="double-line">
                        {{ formatCurrency($dueAmount) }}
                    </span>
                </td>
            </tr>

        </table>

        <div class="line"></div>

        <!-- IN WORD -->
        <div class="note-section">
            <span class="bold">In Words:</span><br>
            {{ numberToWord($grandTotal) }}
        </div>

        @if ($stocks[0]->remarks)
            <div class="note-section">
                <span class="bold">Note:</span><br>
                {{ $stocks[0]->remarks }}
            </div>
        @endif

        <!-- FOOTER -->
        <div class="footer">
            Thank you for your purchase!<br>
            *** Powered by NRB Software *** Mo : 01511500080 ***
        </div>

    </div>

</body>

</html>