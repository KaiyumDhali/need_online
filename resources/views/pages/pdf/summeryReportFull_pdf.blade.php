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
            font-weight: bold;
        }

        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}

        /* .page-break {
            page-break-before: always;
        }

        .page-header {
            display: block;
            position: fixed;
            top: 0;
            width: 100%;
            text-align: center;
            margin-top: -40px;
        } */
    </style>
</head>

<body style="font-size:12px">
    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        @if ($data['start_date'] == $data['end_date'])
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Today Summary Report</h5>
            <p>{{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }}</p>
        @else
            <h5 class="pb-0 mb-0 pt-0 pdf_title" style="letter-spacing: 5px;">Comprehensive Report</h5>
            <p>Form {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <br>

    <div class="">

        @php

            $totalFinishGoods = number_format(
                $total_balance_value_finish_factory + $total_balance_value_finish_dhaka,
                2,
                '.',
                '',
            );

            $salesAmount = str_replace(',', '', $totalSalesReport[0]->total_sales_amount);

        @endphp

        <h5 class="text-left">Sales Summary</h5>
        <table class="table table-bordered table-striped table-sm text-end text-right">
            <thead class="report-header">
                <tr>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%">Total Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Total Sales</td>
                    <td><b>{{ formatCurrency($salesAmount) }}</b></td>
                </tr>
            </tbody>
        </table>



        <h5 class="text-left">Bank Deposit</h5>
        <table class="table table-bordered table-striped table-sm text-end text-right">
            <thead class="report-header">
                <tr>
                    <th style="width: 25%">Bank Account</th>
                    <th style="width: 25%">Modhumoti (434)</th>
                    <th style="width: 25%">SJIBL (8099)</th>
                    <th style="width: 25%; font-weight: bold;">Total Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td></td>
                    <td>{{ formatCurrency($modhumotiBankDeposit[0]->modhumotiBankDeposit) }}</td>
                    <td>{{ formatCurrency($shajalalBankDeposit[0]->shajalalBankDeposit) }}</td>
                    <td>{{ formatCurrency($modhumotiBankDeposit[0]->modhumotiBankDeposit + $shajalalBankDeposit[0]->shajalalBankDeposit) }}
                    </td>
                </tr>

            </tbody>
        </table>


        <h5 class="text-left">Stock Report</h5>
        <table class="table table-bordered table-striped table-sm text-end  text-right">
            <thead class="report-header">
                <tr>
                    <th style="width: 25%">Category</th>
                    <th style="width: 25%">Factory</th>
                    <th style="width: 25%">Dhaka Warehouse</th>
                    <th style="width: 25%">Total Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Finished goods on hand</td>
                    <td>{{ formatCurrency($total_balance_value_finish_factory) }}</td>
                    <td>{{ formatCurrency($total_balance_value_finish_dhaka) }}</td>
                    <td>

                        {{ formatCurrency($totalFinishGoods) }}
                    </td>
                </tr>
                <tr>
                    <td>Raw materials</td>
                    <td>{{ formatCurrency($total_balance_value_raw_factory) }}</td>
                    <td>{{ formatCurrency($total_balance_value_raw_dhaka) }}</td>
                    <td>{{ formatCurrency($total_balance_value_raw_factory + $total_balance_value_raw_dhaka) }}</td>
                </tr>
            </tbody>
        </table>


        <h5 class="text-left">Inventory Summary</h5>
        <table class="table table-bordered table-striped table-sm text-end text-right">
            <thead class="report-header">
                <tr>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%">Total Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Total Raw Material Purchase</td>
                    <td>{{ formatCurrency($totalPurchaseAmountSum) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Less: Raw Material Consumption</td>
                    <td>{{ formatCurrency($rawMaterialConsumptionReport[0]->grand_total_amount) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Vat Amount</td>
                    <td>{{ formatCurrency($totalPurchaseAmountSum - $rawMaterialConsumptionReport[0]->grand_total_amount - $total_balance_value_raw_factory + $total_balance_value_raw_dhaka) }}
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Available Raw Material Stock</td>
                    <td>{{ formatCurrency($total_balance_value_raw_factory + $total_balance_value_raw_dhaka) }}
                    </td>
                </tr>


            </tbody>
        </table>


        <h5 class="text-left">Value Addition Summary</h5>
        <table class="table table-bordered table-striped table-sm text-end text-right">
            <thead class="report-header">
                <tr>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%"></th>
                    <th style="width: 25%">Total Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Total Finish goods on hand</td>
                    <td>{{ formatCurrency($totalFinishGoods) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Add: Total Sales</td>
                    <td>{{ formatCurrency($salesAmount) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1"><b>Sub Total</b></td>
                    <td>
                        @php
                            $subTotal = number_format($totalFinishGoods + $salesAmount, 2, '.', '');
                        @endphp

                        <b>{{ formatCurrency($subTotal) }}</b>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Less: Raw Material Consumption</td>
                    <td>{{ formatCurrency($rawMaterialConsumptionReport[0]->grand_total_amount) }}
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td rowspan="1">Value Addition Amount</td>
                    <td><span class="double-underline">
                            {{ formatCurrency($subTotal - $rawMaterialConsumptionReport[0]->grand_total_amount) }}
                        </span>
                    </td>
                </tr>


            </tbody>
        </table>

    </div>

    {{-- include footer --}}
    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
