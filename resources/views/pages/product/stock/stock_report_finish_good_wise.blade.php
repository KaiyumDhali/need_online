<x-default-layout>
    <style>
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
    </style>
    <div class="col-xl-12 px-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">
                <div class="card-header align-items-center py-2 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Date Wise Stock Report</h3>
                    </div>
                </div>
                <!--begin::Card body-->
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-md-2 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                <label for="order">{{ __('Start Date') }}</label>
                                <input id="start_date" type="date" value="{{ date('Y-m-d', strtotime($startDate)) }}"
                                    class="form-control form-control-sm form-control-solid" name="start_date" />
                            </div>
                        </div>
                        <div class="col-md-2 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                <label for="order">{{ __('End Date') }}</label>
                                <input id="end_date" type="date" value="{{ date('Y-m-d', strtotime($endDate)) }}"
                                    class="form-control form-control-sm form-control-solid" id=""
                                    name="end_date" />
                            </div>
                        </div>
                        <div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Warehouse') }}</label>
        <select id="warehouseId" class="form-select form-select-sm" name="warehouse_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Warehouse</option>
            @foreach ($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Product Type') }}</label>
        <select id="typeId" class="form-select form-select-sm" name="type_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Product Type</option>
            @foreach ($productTypes as $productType)
                <option value="{{ $productType->id }}">{{ $productType->type_name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Category') }}</label>
        <select id="categoryId" class="form-select form-select-sm" name="category_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Sub Category') }}</label>
        <select id="subCategoryId" class="form-select form-select-sm" name="sub_category_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Sub Category</option>
            @foreach ($subCategories as $subCategory)
                <option value="{{ $subCategory->id }}">{{ $subCategory->sub_category_name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Product') }}</label>
        <select id="productId" class="form-select form-select-sm" name="product_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Product</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
            @endforeach
        </select>
    </div>
</div>

                        <div class="col-md-1 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container pt-0 pt-md-3">
                                <button type="submit" id="searchBtn"
                                    class="btn btn-sm btn-primary px-5 mt-0 mt-md-3">{{ __('Search') }}</button>
                            </div>
                        </div>
                        <div class="col-md-2 ms-auto py-2">
                            <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                                <a href="" id="downloadPdf" name="downloadPdf" type="button"
                                    class="btn btn-sm btn-light-primary mt-0 mt-md-3" target="_blank">
                                    PDF Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
    id="finish_good_wise_sales_report">
    <thead>
    <tr class="text-start fs-7 text-uppercase gs-0">
        <th class="min-w-50px text-center">SL</th>
        <th class="min-w-50px text-center">P.ID</th>
        <th class="min-w-50px text-center">Warehouse</th>
         <th class="min-w-100px text-center">Product Type</th>
        
        <th class="min-w-100px text-center">Category</th>
        <th class="min-w-100px text-center">Sub Category</th>
       <th class="min-w-100px text-center">Product Name</th>
        <th class="min-w-50px text-center">Unit</th>
        <th class="min-w-50px text-center">Previous Qty</th>
        <th class="min-w-100px text-center">In Qty</th>
        <th class="min-w-100px text-center">Total Qty</th>
        <th class="min-w-100px text-center">Out Qty</th>
        <th class="min-w-100px text-center">BAL QTY</th>
        <th class="min-w-100px text-center">Purchase Price</th>
        <th class="min-w-100px text-center">Total Balance Value</th>
    </tr>
</thead>
<tbody class="fw-semibold text-gray-700"></tbody>
<tfoot>
    <tr class="fw-bold">
        <th colspan="12" class="text-end">Page Total :</th>
        <th class="text-end" id="footer_bal_qty"></th>
        <th class="text-end" id="footer_purchase_price"></th>
        <th class="text-end" id="footer_total_value"></th>
    </tr>
</tfoot>
</table>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</x-default-layout>

<script type="text/javascript">
    var name = 'Perfume PLC';
    name += `\n Finish Good Wise Sales Report`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        deferRender: true,
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',

            buttons: [{
                    extend: 'excel',
                    text: 'Excel',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'copy',
                    text: 'Copy',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
    text: 'PDF',
    className: 'dropdown-item',
    action: function (e, dt, node, config) {
        var startDate     = $('#start_date').val();
        var endDate       = $('#end_date').val();
        var warehouseId   = $('#warehouseId').val() || 0;
        var productId     = $('#productId').val() || 0;
        var typeId        = $('#typeId').val() || 0;
        var categoryId    = $('#categoryId').val() || 0;
        var subCategoryId = $('#subCategoryId').val() || 0;

        var url = '{{ route('finish_good_wise_stock_search', [
            'startDate' => ':startDate',
            'endDate' => ':endDate',
            'warehouseId' => ':warehouseId',
            'productId' => ':productId',
            'typeId' => ':typeId',
            'categoryId' => ':categoryId',
            'subCategoryId' => ':subCategoryId',
            'pdf' => ':pdf'
        ]) }}';

        url = url.replace(':startDate', startDate)
                .replace(':endDate', endDate)
                .replace(':warehouseId', warehouseId)
                .replace(':productId', productId)
                .replace(':typeId', typeId)
                .replace(':categoryId', categoryId)
                .replace(':subCategoryId', subCategoryId)
                .replace(':pdf', 'pdfurl');

        window.open(url, '_blank');
    }
},
                {
                    extend: 'print',
                    text: 'Print',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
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
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        },
         footerCallback: function(row, data, start, end, display) {
    var api = this.api();

    // helper: HTML cell theke number ber kora
    var parseNum = function(cellHtml) {
        if (!cellHtml) return 0;
        var text = $('<div>').html(cellHtml).text();
        var num = parseFloat(text.replace(/,/g, ''));
        return isNaN(num) ? 0 : num;
    };

    // 0 theke current page-er last index (end) porjonto shob row-er full array
    var sumUpToCurrentPage = function(colIndex) {
        var colData = api.column(colIndex, { order: 'applied', search: 'applied' }).data().toArray();
        var slice = colData.slice(0, end);
        var sum = 0;
        for (var i = 0; i < slice.length; i++) {
            sum += parseNum(slice[i]);
        }
        return sum;
    };

    var balQtyTotal        = sumUpToCurrentPage(12);
var purchasePriceTotal = sumUpToCurrentPage(13);
var totalValueTotal    = sumUpToCurrentPage(14);

    $('#footer_bal_qty').html(formatCurrency(balQtyTotal));
    $('#footer_purchase_price').html(formatCurrency(purchasePriceTotal));
    $('#footer_total_value').html(formatCurrency(totalValueTotal));
}
};
    
    var table = $('#finish_good_wise_sales_report').DataTable(dataTableOptions);

   function CallBack(pdfdata) {
    let url;
    var startDate    = $('#start_date').val();
    var endDate      = $('#end_date').val();
    var warehouseId  = $('#warehouseId').val() || 0;
    var productId    = $('#productId').val() || 0;
    var typeId       = $('#typeId').val() || 0;
    var categoryId   = $('#categoryId').val() || 0;
    var subCategoryId = $('#subCategoryId').val() || 0;
    var sl = 1;

    url = '{{ route('finish_good_wise_stock_search', [
        'startDate' => ':startDate',
        'endDate' => ':endDate',
        'warehouseId' => ':warehouseId',
        'productId' => ':productId',
        'typeId' => ':typeId',
        'categoryId' => ':categoryId',
        'subCategoryId' => ':subCategoryId',
        'pdf' => ':pdf'
    ]) }}';

    url = url.replace(':startDate', startDate)
             .replace(':endDate', endDate)
             .replace(':pdf', pdfdata)
             .replace(':warehouseId', warehouseId)
             .replace(':productId', productId)
             .replace(':typeId', typeId)
             .replace(':categoryId', categoryId)
             .replace(':subCategoryId', subCategoryId);

    if (pdfdata == 'list') {
        $.ajax({
            url: url,
            type: "GET",
            data: { "_token": "{{ csrf_token() }}" },
            dataType: "json",
            success: function(data) {
                table.clear();
                if (data.length > 0) {
                    $('#jsdataerror').text('');
                    var rows = [];
                    $.each(data, function(key, value) {
                        let d = data[key];
                        let balance = d.TotQty - d.OutQty;
                        let purchasePrice = d.purchase_price || 0;
                        let balanceValue = balance * purchasePrice;

                        let PreQtyCell = '<div style="text-align: right;">' + formatCurrency(d.PreQty) + '</div>';
                        let InQtyCell = '<div style="text-align: right;">' + formatCurrency(d.InQty) + '</div>';
                        let TotQtyCell = '<div style="text-align: right;">' + formatCurrency(d.TotQty) + '</div>';
                        let OutQtyCell = '<div style="text-align: right;">' + formatCurrency(d.OutQty) + '</div>';
                        let balanceCell = '<div style="text-align: right;">' + formatCurrency(balance) + '</div>';
                        let totalPurchasePrice = '<div style="text-align: right;">' + formatCurrency(purchasePrice) + '</div>';
                        let totalBalanceValue = '<div style="text-align: right;">' + formatCurrency(balanceValue) + '</div>';

                        rows.push([
                            sl, d.id, d.warehouse_name,d.type_name,
                            d.category_name || '', d.sub_category_name || '',
                             d.product_name, d.unit_name,
                            PreQtyCell, InQtyCell, TotQtyCell, OutQtyCell,
                            balanceCell, totalPurchasePrice, totalBalanceValue
                        ]);
                        sl++;
                    });

                    table.rows.add(rows);
                    table.draw();
                    table.buttons().enable();
                } else {
                    table.draw();
                    $('#jsdataerror').text('No records found');
                }
            }
        });
    } else if (pdfdata == 'pdfurl') {
        $('#downloadPdf').attr('href', url);
    } else {
        $('#jsdataerror').text('Please select a date');
    }
}
    CallBack("list");

    $('#searchBtn').on('click', function() {
        CallBack("list");
    });

    $('#downloadPdf').on('click', function() {
        CallBack("pdfurl");
    });
</script>
