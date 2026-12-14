@php
    use Carbon\Carbon;

    if (!function_exists('tk')) {
        function tk($value) {
            return number_format(round((float) $value), 2);
        }
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Details Report</title>
    <style>
        @page { margin: 20px 25px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h2 { margin: 0 0 3px 0; font-size: 16px; }
        .meta { font-size: 9px; color: #555; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td {  padding: 3px 5px; }
        th { background: #e9e9e9; text-align: center; font-size: 9px; }
        .text-end { text-align: right; }
        .text-start { text-align: left; }
        .text-center { text-align: center; }
        .sub-label { font-size: 7px; color: #888; display: block; }
        .row-date-header td { background: #2c2c2a; color: #fff; font-weight: bold; padding: 4px 6px; }
        .row-invoice-header td { background: #E6F1FB; color: #0C447C; font-weight: bold; }
        .row-inv-total td { background: #EAF3DE; font-weight: bold; }
        .row-date-total td { background: #FAEEDA; font-weight: bold; color: #633806; }
        .row-grand-total td { background: #D3D1C7; font-weight: bold; color: #2C2C2A; }
        .text-disc { color: #A32D2D; }
        .text-due { color: #854F0B; }
        .text-paid { color: #185FA5; }
        .text-final { color: #27500A; font-weight: bold; }
        .dim { color: #aaa; }
    </style>
</head>
<body>
 @include('pages.pdf.partials.header_pdf')
    <h2 class="text-center">Purchase Details Report</h2>
    <div class="meta text-center">Period: {{ Carbon::parse($from_date)->format('d M Y') }} to {{ Carbon::parse($to_date)->format('d M Y') }}
        &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, h:i A') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width:8%;">Invoice No</th>
                <th style="width:20%;" class="text-start">Supplier / Product</th>
                <th style="width:6%;">Qty</th>
                <th style="width:8%;">Unit Price</th>
                <th style="width:9%;">Product Total</th>
                <th style="width:8%;">Discount</th>
                <th style="width:9%;">After Disc</th>
                <th style="width:8%;">INV. Discount</th>
                <th style="width:9%;">Final Total</th>
                <th style="width:8%;">Paid</th>
                <th style="width:7%;">Due</th>
            </tr>
        </thead>
        <tbody>

@php
    $grouped = collect($purchases)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty         = 0;
    $grandProdTotal   = 0;
    $grandDiscount    = 0;
    $grandAfterDisc   = 0;
    $grandInvDiscount = 0;
    $grandFinal       = 0;
    $grandPaid        = 0;
    $grandDue         = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    <tr class="row-date-header">
        <td colspan="11">Date : {{ $date }}</td>
    </tr>

    @php
        $invoiceGroups   = $dateRows->groupBy('invoice_no');
        $dateProdTotal   = 0;
        $dateDiscount    = 0;
        $dateAfterDisc   = 0;
        $dateInvDiscount = 0;
        $dateFinal       = 0;
        $datePaid        = 0;
        $dateDue         = 0;
        $dateQty         = 0;
    @endphp

    @foreach($invoiceGroups as $invoiceNo => $invoiceRows)

        @php
            $first        = $invoiceRows->first();
            $invQty       = $invoiceRows->sum('quantity');
            $invProdTotal = $invoiceRows->sum(fn($r) => $r->quantity * $r->unit_price);
            $invDiscount1 = $invoiceRows->sum('stock_in_discount');
            $invAfterDisc = $invProdTotal - $invDiscount1;
            $invDiscount  = $first->invoice_discount_actual ?? 0;
            $invFinal     = $invoiceRows->sum('total_amount') - $invDiscount;
            $invPaid      = $first->paid_amount ?? 0;
            $invDue       = $invFinal - $invPaid;
        @endphp

        <tr class="row-invoice-header">
            <td><strong>{{ $invoiceNo }}</strong></td>
            <td>
                <strong>{{ $first->supplier_name }}</strong>
                @if($first->supplier_invoice_no)
                    <span class="sub-label">Ref: {{ $first->supplier_invoice_no }}</span>
                @endif
            </td>
            <td colspan="9" class="dim" style="font-size:7px;">{{ $invoiceRows->count() }} product(s)</td>
        </tr>

        @foreach($invoiceRows as $row)
            @php
                $rowGross = $row->quantity * $row->unit_price;
                $rowAfter = $rowGross - $row->stock_in_discount;
            @endphp
            <tr>
                <td class="dim text-center" style="font-size:7px;">—</td>
                <td style="padding-left:14px;">{{ $row->product_name }}</td>
                <td class="text-end">{{ tk($row->quantity) }}</td>
                <td class="text-end">{{ tk($row->unit_price) }}</td>
                <td class="text-end">{{ tk($rowGross) }}</td>
                <td class="text-end text-disc">{{ tk($row->stock_in_discount) }}</td>
                <td class="text-end">{{ tk($rowAfter) }}</td>
                <td class="text-end dim">—</td>
                <td class="text-end text-final">{{ tk($row->total_amount) }}</td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
            </tr>
        @endforeach

        <tr class="row-inv-total">
            <td colspan="2" class="text-end" style="color:#27500A;">Invoice Total :</td>
            <td class="text-end">{{ tk($invQty) }}</td>
            <td class="text-end dim">—</td>
            <td class="text-end">{{ tk($invProdTotal) }}<span class="sub-label">Product total</span></td>
            <td class="text-end text-disc">{{ tk($invDiscount1) }}<span class="sub-label">Discount</span></td>
            <td class="text-end">{{ tk($invAfterDisc) }}<span class="sub-label">After disc</span></td>
            <td class="text-end text-disc">{{ tk($invDiscount) }}<span class="sub-label">INV. discount</span></td>
            <td class="text-end text-final">{{ tk($invFinal) }}<span class="sub-label">Final total</span></td>
            <td class="text-end text-paid">{{ tk($invPaid) }}<span class="sub-label">Paid</span></td>
            <td class="text-end text-due">{{ tk($invDue) }}<span class="sub-label">Due</span></td>
        </tr>

        @php
            $dateQty         += $invQty;
            $dateProdTotal   += $invProdTotal;
            $dateDiscount    += $invDiscount1;
            $dateAfterDisc   += $invAfterDisc;
            $dateInvDiscount += $invDiscount;
            $dateFinal       += $invFinal;
            $datePaid        += $invPaid;
            $dateDue         += $invDue;
        @endphp

    @endforeach

    <tr class="row-date-total">
        <td colspan="2" class="text-end">Date Total :</td>
        <td class="text-end">{{ tk($dateQty) }}</td>
        <td class="text-end">—</td>
        <td class="text-end">{{ tk($dateProdTotal) }}</td>
        <td class="text-end">{{ tk($dateDiscount) }}</td>
        <td class="text-end">{{ tk($dateAfterDisc) }}</td>
        <td class="text-end">{{ tk($dateInvDiscount) }}</td>
        <td class="text-end">{{ tk($dateFinal) }}</td>
        <td class="text-end">{{ tk($datePaid) }}</td>
        <td class="text-end">{{ tk($dateDue) }}</td>
    </tr>

    @php
        $grandQty         += $dateQty;
        $grandProdTotal   += $dateProdTotal;
        $grandDiscount    += $dateDiscount;
        $grandAfterDisc   += $dateAfterDisc;
        $grandInvDiscount += $dateInvDiscount;
        $grandFinal       += $dateFinal;
        $grandPaid        += $datePaid;
        $grandDue         += $dateDue;
    @endphp

@empty
    <tr>
        <td colspan="11" class="text-center" style="color:#a00; padding:20px;">No purchase data found.</td>
    </tr>
@endforelse

            <tr class="row-grand-total">
                <td colspan="2" class="text-end">Grand Total :</td>
                <td class="text-end">{{ tk($grandQty) }}</td>
                <td class="text-end">—</td>
                <td class="text-end">{{ tk($grandProdTotal) }}</td>
                <td class="text-end">{{ tk($grandDiscount) }}</td>
                <td class="text-end">{{ tk($grandAfterDisc) }}</td>
                <td class="text-end">{{ tk($grandInvDiscount) }}</td>
                <td class="text-end text-final">{{ tk($grandFinal) }}</td>
                <td class="text-end text-paid">{{ tk($grandPaid) }}</td>
                <td class="text-end text-due">{{ tk($grandDue) }}</td>
            </tr>
  @include('pages.pdf.partials.footer_pdf')
        </tbody>
    </table>

</body>
</html>