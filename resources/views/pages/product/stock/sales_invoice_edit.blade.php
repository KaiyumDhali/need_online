<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }

        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>
    <div class="container-fluid">
        <!-- Page Heading -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row ">
            <!-- Product Add to card Content Row -->
            <div class="col-md-8">
                <div class="row">
                    {{-- select product --}}
                    <div class="col-md-12 card shadow">
                        <div class="card-header px-2 mx-0">
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <h1 class="h3 mb-0 text-gray-800">{{ __('Sales Update') }}</h1>
                            </div>
                        </div>
                        <div class="card-body py-3 px-2 mx-0">
                            <div class="col-md-12 pb-3">
                                <div class="row">
                                    <div class="form-group col-md-6 my-3">
                                        <label>{{ __('Select Warehouse') }}</label>
                                        <select id="warehouseId" class="form-select form-select-sm" name="warehouse_id"
                                            data-control="select2" data-hide-search="false">
                                            <option value="" disabled selected>Select Warehouse</option>
                                            @foreach ($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}"
                                                    @if ($stocks && isset($stocks[0]->warehouse_id) && $warehouse->id == $stocks[0]->warehouse_id) selected @endif>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6 my-3">
                                        <label>{{ __('Select Product') }}</label>
                                        <select id="changeProduct" class="form-select form-select-sm" name="product_id"
                                            data-control="select2" data-hide-search="false">
                                            <option value="" selected disabled>Select Product</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}">
                                                    {{ $product->product_name }}
                                                    (Code: {{ $product->product_code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4 my-3">
                                        <label for="order">{{ __('Product Name') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="product_name" name="product_name " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Code') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="product_code" name="product_code " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Unit Name') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="sales_unit" name="sales_unit " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Price (Per Unit)') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="sales_price" name="sales_price"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Present Stock') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="present_stock" name="present_stock" readonly />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Quantity') }}</label>
                                        <input type="text" class="form-control form-control-sm" id="productQuantity"
                                            name="quantity"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Amount') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="quantityAmount" name="Amount" value=0 readonly />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label class="">Discount Type</label>
                                        <select class="form-select form-select-sm" data-control="select2" name="type"
                                            id="percentageType">
                                            <option value="">--Select Type--</option>
                                            <option value="1" selected>Fixed</option>
                                            <option value="2">Percentage</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2 d-none my-3" id="percentageInputContainer">
                                        <label class=""><span class="">Percentage </span></label>
                                        <input type="text" class="form-control form-control-sm" name="percentage"
                                            id="percentageInput"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3" id="amountInputContainer">
                                        <label class=""><span>Discount </span> </label>
                                        <input type="text" class="form-control form-control-sm" id="discount"
                                            name="discount"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <button type="button" id="addProduct"
                                            class="btn btn-sm btn-primary px-5 mt-6">{{ __('Add to Cart') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form class="px-0" id="salesform" method="POST"
                        action="{{ route('sales_invoice_update', $invoiceNo) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        {{-- add to product --}}
                        <div class="col-12 card shadow my-5 px-5">
                            <div id="cart_product">
                                <table id="product_add" class="table table-bordered mt-4">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>WH.ID</th>
                                        <th>P.ID</th>
                                        <th>Product Name</th>
                                        <th>Unit</th>
                                        <th class="w-100px">Quantity</th>
                                        <th>sales Price</th>
                                        <th>Disc. Type</th>
                                        <th>Discount</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </table>
                            </div>
                        </div>
                </div>
            </div>
            {{-- @foreach ($collection as $item)
            @endforeach --}}
            <!--  sales Summary Content Row -->
            <div class="col-md-4">
                <div class="card shadow px-10 pb-8 ms-0 ms-md-5">
                    <div class="card-header my-3 mx-0 px-2">
                        <div class="d-sm-flex align-items-center justify-content-between">
                            <h1 class="h3 mb-0 text-gray-800">{{ __('Sales Summary') }}</h1>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="order">{{ __('Net Total Amount') }}</label>
                        <input type="number" class="form-control form-control-sm form-control-solid"
                            id="netTotalAmount" name="netTotalAmount" value=0 readonly />
                        <input type="hidden" class="form-control form-control-sm form-control-solid" id="created_at"
                            name="created_at" value="{{ $stocks[0]->created_at }}" />
                        <input type="hidden" class="form-control form-control-sm form-control-solid" id="voucher_no"
                            name="voucher_no" value="{{ $customerFinance->voucher_no }}" />
                        <input type="hidden" class="form-control form-control-sm form-control-solid"
                            id="delivery_challan_no" name="delivery_challan_no"
                            value="{{ $customerFinance->delivery_challan_no }}" />
                    </div>

                    <div class="form-group">
    <label for="invoiceDiscount">{{ __('Invoice Discount') }}</label>
    <div class="input-group input-group-sm">
    <input type="text"
    class="form-control form-control-sm"
    id="invoiceDiscount"
    name="invoice_discount"
    value="{{ $stocks[0]->inv_discount }}"
    onfocus="if(this.value=='0.00') this.value='';"
    onblur="if(this.value=='') { this.value='0'; calculateGrandTotal(); }"
    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^\.+/, '').replace(/(\..*?)\.+/g, '$1'); calculateGrandTotal();">
    <select id="invoiceDiscountType" class="form-select" style="max-width:80px;" onchange="calculateGrandTotal()">
        <option value="1" {{ $stocks[0]->inv_discount == $stocks[0]->invoice_discount_actual ? 'selected' : '' }}>Fixed</option>
        <option value="2" {{ $stocks[0]->inv_discount != $stocks[0]->invoice_discount_actual ? 'selected' : '' }}>%</option>
    </select>
    <span class="input-group-text" style="min-width:90px;">
        = <span id="invoiceDiscountActualDisplay" class="fw-bold text-danger ms-1">{{ $stocks[0]->invoice_discount_actual }}</span>
    </span>
</div>
    <input type="hidden" id="invoiceDiscountActual" name="invoice_discount_actual" value="0">
</div>

<div class="form-group">
    <label for="grandTotal">{{ __('Grand Total') }}</label>
    <input type="number" class="form-control form-control-sm form-control-solid"
        id="grandTotal" name="grand_total" value="0" readonly />
</div>
                    <div class="form-group">
                        <label for="order">{{ __('Sales Date') }}</label>
                        <input type="date" class="form-control form-control-sm form-control-solid"
                            id="voucher_date" name="voucher_date" value="{{ $customerFinance->voucher_date }}" />
                    </div>
                    <div class="card-body px-0 pt-0 pb-2 d-flex align-items-center">
                        <div class="flex-grow-1 pt-2">
                            <label>{{ __('Select Customer') }}</label>
                            <select id="changeCustomer" class="form-control form-control-sm" name="customer_id"
                                data-control="select2" data-placeholder="Select Customer" required>
                                <option></option>
                                @foreach ($customerAccounts as $customerAccount)
                                    <option value="{{ $customerAccount->id }}"
                                        @if ($customerAccount->id == $stocks[0]->customer_id) selected @endif>
                                        {{ $customerAccount->account_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                            data-bs-toggle="modal" data-bs-target="#add_customer_modal">
                            Add
                        </a>
                    </div>
                    <div class="card p-5 mb-4 d-none" id="customerInfo">
                        <label for="" id="customerAdd4"></label>
                        <label for="" id="customerAdd5"></label>
                        <label for="" id="customerAdd"></label>
                        <label for="" id="customerAdd2"></label>
                        <label for="" id="customerAdd3"></label>
                    </div>
                    <div class="form-group">
                        <label>{{ __('From Account') }}</label>
                        <select id="changeAccountsName" class="form-control form-control-sm" name="receive_account"
                            data-control="select2" data-placeholder="Select Received Account">
                            <option></option>
                            @foreach ($toAccounts as $toAccount)
                                <option value="{{ $toAccount->id }}"
                                    @if ($customerPayment && $customerPayment->to_acc_name && $toAccount->account_name == $customerPayment->to_acc_name) selected @endif>
                                    {{ $toAccount->account_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="givenAmount">{{ __('Received Amount') }}</label>
                        <input type="text" class="form-control form-control-sm" id="givenAmount"
                            name="givenAmount" value="{{ $customerPayment->amount ?? 0 }}"
                            onfocus="if(this.value=='0') this.value='';"
                            onblur="if(this.value=='') this.value='0';"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                    </div>
                    <div class="form-group">
                        <label for="returnAmount"><span id="dueOrReturn"></span> Amount</label>
                        <input type="number" class="form-control form-control-sm form-control-solid"
                            id="returnAmount" name="returnAmount" value="0" readonly />
                    </div>
                    <div class="form-group">
                        <label for="remarks">{{ __('Remarks') }}</label>
                        <input type="text" class="form-control form-control-sm" id="remarks" name="remarks"
                            value="{{ $stocks[0]->remarks }}" />
                    </div>
                    <button type="submit" id="submitBtn"
                        class="btn btn-sm btn-success px-5 mt-5">{{ __('Sales update') }}</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    {{-- add new customer modal --}}
    <div class="modal fade" id="add_customer_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Customer</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                    <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('customers.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Type</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="customer_type" required>
                                            <option value="">Select Customer Type</option>
                                            @foreach ($customerTypes as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Name</label>
                                        <input type="text" name="customer_name"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Name"
                                            value="" required>
                                        <input type="text" class="form-control form-control-sm" name="sumite_type"
                                            value="1" hidden>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Cell Number</label>
                                        <input type="text" name="customer_mobile"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Mobile"
                                            value="" required>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> E-mail </label>
                                        <input type="text" name="customer_email"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Email"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Customer Address</label>
                                        <input type="text" name="customer_address"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Status</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="status">
                                            <option value="">--Select Status--</option>
                                            <option value="1" selected>Active</option>
                                            <option value="0">Disable</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center pt-5">
                            <button class="btn btn-sm btn-success me-5" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                <span class="indicator-label">Submit</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
    </div>
    <!--end::Unit Modal - Create App-->
</x-default-layout>
<script type="text/javascript">
    var getData = @json($stocks);
console.log('getData', getData);
let id = 1;

// NEW: প্রতিটা product_id এর জন্য এই invoice-এ originally কত quantity ছিল, তার ম্যাপ
var originalInvoiceQty = {};
getData.forEach(function(p) {
    var pid = String(p.product_id);
    originalInvoiceQty[pid] = (originalInvoiceQty[pid] || 0) + parseFloat(p.stock_out_quantity || 0);
});

var currentEffectiveMaxStock = 0;  // dropdown থেকে product select করলে effective max এখানে রাখা হবে
var currentPurchasePrice = 0;      // NEW: dropdown থেকে product select করলে purchase price এখানে রাখা হবে

function sanitizeDecimal(input) {
    var v = input.value;
    v = v.replace(/[^0-9.]/g, '');
    v = v.replace(/^\.+/, '');
    var parts = v.split('.');
    if (parts.length > 2) {
        v = parts[0] + '.' + parts.slice(1).join('');
    }
    input.value = v;
}
    document.getElementById("salesform").addEventListener("keydown", function(event) {
        // Check if the pressed key is Enter
        if (event.key === "Enter") {
            // Prevent default form submission
            event.preventDefault();
        }
    });
    document.getElementById("submitBtn").addEventListener("click", function(event) {
        event.preventDefault(); // Stop the form from submitting immediately
        // Get the elements for validation
        var voucherDate = document.getElementById("voucher_date");
        var customerSelect = document.getElementById("changeCustomer");
        var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
        var givenAmount = parseFloat(document.getElementById("givenAmount").value) || 0;
        var accountsName = document.getElementById("changeAccountsName");
        var grandTotal = parseFloat(document.getElementById("grandTotal").value) || 0;
        // 1st check: Voucher Date

        var customerId = customerSelect.value;
        if (voucherDate.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Voucher Date Selected',
                text: 'Please select a voucher date before submitting the form.'
            });
        }
        // 2nd check: Customer
        else if (customerSelect.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Customer Selected',
                text: 'Please select a customer before submitting the form.'
            });
        }
         
        // 3rd check: Product selection (ensure at least one product is selected)
        else if (productInputs.length === 0 || Array.from(productInputs).every(input => input.value === "")) {
            Swal.fire({
                icon: 'error',
                title: 'No Products Selected',
                text: 'Please select at least one product before submitting the form.'
            });
        }
        // 4th check: Given Amount > 0
        else if (givenAmount > 0 && accountsName.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Account Selected',
                text: 'Please select an account name before submitting the form.'
            });
        }
        else if (
            customerId == 4 &&
            givenAmount < grandTotal
        ) {
            Swal.fire({
                icon: 'error',
                title: 'Full Payment Required',
                text: 'This customer requires full payment. Given amount cannot be less than Grand Total.'
            });
        }
        else {
            // All checks passed: Show SweetAlert2 confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to submit the form?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'No, cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If Yes is clicked, submit the form
                    document.getElementById("salesform").submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // If No is clicked, do nothing
                    Swal.fire(
                        'Cancelled',
                        'Your form submission has been cancelled.',
                        'error'
                    );
                }
            });
        }
    });
    $('#changeProduct').on('change', function() {
    var productID = $(this).val();
    var url = '{{ route('productDetails', ':productID') }}';
    url = url.replace(':productID', productID);
    if (productID) {
        $.ajax({
            url: url,
            type: "GET",
            data: { "_token": "{{ csrf_token() }}" },
            dataType: "json",
            success: function(data) {
                if (data) {
                    $('#quantityAmount').val('');
                    $('#productQuantity').val('');
                    $('#discount').val('');
                    $.each(data, function(key, value) {
                        var product_name = value.product_name;
                        var product_code = value.product_code;
                        var unit = value.unit.unit_name;
                        var price = value.sales_price;

                        // NEW: purchase price ধরে রাখা — field name backend response অনুযায়ী confirm করে নিন
                        currentPurchasePrice = parseFloat(value.purchase_price) || 0;

                        // CHANGED: আগের bug fix করা হলো (আগে দুইটাই stock_out ছিল)
                        var sum_stock_in  = value.product_stock_sum_stock_in_quantity  || 0;
                        var sum_stock_out = value.product_stock_sum_stock_out_quantity || 0;
                        var present_stock = sum_stock_in - sum_stock_out;

                        // এই product এই invoice এ আগে থেকেই থাকলে সেটা যোগ করে real ceiling বের করা
                        var origQty = originalInvoiceQty[String(productID)] || 0;
                        currentEffectiveMaxStock = present_stock + origQty;

                        $('#product_name').val(product_name);
                        $('#product_code').val(product_code);
                        $('#sales_unit').val(unit);
                        $('#sales_price').val(price);
                        $('#present_stock').val(present_stock.toFixed(2)); // যা দেখাবে সেটা physical current stock
                        $('#productQuantity').focus();
                    });
                } else {}
            }
        });
    } else {}
});
    // Event handler for changing the #productQuantity, #sales_price
    function onChangeCalculateTotalAmount() {
        let quantity = $('#productQuantity').val();
        let sales_price = $('#sales_price').val();
        if (quantity && sales_price) {
            let totalAmount = quantity * sales_price;
            totalAmount = (totalAmount).toFixed(3);
            $('#quantityAmount').val(totalAmount);
        } else {
            $('#quantityAmount').val(0);
        }
    }
    $('#productQuantity, #sales_price').on('keyup', onChangeCalculateTotalAmount);
    $('#percentageType').on('change', function() {
        if ($(this).val() === '2') {
            $('#percentageInputContainer').removeClass('d-none');
            $('#discount').prop('readonly', true);
        } else {
            $('#percentageInputContainer').addClass('d-none');
            $('#discount').prop('readonly', false);
        }
    });
    $('#percentageInput').on('keyup', function() {
        const percentageValue = $(this).val();
        var quantityAmount = $('#quantityAmount').val();
        const totalAmount = parseFloat(quantityAmount);
        const discountAmount = (percentageValue / 100) * totalAmount;
        $('#discount').val(discountAmount.toFixed(2));
    });
    // Trigger the addProduct function on Enter key press
    $('input').on('keypress', function(event) {
        if (event.key === "Enter") {
            $('#addProduct').click();
        }
    });

    function addProductRow(product) {
    let grossAmount = product.quantity * product.sales_price;
    let cartAmount = Math.round(grossAmount - product.discount);
    let sumAmount = parseFloat(cartAmount) + parseFloat($('#netTotalAmount').val());
    $('#netTotalAmount').val(sumAmount.toFixed(2));
    calculateGrandTotal();

    var row = `<tr class="each_row" data-id="${id}">
        <td class="text-center">${id}
            <input type="hidden" name="table_purchase_price[]" value="${product.purchase_price || 0}">
        </td>
        <td class="text-center">${product.warehouse_id}
            <input type="hidden" name="table_warehouse_id[]" value="${product.warehouse_id}">
        </td>
        <td class="text-center">${product.product_id}</td>
        <td>${product.product_name}
            <input type="hidden" name="table_product_id[]" value="${product.product_id}">
            <input type="hidden" class="table_max_stock" value="${product.max_stock ?? 999999}">
        </td>
        <td class="text-center">${product.sales_unit}</td>
        <td class="text-end">
            <input type="text" class="table_quantity form-control form-control-sm text-end"
                name="table_product_quantity[]"
                oninput="sanitizeDecimal(this);"
                onchange="if(this.value===''||this.value==='.'||this.value==='0.'){this.value='';} recalcRow(this);"
                onkeyup="recalcRow(this);"
                value="${product.quantity}">
        </td>
        <td class="text-end">${product.sales_price}
            <input type="hidden" class="table_price" name="table_product_price[]" value="${product.sales_price}">
        </td>
        <td class="text-center" style="min-width:90px;">
            <select class="form-select form-select-sm table_discount_type" name="table_discount_type[]"
                onchange="recalcRow(this.closest('tr').querySelector('.table_quantity'))">
                <option value="1">Fixed</option>
                <option value="2">%</option>
            </select>
        </td>
        <td class="text-end" style="min-width:90px;">
            <input type="text" class="form-control form-control-sm text-end table_discount_input"
                name="table_product_discount_input[]"
                value="${product.discount}"
                onfocus="if(this.value=='0') this.value='';"
                onblur="if(this.value=='') this.value='0';"
                oninput="sanitizeDecimal(this); recalcRow(this.closest('tr').querySelector('.table_quantity'));">
            <input type="hidden" class="table_discount" name="table_product_discount[]" value="${product.discount}">
        </td>
        <td id="cart${id}" class="text-end">
            <span class="cart_amount">${cartAmount}</span>
            <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="${cartAmount}">
        </td>
        <td class="text-center">
            <button type="button" data-id="${id}"
                class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button>
        </td>
    </tr>`;

    $('#product_add').append(row);
    ++id;
}
   $('#addProduct').on('click', function() {
    let product_name = $('#changeProduct option:selected').text();
    let product_id = $('#changeProduct option:selected').val();
    let warehouse_id = $('#warehouseId option:selected').val();
    let sales_unit = $('#sales_unit').val();
    let quantity = parseFloat($('#productQuantity').val()) || 0;
    let sales_price = parseFloat($('#sales_price').val()) || 0;
    let discount = parseFloat($('#discount').val()) || 0;
    let quantity_amount = parseFloat($('#quantityAmount').val()) || 0;
    let effectiveMaxStock = currentEffectiveMaxStock;
    let purchase_price = currentPurchasePrice || 0;   // NEW

    if (!warehouse_id) {
        Swal.fire({ icon: 'error', title: 'No Warehouse Selected', text: 'Please select a warehouse.' });
        return;
    }
    if (!product_id || product_id <= 0) {
        Swal.fire({ icon: 'error', title: 'No Product Selected', text: 'Please select a product.' });
        return;
    }
    if (!sales_price || sales_price <= 0) {
        Swal.fire({ icon: 'error', title: 'Invalid Sales Price.', text: 'Please enter a valid sales price.' });
        return;
    }
    if (effectiveMaxStock <= 0) {
        Swal.fire({ icon: 'error', title: 'Out of Stock', text: `${product_name} is out of stock.` });
        return;
    }
    if (quantity <= 0) {
        Swal.fire({ icon: 'error', title: 'Invalid Quantity.', text: 'Please input a quantity number.' });
        return;
    }
    if (quantity > effectiveMaxStock) {
        Swal.fire({ icon: 'error', title: 'Insufficient Stock', text: `Maximum allowed quantity is ${effectiveMaxStock}.` });
        return;
    }

    let duplicate_found = false;
    let existingRow;
    $('#product_add tr').each(function() {
        if ($(this).find('input[name="table_product_id[]"]').val() === product_id) {
            duplicate_found = true;
            existingRow = $(this);
            return false;
        }
    });

    if (duplicate_found) {
        let oldQty = parseFloat(existingRow.find('.table_quantity').val()) || 0;
        let rowMaxStock = parseFloat(existingRow.find('.table_max_stock').val()) || effectiveMaxStock;
        let newQty = oldQty + quantity;

        if (newQty > rowMaxStock) {
            Swal.fire({ icon: 'error', title: 'Insufficient Stock', text: `Already added ${oldQty}. Maximum allowed total is ${rowMaxStock}.` });
            return;
        }

        existingRow.find('.table_quantity').val(newQty);
        recalcRow(existingRow.find('.table_quantity')[0]);
    } else {
        addProductRow({
            product_name, product_id, warehouse_id,
            sales_unit, quantity, sales_price, discount,
            quantity_amount,
            max_stock: effectiveMaxStock,
            purchase_price: purchase_price          // NEW
        });
    }

    // reset
    $('#changeProduct').val('').trigger('change');
    $('#product_name, #sales_unit, #sales_price, #present_stock').val('');
    $('#productQuantity, #quantityAmount, #discount, #percentageInput').val('');
    $('#percentageType').val('1');
    $('#percentageInputContainer').addClass('d-none');
    $('#discount').prop('readonly', false);
    currentEffectiveMaxStock = 0;
    currentPurchasePrice = 0;   // NEW: রিসেট
});

