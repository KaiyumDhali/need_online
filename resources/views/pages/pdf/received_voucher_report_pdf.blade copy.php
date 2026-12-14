<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['company_name'] }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <style>
        .d {
            border-collapse: collapse;
            width: 100%;
            height: 10px;
        }

        th {
            font-weight: bold;
        }

        .double-underline {
            border-bottom: 4px double;
        }

        .pagenum:before {
            content: counter(page);
        }
    </style>

</head>

<body style="font-size:10px">
    <div class="customerCopy">
        <div class="backgroundImage"></div>
        <div class="content">
            @include('pages.pdf.partials.header_pdf')
            <!-- Your content goes here -->
            <div class="text-center">
                <h5 class="pb-0 mb-0 pt-0 pdf_title">Money Receipt (Customer Copy)</h5>
            </div>

            <table class="pt-3">
                <thead class="">
                    <tr class="">
                        <td>
                            <h6>Money Receipt No :</h6>
                        </td>
                        <td>
                            <h6>(#{{ $voucherNo[0]->voucher_no }})</h6>
                        </td>
                    </tr>
                </thead>
            </table>
            <div style="border: 1px solid black;">

            <table class="" style="position: absolute; margin-top: -30px;" align="right">
                <thead class="" style="text-align: right;">
                    <tr class="">
                        <td scope="col" style="text-align: right; font-weight: bold;">Customer ID :</td>
                        <td> {{ $voucherNo[1]->acid }} </td>
                    </tr>
                </thead>
            </table>

            @foreach ($voucherNo as $voucherData)
                @if ($voucherData->to_acc_name != 'Sales Account' && $voucherData->balance_type == 'Dr')
                    <div class="d-sm-flex align-items-center justify-content-between px-3 pt-3">
                        
                        <p class="text"><strong>Received with Thanks from</strong> {{ $voucherData->to_acc_name }}</p>
                        <p class="text"> <strong>Amount TK:</strong> {{ formatCurrency($voucherData->amount) }}/- <br>
                        <strong>Total Taka in Words:</strong> {{ numberToWord($voucherData->amount) }}</p>

                        @if($voucherData->payment_type == 'Cash in hand')
                            <p class="text">By Payment : <strong>Cash</strong></p>
                        @elseif($voucherData->payment_type == 'Bank Account' && $voucherData->cheque_no != 0)
                            <p class="text">By Payment : <strong>Cheque</strong></p>
                        @elseif($voucherData->payment_type == 'Bank Account')
                            <p class="text">By Payment : <strong>Bank</strong></p> 
                        @endif
                            
                        <p class="text">Bank: <strong>{{ $voucherData->to_acc_name }}</strong></p>

                        @if($voucherData->cheque_no != 0)
                        <p class="text">Cheque No: <strong>{{ $voucherData->cheque_no }}</strong></p>
                        <p class="text">Cheque Date: <strong>@formatDate($voucherNo[0]->cheque_date)</strong></p>
                        @else
                        <p class="text">Cheque No: <strong></strong></p>
                        <p class="text">Cheque Date: <strong></strong></p>
                        @endif
                        <p><strong>Narration:</strong> {{ $voucherNo[0]->narration }}</p>
                        <p class="text">On Account Of: <strong></strong></p>
                        
                    </div>
                @endif
            @endforeach
            </div>

            <table class="table text-center" style="border: none; border-top: none; margin-top: 80px;">
                <tr>
                    <td style="border-top: 1px solid #000000; font-weight: bold;">
                    Authorized Signature
                    </td>
                    <td style="border: none;"></td>
                    {{-- <td style="border-top: 1px solid #000000; font-weight: bold;">
                    Verified by
                </td> --}}
                    <td style="border: none;"></td>
                    <td style="border-top: 1px solid #000000; font-weight: bold;">
                        Received by
                    </td>
                </tr>
            </table>
        </div>
    </div>
    

    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>

    <hr style="margin: 30px 0px">

    <div class="officeCopy" style="">
        @include('pages.pdf.partials.header_pdf')
        <!-- Your content goes here -->
        <div class="text-center">
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Money Receipt (Office Copy)</h5>
        </div>        
        <table class="pt-3">
            <thead class="">
                <tr class="">
                    <td>
                        <h6>Money Receipt No :</h6>
                    </td>
                    <td>
                        <h6>(#{{ $voucherNo[0]->voucher_no }})</h6>
                    </td>
                </tr>
            </thead>
        </table>

        <div style="border: 1px solid black;">
        <table class="" style="position: absolute; margin-top: -30px;" align="right">
            <thead class="" style="text-align: right;">
                <tr class="">
                <td scope="col" style="text-align: right; font-weight: bold;">Customer ID :</td>
                <td> {{ $voucherNo[1]->acid }} </td>
                </tr>

            </thead>
        </table>

        @foreach ($voucherNo as $voucherData)
            @if ($voucherData->to_acc_name != 'Sales Account' && $voucherData->balance_type == 'Dr')
                <div class="d-sm-flex align-items-center justify-content-between px-3 pt-3" >
                <p class="text">Received with Thanks from <strong>{{ $voucherData->to_acc_name }}</strong></p>
                        <p class="text"> <strong>Amount TK:</strong> {{ formatCurrency($voucherData->amount) }}/- <br>
                        <strong>Total Taka in Words:</strong> {{ numberToWord($voucherData->amount) }}</p>
                            <p class="text">By Payment <strong>Cash/Cheque</strong></p>
            
                        <p class="text">Bank: <strong>{{ $voucherData->to_acc_name }}</strong></p>
                        <p class="text">Bank: <strong>{{ $voucherData->to_acc_name }}</strong></p>

                        @if($voucherData->cheque_no != 0)
                        <p class="text">Cheque No: <strong>{{ $voucherData->cheque_no }}</strong></p>
                        <p class="text">Cheque Date: <strong>@formatDate($voucherNo[0]->cheque_date)</strong></p>
                        @else
                        <p class="text">Cheque No: <strong></strong></p>
                        <p class="text">Cheque Date: <strong></strong></p>
                        @endif
                        <p><strong>Narration:</strong> {{ $voucherNo[0]->narration }}</p>
                        <p class="text">On Account Of: <strong></strong></p>
                        
                </div>
            @endif
        @endforeach
        </div>
        <table class="table text-center" style="border: none; border-top: none; margin-top: 80px;">
            <tr>
                <td style="border-top: 1px solid #000000; font-weight: bold;">
                Authorized Signature
                </td>
                <td style="border: none;"></td>
                 <td style="border-top: 1px solid #000000; font-weight: bold;">
                    Approval by
                </td> 
                <td style="border: none;"></td>
                <td style="border-top: 1px solid #000000; font-weight: bold;">
                    Received by
                </td>
            </tr>
        </table>
    </div>


    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
