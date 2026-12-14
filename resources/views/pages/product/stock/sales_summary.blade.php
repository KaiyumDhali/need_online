{{-- Sale Summary Report --}}
@php
    use Carbon\Carbon;
@endphp

<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table > :not(caption) > * > * { padding: 0.3rem 0.4rem !important; }
        .sub-label { font-size: 10px; color: #888; display: block; font-weight: 400; }
        .row-date-header td { background: #2c2c2a !important; color: #d3d1c7 !important; font-weight: 600; }
        .row-date-total td { background: #FAEEDA !important; font-weight: 600; color: #633806 !important; }
        .row-date-total .sub-label { color: #633806; }
        .row-grand-total td { background: #D3D1C7 !important; font-weight: 700; color: #2C2C2A !important; }
        .row-grand-total .sub-label { color: #2C2C2A; }
        .row-spacer td { padding: 3px !important; border: none !important; background: transparent !important; }
        .text-disc { color: #A32D2D !important; }
        .text-final { color: #27500A !important; font-weight: 600; }
        .dim { color: #aaa !important; }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Sale Summary Report</h4>
                        <a href="{{ route('sales.summary.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('report.sales.summary') }}" class="row g-3 mb-4">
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
                        <div class="col-md-2">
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
                        <div class="col-md-2">
                            <label>Category</label>
                            <select name="category_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Sub Category</label>
                            <select name="sub_category_id" class="form-select form-select-sm" data-control="select2">
                                <option value="">All Sub Categories</option>
                                @foreach($sub_categories as $sub)
                                    <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->sub_category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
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
                        <table class="table table-bordered align-middle fs-7 mb-0" style="min-width:900px;">
                            <thead class="text-center">
                                <tr class="table-secondary">
                                    <th class="min-w-250px text-start">Product</th>
                                    <th class="min-w-80px">Qty</th>
                                    <th class="min-w-100px">Purchase Price<span class="sub-label">Total Purchase</span></th>
                                    <th class="min-w-90px">Avg Unit Price</th>
                                    <th class="min-w-100px">Gross Total</th>
                                    <th class="min-w-90px">Discount</th>
                                    <th class="min-w-100px">Net Total</th>
                                </tr>
                            </thead>
                            <tbody>

@php
    // Group rows by date first, then by product within each date
    $grouped = collect($sales)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty      = 0;
    $grandGross    = 0;
    $grandDiscount = 0;
    $grandNet      = 0;
    $grandPurchase = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    {{-- DATE HEADER --}}
    <tr class="row-date-header">
        <td colspan="7" class="ps-3">Date : {{ $date }}</td>
    </tr>

    @php
        $productGroups = $dateRows->groupBy('product_id');

        $dateQty      = 0;
        $dateGross    = 0;
        $dateDiscount = 0;
        $dateNet      = 0;
        $datePurchase = 0;
    @endphp

    @foreach($productGroups as $productId => $rows)
        @php
            $pQty         = $rows->sum('quantity');
            $pPurchase    = $rows->sum(fn($r) => $r->quantity * $r->purchase_price);
            $pAvgPurchase = $pQty > 0 ? $pPurchase / $pQty : 0;
            $pGross       = $rows->sum(fn($r) => $r->quantity * $r->unit_price);
            $pDiscount    = $rows->sum('stock_out_discount');
            $pNet         = $rows->sum('total_amount');
            $pAvgPrice    = $pQty > 0 ? $pGross / $pQty : 0;
            $pName        = $rows->first()->product_name;
        @endphp
        <tr>
            <td>{{ $pName }}</td>
            <td class="text-end">{{ number_format($pQty, 2) }}</td>
            <td class="text-end">
                {{ number_format($pAvgPurchase, 2) }}
                <span class="sub-label">{{ number_format($pPurchase, 2) }}</span>
            </td>
            <td class="text-end">{{ number_format($pAvgPrice, 2) }}</td>
            <td class="text-end">{{ number_format($pGross, 2) }}</td>
            <td class="text-end text-disc">{{ number_format($pDiscount, 2) }}</td>
            <td class="text-end text-final">{{ number_format($pNet, 2) }}</td>
        </tr>

        @php
            $dateQty      += $pQty;
            $datePurchase += $pPurchase;
            $dateGross    += $pGross;
            $dateDiscount += $pDiscount;
            $dateNet      += $pNet;
        @endphp
    @endforeach

    {{-- DATE TOTAL --}}
    <tr class="row-date-total">
        <td class="text-end" style="font-size:11px;">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">
            —
            <span class="sub-label">{{ number_format($datePurchase, 2) }}</span>
        </td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateGross, 2) }}</td>
        <td class="text-end">{{ number_format($dateDiscount, 2) }}</td>
        <td class="text-end">{{ number_format($dateNet, 2) }}</td>
    </tr>

    <tr class="row-spacer"><td colspan="7"></td></tr>

    @php
        $grandQty      += $dateQty;
        $grandPurchase += $datePurchase;
        $grandGross    += $dateGross;
        $grandDiscount += $dateDiscount;
        $grandNet      += $dateNet;
    @endphp

@empty
    <tr>
        <td colspan="7" class="text-center text-danger py-4">No sales data found.</td>
    </tr>
@endforelse

                                {{-- GRAND TOTAL --}}
                                <tr class="row-grand-total">
                                    <td class="text-end">Grand Total :</td>
                                    <td class="text-end">{{ number_format($grandQty, 2) }}</td>
                                    <td class="text-end">
                                        —
                                        <span class="sub-label">{{ number_format($grandPurchase, 2) }}</span>
                                    </td>
                                    <td class="text-end">—</td>
                                    <td class="text-end">{{ number_format($grandGross, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandDiscount, 2) }}</td>
                                    <td class="text-end text-final" style="font-size:13px;">{{ number_format($grandNet, 2) }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>