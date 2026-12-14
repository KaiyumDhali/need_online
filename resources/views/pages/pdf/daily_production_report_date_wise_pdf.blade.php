@php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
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

        .pdf_title {
            text-transform: uppercase;
            /* Ensure all letters are capital */
            font-size: 14px !important;
            border: 1px solid #17a2b8;
            /* Add border */
            display: inline-block;
            /* Ensure border wraps only around the text */
            padding: 2px 5px;
            /* Optional: Add padding to give space between text and border */
        }

        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
        
    </style>
</head>

<body style="font-size:10px">
    <table class="table table-borderless table-sm m-0">
        <tbody>
            <tr class="text-center">
                <td>
                    <h6 class="py-0 my-0 text-uppercase">{{ $data['company_name'] }}</h6>
                    <p class="py-0">
                        {{ $data['company_address'] }}
                        <br>
                        {{ $data['factory_address'] }}
                        <br>
                        {{ $data['company_mobile'] }}
                    </p>
                    <h6 class="pb-0 mb-0 pt-0 pdf_title" style="">
                        @if ($data['start_date'] == $data['end_date'])
                            Today Production Report
                        @else
                            Day Wise Production Report
                        @endif
                    </h6>
                    <p>
                        @if ($data['start_date'] == $data['end_date'])
                            {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }} to
                            {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y') }}
                        @endif
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="" style="position: absolute; margin-top: -130px;" align="start">
        <tbody>
            <tr class="text-center">
                <td>
                    <img src="{{ $imageDataUri }}" alt="{{ $data['company_name'] }}" height="60" />
                </td>
            </tr>
        </tbody>
    </table>
    @php
        $currentRow = 1;
    @endphp

    <table class="table table-bordered table-striped table-sm table-hover pt-0">
        @if ($dailyProductionDateWise)
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 9px; font-weight: bold">
                    <th scope="col" class="text-center align-middle">SL</th>
                    <!-- <th scope="col" class="text-center align-middle" width="25px">ID</th> -->
                    <th scope="col" class="text-center align-middle">Production No</th>
                    <th scope="col" class="text-center align-middle">Production Date</th>
                    <th scope="col" class="text-center align-middle">Product name</th>
                    <th scope="col" class="text-center align-middle">Unit</th>
                    <th scope="col" class="text-center align-middle">F. Cost (Tk)</th>
                    <th scope="col" class="text-center align-middle">Pre. Qty</th>
                    <th scope="col" class="text-center align-middle">Production Qty.</th>
                    <th scope="col" class="text-center align-middle">Total Production</th>
                    <th scope="col" class="text-center align-middle">Value (Tk)</th>
            </thead>

            <tbody>
                @php
                    $sl = 1;
                    $i = count($dailyProductionDateWise);
                    $totalvalue = 0;
                @endphp
                @foreach ($dailyProductionDateWise as $dailyProductionDateWiseList)
                    <tr>
                        <td style="text-align: center">{{ $sl }}</td>
                        <!-- <td>{{ $dailyProductionDateWiseList->id }}</td> -->
                        <td class="text-center align-middle" style="min-width: 60px">
                            {{ $dailyProductionDateWiseList->daily_production_no }}</td>
                        <td class="text-center align-middle" style="min-width: 60px">
                            {{ $dailyProductionDateWiseList->production_date }}</td>
                        <td
                            style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical;">
                            {{ $dailyProductionDateWiseList->product_name }}</td>
                        <td class="text-center align-middle">{{ $dailyProductionDateWiseList->unit_name }}</td>
                        <td class="text-right align-middle">
                            {{ formatCurrency($dailyProductionDateWiseList->factory_cost) }}</td>
                        <td class="text-center align-middle">
                            {{ $dailyProductionDateWiseList->latest_production_quantity - $dailyProductionDateWiseList->production_quantity }}
                        </td>
                        <td class="text-center align-middle" style="min-width: 60px">
                            {{ $dailyProductionDateWiseList->production_quantity }}</td>
                        <td class="text-center align-middle">
                            {{ $dailyProductionDateWiseList->latest_production_quantity }}</td>
                        <td class="text-right align-middle">
                            {{ formatCurrency($dailyProductionDateWiseList->production_quantity * $dailyProductionDateWiseList->factory_cost) }}
                        </td>
                    </tr>
                    @php
                        $sl++;
                        $i++;
                        $totalvalue +=
                            $dailyProductionDateWiseList->production_quantity *
                            $dailyProductionDateWiseList->factory_cost;
                    @endphp
                @endforeach
                <tr style="font-size: 10px; font-weight: bold">
                    <td colspan="9" class="text-right">Total:</td>
                    <td class="text-right">{{ formatCurrency($totalvalue, 2) }}</td>
                </tr>
            </tbody>
        @else
            <tr class="text-center">
                <td colspan="5">No Statistics History Found !!!</td>
            </tr>
        @endif
    </table>

    <div class="footer fixed-bottom text-start" style="margin-bottom: -20px;">
        <div style="-ms-flex-line-pack: ">
            <p>Design and Developed By: NRB Telecom Ltd. <span style="padding-left: 70px;">Print Date:
                    @php
                        echo date('l, F j, Y h:i A');
                    @endphp</span></p>
        </div>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font("helvetica", "normal");
            $size = 9;
            $pdf->page_text(500, 800, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, $size, array(0,0,0));
        }
    </script>

</body>

</html>
