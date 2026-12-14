@php
    $runningDrBalance = 0;
    $runningCrBalance = 0;
    $rowsPerPage = 12;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['company_name'] }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>
        .double-underline {
            border-bottom: 4px double;
        }

        .page-break {
            page-break-before: always;
        }

        .page-header {
            display: block;
            position: fixed;
            top: 0;
            width: 100%;
            text-align: center;
            margin-top: -40px;
        }

        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>
</head>

<body style="font-size:10px">
    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        @if ($data['start_date'] == $data['end_date'])
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Daily Sales Register</h5>
            <p>{{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }}</p>
        @else
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Date Wise Sales Register</h5>
            <p>Form {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    @php
    $currentRow = 1;
@endphp

<table class="table table-bordered table-striped table-sm table-hover pt-0">
    @if ($dateWiseSalesSearch)
        <thead class="report-header">
            <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                <th scope="col" class="text-center align-middle" width="20px">Sales Date</th>
                <th scope="col" class="text-center align-middle" width="20px">Invoice</th>
                <th scope="col" class="text-center align-middle" width="300px">Customer Name</th>
                <th scope="col" class="text-center align-middle" width="60px">Total Amount</th>
                <th scope="col" class="text-center align-middle" width="40px">Discount</th>
                <th scope="col" class="text-center align-middle" width="40px">Net Sales(BDT)</th>
        </thead>
        <tbody>
            @php
                $sum_total_amount = 0;
                $sum_discount = 0;
                $sum_net_Sales = 0;
            @endphp

            @foreach ($dateWiseSalesSearch as $dateWiseSales)
                @php
                    // CHANGED: web list-er logic er sathe milie discount o net sales thik kora holo
                    $productDiscount = $dateWiseSales->total_discount ?: 0;
                    $invoiceDiscount = $dateWiseSales->invoice_discount_actual ?: 0;
                    $netAmount       = $dateWiseSales->total_amount ?: 0; // already product-discount adjusted

                    $salesAmount   = $netAmount + $productDiscount;              // gross before any discount
                    $discountTotal = $productDiscount + $invoiceDiscount;        // total discount (product + invoice)
                    $netSales      = $netAmount - $invoiceDiscount;              // CHANGED: ekhon invoice discount o bad hocche
                @endphp
                <tr style="font-size: 10px;">
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($dateWiseSales->stock_date)->format('d/m/Y') }}
                    </td>
                    <td class="text-center">{{ $dateWiseSales->invoice_no }}</td>
                    <td>
                        <span style="font-size: 10px; font-style: italic;">{{ $dateWiseSales->account_name }}</span>
                    </td>
                    <td style="text-align: right;">
                        {{ formatCurrency($salesAmount) }}
                    </td>
                    <td style="text-align: right;">
                        {{ formatCurrency($discountTotal) }}
                    </td>
                    <td style="text-align: right;">
                        {{ formatCurrency($netSales) }}
                    </td>
                </tr>
                @php
                    $sum_total_amount += $salesAmount;
                    $sum_discount     += $discountTotal;
                    $sum_net_Sales    += $netSales;
                @endphp
            @endforeach

            <tr>
                <td colspan="3" style="font-weight: bold; text-align: right;">Total:</td>
                <td style="font-weight: bold; text-align: right;">
                    @if (!empty($sum_total_amount))
                        <span class="double-underline">{{ formatCurrency($sum_total_amount) }}</span>
                    @endif
                </td>
                <td style="font-weight: bold; text-align: right;">
                    @if (!empty($sum_discount))
                        <span class="double-underline">{{ formatCurrency($sum_discount) }}</span>
                    @endif
                </td>
                <td style="font-weight: bold; text-align: right;">
                    @if (!empty($sum_net_Sales))
                        <span class="double-underline">{{ formatCurrency($sum_net_Sales) }}</span>
                    @endif
                </td>
            </tr>
        </tbody>
    @else
        <tr class="text-center">
            <td colspan="5">No Statistics History Found !!!</td>
        </tr>
    @endif
</table>

    {{-- include footer --}}
    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
