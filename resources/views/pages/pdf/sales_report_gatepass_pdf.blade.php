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


        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            text-align: left;
            padding-top: 10px;
            font-size: 12px;
        }

        .footer-signature {
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
        }

        .footer-signature p {
            margin-left: 2px;
            margin-right: 2px;
            width: 120px;
            border-top: 1px solid #000;
            text-align: center;
            font-weight: bold;
        }
        
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}

    </style>

{{-- <script>
    window.onload = function() {
        window.print();
        // Optionally close the tab after printing
        setTimeout(() => window.close(), 2000);
    };
</script> --}}

</head>
<body style="font-size:12px">
    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        <h5 class="pb-0 mb-0 pt-0 pdf_title">GATE PASS (EXIT)</h5>
    </div>

    <h6 class="my-0">Customer Details</h6>
    <table style="font-size: 12px; font-style:bold;">
        <thead>
            <tr>
                <td>Customer ID</td>
                <td>:</td>
                <td>{{$stocks[0]->customer_finance_account->id}}</td>
            </tr>
            <tr>
                <td scope="col">Customer Name</td>
                <td>:</td>
                <td>{{$stocks[0]->customer_finance_account->account_name}}</td>
            </tr>
            <tr>
                <td scope="col">Destination</td>
                <td>:</td>
                <td>{{$stocks[0]->customer_finance_account->account_address}}</td>
            </tr>
            <tr>
                <td scope="col">Mobile No</td>
                <td>:</td>
                <td>{{$stocks[0]->customer_finance_account->account_mobile}}</td>
            </tr>
        </thead>
    </table>


    <table style="position: absolute; font-size: 12px; font-style:bold; margin-top: -70px;" align="right">
        <thead style="text-align: right;">
            <tr>
            @php
                use Illuminate\Support\Str;
            @endphp

            <td>
                @if(Str::startsWith($stocks[0]->invoice_no, 'INV'))
                    @php
                        $gatePassNo = Str::replaceFirst('INV', 'GP', $stocks[0]->invoice_no);
                    @endphp
                    Gate Pass No: {{ $gatePassNo }}
                @endif
            </td>

                {{-- <td>
                    ({{ $stocks[0]->invoice_no }})
                </td> --}}
            </tr>
            <tr>
                <td>
                    Delivery Challan No : {{ $stocks[0]->delivery_challan_no }}
                </td>
                {{-- <td>
                    ({{ $stocks[0]->invoice_no }})
                </td> --}}
            </tr>
            <tr>
                <td scope="col" style="text-align: right; font-weight: bold;">Date : {{ $stocks[0]->stock_date }}</td>
                {{-- <td>{{ $stocks[0]->stock_date }}</td> --}}
            </tr>
            <tr>
                <td scope="col" style="text-align: left; font-weight: bold;">Vehicle No :</td>
            </tr>

        </thead>
    </table>

<br>

    <table class="table table-bordered table-striped table-sm table-hover py-2">
        <!--begin::Table head-->

        <thead>
            <tr class="text-start text-uppercase text-center report-header">
                <th class="min-w-50px align-top">SL</th>
                <th class="min-w-175px align-top">Product Code</th>
                <th class="min-w-175px align-top">List Of Item</th>
                <th class="min-w-70px align-top">Unit <br>(PCS/DZN)</th>
                <th class="min-w-70px align-top">Total Quantity</th>
            </tr>
        </thead>
        <!--end::Table head-->
        <!--begin::Table body-->
        <tbody class="fw-semibold text-gray-600">
            <!--begin::Products-->
            <span class="d-none">{{ $initialTotal = 0, $initialDiscount = 0 }}</span>
            @foreach ($stocks as $stock)
                <tr class="text-center">
                    <td class="">{{ $loop->iteration }}</td>
                    <td class="">{{ $stock->product_id }}</td>
                    <td class="text-left">{{ $stock->product->product_name }}</td>
                    <td class="text-center">{{ $stock->product->unit->unit_name }}</td>
                    <td class="">{{ $stock->stock_out_quantity }}</td>
                </tr>
            @endforeach
            <!--end::Products-->
        </tbody>
        <!--end::Table head-->
    </table>

    <p><b>Remarks: </b>{{$stocks[0]->remarks}} </p>


    


    {{-- <div style="text-align: left; padding-top: 30px;">
        <div style="display: inline-block; width: 100px; padding-right: 20px">
            <p style="border-top: 1px solid #000000; font-weight: bold; text-align: center;">Prepared by </p>
        </div>
        <div style="display: inline-block; width: 100px; padding: 0px 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold; text-align: center;">Checked by</p>
        </div>
        <div style="display: inline-block; width: 100px; padding: 0px 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold; text-align: center;">Issued by</p>
        </div>
        <div style="display: inline-block; width: 100px; padding-left: 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold; text-align: center;">Delivered by</p>
        </div>
        <div style="display: inline-block; width: 120px; padding-left: 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold; text-align: center;">Received by</p>
        </div>
    </div> --}}

    {{-- <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 30px;">
        <div style="display: inline-block; text-align: center; padding-right: 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold;">Prepared by</p>
        </div>
        <div style="display: inline-block; text-align: center; padding: 0 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold;">Checked by</p>
        </div>
        <div style="display: inline-block; text-align: center; padding: 0 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold;">Issued by</p>
        </div>
        <div style="display: inline-block; text-align: center; padding-left: 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold;">Delivered by</p>
        </div>
        <div style="display: inline-block; text-align: center; padding-left: 20px;">
            <p style="border-top: 1px solid #000000; font-weight: bold;">Received the above in order with good condition</p>
        </div>
    </div> --}}


    
    

    <footer>
        <div>
        <p class="text-capitalize pb-5"> <b style="text-transform: uppercase;">for {{ $data['company_name'] }}</b> </p>
            <div class="footer-signature pb-3">
                <p style="display: inline-block; width: 120px;">Prepared by </p>
                <p style="display: inline-block; width: 120px;">Checked by</p>
                <p style="display: inline-block; width: 120px;">Issued by</p>
                <p style="display: inline-block; width: 120px;">Dispatched by</p>
                <p style="display: inline-block; width: 120px;">Received by</p>
                
            </div>
           

    </footer>
   
    {{-- include footer --}}
    @include('pages.pdf.partials.footer_pdf')
</body>

</html>
