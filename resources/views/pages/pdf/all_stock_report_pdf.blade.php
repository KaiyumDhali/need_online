@php
    use Illuminate\Support\Facades\Storage;

    $companySetting = \App\Models\CompanySetting::where('status', 1)
        ->orderBy('id', 'desc')
        ->first();

    $data['company_name']     = $companySetting->company_name ?? '';
    $data['company_address']  = $companySetting->company_address ?? '';
    $data['company_mobile']   = $companySetting->company_mobile ?? '';
    $data['company_logo_one'] = $companySetting->company_logo_two ?? '';

    $imagePath = $data['company_logo_one']
        ? public_path(Storage::url($data['company_logo_one']))
        : '';

    $imageDataUri = '';

    if ($data['company_logo_one'] && $imagePath && file_exists($imagePath)) {
        $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
    }
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $data['company_name'] }}</title>

    <style>
        @page {
            margin: 8mm 8mm 12mm 8mm;
        }

        body {
            font-family: kalpurush, sans-serif;
            font-size: 11px;
            color: #000;
        }

        * {
            box-sizing: border-box;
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

        .header {
            width: 100%;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
            border: none;
        }

        .header-table td {
            border: none;
            vertical-align: top;
        }

        .logo {
            width: 60px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 10px;
            line-height: 1.4;
        }

        .report-title {
            margin-top: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .date-title {
            margin-top: 2px;
            font-size: 11px;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
.report-table td {
    border: 0.4px solid #cfcfcf;
    padding: 4px;
    font-size: 10px;
}

        .report-table th {
            background: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .report-table td {
            text-align: center;
        }

        .report-table td.text-left {
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #fcfcfc;
        }
    </style>
</head>

<body>

    <div class="header">

        <table class="header-table">
            <tr>

                <td width="15%">
                    @if($imageDataUri)
                        <img src="{{ $imageDataUri }}" class="logo">
                    @endif
                </td>

                <td width="70%" class="text-center">
                    <div class="company-name">
                        {{ $data['company_name'] }}
                    </div>

                    <div class="company-info">
                        {{ $data['company_address'] }} <br>
                        {{ $data['company_mobile'] }}
                    </div>

                    <div class="report-title">
                        Product Stock Report
                    </div>

                    <div class="date-title">
                        {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                        to
                        {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                    </div>
                </td>

                <td width="15%"></td>

            </tr>
        </table>

    </div>

    <table class="report-table">

        <thead>
            <tr>
                <th width="4%">SL</th>
                <th width="18%">Product</th>
                <th width="10%">Category</th>
                <th width="10%">Sub Category</th>
                <th width="8%">Brand</th>
                <th width="8%">Prev.</th>
                <th width="8%">Purchase</th>
                <th width="8%">Sale</th>
                <th width="8%">Return</th>
                <!-- <th width="8%">Client Replace</th>
                <th width="8%">Supplier Replace</th> -->
                <th width="8%">Stock</th>
            </tr>
        </thead>

        <tbody>

            @foreach($report as $key => $row)

                <tr>
                    <td>{{ $key + 1 }}</td>

                    <td class="text-left">
                        {{ $row['product_name'] }}
                    </td>

                    <td class="text-left">
                        {{ $row['category'] }}
                    </td>

                    <td class="text-left">
                        {{ $row['sub_category'] }}
                    </td>

                    <td class="text-left">
                        {{ $row['brand'] }}
                    </td>

                    <td>{{ $row['previous_stock'] }}</td>
                    <td>{{ $row['currentpurchase'] }}</td>
                    <td>{{ $row['total_sale'] }}</td>
                    <td>{{ $row['total_return'] }}</td>
                    <!-- <td>{{ $row['client_replace'] ?? 0 }}</td>
                    <td>{{ $row['supplier_replace'] ?? 0 }}</td> -->
                    <td><strong>{{ $row['current_stock'] }}</strong></td>
                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>