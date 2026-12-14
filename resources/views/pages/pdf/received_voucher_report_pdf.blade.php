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
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>

</head>

<body style="font-size:11px">
    <div class="customerCopy">
        <div class="backgroundImage"></div>
        <div class="content">
            @include('pages.pdf.partials.header_pdf')
            <!-- Your content goes here -->
            <div class="text-center">
                <h5 class="pb-0 mb-0 pt-0 pdf_title">Money Receipt (Customer Copy)</h5>
            </div>

           <table class="pt-3" style="width: 100%;">
                <thead>
                <tr>
                    <td style="width: 50%;">
                        <h6 style="margin: 0; padding: 0;font-size: 14px;">Money Receipt No : (#{{ $voucherNo[0]->voucher_no }})</h6>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <h6 style="margin: 0; padding: 0;font-size: 14px;">Date : {{ $voucherNo[0]->transaction_date }}</h6>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <h6 style="margin-top: 0px; margin-bottom: 0;font-size: 14px;">Customer ID : {{ $voucherNo[1]->acid }}</h6>
                    </td>
                </tr>

                </thead>
            </table>

            <div style="border: 1px solid black;">

            @foreach ($voucherNo as $voucherData)
                @if ($voucherData->to_acc_name != 'Sales Account' && $voucherData->balance_type == 'Dr')
                    <div class="d-sm-flex align-items-center justify-content-between px-3 pt-0">
                    <table style="width:100%;">
                        <tr>
                            <td style=" width:50%;"> 
                               <p class="text"><strong>Received with Thanks from</strong> {{ $voucherData->to_acc_name }}<br>
                                <strong>Amount TK :</strong> {{ formatCurrency($voucherData->amount) }}/- <br>
                                <strong>Total Taka in Words :</strong> {{ numberToWord($voucherData->amount) }}<br>
                                @if($voucherData->payment_type == 'Cash in hand')
                                    <strong>By Payment : </strong>Cash in hand<br>

                                    @elseif($voucherData->payment_type == 'Bank Account' && $voucherData->cheque_no != 0)
                                    <strong>By Payment :</strong> Cheque<br>

                                    @elseif($voucherData->payment_type == 'Bank Account' && $voucherData->cheque_type == 'Cash Deposit')
                                    <strong>By Payment :</strong> Bank Cash Deposit<br>
                                    
                                    @elseif($voucherData->payment_type == 'Mobile Bank')
                                    <strong>By Payment :</strong> Mobile Bank <br>
                                @endif
                                <strong> Received Bank : </strong>{{ $voucherNo[1]->to_acc_name }}<br>
                                 @if($voucherData->payment_type == 'Bank Account')
                                <strong>Withdrawal Bank : </strong>{{ $voucherNo[1]->from_bank_name }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <strong>Branch Name : </strong>{{ $voucherNo[1]->from_branch_name }}<br>
                                @endif
                                @if($voucherData->cheque_no != 0)
                                <strong>Cheque / PO Date :</strong> @formatDate($voucherNo[0]->cheque_date)<br>
                                <strong> Cheque / PO No :</strong> {{ $voucherData->cheque_no }}<br>                             
                                @endif
                                <strong>On Account of :</strong> {{ $voucherNo[0]->to_acc_name }}<br>
                                <strong>Narration :</strong> {{ $voucherNo[0]->narration }}
                            </p>

                            </td>
                        </tr>
                       
                       
                        <!-- <tr>  
                            @if($voucherData->cheque_no != 0)
                            <td style=" width:50%;">  
                            <p class="text">Cheque No : <strong>{{ $voucherData->cheque_no }}</strong></p>                    
                            </td>
                            <td style=" width:50%;">  
                            <p class="text">Cheque Date : <strong>@formatDate($voucherNo[0]->cheque_date)</strong></p>                    
                            </td>
                            @else
                            <td style=" width:100%;">   
                                <p class="text">Cheque No :</p>                      
                            </td>
                            <td style=" width:100%;">   
                                <p class="text"> Cheque Date :</p>                      
                            </td>
                            @endif
                        </tr>
                        <tr>
                        <td colspan="2">  <p><strong>Narration:</strong> {{ $voucherNo[0]->narration }}</p></td>   
                        </tr>
                        <tr>
                            <td style=" width:50%;"> <p class="text">On Account of : <strong>{{ $voucherNo[0]->to_acc_name }}</strong></p></td>
                           
                        </tr> -->
                      

                        </table>     
                        
                        
                    </div>
                @endif
            @endforeach
            </div>

            <table class="table text-center" style="border: none; border-top: none; margin-top: 70px;">
                <tr>
                    <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                    Authorized Signature
                    </td>
                    <td style="border: none;"></td>
                    {{-- <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                    Verified by
                </td> --}}
                    <td style="border: none;"></td>
                    <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                        Received by
                    </td>
                </tr>
            </table>
        </div>
    </div>
    


    <hr style="margin: 30px 0px">

    <div class="officeCopy" style="">
        @include('pages.pdf.partials.header_pdf')
        <!-- Your content goes here -->
        <div class="text-center">
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Money Receipt (Office Copy)</h5>
        </div>        
            <table class="pt-3" style="width: 100%;">
                <thead>
                <tr>
                    <td style="width: 50%;">
                        <h6 style="margin: 0; padding: 0;font-size: 14px;">Money Receipt No : (#{{ $voucherNo[0]->voucher_no }})</h6>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <h6 style="margin: 0; padding: 0;font-size: 14px;">Date : {{ $voucherNo[0]->transaction_date }}</h6>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <h6 style="margin-top: 0px; margin-bottom: 0;font-size: 14px;">Customer ID : {{ $voucherNo[1]->acid }}</h6>
                    </td>
                </tr>
                </thead>
            </table>

        <div style="border: 1px solid black;">

        @foreach ($voucherNo as $voucherData)
            @if ($voucherData->to_acc_name != 'Sales Account' && $voucherData->balance_type == 'Dr')
                <div class="d-sm-flex align-items-center justify-content-between px-3 pt-0" >
                <table style="width:100%;">
                <tr>
                            <td style=" width:50%;"> 
                               <p class="text"><strong>Received with Thanks from</strong> {{ $voucherData->to_acc_name }}<br>
                                <strong>Amount TK :</strong> {{ formatCurrency($voucherData->amount) }}/- <br>
                                <strong>Total Taka in Words :</strong> {{ numberToWord($voucherData->amount) }}<br>
                                @if($voucherData->payment_type == 'Cash in hand')
                                    <strong>By Payment : </strong>Cash in hand<br>

                                    @elseif($voucherData->payment_type == 'Bank Account' && $voucherData->cheque_no != 0)
                                    <strong>By Payment :</strong> Cheque<br>

                                    @elseif($voucherData->payment_type == 'Bank Account' && $voucherData->cheque_type == 'Cash Deposit')
                                    <strong>By Payment :</strong> Bank Cash Deposit<br>
                                    
                                    @elseif($voucherData->payment_type == 'Mobile Bank')
                                    <strong>By Payment :</strong> Mobile Bank <br>
                                @endif
                                <strong>Received Bank : </strong>{{ $voucherNo[1]->to_acc_name }}<br>
                                @if($voucherData->payment_type == 'Bank Account')
                                 <strong>Withdrawal Bank : </strong>{{ $voucherNo[1]->from_bank_name }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <strong>Branch Name : </strong>{{ $voucherNo[1]->from_branch_name }}<br>
                                @endif
                                @if($voucherData->cheque_no != 0)
                                <strong>Cheque / PO Date :</strong> @formatDate($voucherNo[0]->cheque_date)<br>
                                <strong> Cheque / PO No :</strong> {{ $voucherData->cheque_no }}<br>                             
                                @endif
                                <strong>On Account of :</strong> {{ $voucherNo[0]->to_acc_name }}<br>
                                <strong>Narration :</strong> {{ $voucherNo[0]->narration }}
                            </p>

                            </td>
                        </tr>
                        </table>     
      
                </div>
            @endif
        @endforeach
        </div>
        <table class="table text-center" style="border: none; border-top: none; margin-top: 70px;">
            <tr>
                <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                Authorized Signature
                </td>
                <td style="border: none;"></td>
                 <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                    Approval by
                </td> 
                <td style="border: none;"></td>
                <td style="border-top: 1px solid #000000; font-weight: bold; padding:5px;">
                    Received by
                </td>
            </tr>
        </table>
    </div>


    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
