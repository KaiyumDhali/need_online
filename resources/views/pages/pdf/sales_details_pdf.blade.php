<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Details Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        crossorigin="anonymous">
    <style>
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}

        * { box-sizing: border-box; }

        body {
            font-size: 11px;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .report-wrapper {
            padding: 10px 1px 14px 1px;
        }

        .tbl {
            width: 100% !important;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .tbl th,
        .tbl td {
            padding: 3px 5px !important;
            border: 1px solid #ccc !important;
            word-wrap: break-word;
            vertical-align: middle !important;
        }

        .tbl thead th {
            background: #e9ecef !important;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
        }

        .tr  { text-align: right !important; }
        .tc  { text-align: center !important; }
        .tl  { text-align: left !important; }

        .row-date td      { background: #343a40 !important; color: #fff !important; font-weight: bold; }
        .row-inv td       { background: #e9ecef !important; color: #333 !important; font-weight: bold; }
        .row-prod td      { background: #ffffff !important; }
        .row-inv-total td { background: #d1e7dd !important; font-weight: bold; }
        .row-date-total td{ background: #fff3cd !important; font-weight: bold; color: #664d03 !important; }
        .row-grand td     { background: #ced4da !important; font-weight: bold; }
        .row-spacer td    { padding: 2px !important; border: none !important; background: transparent !important; }

        .sub   { font-size: 8px; color: #555;    display: block; font-weight: normal; }
        .sub-g { font-size: 8px; color: #155724; display: block; font-weight: normal; }

        .c-disc   { color: #842029 !important; }
        .c-profit { color: #155724 !important; }
        .c-paid   { color: #084298 !important; }
        .c-due    { color: #664d03 !important; }
        .c-final  { color: #155724 !important; font-weight: bold; }
        .c-dim    { color: #aaa    !important; }
    </style>
</head>

<body>
    @include('pages.pdf.partials.header_pdf')

    <div class="report-wrapper">

        <div class="text-center mb-2">
            <h5 class="pdf_title" style="margin-bottom:2px;">Sales Details Report</h5>
            @if ($from_date == $to_date)
                <p style="margin:0;">{{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }}</p>
            @else
                <p style="margin:0;">
                    From {{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }}
                    to {{ \Carbon\Carbon::parse($to_date)->translatedFormat('d F Y') }}
                </p>
            @endif
        </div>

        @php
            use Carbon\Carbon;

            $grouped = collect($sales)->groupBy(function ($item) {
                return Carbon::parse($item->date)->format('Y-m-d');
            });

            $grandQty         = 0;
            $grandPurchase    = 0;
            $grandProdTotal   = 0;
            $grandPDiscount   = 0;
            $grandAfterPDisc  = 0;
            $grandInvDiscount = 0;
            $grandFinal       = 0;
            $grandPaid        = 0;
            $grandDue         = 0;
            $grandProfit      = 0;
        @endphp

        <table class="tbl">
            <colgroup>
                <col width="6%">
                <col width="22%">
                <col width="4%">
                <col width="6%">
                <col width="6%">
                <col width="8%">
                <col width="7%">
                <col width="8%">
                <col width="7%">
                <col width="8%">
                <col width="7%">
                <col width="6%">
                <col width="6%">
            </colgroup>
            <thead>
                <tr>
                    <th width="8%" style="width:8%">Invoice</th>
                    <th class="tl" width="22%" style="width:22%">Customer / Product</th>
                    <th width="4%" style="width:4%">Qty</th>
                    <th width="6%" style="width:6%">Pur. Price</th>
                    <th width="6%" style="width:6%">Unit Price</th>
                    <th width="8%" style="width:8%">Product Total</th>
                    <th width="5%" style="width:5%">P. Discount</th>
                    <th width="8%" style="width:8%">After P. Disc</th>
                    <th width="7%" style="width:7%">INV. Discount</th>
                    <th width="8%" style="width:8%">Final Total</th>
                    <th width="7%" style="width:7%">Paid</th>
                    <th width="6%" style="width:6%">Due</th>
                    <th width="6%" style="width:6%">Profit</th>
                </tr>
            </thead>

            <tbody>

            @forelse($grouped as $date => $dateRows)

                <tr class="row-date">
                    <td colspan="13"><b>Date: {{ $date }}</b></td>
                </tr>

                @php
                    $invoiceGroups    = $dateRows->groupBy('invoice_no');
                    $dateQty          = 0;
                    $datePurchase     = 0;
                    $dateProdTotal    = 0;
                    $datePDiscount    = 0;
                    $dateAfterPDisc   = 0;
                    $dateInvDiscount  = 0;
                    $dateFinal        = 0;
                    $datePaid         = 0;
                    $dateDue          = 0;
                    $dateProfit       = 0;
                @endphp

                @foreach($invoiceGroups as $invoiceNo => $invoiceRows)

                    @php
    $first         = $invoiceRows->first();
    $invQty        = $invoiceRows->sum('quantity');
    $invProdTotal  = $invoiceRows->sum(fn($r) => $r->quantity * $r->unit_price);
    $invPurchase   = $invoiceRows->sum(fn($r) => $r->quantity * $r->purchase_price); // NEW
    $invPDiscount  = $invoiceRows->sum('stock_out_discount');
    $invAfterPDisc = $invProdTotal - $invPDiscount;
    $invDiscount   = $first->invoice_discount_actual ?? 0;

    // CHANGED: total_amount e product discount already bad deya, tai eikhane invoice discount ekbar matro biyog
    $invFinal      = $invoiceRows->sum('total_amount') - $invDiscount;

    $invPaid       = $first->paid_amount ?? 0;
    $invDue        = $invFinal - $invPaid;

    // CHANGED: row profit gula (product-discount adjusted) jog kore, tarpor invoice discount ekbar biyog
    $invProfit     = $invoiceRows->sum('profit') - $invDiscount;
@endphp

                    {{-- INVOICE HEADER — no color, plain gray --}}
                    <tr class="row-inv">
                        <td><b>{{ $invoiceNo }}</b></td>
                        <td class="tl"><b>{{ $first->customer_name }}</b></td>
                        <td colspan="11" class="c-dim" style="font-size:9px;">
                            {{ $invoiceRows->count() }} product(s)
                        </td>
                    </tr>

                    {{-- PRODUCT ROWS --}}
                    @foreach($invoiceRows as $row)
                        @php
                            $rowGross = $row->quantity * $row->unit_price;
                            $rowAfter = $rowGross - $row->stock_out_discount;
                        @endphp
                        <tr class="row-prod">
                            <td class="c-dim tc" style="font-size:9px;">—</td>
                            <td style="padding-left:10px !important;">{{ $row->product_name }}</td>
                            <td class="tr">{{ number_format($row->quantity, 2) }}</td>
                            <td class="tr c-dim">{{ number_format($row->purchase_price, 2) }}</td>
                            <td class="tr">{{ number_format($row->unit_price, 2) }}</td>
                            <td class="tr">{{ number_format($rowGross, 2) }}</td>
                            <td class="tr c-disc">{{ number_format($row->stock_out_discount, 2) }}</td>
                            <td class="tr">{{ number_format($rowAfter, 2) }}</td>
                            <td class="tr c-dim">—</td>
                            <td class="tr c-final">{{ number_format($row->total_amount, 2) }}</td>
                            <td class="tr c-dim">—</td>
                            <td class="tr c-dim">—</td>
                            <td class="tr c-profit">{{ number_format($row->profit, 2) }}</td>
                        </tr>
                    @endforeach

                    {{-- INVOICE TOTAL --}}
                    <tr class="row-inv-total">
                        <td colspan="2" class="tr" style="font-size:10px; color:#155724;">Invoice Total :</td>
                        <td class="tr">{{ number_format($invQty, 2) }}</td>
                        <td class="tr">
                            {{ number_format($invPurchase, 2) }}
                            <span class="sub">Purchase total</span>
                        </td>
                        <td class="tr c-dim">—</td>
                        <td class="tr">
                            {{ number_format($invProdTotal, 2) }}
                            <span class="sub-g">Product total</span>
                        </td>
                        <td class="tr c-disc">
                            {{ number_format($invPDiscount, 2) }}
                            <span class="sub">P. discount</span>
                        </td>
                        <td class="tr">
                            {{ number_format($invAfterPDisc, 2) }}
                            <span class="sub-g">After P. disc</span>
                        </td>
                        <td class="tr c-disc">
                            {{ number_format($invDiscount, 2) }}
                            <span class="sub">INV. disc</span>
                        </td>
                        <td class="tr c-final">
                            {{ number_format($invFinal, 2) }}
                            <span class="sub-g">Final total</span>
                        </td>
                        <td class="tr c-paid">
                            {{ number_format($invPaid, 2) }}
                            <span class="sub">Paid</span>
                        </td>
                        <td class="tr c-due">
                            {{ number_format($invDue, 2) }}
                            <span class="sub">Due</span>
                        </td>
                        <td class="tr c-profit">
                            {{ number_format($invProfit, 2) }}
                            <span class="sub-g">Profit</span>
                        </td>
                    </tr>

                    <tr class="row-spacer"><td colspan="13"></td></tr>

                    @php
                        $dateQty         += $invQty;
                        $datePurchase    += $invPurchase;
                        $dateProdTotal   += $invProdTotal;
                        $datePDiscount   += $invPDiscount;
                        $dateAfterPDisc  += $invAfterPDisc;
                        $dateInvDiscount += $invDiscount;
                        $dateFinal       += $invFinal;
                        $datePaid        += $invPaid;
                        $dateDue         += $invDue;
                        $dateProfit      += $invProfit;
                    @endphp

                @endforeach

                {{-- DATE TOTAL --}}
                <tr class="row-date-total">
                    <td colspan="2" class="tr" style="font-size:10px;">Date Total :</td>
                    <td class="tr">{{ number_format($dateQty, 2) }}</td>
                     <td class="tr">{{ number_format($datePurchase, 2) }}</td>
                    <td class="tr">—</td>
                    <td class="tr">{{ number_format($dateProdTotal, 2) }}</td>
                    <td class="tr">{{ number_format($datePDiscount, 2) }}</td>
                    <td class="tr">{{ number_format($dateAfterPDisc, 2) }}</td>
                    <td class="tr">{{ number_format($dateInvDiscount, 2) }}</td>
                    <td class="tr">{{ number_format($dateFinal, 2) }}</td>
                    <td class="tr">{{ number_format($datePaid, 2) }}</td>
                    <td class="tr">{{ number_format($dateDue, 2) }}</td>
                    <td class="tr">{{ number_format($dateProfit, 2) }}</td>
                </tr>

                <tr class="row-spacer"><td colspan="13"></td></tr>

                @php
                    $grandQty         += $dateQty;
                    $grandPurchase    += $datePurchase;
                    $grandProdTotal   += $dateProdTotal;
                    $grandPDiscount   += $datePDiscount;
                    $grandAfterPDisc  += $dateAfterPDisc;
                    $grandInvDiscount += $dateInvDiscount;
                    $grandFinal       += $dateFinal;
                    $grandPaid        += $datePaid;
                    $grandDue         += $dateDue;
                    $grandProfit      += $dateProfit;
                @endphp

            @empty
                <tr>
                    <td colspan="13" class="tc" style="color:red; padding:10px !important;">
                        No sales data found.
                    </td>
                </tr>
            @endforelse

                {{-- GRAND TOTAL --}}
                <tr class="row-grand">
                    <td colspan="2" class="tr">Grand Total :</td>
                    <td class="tr">{{ number_format($grandQty, 2) }}</td>
                    <td class="tr">{{ number_format($grandPurchase, 2) }}</td>
                    <td class="tr">—</td>
                    <td class="tr">{{ number_format($grandProdTotal, 2) }}</td>
                    <td class="tr">{{ number_format($grandPDiscount, 2) }}</td>
                    <td class="tr">{{ number_format($grandAfterPDisc, 2) }}</td>
                    <td class="tr">{{ number_format($grandInvDiscount, 2) }}</td>
                    <td class="tr c-final" style="font-size:12px;">{{ number_format($grandFinal, 2) }}</td>
                    <td class="tr c-paid">{{ number_format($grandPaid, 2) }}</td>
                    <td class="tr c-due">{{ number_format($grandDue, 2) }}</td>
                    <td class="tr c-profit">{{ number_format($grandProfit, 2) }}</td>
                </tr>

            </tbody>
        </table>

    </div>{{-- report-wrapper --}}

    @include('pages.pdf.partials.footer_pdf')
</body>
</html>