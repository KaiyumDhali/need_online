<x-default-layout>
    <style>
        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>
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



    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">

                <div class="card-header align-items-center py-2 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Daily Production List</h3>
                    </div>

                </div>

                <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-start gap-4">

                        <div class="form-group col-md-2">
                            <label for="order">{{ __('Start Date') }}</label>
                            <input id="start_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="start_date" />
                        </div>

                        <div class="form-group col-md-2">
                            <label for="order">{{ __('End Date') }}</label>
                            <input id="end_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="end_date" />
                        </div>


                        <div class="form-group col-md-3">
                            <label>{{ __('Select Product') }}</label>
                            <select id="productId" class="form-select form-select-sm" name="product_id"
                                data-control="select2" data-hide-search="false">
                                <option selected value="0">ALL Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                            <button type="submit" id="searchBtn"
                                class="btn btn-sm btn-primary">{{ __('Search') }}</button>
                        </div>
                    </div>

                    <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                        <a href="" id="downloadPdf" name="downloadPdf" type="button"
                            class="btn btn-sm btn-light-primary" target="_blank">
                            PDF Download
                        </a>
                    </div>
                    <!-- Button to Open Modal -->
                    <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#damageProductModal">
                            Add Daily Production
                        </button>
                    </div>
                </div>

                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <input type="hidden" id="production_date_today" name="production_date" class="form-control hidden" value="{{ now()->toDateString() }}" />

                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-5" id="daily_production_report">
                        <thead class="bg-gray-200">
                            <tr class="text-start fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-50px text-center" width="50">SL</th>
                                <th class="min-w-50px text-center" width="50">ID</th>
                                <th class="min-w-100px text-center" width="150">Production No</th>
                                <th class="min-w-100px text-center" width="150">Production Date</th>
                                <th class="min-w-100px text-center" width="300">Product Name</th>
                                <th class="min-w-50px text-center" width="50">Unit</th>
                                <th class="min-w-100px text-center" width="100">Factory Cost</th>
								<th class="min-w-100px text-center" width="20">previous Qty</th>
                                <th class="min-w-100px text-center" width="20">P.QTY</th>
                                <th class="min-w-100px text-center" width="80">Total Production</th>
                                <th class="min-w-100px text-center" width="100">Value</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600" id="production_data_body">
                        </tbody>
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



    <!-- Modal -->
    <div class="modal fade" id="damageProductModal" tabindex="-1" aria-labelledby="damageProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="damageProductModalLabel">Add Daily Production</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Existing Design Starts Here -->

                    <form class="px-0" id="productionForm" method="POST" action="{{ route('production_store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Product add to card Content Row -->
                            <div class="col-md-12">

                                <div class="row">
                                    {{-- select product --}}
                                    <div class="col-md-12 card shadow">
                                        <div class="card-header px-2 mx-0">
                                            <div class="d-sm-flex align-items-center justify-content-between">
                                                <h1 class="h3 mb-0 text-gray-800">{{ __('Add Daily Production') }}</h1>
                                            </div>
                                        </div>
                                        <div class="card-body py-3 px-2">
                                            <div class="col-md-12 pb-3">
                                                <div class="row">

                                                    <div class="form-group col-md-2 pt-0 pb-2">
                                                        <label class="required">{{ __('Production Date') }}</label>
                                                        <input type="date"
                                                            class="form-control form-control-sm form-control-solid"
                                                            id="production_date" name="production_date" value=""
                                                            required />
                                                    </div>

                                                    <div class="form-group col-md-6 pt-0 pb-2">
                                                        <label>{{ __('Select Product') }}</label>
                                                        <select id="changeProduct" class="form-select form-select-sm"
                                                            name="product_id" data-control="select2"
                                                            data-hide-search="false">
                                                            <option value="">Select Product</option>
                                                            @foreach ($products as $product)
                                                                <option value="{{ $product->id }}">(Id: {{ $product->id }})Name:
                                                                    {{ $product->product_name }}
                                                                    (Code: {{ $product->product_code }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                </div>

                                                <div class="row">


                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-4 my-3">
                                                        <label for="order">{{ __('Product Name') }}</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm form-control-solid"
                                                            readonly id="product_name" name="product_name " />
                                                    </div>
                                                    <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Code') }}</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm form-control-solid"
                                                            readonly id="product_code" name="product_code " />
                                                    </div>
                                                    <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Unit Name') }}</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm form-control-solid"
                                                            readonly id="sales_unit" name="sales_unit " />
                                                    </div>
                                                    <div class="form-group col-md-2 my-3 d-none">
                                                        <label for="order">{{ __('Purchase Price') }}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            id="purchase_price" name="purchase_price"
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                    </div>
                                                    <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Factory Cost') }}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            id="sales_price" name="sales_price"
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                    </div>
                                                    
                                                    <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Present Stock') }}</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm form-control-solid"
                                                            id="present_stock" name="present_stock" step="1"
                                                            min="0"
                                                            oninput="this.value = this.value.replace(/\D/g, '');"
                                                            readonly>
                                                    </div>
                                                    
                                                    
                                                    {{-- <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Amount') }}</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm form-control-solid"
                                                            id="quantityAmount" name="Amount" value=0 readonly />
                                                    </div> --}}

                                                    {{-- <div class="form-group col-md-2 my-3"> --}}
                                                        {{-- <label for="order"></label>
                                                        <input type="hidden" class="form-control form-control-sm"
                                                        id="remarks" name="remarks"> --}}
                                                    {{-- </div> --}}

                                                    <div class="form-group col-md-4 my-3">
                                                        {{-- <label for="order"></label>
                                                        <input type="hidden" class="form-control form-control-sm"
                                                        id="remarks" name="remarks"> --}}
                                                    </div>
                                                    <div class="form-group col-md-4 my-3">
                                                        <label for="order">{{ __('Remarks') }}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                        id="remarks" name="remarks">
                                                    </div>
                                                    
                                                    <div class="form-group col-md-2 my-3">
                                                        <label for="order">{{ __('Quantity') }}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            id="productQuantity" name="quantity"
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                                    </div>
                                                    
                                                    <div class="form-group col-md-2 my-3 text-end pt-6">
                                                        
                                                        <button type="button" id="addProduct"
                                                            class="btn btn-sm btn-primary px-5">{{ __('Add to Cart') }}</button>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- add to product --}}
                                <div class="col-md-12 card shadow my-5 px-5 mx-0">
                                    <div id="cart_product">
                                        <table id="product_add" class="table table-bordered mt-4">
                                            <tr class="text-center">
                                                <th>SL</th>
                                                <th>Product Name</th>
                                                <th>Factory Cost</th>
                                                <th>Unit</th>
                                                <th class="w-100px">Quantity</th>
                                                <th></th>
                                            </tr>
                                        </table>

                                        <table id="sumAmountShow" class="table table-bordered">

                                        </table>

                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end p-3">
                            <button type="submit" id="submitBtn" class="btn btn-sm btn-success px-4 py-2">
                                {{ __('Save') }}
                            </button>
                        </div>


                </div>
                </form>

                <!-- Existing Design Ends Here -->
            </div>
        </div>
    </div>


