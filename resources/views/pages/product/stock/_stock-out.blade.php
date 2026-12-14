<x-default-layout>
   <style>
    :root {
        --pos-primary: #3b7ddd;
        --pos-primary-dark: #2c63b8;
        --pos-success: #1bc5bd;
        --pos-danger: #f1416c;
        --pos-bg: #f5f8fa;
        --pos-border: #e4e6ef;
        --pos-text: #181c32;
        --pos-text-muted: #7e8299;
        --pos-radius: 10px;
    }

    body { background: var(--pos-bg); }

    .pos-page { padding-top: 10px; }

    /* ---------- General Card ---------- */
    .pos-card {
        background: #fff;
        border: 1px solid var(--pos-border);
        border-radius: var(--pos-radius);
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        margin-bottom: 16px;
        overflow: hidden;
    }

    .pos-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px 13px;
        background: #fafbfc;
        border-bottom: 1px solid var(--pos-border);
        font-size: 14px;
        font-weight: 700;
        color: var(--pos-text);
    }

    .pos-card-header i { color: var(--pos-primary); font-size: 15px; }

    .pos-card-body { padding: 13px; }

    /* ---------- Labels & Inputs ---------- */
    label {
        font-size: 12px !important;
        font-weight: 600 !important;
        color: var(--pos-text-muted) !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 4px !important;
    }

    .form-control, .form-select {
        font-size: 14px !important;
        padding: 7px 11px !important;
        min-height: 38px;
        border-radius: 8px !important;
        border: 1.5px solid var(--pos-border) !important;
        transition: all .15s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--pos-primary) !important;
        box-shadow: 0 0 0 3px rgba(59,125,221,0.15) !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        border-radius: 8px !important;
        border: 1.5px solid var(--pos-border) !important;
    }
    .select2-selection__rendered { line-height: 36px !important; font-size: 14px !important; }
    .select2-selection__arrow { height: 36px !important; }
    .select2-dropdown { font-size: 14px !important; }
    .select2-results__option { padding: 7px 11px !important; font-size: 14px !important; }

    /* ---------- POS Scan: THE star of the page ---------- */
    .pos-scan-wrapper {
        position: relative;
    }
    .pos-scan-wrapper i.pos-scan-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: var(--pos-primary);
        pointer-events: none;
    }
    #change_product_2 {
        font-size: 17px !important;
        font-weight: 700;
        padding: 11px 11px 11px 40px !important;
        min-height: 45px;
        border: 2px solid var(--pos-primary) !important;
        border-radius: 10px !important;
        background: #fff !important;
        letter-spacing: 0.5px;
    }
    #change_product_2:focus {
        box-shadow: 0 0 0 4px rgba(59,125,221,0.18) !important;
    }
    #change_product_2::placeholder { color: #b7c1d1; font-weight: 500; }

    /* ---------- Top bar (date / warehouse / scan) ---------- */
    .pos-topbar .pos-card-body { padding: 15px 17px; }

    /* ---------- Manual entry section badges (readonly info) ---------- */
    .pos-info-pill {
        background: #f0f4f9;
        border: 1px solid var(--pos-border);
        border-radius: 8px;
        padding: 9px 11px;
        font-size: 14px;
        color: var(--pos-text);
        min-height: 40px;
        display: flex;
        align-items: center;
    }

    /* ---------- Add to Cart button ---------- */
    #addProduct {
        font-size: 14px;
        font-weight: 700;
        padding: 9px 22px;
        min-height: 40px;
        border-radius: 8px;
        white-space: nowrap;
    }

    /* ---------- Cart table ---------- */
    .pos-cart-body { padding: 0; }
    #product_add {
        margin: 0 !important;
        font-size: 13px;
    }
    #product_add th {
        background: #f8f9fb;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--pos-text-muted);
        border-bottom: 2px solid var(--pos-border) !important;
        padding: 9px 7px !important;
    }
    #product_add td {
        padding: 10px 9px !important;
        vertical-align: middle !important;
        font-size: 13px;
    }
    #product_add tr.each_row:hover { background: #f5faff; }
    .add_product_delete {
        border-radius: 6px !important;
        font-weight: 700;
        font-size: 12.5px;
    }

    /* ---------- Right sidebar (Sales Summary) ---------- */
    .pos-summary {
        position: sticky;
        top: 15px;
    }
    .pos-summary .pos-card-header {
        background: var(--pos-primary);
        color: #fff;
    }
    .pos-summary .pos-card-header i { color: #fff; }

    /* Payment method pills */
    .nav-pills-custom .nav-link {
        border-radius: 10px !important;
        border: 1.5px solid var(--pos-border) !important;
    }
    .nav-pills-custom .nav-link.active {
        border-color: var(--pos-primary) !important;
        background: rgba(59,125,221,0.08) !important;
    }
    .nav-pills-custom .nav-link.active .nav-text { color: var(--pos-primary) !important; }
    .nav-pills-custom .nav-text { font-size: 12.5px !important; }

    /* Totals block */
    .pos-totals .form-group { margin-bottom: 9px; }
    .pos-totals label { margin-bottom: 3px !important; }

    #netTotalAmount, #grandTotal, #returnAmount {
        font-weight: 700 !important;
        font-size: 15px !important;
    }

    /* Grand Total - balanced size */
    .pos-grandtotal-box {
        background: #eef6ff;
        border: 1.5px solid var(--pos-primary);
        border-radius: 9px;
        padding: 9px 13px;
        margin-bottom: 9px;
    }
    .pos-grandtotal-box label {
        color: var(--pos-primary) !important;
        font-size: 12px !important;
    }
    #grandTotal {
        font-size: 21px !important;
        color: var(--pos-primary-dark) !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
    }

    /* Due/Return - balanced size */
    .pos-due-box {
        border-radius: 9px;
        padding: 9px 13px;
        margin-bottom: 11px;
        border: 1.5px solid var(--pos-danger);
        background: #fff5f8;
    }
    .pos-due-box label {
        color: var(--pos-danger) !important;
        font-size: 12px !important;
    }
    #returnAmount {
        font-size: 19px !important;
        color: var(--pos-danger) !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
    }

    /* Submit button */
    #submitBtn {
        width: 100%;
        font-size: 16px;
        font-weight: 700;
        padding: 13px;
        min-height: 49px;
        border-radius: 10px;
        letter-spacing: 0.4px;
        margin-top: 6px !important;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .pos-summary { position: static; }
    }
