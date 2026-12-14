<x-default-layout>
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
    </div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-2 gap-2 gap-md-5">
                    <div class="card-title">
                        <h3>Stock Report (Current)</h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row d-flex">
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
                        <div class="col-md-1 ms-auto py-2">
                            <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                                <a href="" id="downloadPdf" class="btn btn-sm btn-light-primary mt-0 mt-md-3" target="_blank">
                                    PDF Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="stock_report_simple">
                        <thead>
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-50px text-center">P.ID</th>
                                <th class="min-w-100px text-center">Type</th>
                                
                                <th class="min-w-100px text-center">Category</th>
                                <th class="min-w-100px text-center">Sub Category</th>
                                <th class="min-w-150px text-center">Name</th>
                                <th class="min-w-70px text-center">Unit</th>
                                
                                <th class="min-w-70px text-center">QTY</th>
                                <th class="min-w-100px text-center">Purchase Price</th>
                                <th class="min-w-100px text-center">Sale Price</th>
                                <th class="min-w-120px text-center">Total Stock Value</th>
                                <th class="min-w-120px text-center">Tentative Sale Value</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700"></tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <th colspan="6" class="text-end">Page Total :</th>
                                <th class="text-end" id="footer_qty"></th>
                                <th class="text-end" id="footer_purchase_price"></th>
                                <th class="text-end" id="footer_sale_price"></th>
                                <th class="text-end" id="footer_total_stock_value"></th>
                                <th class="text-end" id="footer_tentative_sale_value"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script type="text/javascript">
    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        deferRender: true,
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',
            buttons: ['excel', 'copy', 'csv', {
                text: 'PDF',
                className: 'dropdown-item',
                action: function (e, dt, node, config) {
                    window.open(buildUrl('pdfurl'), '_blank');
                }
            },
            'print']
        }],
        paging: true,
        ordering: true,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,
        footerCallback: function(row, data, start, end, display) {
            var api = this.api();

            var parseNum = function(cellHtml) {
                if (!cellHtml) return 0;
                var text = $('<div>').html(cellHtml).text();
                var num = parseFloat(text.replace(/,/g, ''));
                return isNaN(num) ? 0 : num;
            };

            var sumUpToCurrentPage = function(colIndex) {
                var colData = api.column(colIndex, { order: 'applied', search: 'applied' }).data().toArray();
                var slice = colData.slice(0, end);
                var sum = 0;
                for (var i = 0; i < slice.length; i++) {
                    sum += parseNum(slice[i]);
                }
                return sum;
            };

            var qtyTotal                = sumUpToCurrentPage(6);
            var purchasePriceTotal      = sumUpToCurrentPage(7);
            var salePriceTotal          = sumUpToCurrentPage(8);
            var totalStockValueTotal    = sumUpToCurrentPage(9);
            var tentativeSaleValueTotal = sumUpToCurrentPage(10);

            $('#footer_qty').html(formatCurrency(qtyTotal));
            $('#footer_purchase_price').html(formatCurrency(purchasePriceTotal));
            $('#footer_sale_price').html(formatCurrency(salePriceTotal));
            $('#footer_total_stock_value').html(formatCurrency(totalStockValueTotal));
            $('#footer_tentative_sale_value').html(formatCurrency(tentativeSaleValueTotal));
        }
    };

    var table = $('#stock_report_simple').DataTable(dataTableOptions);

    function buildUrl(pdfdata) {
        var warehouseId   = $('#warehouseId').val() || 0;
        var productId     = $('#productId').val() || 0;
        var typeId        = $('#typeId').val() || 0;
        var categoryId    = $('#categoryId').val() || 0;
        var subCategoryId = $('#subCategoryId').val() || 0;

        var url = '{{ route('stock_report_simple', [
            'warehouseId' => ':warehouseId',
            'productId' => ':productId',
            'typeId' => ':typeId',
            'categoryId' => ':categoryId',
            'subCategoryId' => ':subCategoryId',
            'pdf' => ':pdf'
        ]) }}';

        url = url.replace(':warehouseId', warehouseId)
                 .replace(':productId', productId)
                 .replace(':typeId', typeId)
                 .replace(':categoryId', categoryId)
                 .replace(':subCategoryId', subCategoryId)
                 .replace(':pdf', pdfdata);

        return url;
    }

    function loadData() {
        $.ajax({
            url: buildUrl('list'),
            type: "GET",
            dataType: "json",
            success: function(data) {
                table.clear();
                if (data.length > 0) {
                    var rows = [];
                    $.each(data, function(key, d) {
                        let qtyCell = '<div class="text-end">' + formatCurrency(d.qty ?? 0) + '</div>';
                        let purchasePriceCell = '<div class="text-end">' + formatCurrency(d.purchase_price ?? 0) + '</div>';
                        let salePriceCell = '<div class="text-end">' + formatCurrency(d.sale_price ?? 0) + '</div>';
                        let totalStockValueCell = '<div class="text-end">' + formatCurrency(d.total_stock_value ?? 0) + '</div>';
                        let tentativeSaleValueCell = '<div class="text-end">' + formatCurrency(d.tentative_sale_value ?? 0) + '</div>';

                        rows.push([
                            d.product_id,
                            d.type_name,
                            d.category_name ?? '',
                            d.sub_category_name ?? '',
                             d.product_name,
                            d.unit_name,
                           
                            qtyCell,
                            purchasePriceCell,
                            salePriceCell,
                            totalStockValueCell,
                            tentativeSaleValueCell
                        ]);
                    });
                    table.rows.add(rows);
                    table.draw();
                    table.buttons().enable();
                } else {
                    table.draw();
                }
            }
        });
        $('#downloadPdf').attr('href', buildUrl('pdfurl'));
    }

    loadData();

    $('#searchBtn').on('click', function() {
        loadData();
    });
</script>