</x-default-layout>

<script type="text/javascript">
    var name = 'Perfume PLC';
    name += `\n Daily Production Report`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"f>rt<"bottom"lip>', // Removed 'B' from dom to disable buttons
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
        }
    };


    var table = $('#daily_production_report').DataTable(dataTableOptions);

    function CallBack(pdfdata) {
        let url;
        let startDate = $('#start_date').val();
        let endDate = $('#end_date').val();
        let warehouseId = $('#warehouseId').val() || 0;
        let productId = $('#productId').val() || 0;

        url =
            '{{ route('daily_production_list_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'productId' => ':productId', 'pdf' => ':pdf']) }}';
        url = url.replace(':startDate', startDate);
        url = url.replace(':endDate', endDate);
        url = url.replace(':productId', productId);
        url = url.replace(':pdf', pdfdata);

        console.log(url);

        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    console.log('data:', data);
                    let table = $('#daily_production_report').DataTable();
                    table.clear().draw();

                    if (data.length > 0) {
                        $('#jsdataerror').text('');

                        // let columnCount = table.columns().count();
                        // if (columnCount > 5) {
                        //     if (productId == 0) {
                        //         $('#daily_production_report thead th:last-child').hide();
                        //         table.column(5).visible(false);
                        //     } else {
                        //         $('#daily_production_report thead th:last-child').show();
                        //         table.column(5).visible(true);
                        //     }
                        // }
                        let Sl =1;
                        $.each(data, function(index, value) {
                            let d = data[index];
                            // let totalCount = data.length;  // Total records count
                            // let slNo = totalCount - index; // This will make SL No descending: 5, 4, 3, ...

                            // console.log(d.factory_cost)

                            let rowData = [
                                `<div class="text-center">${Sl}</div>`,
                                `<div class="text-center">${d.id}</div>`,
                                `<div class="text-center">${d.daily_production_no}</div>`,
                                `<div class="text-center">${d.production_date}</div>`,
                                `<div style="max-width: 400px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical;">${d.product_name}</div>`,
                                `<div class="text-center" width=100px>${d.unit_name}</div>`,
                                `<div class="text-end">${d.factory_cost ?? 0}</div>`,
								 `<div class="text-center">${d.latest_production_quantity - d.production_quantity}</div>`,
                                `<div class="text-center">${d.production_quantity}</div>`,
                                `<div class="text-center">${d.latest_production_quantity}</div>`,
                                 `<div class="text-end">${formatCurrency(d.production_quantity * d.factory_cost)}</div>`
                            ];

                            table.row.add(rowData).draw();
                            Sl++
                        });


                        table.buttons().enable();
                    } else {
                        $('#jsdataerror').text('No records found');
                        console.log('No records found');
                    }
                }
            });
        } else if (pdfdata == 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
        }
    }

    // CallBack("list");

    $('#searchBtn').on('click', function() {
        // let productId = $(this).val(); // Get selected product ID

        // let table = $('#daily_production_report').DataTable();

        // let columnCount = table.columns().count();
        // if (columnCount > 5) {
        //     if (productId == 0) {
        //         $('#daily_production_report thead th:last-child').hide();
        //         table.column(5).visible(false);
        //     } else {
        //         $('#daily_production_report thead th:last-child').show();
        //         table.column(5).visible(true);
        //     }
        // }

        CallBack("list");
    });

    $('#downloadPdf').on('click', function() {
        CallBack("pdfurl");
    });




    // $(document).ready(function() {


    //     // Hide or show Total column based on product selection
    //     $('#productId').change(function() {
    //         let productId = $(this).val(); // Get selected product ID

    //         let table = $('#daily_production_report').DataTable();

    //         if (productId == 0) {
    //             // Hide the Total column header and data column if productId is 0 (All Products)
    //             $('#daily_production_report thead th:last-child').hide(); // Hide header
    //             table.column(5).visible(false); // Hide data column
    //         } else {
    //             // Show the Total column header and data column if productId is not 0
    //             $('#daily_production_report thead th:last-child').show(); // Show header
    //             table.column(5).visible(true); // Show data column
    //         }

    //         // You can trigger the callback function again if needed to reload or update the data
    //         CallBack('list'); // For example, to reload the table data after product selection
    //     });



    // });

    document.addEventListener("DOMContentLoaded", function() {
        var productionForm = document.getElementById("productionForm");
        if (!productionForm) {
            console.error("The Production element is missing.");
            return;
        }

        productionForm.addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
            }
        });

        document.getElementById("submitBtn").addEventListener("click", function(event) {
            event.preventDefault();

            var productionDate = document.getElementById("production_date");
            var supplierSelect = document.getElementById("changeSupplier");
            var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
            // var givenAmount = parseFloat(document.getElementById("givenAmount")?.value) || 0;
            // var accountsName = document.getElementById("changeAccountsName");

            if (!productionDate || productionDate.value === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'No Production Date Selected',
                    text: 'Please select a production date before submitting the form.',
                });
            } else if (
                productInputs.length === 0 ||
                Array.from(productInputs).every(input => input.value === "")
            ) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Products Selected',
                    text: 'Please select at least one product before submitting the form.',
                });
            } else {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to submit the form?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, submit it!',
                    cancelButtonText: 'No, cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        productionForm.submit();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire(
                            'Cancelled',
                            'Your form submission has been cancelled.',
                            'error'
                        );
                    }
                });
            }
        });
    });

    // Function to fetch product details based on selected product ID
    function fetchProductDetails(productID) {
        let url = '{{ route('productDetails', ['id' => ':productID']) }}';
        url = url.replace(':productID', productID);
        console.log(url);
        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(data) {
                if (data) {

                    console.log(data);

                    $('#discount').val('');
                    $('#percentageInput').val('');
                    $('#percentageType').val('1');
                    $('#percentageInputContainer').addClass('d-none');
                    $('#discount').prop('readonly', false);

                    let product = data[0];
                    let present_stock = (product.product_stock_sum_stock_in_quantity - product
                        .product_stock_sum_stock_out_quantity).toFixed(2);

                    $('#product_name').val(product.product_name);
                    $('#product_code').val(product.product_code);
                    $('#sales_unit').val(product.unit.unit_name);
                    $('#purchase_price').val(product.purchase_price);
                    $('#sales_price').val(product.sales_price);
                    console.log(product.sales_price);
                    $('#present_stock').val(present_stock);
                    $('#productQuantity').val(product.pack_size);
                    onChangeCalculateTotalAmount()
                    // $('#quantityAmount').val(product.pack_size * product.sales_price);
                    // product focus
                    $('#productQuantity').focus();

                }
            },
            error: function() {
                console.error("Error fetching product details");
            }
        });
    }


    // Event handler for when the product selection changes
    $('#changeProduct').on('change', function() {
        let productID = $(this).val();
        console.log('productID', productID);
        if (productID) {
            fetchProductDetails(productID);
        }
    });


    // Event handler for changing the #productQuantity, #sales_price
    function onChangeCalculateTotalAmount() {
        let quantity = $('#productQuantity').val();
        let sales_price = $('#sales_price').val();

        if (quantity && sales_price) {
            let totalAmount = quantity * sales_price;
            totalAmount = (totalAmount).toFixed(3);
            // totalAmount = Math.round(totalAmount); // Round to nearest integer
            $('#quantityAmount').val(totalAmount);
        } else {
            $('#quantityAmount').val(0);
        }
    }

    $('#productQuantity, #sales_price').on('keyup', onChangeCalculateTotalAmount);

    // Event handler for changing the discount percentage type
    $('#percentageType').on('change', function() {
        $('#discount').val('');
        if ($(this).val() === '2') {
            $('#percentageInputContainer').removeClass('d-none');
            $('#discount').prop('readonly', true);
        } else {
            $('#percentageInputContainer').addClass('d-none');
            $('#discount').prop('readonly', false);
        }
    });

    // Event handler for updating discount based on percentage input
    $('#percentageInput').on('keyup', function() {
        let percentageValue = $(this).val();
        let totalAmount = parseFloat($('#quantityAmount').val());
        let discountAmount = (percentageValue / 100) * totalAmount;
        $('#discount').val(discountAmount.toFixed(2));
    });

    // Trigger the addProduct function on Enter key press for inputs
    $('input').on('keypress', function(event) {
        if (event.key === "Enter") {
            $('#addProduct').click();
        }
    });

    // -------------------------------- add to card start ---------------------------------------------------------

    let id = 1;
    // Add Product button click event
    $('#addProduct').on('click', function() {
        // Get values for validation
        var productionDate = $('#production_date').val();
        var supplier = $('#changeSupplier').val();
        var warehouseId = $('#warehouseId').val();
        var product_id = $('#changeProduct').val();
        var product_name = $('#product_name').val();
        var sales_unit = $('#sales_unit').val();
        var quantity = parseFloat($('#productQuantity').val());
        var sales_price = parseFloat($('#sales_price').val()) || 0;
        var purchase_price = parseFloat($('#purchase_price').val()) || 0;
        var discount = parseFloat($('#discount').val()) || 0;
        var quantityAmount = parseFloat($('#quantityAmount').val()) || 0;
        var totalAmount = parseFloat($('#netTotalAmount').val()) || 0;

        // Validation checks using SweetAlert
        if (!productionDate) {
            Swal.fire({
                icon: 'error',
                title: 'No Production Date Selected',
                text: 'Please select a damage date before adding a product.'
            });
        } else if (!product_id) {
            Swal.fire({
                icon: 'error',
                title: 'No Product Selected',
                text: 'Please select a product before adding it to the list.'
            });
        } else if (!quantity || quantity <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Quantity',
                text: 'Please enter a valid product quantity before adding.'
            });
        } else {
            // All fields are valid, proceed with adding the product logic
            let duplicate_found = false;
            let existingRow;

            // Check for duplicate rows
            $('#product_add tr').each(function() {
                if ($(this).find('input[name="table_product_id[]"]').val() === product_id) {
                    duplicate_found = true;
                    existingRow = $(this);
                    return false; // Break loop on finding a duplicate
                }
            });

            if (duplicate_found) {
                // Update the existing row
                let oldQuantity = parseFloat(existingRow.find('.table_quantity').val()) || 0;
                let newQuantity = oldQuantity + quantity;
                let oldDiscount = parseFloat(existingRow.find('.table_discount').val()) || 0;
                let newDiscount = oldDiscount + discount;
                let oldAmount = parseFloat(existingRow.find('.cart_amount').text()) || 0;
                let newAmount = oldAmount + (quantityAmount - discount);
                newAmount = Math.round(newAmount);

                // Update the row with the new data
                existingRow.find('.table_quantity').val(newQuantity).next().val(newQuantity);
                existingRow.find('.table_discount').val(newDiscount).next().val(newDiscount);
                existingRow.find('.table_cart_amount').val(newAmount).next().val(newAmount);
                existingRow.find('.quantity_text').text(newQuantity);
                existingRow.find('.discount_text').text(newDiscount);
                existingRow.find('.cart_amount').text(newAmount);

                // Update net total
                let netTotal = totalAmount - oldAmount + newAmount;
                $('#netTotalAmount').val(netTotal.toFixed(2));

            } else {
                // Add new product row if no duplicate
                let totalAmountSum = quantityAmount;
                let cartAmount = Math.round(totalAmountSum - discount);
                let finalAmount = (totalAmount + cartAmount).toFixed(2);

                $('#product_add').append(`
                <tr class="each_row" data-id="${id}">
                    <td class="text-center">${id} <input type="hidden" name="table_purchase_price[]" value="${purchase_price}"></td>
                    <td>${product_name}<input type="hidden" name="table_product_id[]" value="${product_id}"></td>
                    <td class="text-center">${sales_price} <input type="hidden" name="table_sales_price[]" value="${sales_price}"></td>
                    <td class="text-center">${sales_unit}</td>
                    <td class="text-end"><span class="quantity_text">${quantity}</span><input type="hidden" class="table_quantity" name="table_product_quantity[]" value="${quantity}"></td>
                    <td class="text-center"><button type="button" data-id="${id}" class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button></td>
                </tr>
            `);
                id++;
                $('#netTotalAmount').val(finalAmount);
            }

            // Clear input fields after adding product
            resetFields();

            // SweetAlert success notification
            // Swal.fire({
            //     icon: 'success',
            //     title: 'Product Added',
            //     text: 'The product has been added successfully!'
            // });
        }
    });

    // Function to reset the form fields after adding a product
    function resetFields() {
        $('#changeProduct').val('').select2('open'); // Re-open the select2 dropdown for product selection
        $('#product_name').val('');
        $('#sales_unit').val('');
        $('#sales_price').val('');
        $('#purchase_price').val('');
        $('#present_stock').val('');
        $('#productQuantity').val('');
        $('#quantityAmount').val('');
        $('#discount').val('');
        $('#percentageInput').val('');
        $('#percentageType').val('1');
        $('#percentageInputContainer').addClass('d-none');
        $('#discount').prop('readonly', false);
    }

    // Deleting product row logic
    $(document).on('click', '.add_product_delete', function() {
        let rowId = $(this).data('id');
        let row = $(`tr[data-id="${rowId}"]`);
        let cartAmount = parseFloat(row.find('.cart_amount').text()) || 0;
        let netTotal = parseFloat($('#netTotalAmount').val()) || 0;

        // Update net total after removing the row
        $('#netTotalAmount').val((netTotal - cartAmount).toFixed(2));

        // Remove the row from the table
        row.remove();
    });


    // Event handler for updating the cart amount on quantity change
    $('#cart_product').on('keyup', 'input[name="table_product_quantity[]"]', function(e) {
        let quantity = $(this).val();
        let sales_price = parseFloat($(this).closest('.each_row').find('input[name="table_product_price[]"]')
            .val()) || 0;
        let discount = parseFloat($(this).closest('.each_row').find('input[name="table_product_discount[]"]')
            .val()) || 0;

        let newAmount = ((quantity * sales_price) - discount).toFixed(2);
        let currentTotal = parseFloat($(this).closest('.each_row').find('.cart_amount').text()) || 0;

        // Subtract the previous total amount of this row
        let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
        netTotal += parseFloat(newAmount) - currentTotal;

        // Update the total amount
        $('#netTotalAmount').val(netTotal.toFixed(2));

        // Update the cart amount for this row
        $(this).closest('.each_row').find('.cart_amount').text(newAmount);
    });

    // -------------------------------- add to card end -----------------------------------------------------------

    // Event handler for changing the supplier and updating supplier details
    $('#changeSupplier').on('change', function() {
        let supplierID = $(this).val();
        if (supplierID) {
            $.ajax({
                url: 'supplierDetails/' + supplierID,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    if (data) {
                        $('.supplierInfo').removeClass('d-none');
                        $('#jsdataerror').text('');
                        $('#supplierAdd').text('Total Debit: ' + data.total_debits);
                        $('#supplierAdd2').text('Total Credit: ' + data.total_credits);
                        $('#supplierAdd3').text('Net Balance: ' + data.net_balance);
                        $('#supplierAdd4').text('Mobile: ' + data.account_mobile);
                        $('#supplierAdd5').text('Address: ' + data.account_address);
                    } else {
                        $('#jsdataerror').text('Not Found');
                    }
                },
                error: function() {
                    $('#jsdataerror').text('Error fetching data');
                }
            });
        } else {
            $('#jsdataerror').text('Not Found');
        }
    });

    // Event handler for updating the return amount based on the given amount
    $('#givenAmount').on('keyup', function() {
        let totalAmount = parseFloat($('#netTotalAmount').val()) || 0;
        let givenAmount = parseFloat($(this).val()) || 0;
        let returnAmount = givenAmount - totalAmount;
        $('#returnAmount').val(returnAmount.toFixed(2));
    });

    // Event handler for when the paymentType 
    $('.paymentType').on('click', function() {
        var paymentType = $(this).data('value');
        var acListData;
        let url;
        // Show the appropriate element based on the selected option
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020002);
        }
        // console.log(url);
        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(response) {
                acListData = response.acList;
                // console.log(acListData);
                // Populate options in changeAccountsName select
                $('#changeAccountsName').empty();

                $('#changeAccountsName').append(
                    '<option value="" selected>Select Account Name</option>');
                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $('#changeAccountsName').append(
                            `<option value="${id}">${accountName}</option>`);
                    });
                } else {
                    $('#jsdataerror').text('Account names not found or empty.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
                $('#jsdataerror').text('Error fetching account names.');
            }
        });

    })

    // Event handler for when the chequeType = Cheque BankInfo Show
    $('#chequeType').on('change', function() {
        let chequeType = $(this).val();
        if (chequeType == 'Cheque') {
            $('#bankInfo').removeClass('d-none'); // Correct way to remove the 'd-none' class
        } else {
            $('#bankInfo').addClass('d-none');
        }
    });