$(document).on('click', '.add_product_delete', function() {
    let rowId = $(this).data('id');
    let row = $(`tr[data-id="${rowId}"]`);
    let cartAmount = parseFloat(row.find('.cart_amount').text()) || 0;
    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    $('#netTotalAmount').val((netTotal - cartAmount).toFixed(2));
    calculateGrandTotal();
    row.remove();
});

    function loadProductsFromData() {
    let totalAmount = 0;
    let index = 0;

    function processNext() {
        if (index >= getData.length) {
            $('#netTotalAmount').val(totalAmount.toFixed(2));
            calculateGrandTotal();
            return;
        }
        let product = getData[index];
        index++;

        let pid = product.product_id;
        let url = '{{ route('productDetails', ':productID') }}'.replace(':productID', pid);

        $.ajax({
            url: url,
            type: "GET",
            data: { "_token": "{{ csrf_token() }}" },
            dataType: "json",
            success: function(response) {
                let value = Array.isArray(response) ? response[0] : response;
                let sum_stock_in  = (value && value.product_stock_sum_stock_in_quantity)  || 0;
                let sum_stock_out = (value && value.product_stock_sum_stock_out_quantity) || 0;
                let present_stock = sum_stock_in - sum_stock_out;

                let origQty = originalInvoiceQty[String(pid)] || 0;
                let effectiveMax = present_stock + origQty;

                // NEW: purchase price - প্রথমে product.purchase_price (getData থেকে) দেখুন, না থাকলে ajax response থেকে fallback
                let purchasePrice = parseFloat(product.purchase_price) || parseFloat(value && value.purchase_price) || 0;

                addRowAndContinue(product, effectiveMax, purchasePrice);
            },
            error: function() {
                // API fail করলে কোনো cap ছাড়াই row বসিয়ে দিন (safety fallback), তবু getData-এর purchase_price ব্যবহার করুন
                let purchasePrice = parseFloat(product.purchase_price) || 0;
                addRowAndContinue(product, 999999, purchasePrice);
            }
        });
    }

    function addRowAndContinue(product, maxStock, purchasePrice) {
        const stock_out_total_amount = parseFloat(product.stock_out_total_amount) || 0;
        const discount = parseFloat(product.stock_out_discount) || 0;
        const calculatedAmount = stock_out_total_amount + discount;

        addProductRow({
            product_id: product.product_id || 0,
            warehouse_id: product.warehouse_id || 0,
            product_name: product.product?.product_name || 'Unknown Product',
            sales_unit: product.unit?.unit_name || 'N/A',
            quantity: product.stock_out_quantity || 0,
            sales_price: product.stock_out_unit_price || 0,
            discount: discount,
            quantity_amount: calculatedAmount,
            max_stock: maxStock,
            purchase_price: purchasePrice   // NEW
        });

        totalAmount += calculatedAmount - discount;
        processNext();
    }

    processNext();
}

    // Call function on page load
    loadProductsFromData();

    $('#product_add').on('click', function(e) {
        let totalAmount = parseFloat($('#netTotalAmount').val()) || 0;
        let cartAmount = 0;
        if (e.target.matches('.add_product_delete')) {
            const {
                id
            } = e.target.dataset;
            const selector = `tr[data-id="${id}"]`;
            const cartAmountElement = $('#cart' + id);
            cartAmount = parseFloat(cartAmountElement.text()) || 0;
            // Update totalAmount by subtracting cartAmount
            totalAmount -= cartAmount;
            // Remove the row
            $(selector).remove();
        }
        // Update the netTotalAmount input
        $('#netTotalAmount').val(totalAmount.toFixed(2));
    });
    // Event handler for changing the customer and updating customer details
    $('#changeCustomer').on('change', function() {
        var acName = $(this).val();
        if (acName) {
            var url = '{{ route('productCustomerDetails', ['id' => ':ac_name']) }}'.replace(':ac_name',
                acName);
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
                        $('#jsdataerror').text('');
                        $('#customerAdd').text('Total Debit: ' + data.total_debits);
                        $('#customerAdd2').text('Total Credit: ' + data.total_credits);
                        $('#customerAdd3').text('Net Balance: ' + data.net_balance);
                        $('#customerAdd4').text('Mobile: ' + data.account_mobile);
                        $('#customerAdd5').text('Address: ' + data.account_address);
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
    $('#givenAmount').on('keyup', function() {
        var quantity = $('#givenAmount').val();
        var netTotalAmount = $('#netTotalAmount').val();
        var givenAmount = $('#givenAmount').val();
        let returnAmount = (netTotalAmount - givenAmount).toFixed(2);
        if (returnAmount >= 0) {
            $('#dueOrReturn').text('Due');
        } else {
            $('#dueOrReturn').text('Return');
        }
        $('#returnAmount').val(returnAmount);
    });
    // sales success after pdf open 
    var sessionInvoice = {!! json_encode(session('invoice')) !!};
    var sessionDeliveryChallan = {!! json_encode(session('delivery_challan')) !!};
    if (sessionInvoice) {
        window.open("{{ route('sales_invoice_details_pdf', '') }}/" + sessionInvoice, '_blank');
    }
    if (sessionDeliveryChallan) {
        window.open("{{ route('sales_challan_details_pdf', '') }}/" + sessionDeliveryChallan, '_blank');
    }

   function recalcRow(qtyInput) {
    let $row = $(qtyInput).closest('.each_row');
    let quantity   = parseFloat($row.find('.table_quantity').val()) || 0;
    let maxStock   = parseFloat($row.find('.table_max_stock').val()) || 999999;
    let salesPrice = parseFloat($row.find('.table_price').val()) || 0;
    let discType   = $row.find('.table_discount_type').val();
    let discInput  = parseFloat($row.find('.table_discount_input').val()) || 0;

    if (quantity > maxStock) {
        Swal.fire({
            icon: 'warning',
            title: 'Insufficient Stock',
            text: `Maximum allowed quantity is ${maxStock}. Quantity adjusted.`,
            timer: 2000,
            showConfirmButton: false
        });
        quantity = maxStock;
        $row.find('.table_quantity').val(maxStock);
    }

    let grossAmount = quantity * salesPrice;
    let discountAmt = discType === '2' ? (discInput / 100) * grossAmount : discInput;

    $row.find('.table_discount').val(discountAmt.toFixed(2));

    let newAmount = Math.max(0, Math.round(grossAmount - discountAmt));
    let oldAmount = parseFloat($row.find('.cart_amount').text()) || 0;

    $row.find('.cart_amount').text(newAmount);
    $row.find('.table_cart_amount').val(newAmount);

    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    $('#netTotalAmount').val((netTotal - oldAmount + newAmount).toFixed(2));
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    let invoiceDiscountInput = parseFloat($('#invoiceDiscount').val()) || 0;
    let invoiceDiscountType  = $('#invoiceDiscountType').val() || '1';

    let invoiceDiscount = invoiceDiscountType === '2'
        ? (invoiceDiscountInput / 100) * netTotal
        : invoiceDiscountInput;

    $('#invoiceDiscountActual').val(invoiceDiscount.toFixed(2));
    $('#invoiceDiscountActualDisplay').text(invoiceDiscount.toFixed(2));

    let grandTotal = Math.max(0, netTotal - invoiceDiscount);
    $('#grandTotal').val(grandTotal.toFixed(2));

    let givenAmount  = parseFloat($('#givenAmount').val()) || 0;
    let returnAmount = givenAmount - grandTotal;
    $('#returnAmount').val(returnAmount.toFixed(2));
    $('#dueOrReturn').text(returnAmount >= 0 ? 'Return' : 'Due');
}

$('#invoiceDiscount, #givenAmount').on('keyup change', function() {
    calculateGrandTotal();
});

</script>