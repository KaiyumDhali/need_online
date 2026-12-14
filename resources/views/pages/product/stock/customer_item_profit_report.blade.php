<x-default-layout>

    <style>
        .card .card-header {
            min-height: 40px;
        }
        .table > :not(caption) > * > * {
            padding: 0.3rem !important;
        }
        .dataTables_filter {
            float: right;
        }
        .dataTables_buttons {
            float: left;
        }
        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            padding: 5px 12px;
            font-size: 1rem;
        }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
              
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Customer & Item Wise Profit Report</h4>
                        <a href="{{ route('report.customer-item-profit.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('report.customer-item-profit') }}" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="fw-bold">Customer</label>
                            <select name="customer_id" class="form-control form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->ac_id }}" {{ request('customer_id') == $cust->ac_id ? 'selected' : '' }}>
                                        {{ $cust->customer_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="fw-bold">Product</label>
                            <select name="product_id" class="form-control form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All</option>
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                                        {{ $prod->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="fw-bold">From</label>
                            <input type="date" name="from_date" class="form-control form-select-sm" value="{{ request('from_date') }}">
                        </div>

                    <div class="col-md-2">
                        <label class="fw-bold">To</label>
                        <input type="date" name="to_date" class="form-control form-select-sm" value="{{ request('to_date') }}">
                    </div>

                      <div class="col-md-2 d-flex align-items-end ms-auto">
                        <div class="align-items-end ms-auto">
                          <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-search"></i>Search</button>
                        </div>
  
                    </div>

                    </form>

                    <div class="table-responsive py-5">
                        <table class="table table-bordered table-sm table-striped" id="customer_item_profit_report">
                            <thead>
                                <tr class="text-center">
                                    <th>Customer ID</th>
                                    <th>Customer Name</th>
                                    <th>Product</th>
                                    <th>Total Sales Qty</th>
                                    <th>Avg Purchase Price</th>
                                    <th>Total Purchase Amount</th>
                                    <th>Avg Sales Price</th>
                                    <th>Total Sales Amount</th>
                                    <th>Total Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sum_qty = $sum_pur = $sum_sale = $av_pur_amt = $av_sale_amt = $sum_profit = 0;
                                @endphp

                                @foreach ($report as $row)
                                    <tr class="text-end">
                                        <td class="text-start">{{ $row->customer_id }}</td>
                                        <td class="text-start">{{ $row->customer_name }}</td>
                                        <td class="text-start">{{ $row->product_name }}</td>
                                        <td>{{ number_format($row->total_sales_qty, 2) }}</td>
                                        <td>{{ number_format($row->avg_purchase_price, 2) }}</td>
                                        <td>{{ number_format($row->total_purchase_amount, 2) }}</td>
                                        <td>{{ number_format($row->avg_sales_price, 2) }}</td>
                                        <td>{{ number_format($row->total_sales_amount, 2) }}</td>
                                        <td>{{ number_format($row->total_profit, 2) }}</td>
                                    </tr>

                                    @php
                                        $sum_qty += $row->total_sales_qty;
                                        $sum_pur += $row->total_purchase_amount;
                                        $sum_sale += $row->total_sales_amount;
                                        $av_pur_amt += $row->avg_purchase_price;
                                        $av_sale_amt += $row->avg_sales_price;
                                        $sum_profit += $row->total_profit;
                                    @endphp
                                @endforeach
                            </tbody>
                            @if($report->count() > 0)
                            <tfoot>
                                <tr class="fw-bold text-end bg-light">
                                    <td colspan="3" class="text-left">Total</td>
                                    <td>{{ number_format($sum_qty, 2) }}</td>
                                    <td>{{ number_format($av_pur_amt, 2) }}</td>
                                    <td>{{ number_format($sum_pur, 2) }}</td>
                                    <td>{{ number_format( $av_sale_amt, 2) }}</td>
                                    <td>{{ number_format($sum_sale, 2) }}</td>
                                    <td>{{ number_format($sum_profit, 2) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end container -->
    </div> <!-- end app-content -->

</x-default-layout>

<script type="text/javascript">
    var name = 'Perfume PLC';
    name += `\n Customer & Item Wise Profit Report`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',
            buttons: [{
                    extend: 'excel',
                    text: 'Excel',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'copy',
                    text: 'Copy',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    text: 'PDF',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'print',
                    text: 'Print',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        }],
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            emptyTable: 'No data found',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    };

    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#customer_item_profit_report')) {
            $('#customer_item_profit_report').DataTable().destroy();
        }
        $('#customer_item_profit_report').DataTable(dataTableOptions);
    });
</script>