</script>
<script>
$(document).ready(function () {
    function fetchProductionData() {
        var productionDate = $('#production_date_today').val();

        if (productionDate) {
            $.ajax({
                url: "{{ route('daily_production_entry') }}",
                type: "GET",
                data: { productionDate: productionDate },
                success: function (response) {
                    $('#production_data_body').empty();

                    if (response.length > 0) {
                        let sNo=1;
                        $.each(response, function (index, production) {

                            var row = `
                                <tr>
                                    <td style="text-align: center">${sNo}</td>
                                    <td class="text-center">${production.id}</td>
                                    <td class="text-center">${production.daily_production_no}</td>
                                    <td class="text-center">${production.production_date}</td>
                                    <td style="max-width: 400px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical;">
                                        ${production.product_name}
                                    </td>
                                    <td class="text-center">${production.unit_name}</td>
                                    <td class="text-end">${production.factory_cost ?? 0}</td>
									 <td class="text-center">${production.latest_production_quantity-production.production_quantity}</td>
                                    <td class="text-center">${production.production_quantity}</td>
                                    <td class="text-center">${production.latest_production_quantity}</td>
                                    <td class="text-end">${formatCurrency(production.production_quantity*production.factory_cost)}</td>
                                </tr>
                            `;
                            $('#production_data_body').append(row);

                            sNo++
                        });

                    } else {
                        $('#production_data_body').append('<tr><td class="text-center" colspan="11">No data found for selected date.</td></tr>');
                    }
                },
                error: function (xhr) {
                    alert('Failed to fetch data. Error: ' + xhr.responseText);
                }
            });
        } else {
            alert('Please select a date.');
        }
    }

    fetchProductionData();

    $('#searchButton').click(fetchProductionData);
    $('#production_date_today').change(fetchProductionData);
});
$(document).ready(function () {
    // Initialize Select2 normally for elements outside modal
    $('#changeProduct').select2({
        placeholder: "Select Product",
        allowClear: true,
        width: '100%'
    });

    // Reinitialize Select2 inside modal when it opens
    $('#damageProductModal').on('shown.bs.modal', function () {
        $('#changeProduct').select2({
            dropdownParent: $('#damageProductModal'), // Attach dropdown to modal to prevent conflicts
            placeholder: "Select Product",
            allowClear: true,
            width: '100%'
        });
    });
});

</script>