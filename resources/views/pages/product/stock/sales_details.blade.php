


{{-- Top of your Blade view --}}
@php
    use Carbon\Carbon;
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
        .text-profit { color: #27500A !important; }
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
                        <h4 class="mb-0">Sales Details Report</h4>
                        <a href="{{ route('sales.details.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('report.sales.details') }}" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                            <select name="type_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Sales</option>
                                @foreach($customer_types as $cust_type)
                                    <option value="{{ $cust_type->id }}" {{ request('type_id') == $cust_type->id ? 'selected' : '' }}>
                                        {{ $cust_type->type_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Customer</label>
                            <select name="customer_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Customers</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->ac_id }}" {{ request('customer_id') == $cust->ac_id ? 'selected' : '' }}>
                                        {{ $cust->customer_name }}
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
                        <table class="table table-bordered align-middle fs-7 mb-0" style="min-width:1100px;">
                            <thead class="text-center">
                                <tr class="table-secondary">
                                    <th class="min-w-90px">Invoice No</th>
                                    <th class="min-w-200px text-start">Customer / Product</th>
                                    <th class="min-w-60px">Qty</th>
                                    <th class="min-w-80px">Pur. Price</th>
                                    <th class="min-w-80px">Unit Price</th>
                                    <th class="min-w-90px">Product Total</th>
                                    <th class="min-w-80px">P. Discount</th>
                                    <th class="min-w-100px">After P. Disc</th>
                                    <th class="min-w-90px">INV. Discount</th>
                                    <th class="min-w-100px">Final Total</th>
                                    <th class="min-w-80px">Paid</th>
                                    <th class="min-w-80px">Due</th>
                                    <th class="min-w-80px">Profit</th>
                                </tr>
                            </thead>
                            <tbody>

@php
    $grouped = collect($sales)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty        = 0;
    $grandPurchase    = 0;
    $grandProdTotal  = 0;
    $grandPDiscount  = 0;
    $grandAfterPDisc = 0;
    $grandInvDiscount= 0;
    $grandFinal      = 0;
    $grandPaid       = 0;
    $grandDue        = 0;
    $grandProfit     = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    {{-- DATE HEADER --}}
    <tr class="row-date-header">
        <td colspan="13" class="ps-3">Date : {{ $date }}</td>
    </tr>

    @php
        $invoiceGroups   = $dateRows->groupBy('invoice_no');
        $dateProdTotal   = 0;
        $datePurchase     = 0;
        $datePDiscount   = 0;
        $dateAfterPDisc  = 0;
        $dateInvDiscount = 0;
        $dateFinal       = 0;
        $datePaid        = 0;
        $dateDue         = 0;
        $dateProfit      = 0;
        $dateQty         = 0;
    @endphp

    @foreach($invoiceGroups as $invoiceNo => $invoiceRows)

        @php
    $first        = $invoiceRows->first();
    $invQty       = $invoiceRows->sum('quantity');
    $invProdTotal = $invoiceRows->sum(fn($r) => $r->quantity * $r->unit_price);
    $invPurchase  = $invoiceRows->sum(fn($r) => $r->quantity * $r->purchase_price);
    $invPDiscount = $invoiceRows->sum('stock_out_discount');
    $invAfterPDisc= $invProdTotal - $invPDiscount;
    $invDiscount  = $first->invoice_discount_actual ?? 0;

    // total_amount ekhon age theke product discount bad deya, tai eikhane sudhu invoice discount ekbar bad hobe
    $invFinal     = $invoiceRows->sum('total_amount') - $invDiscount;

    $invPaid      = $first->paid_amount ?? 0;
    $invDue       = $invFinal - $invPaid;

    // CHANGED: row profit gula (already product-discount adjusted) jog kore, tarpor invoice discount ekbar biyog
    $invProfit    = $invoiceRows->sum('profit') - $invDiscount;
@endphp

        {{-- INVOICE HEADER --}}
        <tr class="row-invoice-header">
            <td><strong>{{ $invoiceNo }}</strong></td>
            <td><strong>{{ $first->customer_name }}</strong></td>
            <td colspan="11" class="dim" style="font-size:10px;">
                {{ $invoiceRows->count() }} product(s)
            </td>
        </tr>

        {{-- PRODUCT ROWS --}}
        @foreach($invoiceRows as $row)
    @php
        $rowGross = $row->quantity * $row->unit_price;
        $rowAfter = $rowGross - $row->stock_out_discount; // = $row->total_amount now
    @endphp
    <tr>
        <td class="dim text-center" style="font-size:10px;">—</td>
        <td style="padding-left:16px !important;">{{ $row->product_name }}</td>
        <td class="text-end">{{ number_format($row->quantity, 2) }}</td>
        <td class="text-end dim">{{ number_format($row->purchase_price, 2) }}</td>
        <td class="text-end">{{ number_format($row->unit_price, 2) }}</td>
        <td class="text-end">{{ number_format($rowGross, 2) }}</td>
        <td class="text-end text-disc">{{ number_format($row->stock_out_discount, 2) }}</td>
        <td class="text-end">{{ number_format($rowAfter, 2) }}</td>
        <td class="text-end dim">—</td>
        <td class="text-end text-final">{{ number_format($row->total_amount, 2) }}</td> {{-- ekhon eta discount-bad hoye ashbe --}}
        <td class="text-end dim">—</td>
        <td class="text-end dim">—</td>
        <td class="text-end text-profit">{{ number_format($row->profit, 2) }}</td>
    </tr>
@endforeach

        {{-- INVOICE TOTAL --}}
        <tr class="row-inv-total">
            <td colspan="2" class="text-end" style="font-size:11px; color:#27500A;">
                Invoice Total :
            </td>
            <td class="text-end">{{ number_format($invQty, 2) }}</td>
            <td class="text-end">
        {{ number_format($invPurchase, 2) }}
        <span class="sub-label">Purchase total</span>
    </td>
          
            <td class="text-end dim">—</td>
            <td class="text-end">
                {{ number_format($invProdTotal, 2) }}
                <span class="sub-label">Product total</span>
            </td>
            <td class="text-end text-disc">
                {{ number_format($invPDiscount, 2) }}
                <span class="sub-label">P. discount</span>
            </td>
            <td class="text-end">
                {{ number_format($invAfterPDisc, 2) }}
                <span class="sub-label">After P. disc</span>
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
            <td class="text-end text-profit">
                {{ number_format($invProfit, 2) }}
                <span class="sub-label">Profit</span>
            </td>
        </tr>

        <tr class="row-spacer"><td colspan="13"></td></tr>

        @php
            $dateQty        += $invQty;
            $datePurchase    += $invPurchase;
            $dateProdTotal  += $invProdTotal;
            $datePDiscount  += $invPDiscount;
            $dateAfterPDisc += $invAfterPDisc;
            $dateInvDiscount+= $invDiscount;
            $dateFinal      += $invFinal;
            $datePaid       += $invPaid;
            $dateDue        += $invDue;
            $dateProfit     += $invProfit;
        @endphp

    @endforeach

    {{-- DATE TOTAL --}}
    <tr class="row-date-total">
        <td colspan="2" class="text-end" style="font-size:11px;">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">{{ number_format($datePurchase, 2) }}</td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateProdTotal, 2) }}</td>
        <td class="text-end">{{ number_format($datePDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateAfterPDisc, 2) }}</td>
        <td class="text-end">{{ number_format($dateInvDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateFinal, 2) }}</td>
        <td class="text-end">{{ number_format($datePaid, 2) }}</td>
        <td class="text-end">{{ number_format($dateDue, 2) }}</td>
        <td class="text-end">{{ number_format($dateProfit, 2) }}</td>
    </tr>

    <tr class="row-spacer"><td colspan="13"></td></tr>

    @php
        $grandQty        += $dateQty;
        $grandPurchase    += $datePurchase;
        $grandProdTotal  += $dateProdTotal;
        $grandPDiscount  += $datePDiscount;
        $grandAfterPDisc += $dateAfterPDisc;
        $grandInvDiscount+= $dateInvDiscount;
        $grandFinal      += $dateFinal;
        $grandPaid       += $datePaid;
        $grandDue        += $dateDue;
        $grandProfit     += $dateProfit;
    @endphp

@empty
    <tr>
        <td colspan="13" class="text-center text-danger py-4">No sales data found.</td>
    </tr>
@endforelse

                                {{-- GRAND TOTAL --}}
                                <tr class="row-grand-total">
                                    <td colspan="2" class="text-end">Grand Total :</td>
                                    <td class="text-end">{{ number_format($grandQty, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandPurchase, 2) }}</td>
                                    <td class="text-end">—</td>
                                    <td class="text-end">{{ number_format($grandProdTotal, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandPDiscount, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandAfterPDisc, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandInvDiscount, 2) }}</td>
                                    <td class="text-end text-final" style="font-size:13px;">{{ number_format($grandFinal, 2) }}</td>
                                    <td class="text-end text-paid">{{ number_format($grandPaid, 2) }}</td>
                                    <td class="text-end text-due">{{ number_format($grandDue, 2) }}</td>
                                    <td class="text-end text-profit">{{ number_format($grandProfit, 2) }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>