</style>
   <div class="pos-page container-fluid">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="px-0" id="salesform" method="POST" action="{{ route('sales.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">

            <!-- LEFT COLUMN -->
            <div class="col-lg-8">

                <!-- TOP BAR: Date + Warehouse + POS Scan (star of the page) -->
                <div class="pos-card pos-topbar">
                    <div class="pos-card-header"><i class="fa-solid fa-bolt"></i> {{ __('Quick Sale') }}</div>
                    <div class="pos-card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="required">{{ __('Sales Date') }}</label>
                                <input type="date" class="form-control" id="voucher_date" name="voucher_date"
                                    value="<?= date('Y-m-d') ?>" required />
                            </div>
                            <div class="col-md-4">
                                <label>{{ __('Select Warehouse') }}</label>
                                <select id="warehouseId" class="form-select" name="warehouse_id"
                                    data-control="select2" data-hide-search="false">
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}"
                                            {{ $warehouse->id == old('warehouse_id') ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label>{{ __('Scan / Enter Product Code') }}</label>
                                <div class="pos-scan-wrapper">
                                    <i class="fa-solid fa-barcode pos-scan-icon"></i>
                                    <input type="text" class="form-control" id="change_product_2"
                                        name="product_code_scan" value="" placeholder="Scan barcode or type code...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MANUAL PRODUCT ENTRY (secondary) -->
                <div class="pos-card">
                    <div class="pos-card-header"><i class="fa-solid fa-box"></i> {{ __('Add Product Manually') }}</div>
                    <div class="pos-card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label>{{ __('Select Product') }}</label>
                                 <select id="changeProduct" class="form-select" name="product_id" data-hide-search="false">
                                    <option value="">Select Product</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label>{{ __('Product Name') }}</label>
                                <input type="text" class="form-control form-control-solid" id="product_name"
                                    name="product_name" value="" />
                            </div>
                            <div class="col-md-2">
                                <label>{{ __('Code') }}</label>
                                <input type="text" class="form-control form-control-solid" readonly
                                    id="product_code" name="product_code" />
                            </div>
                            <div class="col-md-2">
                                <label>{{ __('Unit') }}</label>
                                <input type="text" class="form-control form-control-solid" readonly
                                    id="sales_unit" name="sales_unit" />
                            </div>
                            <div class="col-md-2">
                                <label>{{ __('Price/Unit') }}</label>
                                <input type="text" class="form-control form-control-solid" id="sales_price"
                                    name="sales_price"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                <input type="hidden" id="purchase_price" name="purchase_price"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                            <div class="col-md-3">
                                <label>{{ __('Present Stock') }}</label>
                                <input type="text" class="form-control form-control-solid" id="present_stock"
                                    name="present_stock" step="1" min="0"
                                    oninput="this.value = this.value.replace(/\D/g, '');" readonly>
                                <input type="number" class="d-none" id="product_id_2" name="product_id_2" value="" />
                            </div>
                        </div>

                        <div class="row g-3 mt-1 align-items-end">
                            <div class="col-md-2">
                                <label>{{ __('Quantity') }}</label>
                                <input type="text" class="form-control" id="productQuantity1" name="quantity"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                            <div class="col-md-2">
                                <label>{{ __('Amount') }}</label>
                                <input type="text" class="form-control form-control-solid" id="quantityAmount"
                                    name="Amount" value=0 readonly />
                            </div>
                            <div class="col-md-2">
                                <label>{{ __('Disc. Type') }}</label>
                                <select class="form-select" data-control="select2" name="type" id="percentageType">
                                    <option value="">--Select--</option>
                                    <option value="1" selected>Fixed</option>
                                    <option value="2">Percentage</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-none" id="percentageInputContainer">
                                <label>Percentage</label>
                                <input type="text" class="form-control" name="percentage" id="percentageInput"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                            <div class="col-md-2" id="amountInputContainer">
                                <label>Discount</label>
                                <input type="text" class="form-control" id="discount" name="discount"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="button" id="addProduct" class="btn btn-primary">
                                    <i class="fa-solid fa-cart-plus me-1"></i> {{ __('Add to Cart') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CART -->
                <div class="pos-card">
                    <div class="pos-card-header"><i class="fa-solid fa-cart-shopping"></i> {{ __('Cart Items') }}</div>
                    <div class="pos-card-body pos-cart-body">
                        <div class="table-responsive">
                            <table id="product_add" class="table table-bordered mb-0">
                                <tr class="text-center">
                                    <th>SL</th>
                                    <th>WH.ID</th>
                                    <th>P.ID</th>
                                    <th>Product Name</th>
                                    <th>Unit</th>
                                    <th class="w-100px">Quantity</th>
                                    <th>Sale Price</th>
                                    <th>Disc. Type</th>
                                    <th>Discount</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                            </table>
                            <table id="sumAmountShow" class="table table-bordered mb-0"></table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Sales Summary -->
            <div class="col-lg-4">
                <div class="pos-card pos-summary">
                    <div class="pos-card-header"><i class="fa-solid fa-receipt"></i> {{ __('Sales Summary') }}</div>
                    <div class="pos-card-body">

                        <div class="form-group mb-2 d-flex align-items-end gap-2">
                            <div class="flex-grow-1">
                                <label class="required">{{ __('Select Customer') }}</label>
                                <select id="changeCustomer" class="form-control" name="customer_id"
                                    data-control="select2" data-placeholder="Select Customer" required>
                                    <option></option>
                                    @foreach ($customerAccounts as $customerAccount)
                                        <option value="{{ $customerAccount->id }}"
                                            {{ (string) $customerAccount->id === (string) old('customer_id', $selectedcustomer->id ?? '') ? 'selected' : '' }}>
                                            {{ $customerAccount->account_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <a href="#" class="btn btn-sm btn-light-primary" data-bs-toggle="modal"
                                data-bs-target="#add_customer_modal">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-6 d-none customerInfo">
                                <div class="pos-info-pill"><label class="mb-0" id="customerAdd4"></label></div>
                            </div>
                            <div class="col-6 d-none customerInfo">
                                <div class="pos-info-pill"><label class="mb-0" id="customerAdd3"></label></div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <label class="mb-2">{{ __('Payment Method') }}</label>
                        <ul class="nav nav-pills nav-pills-custom mb-3">
                            <li class="nav-item me-2">
                                <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2 active"
                                    id="kt_stats_widget_16_tab_link_1" data-bs-toggle="pill"
                                    href="#kt_stats_widget_16_tab_1" data-value="Cash">
                                    <div class="nav-icon"><i class="fa-solid fa-bangladeshi-taka-sign pb-2" style="font-size: 18px;"></i></div>
                                    <span class="nav-text fw-bold fs-8">Cash</span>
                                </a>
                            </li>
                            <li class="nav-item me-2">
                                <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                    id="kt_stats_widget_16_tab_link_2" data-bs-toggle="pill"
                                    href="#kt_stats_widget_16_tab_2" data-value="Bank">
                                    <div class="nav-icon"><i class="fa-solid fa-building-columns pb-2" style="font-size: 18px;"></i></div>
                                    <span class="nav-text fw-bold fs-8">Bank</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                    id="kt_stats_widget_16_tab_link_3" data-bs-toggle="pill"
                                    href="#kt_stats_widget_16_tab_3" data-value="mBank">
                                    <i class="fa-solid fa-mobile pb-2" style="font-size: 18px;"></i>
                                    <span class="nav-text fw-bold fs-8">mBank</span>
                                </a>
                            </li>
                        </ul>

                        <div class="form-group mb-2">
                            <label>{{ __('Receive Account') }}</label>
                            <select id="changeAccountsName" class="form-control" name="receive_account"
                                data-control="select2">
                                <option value="">Select Payment Account</option>
                                @foreach ($toAccounts as $key => $toAccount)
                                    <option value="{{ $toAccount->id }}" {{ $key == 0 ? 'selected' : '' }}>
                                        {{ $toAccount->account_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tab-content">
    <div class="tab-pane fade" id="kt_stats_widget_16_tab_2">
        <div class="form-group mb-2">
            <label>{{ __('Select Type') }}</label>
            <select id="chequeType" class="form-control" name="cheque_type"
                data-control="select2" data-placeholder="Select Cheque Type">
                <option value="">Select Type</option>
                <option value="Cheque">Cheque</option>
                <option value="Cash Deposit">Cash Deposit</option>
                <option value="Online">Online</option>
                <option value="CHT">CHT</option>
                <option value="RTGS">RTGS</option>
            </select>
        </div>
        <div id="bankInfo" class="d-none">
            <div class="form-group mb-2">
                <label>Cheque No</label>
                <input type="text" class="form-control" name="cheque_no" value="0"
                    onfocus="if(this.value=='0') this.value='';"
                    onblur="if(this.value=='') this.value='0';" />
            </div>
            <div class="form-group mb-2">
                <label>Cheque Date</label>
                <input type="date" class="form-control" name="cheque_date" />
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_stats_widget_16_tab_3">
        <div class="form-group mb-2">
            <label>{{ __('Select Mobile Bank') }}</label>
            <select id="" class="form-control" name="mobile_bank_name" data-control="select2"
                data-placeholder="Select Mobile Bank">
                <option value="">Select Mobile Bank</option>
                <option value="bKash">bKash</option>
                <option value="Nagad">Nagad</option>
                <option value="Rocket">Rocket</option>
            </select>
        </div>
        <div class="form-group mb-2 d-none">
            <label>Mobile Number</label>
            <input type="text" class="form-control" name="mobile_number" value="0" />
        </div>
        <div class="form-group mb-2">
            <label>Transaction ID</label>
            <input type="text" class="form-control" name="transaction_id" value="0"
                onfocus="if(this.value=='0') this.value='';"
                onblur="if(this.value=='') this.value='0';" />
        </div>
    </div>
</div>

                        <hr class="my-3">

                        <div class="pos-totals">
                            <div class="form-group">
                                <label>{{ __('Net Total Amount') }}</label>
                                <input type="number" class="form-control form-control-solid" id="netTotalAmount"
                                    name="netTotalAmount" value=0 readonly />
                            </div>

                            <div class="form-group">
                                <label for="invoiceDiscount">{{ __('Invoice Discount') }}</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="invoiceDiscount"
                                        name="invoice_discount" value="0" onfocus="if(this.value=='0') this.value='';"
                                        onblur="if(this.value=='') this.value='0';"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculateGrandTotal();">
                                    <select id="invoiceDiscountType" class="form-select" style="max-width:100px;"
                                        onchange="calculateGrandTotal()">
                                        <option value="1">Fixed</option>
                                        <option value="2">%</option>
                                    </select>
                                    <span class="input-group-text" style="min-width:85px;">
                                        = <span id="invoiceDiscountActualDisplay" class="fw-bold text-danger ms-1">0.00</span>
                                    </span>
                                </div>
                                <input type="hidden" id="invoiceDiscountActual" name="invoice_discount_actual" value="0">
                            </div>

                            <div class="pos-grandtotal-box">
                                <label for="grandTotal">{{ __('Grand Total') }}</label>
                                <input type="number" id="grandTotal" name="grand_total" value="0" readonly />
                            </div>

                            <div class="form-group">
                                <label for="givenAmount">{{ __('Receive Amount') }}</label>
                                <input type="text" class="form-control" id="givenAmount" name="givenAmount"
                                    value="0" onfocus="if(this.value=='0') this.value='';"
                                    onblur="if(this.value=='') this.value='0';"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>

                            <div class="pos-due-box">
                                <label><span id="dueOrReturn"></span> Amount</label>
                                <input type="number" id="returnAmount" name="returnAmount" value="0" readonly />
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="remarks">{{ __('Remarks') }}</label>
                            <input type="text" class="form-control" id="remarks" name="remarks" />
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-success">
                            <i class="fa-solid fa-check me-1"></i> {{ __('Complete Sale') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Code</label>
                                        <input type="text" name="customer_code"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Code"
                                            value="" required>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select form-select-sm" data-control="select2" name="customer_gender">
                                            <option value="" selected>--Select Gender--</option>
                                            <option value="1">Male</option>
                                            <option value="0">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">DOB</label>
                                        <input type="date" name="customer_DOB"
                                            class="form-control form-control-sm mb-2" placeholder="Customer DOB"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">NID Number</label>
                                        <input type="text" name="nid_number"
                                            class="form-control form-control-sm mb-2" placeholder="NID Number"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Vat Reg No</label>
                                        <input type="text" name="vat_reg_no"
                                            class="form-control form-control-sm mb-2" placeholder="Vat Reg No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> e-TIN No </label>
                                        <input type="text" name="tin_no"
                                            class="form-control form-control-sm mb-2" placeholder="Tin No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Trade License</label>
                                        <input type="text" name="trade_license"
                                            class="form-control form-control-sm mb-2" placeholder="Trade License"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Commission Rate</label>
                                        <input type="text" name="discount_rate"
                                            class="form-control form-control-sm mb-2" placeholder="Discount Rate"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Shipping Address</label>
                                        <input type="text" name="shipping_address"
                                            class="form-control form-control-sm mb-2" placeholder="Shipping Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Previous Due</label>
                                        <input type="text" name="is_previous_due"
                                            class="form-control form-control-sm mb-2" placeholder="Previous Due"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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
     document.getElementById("salesform").addEventListener("keydown", function(event) {
         //Prevent form submission on Enter key press
       if (event.key === "Enter") {
            event.preventDefault();
        }
    });

    /* ==============================================================
       calculateGrandTotal (single definition — duplicate removed)
       Handles: fixed/percentage invoice discount, grand total,
       given amount, due/return amount + label
       ============================================================== */
    function calculateGrandTotal() {
        let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
        let invoiceDiscountInput = parseFloat($('#invoiceDiscount').val()) || 0;
        let invoiceDiscountType  = $('#invoiceDiscountType').val() || '1';

        let invoiceDiscount = 0;
        if (invoiceDiscountType === '2') {
            invoiceDiscount = (invoiceDiscountInput / 100) * netTotal;
        } else {
            invoiceDiscount = invoiceDiscountInput;
        }

        $('#invoiceDiscountActual').val(invoiceDiscount.toFixed(2));
        $('#invoiceDiscountActualDisplay').text(invoiceDiscount.toFixed(2));

        let grandTotal = netTotal - invoiceDiscount;
        if (grandTotal < 0) grandTotal = 0;
        $('#grandTotal').val(grandTotal.toFixed(2));

        let givenAmount   = parseFloat($('#givenAmount').val()) || 0;
        let returnAmount  = givenAmount - grandTotal;
        $('#returnAmount').val(returnAmount.toFixed(2));

        if (returnAmount >= 0) {
            $('#dueOrReturn').text('Return');
        } else {
            $('#dueOrReturn').text('Due');
        }
    }

    // single binding (duplicate removed)
    $('#invoiceDiscount, #givenAmount').on('keyup change', function () {
        calculateGrandTotal();
    });


// ==============================
// Submit validation
// ==============================
document.getElementById("submitBtn").addEventListener("click", function(event) {

    event.preventDefault();

    var voucherDate = document.getElementById("voucher_date");
    var customerSelect = document.getElementById("changeCustomer");
    var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
    var givenAmount = parseFloat(document.getElementById("givenAmount").value) || 0;
    var grandTotal = parseFloat(document.getElementById("grandTotal").value) || 0;
    var accountsName = document.getElementById("changeAccountsName");

    // customer id
    var customerId = customerSelect.value;

    // Voucher Date check
    if (voucherDate.value === "") {

        Swal.fire({
            icon: 'error',
            title: 'No Voucher Date Selected',
            text: 'Please select a voucher date before submitting the form.'
        });

    }

    // Customer check
    else if (customerSelect.value === "") {

        Swal.fire({
            icon: 'error',
            title: 'No Customer Selected',
            text: 'Please select a customer before submitting the form.'
        });

    }

    // Product check
    else if (
        productInputs.length === 0 ||
        Array.from(productInputs).every(input => input.value === "")
    ) {

        Swal.fire({
            icon: 'error',
            title: 'No Products Selected',
            text: 'Please select at least one product before submitting the form.'
        });

    }

    // customer_id = 4 হলে full payment mandatory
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

    // Account check
    else if (givenAmount > 0 && accountsName.value === "") {

        Swal.fire({
            icon: 'error',
            title: 'No Account Selected',
            text: 'Please select an account name before submitting the form.'
        });

    }

    // Final confirm
    else {

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to submit the form?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'No, cancel',
        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById("salesform").submit();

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

    // Function to fetch product details based on selected product ID
    function fetchProductDetails(productID) {
        $.ajax({
            url: 'productDetails/' + productID,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(data) {
                if (data) {
                    $('#discount').val('');
                    $('#percentageInput').val('');
                    $('#percentageType').val('1');
                    $('#percentageInputContainer').addClass('d-none');
                    $('#discount').prop('readonly', false);

                    let product = data[0];
                    let present_stock = (product.product_stock_sum_stock_in_quantity - product
                        .product_stock_sum_stock_out_quantity).toFixed(2);

                    $('#product_id_2').val(product.id);
                    $('#product_name').val(product.product_name);
                    $('#product_code').val(product.product_code);
                    $('#sales_unit').val(product.unit.unit_name);
                    $('#sales_price').val(product.sales_price);
                    $('#purchase_price').val(product.purchase_price);
                    $('#present_stock').val(present_stock);
                    // $('#productQuantity').val(product.pack_size);
                    onChangeCalculateTotalAmount();
                    // $('#quantityAmount').val(product.pack_size * product.sales_price);
                    // product focus
                    $('#productQuantity1').val('');
                    $('#productQuantity1').focus();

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
        if (productID) {
            fetchProductDetails(productID);
        }
    });

    // Event handler for changing the #productQuantity, #sales_price
    function onChangeCalculateTotalAmount() {
        let quantity = $('#productQuantity1').val();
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
    $('#productQuantity1, #sales_price').on('keyup', onChangeCalculateTotalAmount);





    function onChangeCalculateTotalAmount_2() {
        let quantity = 1;
        let sales_price = $('#sales_price').val();

        // console.log(quantity);

        if (quantity && sales_price) {
            let totalAmount = quantity * sales_price;
            totalAmount = (totalAmount).toFixed(3);
            // totalAmount = Math.round(totalAmount); // Round to nearest integer
            $('#quantityAmount').val(totalAmount);
        } else {
            $('#quantityAmount').val(0);
        }
    }

    // $('#productQuantity, #sales_price').on('keyup', onChangeCalculateTotalAmount_2);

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
    // $('input').on('keypress', function(event) {
    //     if (event.key === "Enter") {
    //         $('#addProduct').click();
    //     }
    // });

    // -------------------------------- add to card start ---------------------------------------------------------

    let id = 1;

    // Add Product button click event
    $('#addProduct').on('click', function() {
        // Get values for validation
        var voucherDate = $('#voucher_date').val();
        var customer = $('#changeCustomer').val();
        var warehouseId = $('#warehouseId').val();
        var product_id = $('#changeProduct').val();
        var product_name = $('#product_name').val();
        var sales_unit = $('#sales_unit').val();
        var quantity = parseFloat($('#productQuantity1').val());
        var sales_price = parseFloat($('#sales_price').val()) || 0;
        var purchase_price = parseFloat($('#purchase_price').val()) || 0;
        var discount = parseFloat($('#discount').val()) || 0;
        var quantityAmount = parseFloat($('#quantityAmount').val()) || 0;
        var totalAmount = parseFloat($('#netTotalAmount').val()) || 0;
        var present_stock = parseFloat($('#present_stock').val()) || 0;

        // Validation checks using SweetAlert
        if (!voucherDate) {
            Swal.fire({
                icon: 'error',
                title: 'No Voucher Date Selected',
                text: 'Please select a voucher date before adding a product.'
            });
        // } else if (!customer) {
        //     Swal.fire({
        //         icon: 'error',
        //         title: 'No Customer Selected',
        //         text: 'Please select a customer before adding a product.'
        //     });
        // } else if (!warehouseId) {
            Swal.fire({
                icon: 'error',
                title: 'No Warehouse Selected',
                text: 'Please select a warehouse before adding a product.'
            });
        } else if (!product_id) {
            Swal.fire({
                icon: 'error',
                title: 'No Product Selected',
                text: 'Please select a product before adding it to the list.'
            });
        }
        else if (present_stock <= 0) {                                        // NEW
        Swal.fire({
            icon: 'error',
            title: 'Out of Stock',
            text: `${product_name} is out of stock in the selected warehouse.`
        });
    } 
        else if (!quantity || quantity <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Quantity',
                text: 'Please enter a valid product quantity before adding.'
            });
            $('#productQuantity1').focus();
        }
        else if (quantity > present_stock) {                                  // NEW
        Swal.fire({
            icon: 'error',
            title: 'Insufficient Stock',
            text: `Only ${present_stock} unit(s) available in stock, but you entered ${quantity}.`
        });
        $('#productQuantity1').focus();
    }  else {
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
                  if (newQuantity > present_stock) {                                   // NEW
        Swal.fire({
            icon: 'error',
            title: 'Insufficient Stock',
            text: `You already added ${oldQuantity} in the cart. Only ${present_stock} unit(s) total available.`
        });
        return;
    }
                let oldDiscount = parseFloat(existingRow.find('.table_discount').val()) || 0;
                let newDiscount = oldDiscount + discount;
                let oldAmount = parseFloat(existingRow.find('.cart_amount').text()) || 0;
                let newAmount = oldAmount + (quantityAmount - discount);
                newAmount = Math.round(newAmount);

                // Update the row with the new data
                existingRow.find('.table_quantity').val(newQuantity).next().val(newQuantity);
                existingRow.find('.table_discount').val(newDiscount).next().val(newDiscount);
                existingRow.find('.table_cart_amount').val(newAmount).next().val(newAmount);
                // existingRow.find('.quantity_text').text(newQuantity);
                existingRow.find('.discount_text').text(newDiscount);
                existingRow.find('.cart_amount').text(newAmount);

                // Update net total
                let netTotal = totalAmount - oldAmount + newAmount;
                $('#netTotalAmount').val(netTotal.toFixed(2));
calculateGrandTotal();

            } else {
                // Add new product row if no duplicate
                let totalAmountSum = quantityAmount;
                let cartAmount = Math.round(totalAmountSum - discount);
                let finalAmount = (totalAmount + cartAmount).toFixed(2);

                $('#product_add').append(`
    <tr class="each_row" data-id="${id}">
        <td class="text-center">${id}
            <input type="hidden" name="table_purchase_price[]" value="${purchase_price}">
        </td>
        <td class="text-center">${warehouseId}
            <input type="hidden" name="table_warehouse_id[]" value="${warehouseId}">
        </td>
        <td class="text-center">${product_id}</td>
        <td>${product_name}
            <input type="hidden" name="table_product_id[]" value="${product_id}">
            <input type="hidden" class="table_max_stock" value="${present_stock}">  {{-- NEW --}}
        </td>
        <td class="text-center">${sales_unit}</td>
        <td class="text-end">
            <input type="text" class="table_quantity form-control form-control-sm text-end"
                name="table_product_quantity[]"
                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^0+(\d+\.?)/, '$1').replace(/(\.\d{2})\d+/, '$1');"
                onchange="if(this.value===''||this.value==='.'||this.value==='0.'){this.value='';} recalcRow(this);"
                onkeyup="recalcRow(this);"
                value="${quantity}">
        </td>
        <td class="text-end">${sales_price}
            <input type="hidden" class="table_price" name="table_product_price[]" value="${sales_price}">
        </td>
        <td class="text-center" style="min-width:90px;">
            <select class="form-select form-select-sm table_discount_type" name="table_discount_type[]"
                onchange="recalcRow(this.closest('tr').querySelector('.table_quantity'))">
                <option value="1">Fixed</option>
                <option value="2">%</option>
            </select>
        </td>
        <td class="text-end" style="min-width:90px;">
            <input type="text"
    class="form-control form-control-sm  table_discount_input"
    name="table_product_discount_input[]"
    value="${discount}"
    onfocus="if(this.value=='0') this.value='';"
    onblur="if(this.value=='') this.value='0';">
            <input type="hidden" class="table_discount" name="table_product_discount[]" value="${discount}">
        </td>
        <td id="cart${id}" class="text-end">
            <span class="cart_amount">${cartAmount}</span>
            <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="${cartAmount}">
        </td>
        <td class="text-center">
            <button type="button" data-id="${id}"
                class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button>
        </td>
    </tr>
`);
                id++;
                $('#netTotalAmount').val(finalAmount);
calculateGrandTotal();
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
    $('#changeProduct').val('').trigger('change');

    $('#product_name').val('');
    $('#sales_unit').val('');
    $('#sales_price').val('');
    $('#purchase_price').val('');
    $('#present_stock').val('');
    $('#productQuantity1').val('');
    $('#quantityAmount').val('');
    $('#discount').val('');
    $('#percentageInput').val('');
    $('#percentageType').val('1');
    $('#percentageInputContainer').addClass('d-none');
    $('#discount').prop('readonly', false);

    setTimeout(() => {
        $('#changeProduct').select2('open');
    }, 200);
}


    let typingTimer;
    const doneTypingInterval = 500;

    $('#change_product_2').on('input', function() {
        // let productDetails = '';
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
                let product_code = $(this).val();
                console.log(product_code);
                if (product_code) {
                    fetchProductDetails_2(product_code);
                }
            }, doneTypingInterval);
    });


    function fetchProductDetails_2(product_code) {
        $.ajax({
            url: 'productDetails_2/' + product_code,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(data) {
                if (data && data.id) {

                    // console.log(data);

                    $('#discount').val('');
                    $('#percentageInput').val('');
                    $('#percentageType').val('1');
                    $('#percentageInputContainer').addClass('d-none');
                    $('#discount').prop('readonly', false);

                    let product = data;
                    let present_stock = (product.product_stock_sum_stock_in_quantity - product
                        .product_stock_sum_stock_out_quantity).toFixed(2);

                    // console.log(product.id);

                    $('#product_id_2').val(product.id);
                    $('#product_name').val(product.product_name);
                    $('#product_code').val(product.product_code);
                    $('#sales_unit').val(product.unit.unit_name);
                    $('#sales_price').val(product.sales_price);
                    $('#purchase_price').val(product.purchase_price);
                    $('#present_stock').val(present_stock);
                    $('#productQuantity1').val(1);
                    onChangeCalculateTotalAmount_2();
                    setProductDetailToTable(data);
                    // $('#quantityAmount').val(product.pack_size * product.sales_price);
                    // product focus
                    $('#change_product_2').focus();
                }

                else {
                // Product not found
                Swal.fire({
                    icon: 'warning',
                    title: 'Product Not Found',
                    text: 'No product found with code: ' + product_code,
                    timer: 2000,
                    showConfirmButton: false
                });
                $('#change_product_2').val('').focus();
            }
            },
            error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Product Not Found',
                text: 'No product found with code: ' + product_code,
                timer: 2000,
                showConfirmButton: false
            });
            $('#change_product_2').val('').focus();
        }
        });
    }

    function setProductDetailToTable(details) {

        // Get values for validation
        var voucherDate = $('#voucher_date').val();
        var customer = $('#changeCustomer').val();
        var warehouseId = $('#warehouseId').val();

        $('#product_id_2').val(details.id);
        var product_id_2 = $('#product_id_2').val();
    
        var product_name = $('#product_name').val();
        var sales_unit = $('#sales_unit').val();
        var quantity = 1;
        var sales_price = parseFloat($('#sales_price').val()) || 0;
        var purchase_price = parseFloat($('#purchase_price').val()) || 0;
        var discount = parseFloat($('#discount').val()) || 0;
        var quantityAmount = parseFloat($('#quantityAmount').val()) || 0;
        var totalAmount = parseFloat($('#netTotalAmount').val()) || 0;
        var present_stock = parseFloat($('#present_stock').val()) || 0;


        // Validation checks using SweetAlert
        if (!voucherDate) {
            Swal.fire({
                icon: 'error',
                title: 'No Voucher Date Selected',
                text: 'Please select a voucher date before adding a product.'
            });
        } else if (!customer) {
            Swal.fire({
                icon: 'error',
                title: 'No Customer Selected',
                text: 'Please select a customer before adding a product.'
            });
        } else if (!warehouseId) {
            Swal.fire({
                icon: 'error',
                title: 'No Warehouse Selected',
                text: 'Please select a warehouse before adding a product.'
            });
            // } else if (!product_id) {
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'No Product Selected',
            //         text: 'Please select a product before adding it to the list.'
            //     });
            // } else if (!quantity || quantity <= 0) {
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'Invalid Quantity',
            //         text: 'Please enter a valid product quantity before adding.'
            //     });
        } 
        else if (present_stock <= 0) {                                   // NEW
            Swal.fire({
                icon: 'error',
                title: 'Out of Stock',
                text: `${product_name} is out of stock in the selected warehouse.`
            });
            $('#change_product_2').val('').focus();
        } else if (quantity > present_stock) {                             // NEW
            Swal.fire({
                icon: 'error',
                title: 'Insufficient Stock',
                text: `Only ${present_stock} unit(s) available in stock.`
            });
            $('#change_product_2').val('').focus();
        }
        else {
            // All fields are valid, proceed with adding the product logic
            let duplicate_found = false;
            let existingRow;

            // Check for duplicate rows
            $('#product_add tr').each(function() {
                if ($(this).find('input[name="table_product_id[]"]').val() === product_id_2) {
                    duplicate_found = true;
                    existingRow = $(this);
                    return false; // Break loop on finding a duplicate
                }
            });

            if (duplicate_found) {
                // Update the existing row
                let oldQuantity = parseFloat(existingRow.find('.table_quantity').val()) || 0;
                let newQuantity = oldQuantity + quantity;
                  if (newQuantity > present_stock) {                                   // NEW
        Swal.fire({
            icon: 'error',
            title: 'Insufficient Stock',
            text: `You already added ${oldQuantity} in the cart. Only ${present_stock} unit(s) total available.`
        });
        return;
    }
                let oldDiscount = parseFloat(existingRow.find('.table_discount').val()) || 0;
                let newDiscount = oldDiscount + discount;
                let oldAmount = parseFloat(existingRow.find('.cart_amount').text()) || 0;
                let newAmount = oldAmount + (quantityAmount - discount);
                newAmount = Math.round(newAmount);

                // Update the row with the new data
                existingRow.find('.table_quantity').val(newQuantity).next().val(newQuantity);
                existingRow.find('.table_discount').val(newDiscount).next().val(newDiscount);
                existingRow.find('.table_cart_amount').val(newAmount).next().val(newAmount);
                // existingRow.find('.quantity_text').text(newQuantity);
                existingRow.find('.discount_text').text(newDiscount);
                existingRow.find('.cart_amount').text(newAmount);

                // Update net total
                let netTotal = totalAmount - oldAmount + newAmount;
               $('#netTotalAmount').val(netTotal.toFixed(2));
calculateGrandTotal();

            } else {
                // Add new product row if no duplicate
                let totalAmountSum = quantityAmount;
                let cartAmount = Math.round(totalAmountSum - discount);
                let finalAmount = (totalAmount + cartAmount).toFixed(2);

                $('#product_add').append(`
    <tr class="each_row" data-id="${id}">
        <td class="text-center">${id}
            <input type="hidden" name="table_purchase_price[]" value="${purchase_price}">
        </td>
        <td class="text-center">${warehouseId}
            <input type="hidden" name="table_warehouse_id[]" value="${warehouseId}">
        </td>
        <td class="text-center">${product_id_2}</td>
        <td>${product_name}
    <input type="hidden" name="table_product_id[]" value="${product_id_2}">
    <input type="hidden" class="table_max_stock" value="${present_stock}">
</td>
        <td class="text-center">${sales_unit}</td>
        <td class="text-end">
            <input type="text" class="table_quantity form-control form-control-sm text-end"
                name="table_product_quantity[]"
                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^0+(\d+\.?)/, '$1').replace(/(\.\d{2})\d+/, '$1');"
                onchange="if(this.value===''||this.value==='.'||this.value==='0.'){this.value='';} recalcRow(this);"
                onkeyup="recalcRow(this);"
                value="${quantity}">
        </td>
        <td class="text-end">${sales_price}
            <input type="hidden" class="table_price" name="table_product_price[]" value="${sales_price}">
        </td>
        <td class="text-center" style="min-width:90px;">
            <select class="form-select form-select-sm table_discount_type" name="table_discount_type[]"
                onchange="recalcRow(this.closest('tr').querySelector('.table_quantity'))">
                <option value="1">Fixed</option>
                <option value="2">%</option>
            </select>
        </td>
        <td class="text-end" style="min-width:90px;">
            <input type="text"
    class="form-control form-control-sm text-end table_discount_input"
    name="table_product_discount_input[]"
    value="${discount}">
            <input type="hidden" class="table_discount" name="table_product_discount[]" value="${discount}">
        </td>
        <td id="cart${id}" class="text-end">
            <span class="cart_amount">${cartAmount}</span>
            <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="${cartAmount}">
        </td>
        <td class="text-center">
            <button type="button" data-id="${id}"
                class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button>
        </td>
    </tr>
`);
                id++;
                $('#netTotalAmount').val(finalAmount);
calculateGrandTotal();
            }

            // Clear input fields after adding product
            // resetFields_2();
            $('#change_product_2').val('');


        }
        
    }


    



    // Deleting product row logic
    $(document).on('click', '.add_product_delete', function() {
        let rowId = $(this).data('id');
        let row = $(`tr[data-id="${rowId}"]`);
        let cartAmount = parseFloat(row.find('.cart_amount').text()) || 0;
        let netTotal = parseFloat($('#netTotalAmount').val()) || 0;

        // Update net total after removing the row
        $('#netTotalAmount').val((netTotal - cartAmount).toFixed(2));
calculateGrandTotal();

        // Remove the row from the table
        row.remove();
    });

    // Event handler for updating the cart amount on quantity change
    $('#cart_product').on('keyup', 'input[name="table_product_quantity[]"]', function(e) {
    let quantity = $(this).val();
    let sales_price = parseFloat($(this).closest('.each_row').find('input[name="table_product_price[]"]').val()) || 0;
    let discount = parseFloat($(this).closest('.each_row').find('input[name="table_product_discount[]"]').val()) || 0;
    let newAmount = ((quantity * sales_price) - discount).toFixed(2);
    let currentTotal = parseFloat($(this).closest('.each_row').find('.cart_amount').text()) || 0;
    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    netTotal += parseFloat(newAmount) - currentTotal;
    $('#netTotalAmount').val(netTotal.toFixed(2));
    calculateGrandTotal();
    $(this).closest('.each_row').find('.cart_amount').text(newAmount);
});


function recalcRow(qtyInput) {
    let $row = $(qtyInput).closest('.each_row');
    let quantity   = parseFloat($row.find('.table_quantity').val()) || 0;
    let maxStock   = parseFloat($row.find('.table_max_stock').val()) || 0;   // NEW
    let salesPrice = parseFloat($row.find('.table_price').val()) || 0;
    let discType   = $row.find('.table_discount_type').val();
    let discInput  = parseFloat($row.find('.table_discount_input').val()) || 0;

    // NEW: stock এর বেশি quantity দিলে আটকান
    if (quantity > maxStock) {
        Swal.fire({
            icon: 'warning',
            title: 'Insufficient Stock',
            text: `Only ${maxStock} unit(s) available. Quantity has been adjusted.`,
            timer: 2000,
            showConfirmButton: false
        });
        quantity = maxStock;
        $row.find('.table_quantity').val(maxStock);
    }

    let grossAmount = quantity * salesPrice;
    let discountAmt = 0;
    if (discType === '2') {
        discountAmt = (discInput / 100) * grossAmount;
    } else {
        discountAmt = discInput;
    }

    $row.find('.table_discount').val(discountAmt.toFixed(2));

    let newAmount = grossAmount - discountAmt;
    if (newAmount < 0) newAmount = 0;
    newAmount = Math.round(newAmount);

    let oldAmount = parseFloat($row.find('.cart_amount').text()) || 0;
    $row.find('.cart_amount').text(newAmount);
    $row.find('.table_cart_amount').val(newAmount);

    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    netTotal = netTotal - oldAmount + newAmount;
    $('#netTotalAmount').val(netTotal.toFixed(2));
    calculateGrandTotal();
}
    // -------------------------------- add to card end -----------------------------------------------------------


    // Event handler for changing the customer and updating customer details
    $('#changeCustomer').on('change', function() {
        let customerID = $(this).val();
        if (customerID) {
            $.ajax({
                url: 'customerDetails/' + customerID,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    if (data) {
                        $('.customerInfo').removeClass('d-none');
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


    // Event handler for updating the return amount based on the given amount
    // $('#givenAmount').on('keyup', function() {
    //     let totalAmount = parseFloat($('#netTotalAmount').val()) || 0;
    //     let givenAmount = parseFloat($(this).val()) || 0;
    //     let returnAmount = givenAmount - totalAmount;
    //     $('#returnAmount').val(returnAmount.toFixed(2));
    // });

    /* ==============================================================
       Payment method account list — with client-side cache so
       switching Cash/Bank/mBank repeatedly doesn't re-hit the server
       ============================================================== */
    var accountsCache = {}; // { Cash: {...}, Bank: {...}, mBank: {...} }

    function renderAccounts(acListData) {
        $('#changeAccountsName').empty();
        $('#changeAccountsName').append('<option value="">Select Account Name</option>');

        if (acListData && Object.keys(acListData).length > 0) {
            var optionsHtml = '';
            $.each(acListData, function(id, accountName) {
                optionsHtml += `<option value="${id}">${accountName}</option>`;
            });
            $('#changeAccountsName').append(optionsHtml);

            // first account auto-select
            var firstAccountId = Object.keys(acListData)[0];
            $('#changeAccountsName').val(firstAccountId).trigger('change');
        } else {
            $('#jsdataerror').text('Account names not found or empty.');
            $('#changeAccountsName').val('').trigger('change');
        }
    }

    function loadAccounts(paymentType, callback) {
        // cache hit — no AJAX needed
        if (accountsCache[paymentType]) {
            renderAccounts(accountsCache[paymentType]);
            if (typeof callback === 'function') callback();
            return;
        }

        let url = "{{ route('account_list', ['code' => ':code']) }}";

        if (paymentType === 'Bank') {
            url = url.replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            url = url.replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            url = url.replace(':code', 100020002);
        }

        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(response) {
                var acListData = response.acList;
                accountsCache[paymentType] = acListData; // cache save
                renderAccounts(acListData);

                if (typeof callback === 'function') {
                    callback();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
                $('#jsdataerror').text('Error fetching account names.');
            }
        });
    }

    $('.paymentType').on('click', function() {
        var paymentType = $(this).data('value');

        // Show/hide relevant blocks
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
        }

        loadAccounts(paymentType, function() {
            if (paymentType === 'mBank') {
                // auto-select first Mobile Bank (bKash/Nagad/Rocket)
                var $mobileBankSelect = $('select[name="mobile_bank_name"]');
                var firstMobileBankValue = $mobileBankSelect.find('option[value!=""]').first().val();
                $mobileBankSelect.val(firstMobileBankValue).trigger('change');
            }
        });
    });

    // Event handler for when the chequeType = Cheque BankInfo Show
    $('#chequeType').on('change', function() {
        let chequeType = $(this).val();
        if (chequeType == 'Cheque') {
            $('#bankInfo').removeClass('d-none'); // Correct way to remove the 'd-none' class
        } else {
            $('#bankInfo').addClass('d-none');
        }
    });

    // sales success after pdf open 
    var sessionInvoice = {!! json_encode(session('invoice')) !!};
    var sessionDeliveryChallan = {!! json_encode(session('delivery_challan')) !!};
    
   if (sessionInvoice) {
    var iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.src = "{{ route('sales_invoice_details_pdf', '') }}/" + sessionInvoice;

    iframe.onload = function () {
        setTimeout(function () {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };

    document.body.appendChild(iframe);
}
    if (sessionDeliveryChallan) {
        window.open("{{ route('sales_challan_details_pdf', '') }}/" + sessionDeliveryChallan, '_blank');
    }
</script>
<script>
/* ==============================================================
   Single consolidated $(document).ready — all init logic that was
   previously split across multiple ready() blocks now runs together
   ============================================================== */
$(document).ready(function () {

    // Cash tab is default-active on load, so pre-load its accounts
    loadAccounts('Cash');

    setTimeout(function () {
        $('#change_product_2').focus();
    }, 1000);

    $('#changeProduct').on('change', function () {
        let productID = $(this).val();
        if (productID) {
            fetchProductDetails(productID);

            setTimeout(() => {
                $('#productQuantity1').focus();
            }, 200);
        }
    });

    $('#productQuantity1').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();

            if ($('#percentageType').val() === '2') {
                $('#percentageInput').focus();
            } else {
                $('#discount').focus();
            }
        }
    });

    $('#percentageInput').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#discount').focus();
        }
    });

    $('#discount').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#addProduct').click();
        }
    });

});

$(document).on('change', '.table_discount_input', function () {
    recalcRow($(this).closest('tr').find('.table_quantity')[0]);
});



$('#changeProduct').select2({
    placeholder: 'Select Product',
    ajax: {
        url: '{{ route("sales.searchProducts") }}',
        dataType: 'json',
        delay: 250,
        data: params => ({ q: params.term }),
        processResults: data => ({ results: data.results })
    },
    minimumInputLength: 1
});
</script>