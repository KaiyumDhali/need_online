<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }

        .table> :not(caption)>*>* {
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
        .double-underline {
            border-bottom: 4px double;
        }
    </style>

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid my-5">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Comprehensive Report</h2>
                    </div>
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-3">
                            <label for="order">{{ __('Start Date') }}</label>
                            <input id="start_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="order">{{ __('End Date') }}</label>
                            <input id="end_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" name="end_date" />
                        </div>
                    </div>
                    <a href="" id="downloadPdf" name="downloadPdf" type="button"
                        class="btn btn-sm btn-light-primary mt-5" target="_blank">
                        PDF Download
                    </a>
                </div>



                <div class="container mt-4">

                    <h2 class="text-left">Sales Summary</h2>
                    <table class="table table-bordered table-striped table-sm text-end text-right">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%">Total Amount (Tk)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td rowspan="1">Total Sales</td>
                                <td id="totalSales"></td>
                            </tr>
                        </tbody>
                    </table>

                    <h2 class="text-left">Bank Deposit</h2>
                    <table class="table table-bordered table-striped table-sm text-end text-right">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 25%">Bank Account</th>
                                <th style="width: 25%">Modhumoti (434)</th>
                                <th style="width: 25%">SJIBL (8099)</th>
                                <th style="width: 25%; font-weight: bold;">Total Amount (Tk)</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td></td>
                                <td id="totalModhumotiBankDeposit"></td>
                                <td id="totalShahjalalBankDeposit"></td>
                                <td id="totalBankDeposit"></td>
                            </tr>

                        </tbody>
                    </table>

                    <h2 class="text-left">Stock Report</h2>
                    <table class="table table-bordered table-striped text-end">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 25%">Category</th>
                                <th style="width: 25%">Factory</th>
                                <th style="width: 25%">Dhaka</th>
                                <th style="width: 25%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Finished Goods</td>
                                <td id="totalStockBalanceFinishFactory"></td>
                                <td id="totalStockBalanceFinishDhaka"></td>
                                <td id="totalStockBalanceFinishGoods"></td>
                            </tr>
                            <tr>
                                <td>Raw Goods</td>
                                <td id="totalStockBalanceRawFactory"></td>
                                <td id="totalStockBalanceRawDhaka"></td>
                                <td id="totalStockBalanceRawGoods"></td>
                            </tr>
                        </tbody>
                    </table>

                    <h2 class="text-left">Inventory Summary</h2>
                    <table class="table table-bordered table-striped table-sm text-end text-right">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%">Total Amount (Tk)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td rowspan="1">Total Raw Material Purchase</td>
                                <td id="totalPurchase"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td rowspan="1">Less: Raw Material Consumption</td>
                                <td id="totalRawMaterialConsumption"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td rowspan="1">Vat Amount</td>
                                <td id="vatAmount"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td rowspan="1">Available Raw Material Stock</td>
                                <td id="totalRawMatStock"></td>
                            </tr>

                        </tbody>
                    </table>


                    <h2 class="text-left">Value Addition Summary</h2>
                    <table class="table table-bordered table-striped table-sm text-end text-right">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%"></th>
                                <th style="width: 25%">Total Amount (Tk)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Total Finish goods on hand</td>
                                <td id="totalFinishGoodsOnHand"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Add: Total Sales</td>
                                <td id="totalSalesForValueAdd"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td><b>Sub Total</b></td>
                                <td>
                                    <b id="subTotal"></b>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Less: Raw Material Consumption</td>
                                <td id="totalRawMaterialConsumption_2"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Value Addition Amount</td>
                                <td><span class="double-underline" id="valueAddAmount">

                                    </span>
                                </td>
                            </tr>


                        </tbody>
                    </table>


                </div>

                <!--begin::Card body-->

            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</x-default-layout>



<script>
    function convertFormattedNumber(formattedNumber) {
        // Remove commas from the string and convert to a number
        let plainNumber = parseFloat(formattedNumber.replace(/,/g, ''));
        return plainNumber;
    }

    function formatIndianNumber(number) {
        return number.toString().replace(/\B(?=(\d{2})+(?!\d))/g, ",");
    }

    // get startDate and endDate
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();

    // start_date on change action
    $('#start_date').on('change', function() {
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);

        // Check if the start date is after the end date
        if (start_date > end_date) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Date Range',
                text: 'The start date cannot be after the end date.',
                confirmButtonText: 'OK'
            }).then(() => {
                // Reset start date to end date value
                $('#start_date').val(endDate);
                startDate = $('#start_date').val();
            });
        }

        // fetchGetData Call Data
        fetchGetData(startDate, endDate, 'list');
    });

    // end_date on change action
    $('#end_date').on('change', function() {
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);

        // Check if the start date is after the end date
        if (start_date > end_date) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Date Range',
                text: 'The end date cannot be before the start date.',
                confirmButtonText: 'OK'
            }).then(() => {
                // Reset end date to start date value
                $('#end_date').val(startDate);
                endDate = $('#start_date').val();
            });
        }

        // fetchGetData Call Data
        fetchGetData(startDate, endDate, 'list');
    });

    function fetchGetData(startDate, endDate, pdfdata) {
        let url =
            "{{ route('summary_report_full_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => ':pdf']) }}";
        url = url.replace(':startDate', startDate)
            .replace(':endDate', endDate)
            .replace(':pdf', pdfdata);

        if (pdfdata === 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(response) {
                    // console.log('fetchGetData:', response);
                    
                    if (response && !Array.isArray(response)) {
                        // Display the values directly if a single object is returned
                        $('#jsdataerror').text('');
                        // $('#totalPurchase').text((response.totalPurchaseReport[0]?.total_purchase_amount ||'0.00'));
                        $('#totalSales').text((response.totalSalesReport[0]?.total_sales_amount || '0.00'));
                        $('#totalExpense').text((response.totalExpenseReport[0]?.total_expense_amount ||
                            '0.00') + ' ৳');

                        $('#productPrice').text((response.totalProfit[0]?.total_purchase || '0.00') + ' ৳');
                        
                        $('#totalPurchase').text(formatCurrency(response.totalPurchaseAmountSum || '0.00'));

                        $('#totalStockBalanceFinishFactory').text(formatCurrency(response
                            .total_balance_value_finish_factory || '0.00'));
                        $('#totalStockBalanceFinishDhaka').text(formatCurrency(response
                            .total_balance_value_finish_dhaka || '0.00'));
                        $('#totalStockBalanceFinishGoods').text(formatCurrency(response
                            .total_balance_value_finish_factory + response
                            .total_balance_value_finish_dhaka || '0.00'));

                        $('#totalStockBalanceRawFactory').text(formatCurrency(response
                            .total_balance_value_raw_factory || '0.00'));
                        $('#totalStockBalanceRawDhaka').text(formatCurrency(response
                            .total_balance_value_raw_dhaka || '0.00'));
                        $('#totalStockBalanceRawGoods').text(formatCurrency(response
                            .total_balance_value_raw_factory + response
                            .total_balance_value_raw_dhaka || '0.00'));

                        $('#totalRawMaterialConsumption').text(formatCurrency(response
                            .rawMaterialConsumptionReport[0]?.grand_total_amount || '0.00'));
                        $('#totalModhumotiBankDeposit').text(formatCurrency(response.modhumotiBankDeposit[0]
                            ?.modhumotiBankDeposit || '0.00'));
                        $('#totalShahjalalBankDeposit').text(formatCurrency(response.shajalalBankDeposit[0]
                            ?.shajalalBankDeposit || '0.00'));

                        let modhumotiDeposit = Number(response.modhumotiBankDeposit[0]
                            ?.modhumotiBankDeposit) || 0;
                        let shajalalDeposit = Number(response.shajalalBankDeposit[0]
                            ?.shajalalBankDeposit) || 0;

                        $('#totalBankDeposit').text(formatCurrency(modhumotiDeposit + shajalalDeposit));

                        $('#vatAmount').text(formatCurrency((response.totalPurchaseAmountSum - response
                            .rawMaterialConsumptionReport[0]?.grand_total_amount) - (response
                            .total_balance_value_raw_factory + response
                            .total_balance_value_raw_dhaka)));

                        $('#totalRawMatStock').text(formatCurrency(response
                            .total_balance_value_raw_factory + response
                            .total_balance_value_raw_dhaka || '0.00'));

                        $('#totalFinishGoodsOnHand').text(formatCurrency(response
                            .total_balance_value_finish_factory + response
                            .total_balance_value_finish_dhaka || '0.00'));

                        $('#totalSalesForValueAdd').text((response.totalSalesReport[0]
                            ?.total_sales_amount || '0.00'));
                        
                        let salesAmount = Number(response.totalSalesReport[0]?.total_sales_amount.replace(/,/g, '')) || 0;
                        let factoryValue = Number(response.total_balance_value_finish_factory) || 0;
                        let dhakaValue = Number(response.total_balance_value_finish_dhaka) || 0;
                        let total = factoryValue + dhakaValue + salesAmount;
                        $('#subTotal').text(formatCurrency(total));

                        $('#totalRawMaterialConsumption_2').text(formatCurrency(response
                            .rawMaterialConsumptionReport[0]?.grand_total_amount || '0.00'));

                        $('#valueAddAmount').text(formatCurrency(total-response
                            .rawMaterialConsumptionReport[0]?.grand_total_amount || '0.00'));

                    } else if (Array.isArray(response) && response.totalSummeryReport[0]?.length > 0) {
                        // In case the server returns an array, take the first item
                        const data = response[0];

                    } else {
                        $('#jsdataerror').text('No records found');
                        console.log('No records found');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    $('#jsdataerror').text('Error occurred while fetching data');
                }
            });
        } else if (pdfdata === 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
        }
    }
    // Example usage
    fetchGetData(startDate, endDate, 'list');

    $('#downloadPdf').on('click', function() {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();
        fetchGetData(startDate, endDate, "pdfurl");
    });
</script>
