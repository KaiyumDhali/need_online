<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Barcode Print</title>

   <style>
    @page {
        margin: 0 !important;
        size: 108pt 72pt; /* 1.5in × 1in */
    }

   html,
body {
    margin: 0 !important;
    padding: 0 !important;
    width: 108pt !important;
    height: 72pt !important;
    overflow: hidden;
    font-family: Arial, sans-serif;
}

.wrapper {
    width: 102pt; /* body থেকে একটু কম */
    margin: 0 auto;
    padding: 0;
    text-align: center;
    box-sizing: border-box;
    padding-top: 11pt;
}

    .barcode-image img {
        width: 78pt;
        height: 20pt;
        display: block;
        margin: 0 auto 2pt auto;
    }

    .barcode-text {
        font-size: 6pt;
        font-weight: bold;
        line-height: 7pt;
        text-align: center;

        /* গুরুত্বপূর্ণ */
        width: 100%;
        overflow: hidden;
        word-wrap: break-word;
        white-space: normal;
    }

    
    .price-text {
        font-size: 6pt;
        font-weight: bold;
        margin-top: 1pt;
    }
    .company-name{
    font-size: 5pt;
    font-weight: bold;
    text-align: center;
    line-height: 6pt;
    margin-bottom: 1pt;
    overflow: hidden;
}
</style>
</head>

<body>

    <div class="wrapper">

    <div class="company-name">
        {{ $company_name }}
    </div>

    <div class="barcode-image" style="padding-top: 2pt;">
        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($productBarcode->product_code, 'C128') }}">
    </div>

    <div class="barcode-text" style="padding-top: 1pt;">
        {{ \Illuminate\Support\Str::limit($productBarcode->product_name, 59, '...') }}
    </div>

    <table style="width:100%; font-size:7pt; font-weight:bold; margin-top:1pt; padding:0 2pt;">
        <tr>
            <td style="text-align:left; padding-left:3pt;">
                Price: {{ number_format($productBarcode->sales_price, 2) }}
            </td>

            <td style="text-align:right; padding-right:3pt;">
                @if($productBarcode->size)
                    Size: {{ $productBarcode->size->size_name }}
                @endif
            </td>
        </tr>
    </table>

</div>

</body>

</html>