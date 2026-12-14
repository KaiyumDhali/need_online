@php
    use Carbon\Carbon;

    if (!function_exists('tk')) {
        function tk($value) {
            return number_format(round((float) $value), 2);
        }
    }
@endphp

<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table > :not(caption) > * > * { padding: 0.3rem 0.4rem !important; }
        .sub-label { font-size: 10px; color: #888; display: block; font-weight: 400; }
        .row-date-header td { background: #2c2c2a !important; color: #d3d1c7 !important; font-weight: 600; }
        .row-invoice-header td { background: #E6F1FB !important; color: #0C447C !important; font-weight: 600; }
        .row-inv-total td { background: #EAF3DE !important; font-weight: 600; }
        .row-date-total td { background: #FAEEDA !important; font-weight: 600; color: #633806 !important; }
        .row-grand-total td { background: #D3D1C7 !important; font-weight: 700; color: #2C2C2A !important; }
        .row-spacer td { padding: 3px !important; border: none !important; background: transparent !important; }
        .text-disc { color: #A32D2D !important; }
        .text-due { color: #854F0B !important; }
        .text-paid { color: #185FA5 !important; }
        .text-final { color: #27500A !important; font-weight: 600; }
        .dim { color: #aaa !important; }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Purchase Details Report</h4>
                        <a href="{{ route('purchase.details.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
    <i class="fa fa-file-pdf"></i> Download PDF
</a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('report.purchase.details') }}" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label>Supplier</label>
                            <select name="supplier_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Suppliers</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->ac_id }}" {{ request('supplier_id') == $sup->ac_id ? 'selected' : '' }}>
                                        {{ $sup->supplier_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Product Type</label>
                            <select name="product_type_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Types</option>
                                @foreach($product_types as $ptype)
                                    <option value="{{ $ptype->id }}" {{ request('product_type_id') == $ptype->id ? 'selected' : '' }}>
                                        {{ $ptype->type_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Item</label>
                            <select name="product_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Item</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-select form-select-sm"
                                   value="{{ request('from_date') ?? Carbon::now()->toDateString() }}">
                        </div>
                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-select form-select-sm"
                                   value="{{ request('to_date') ?? Carbon::now()->toDateString() }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </form>

                    {{-- Table --}}
                    <div class="table-responsive py-3">
                        <table class="table table-bordered align-middle fs-7 mb-0" style="min-width:1000px;">
                            <thead class="text-center">
                                <tr class="table-secondary">
                                    <th class="min-w-90px">Invoice No</th>
                                    <th class="min-w-200px text-start">Supplier / Product</th>
                                    <th class="min-w-60px">Qty</th>
                                    <th class="min-w-80px">Unit Price</th>
                                    <th class="min-w-90px">Product Total</th>
                                    <th class="min-w-80px">Discount</th>
                                    <th class="min-w-100px">After Disc</th>
                                    <th class="min-w-90px">INV. Discount</th>
                                    <th class="min-w-100px">Final Total</th>
                                    <th class="min-w-80px">Paid</th>
                                    <th class="min-w-80px">Due</th>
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

    {{-- DATE HEADER --}}
    <tr class="row-date-header">
        <td colspan="11" class="ps-3">Date : {{ $date }}</td>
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
            $invDiscount1 = $invoiceRows->sum('stock_in_discount'); // row level discount
            $invAfterDisc = $invProdTotal - $invDiscount1;
            $invDiscount  = $first->invoice_discount_actual ?? 0; // invoice level discount

            // total_amount is already row-discount adjusted, so only invoice discount is subtracted once
            $invFinal     = $invoiceRows->sum('total_amount') - $invDiscount;

            $invPaid      = $first->paid_amount ?? 0;
            $invDue       = $invFinal - $invPaid;
        @endphp

        {{-- INVOICE HEADER --}}
        <tr class="row-invoice-header">
            <td><strong>{{ $invoiceNo }}</strong></td>
            <td><strong>{{ $first->supplier_name }}</strong>
                @if($first->supplier_invoice_no)
                    <span class="sub-label">Ref: {{ $first->supplier_invoice_no }}</span>
                @endif
            </td>
            <td colspan="9" class="dim" style="font-size:10px;">
                {{ $invoiceRows->count() }} product(s)
            </td>
        </tr>

        {{-- PRODUCT ROWS --}}
        @foreach($invoiceRows as $row)
            @php
                $rowGross = $row->quantity * $row->unit_price;
                $rowAfter = $rowGross - $row->stock_in_discount; // = $row->total_amount
            @endphp
            <tr>
                <td class="dim text-center" style="font-size:10px;">—</td>
                <td style="padding-left:16px !important;">{{ $row->product_name }}</td>
                <td class="text-end">{{ number_format($row->quantity, 2) }}</td>
                <td class="text-end">{{ number_format($row->unit_price, 2) }}</td>
                <td class="text-end">{{ number_format($rowGross, 2) }}</td>
                <td class="text-end text-disc">{{ number_format($row->stock_in_discount, 2) }}</td>
                <td class="text-end">{{ number_format($rowAfter, 2) }}</td>
                <td class="text-end dim">—</td>
                <td class="text-end text-final">{{ number_format($row->total_amount, 2) }}</td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
            </tr>
        @endforeach

        {{-- INVOICE TOTAL --}}
        <tr class="row-inv-total">
            <td colspan="2" class="text-end" style="font-size:11px; color:#27500A;">
                Invoice Total :
            </td>
            <td class="text-end">{{ number_format($invQty, 2) }}</td>
            <td class="text-end dim">—</td>
            <td class="text-end">
                {{ number_format($invProdTotal, 2) }}
                <span class="sub-label">Product total</span>
            </td>
            <td class="text-end text-disc">
                {{ number_format($invDiscount1, 2) }}
                <span class="sub-label">Discount</span>
            </td>
            <td class="text-end">
                {{ number_format($invAfterDisc, 2) }}
                <span class="sub-label">After disc</span>
            </td>
            <td class="text-end text-disc">
                {{ number_format($invDiscount, 2) }}
                <span class="sub-label">INV. discount</span>
            </td>
            <td class="text-end text-final" style="font-size:13px;">
                {{ number_format($invFinal, 2) }}
                <span class="sub-label">Final total</span>
            </td>
            <td class="text-end text-paid">
                {{ number_format($invPaid, 2) }}
                <span class="sub-label">Paid</span>
            </td>
            <td class="text-end text-due">
                {{ number_format($invDue, 2) }}
                <span class="sub-label">Due</span>
            </td>
        </tr>

        <tr class="row-spacer"><td colspan="11"></td></tr>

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

    {{-- DATE TOTAL --}}
    <tr class="row-date-total">
        <td colspan="2" class="text-end" style="font-size:11px;">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateProdTotal, 2) }}</td>
        <td class="text-end">{{ number_format($dateDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateAfterDisc, 2) }}</td>
        <td class="text-end">{{ number_format($dateInvDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateFinal, 2) }}</td>
        <td class="text-end">{{ number_format($datePaid, 2) }}</td>
        <td class="text-end">{{ number_format($dateDue, 2) }}</td>
    </tr>

    <tr class="row-spacer"><td colspan="11"></td></tr>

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
        <td colspan="11" class="text-center text-danger py-4">No purchase data found.</td>
    </tr>
@endforelse

                                {{-- GRAND TOTAL --}}
                                {{-- GRAND TOTAL --}}
<tr class="row-grand-total">
    <td colspan="2" class="text-end">Grand Total :</td>
    <td class="text-end">{{ tk($grandQty) }}</td>
    <td class="text-end">—</td>
    <td class="text-end">{{ tk($grandProdTotal) }}</td>
    <td class="text-end">{{ tk($grandDiscount) }}</td>
    <td class="text-end">{{ tk($grandAfterDisc) }}</td>
    <td class="text-end">{{ tk($grandInvDiscount) }}</td>
    <td class="text-end text-final" style="font-size:13px;">{{ tk($grandFinal) }}</td>
    <td class="text-end text-paid">{{ tk($grandPaid) }}</td>
    <td class="text-end text-due">{{ tk($grandDue) }}</td>
</tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>