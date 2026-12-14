<x-default-layout>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Add Product</h1>
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">

                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="productAddForm"
                        class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- @method('PUT') -->
                        <!--begin::Aside column-->
                        <div class="col-12 col-md-3 me-lg-10">
                            <!--begin::Status-->
                            <div class="card card-flush py-4">

                                <div class="card-body pt-0 pb-2 d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <label class="required form-label">Product Type</label>
                                        <select class="form-select form-select-sm" data-control="select2" name="type_id"
                                            id="type_id" required>
                                            <option value="">Select Type</option>
                                            @foreach ($allProductTypes as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                                        data-bs-toggle="modal" data-bs-target="#add_type">
                                        Add
                                    </a>
                                </div>


                                <div class="card-body pt-0 pb-2 d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <label class="required form-label">Category</label>
                                         <select name="category_id"
            id="category_id"
            class="form-select form-select-sm"
            data-control="select2">

        <option value="">Select Category</option>

        @foreach($allCategories as $id => $name)
            <option value="{{ $id }}">
                {{ $name }}
            </option>
        @endforeach

    </select>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                                        data-bs-toggle="modal" data-bs-target="#add_category">
                                        Add
                                    </a>
                                </div>



                                <div class="card-body pt-0 pb-2 d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <label class=" form-label">Sub Category</label>
                                        <select name="sub_category_id"
                                                id="sub_category_id"
                                                class="form-select form-select-sm"
                                                data-control="select2">

                                            <option value="">Select Sub Category</option>

                                        </select>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                                        data-bs-toggle="modal" data-bs-target="#add_sub_category">
                                        Add
                                    </a>
                                </div>


                                <div class="card-body pt-0 pb-2 d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <label class=" form-label">Product Brand </label>
                                        {{-- <select class="form-select form-select-sm" id="brand_id" data-control="select2"
                                            name="brand_id">
                                            <option selected disabled>Select Product Brand</option>
                                            @foreach ($allBrands as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select> --}}

                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="brand_id" id="brand_id">
                                            <option selected disabled>Select Product Brand</option>
                                            @foreach ($allBrands as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>


                                        {{-- <select class="form-select form-select-sm" id="brand_id" name="brand_id"
                                            style="width: 100%;" data-control="select2">
                                            <option selected disabled>Select Product Brand</option>
                                        </select> --}}


                                    </div>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                                        data-bs-toggle="modal" data-bs-target="#add_brand">
                                        Add
                                    </a>
                                </div>



                                <!--<div class="card-body pt-0 pb-2 d-flex align-items-center">-->
                                <!--    <div class="flex-grow-1">-->
                                <!--        <label class=" form-label">Product Fragrance </label>-->
                                <!--        <select class="form-select form-select-sm" data-control="select2"-->
                                <!--            name="fragrance_id" id="fragrance_id">-->
                                <!--            <option selected disabled>Select Product Fragrance</option>-->
                                <!--            @foreach ($allProductFragrances as $key => $value)-->
                                <!--                <option value="{{ $key }}">{{ $value }}</option>-->
                                <!--            @endforeach-->
                                <!--        </select>-->
                                <!--    </div>-->
                                <!--    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"-->
                                <!--        data-bs-toggle="modal" data-bs-target="#add_fragrance">-->
                                <!--        Add-->
                                <!--    </a>-->
                                <!--</div>-->

                                <!--<div class="card-body pt-0 pb-2 d-flex align-items-center">-->
                                <!--    <div class="flex-grow-1">-->
                                <!--        <label class=" form-label">Product Color</label>-->
                                <!--        <select class="form-select form-select-sm" data-control="select2"-->
                                <!--            name="color_id" id="color_id">-->
                                <!--            <option selected disabled>Select Product Color</option>-->
                                <!--            @foreach ($allColors as $key => $value)-->
                                <!--                <option value="{{ $key }}">{{ $value }}</option>-->
                                <!--            @endforeach-->
                                <!--        </select>-->
                                <!--    </div>-->
                                <!--    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"-->
                                <!--        data-bs-toggle="modal" data-bs-target="#add_color">-->
                                <!--        Add-->
                                <!--    </a>-->
                                <!--</div>-->

                                <!--<div class="card-body pt-0 pb-2 d-flex align-items-center">-->
                                <!--    <div class="flex-grow-1">-->
                                <!--        <label class=" form-label">Product Size</label>-->
                                <!--        <select class="form-select form-select-sm" data-control="select2"-->
                                <!--            name="size_id" id="size_id">-->
                                <!--            <option selected disabled>Select Product Size</option>-->
                                <!--            @foreach ($allSizes as $key => $value)-->
                                <!--                <option value="{{ $key }}">{{ $value }}</option>-->
                                <!--            @endforeach-->
                                <!--        </select>-->
                                <!--    </div>-->
                                <!--    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"-->
                                <!--        data-bs-toggle="modal" data-bs-target="#add_size">-->
                                <!--        Add-->
                                <!--    </a>-->
                                <!--</div>-->


                                <div class="card-body pt-0 pb-2 d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <label class="required form-label">Product Unit</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="unit_id" id="unit_id" required>
                                            <option value="">Select Product Unit</option>
                                            @foreach ($allUnits as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                                        data-bs-toggle="modal" data-bs-target="#add_unit">
                                        Add
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!--end::Aside column-->
                        <!--begin::Main column-->
                        <div class="col-12 col-md-9 me-lg-10">
                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <div class="row">

                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class=" fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Product Code </label>
                                                <input type="text" name="product_code"
                                                    class="form-control form-control-sm mb-2" id="product_code"
                                                    placeholder="Product Code" value="">
                                            </div>
                                        </div>
                                    </div>

                                    <!--<div class="col-12 col-md-6 d-none">-->
                                    <!--    <div class="card-body pt-0 pb-2">-->
                                    <!--        <div class=" fv-row fv-plugins-icon-container">-->
                                    <!--            <label class=" form-label"> HS Code (Raw material)</label>-->
                                    <!--            <input type="text" name="hs_code"-->
                                    <!--                class="form-control form-control-sm mb-2" placeholder="HS Code"-->
                                    <!--                value="">-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class="required form-label"> Product Name </label>
                                                <input type="text" name="product_name"
                                                    class="form-control form-control-sm mb-2"
                                                    placeholder="Product Name" value="" required>
                                            </div>
                                        </div>
                                    </div>
                                     <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Sales Price</label>
                                                {{-- <input type="number" name="sales_price" class="form-control form-control-sm mb-2"
                                                    placeholder="Sales Price" value=""> --}}
                                                <input type="text" class="form-control form-control-sm mb-2"
                                                    id="sales_price" name="sales_price"
                                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Purchase Price</label>
                                                {{-- <input type="number" name="purchase_price" class="form-control form-control-sm mb-2"
                                                    placeholder="Purchase Price" value=""> --}}
                                                <input type="text" class="form-control form-control-sm mb-2"
                                                    id="purchase_price" name="purchase_price"
                                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Country of Origin </label>
                                                <input type="text" name="country_Of_origin"
                                                    class="form-control form-control-sm mb-2"
                                                    placeholder="Country of Origin" value="">
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Product Thickness</label>
                                                <input type="text" name="product_thickness" class="form-control form-control-sm mb-2"
                                                    placeholder="Product Thickness" value="">
                                            </div>
                                        </div>
                                    </div> --}}
                                    <!--<div class="col-12 col-md-6">-->
                                    <!--    <div class="card-body pt-0 pb-2">-->
                                    <!--        <div class="product fv-row fv-plugins-icon-container">-->
                                    <!--            <label class=" form-label">Pack Size</label>-->
                                    <!--            <input type="number" name="pack_size"-->
                                    <!--                class="form-control form-control-sm mb-2" placeholder="Pack Size"-->
                                    <!--                value="">-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</div>-->

                                    <!--<div class="col-12 col-md-6">-->
                                    <!--    <div class="card-body pt-0 pb-2">-->
                                    <!--        <div class="product fv-row fv-plugins-icon-container">-->
                                    <!--            <label class=" form-label">Minimum Alert Quantity</label>-->
                                    <!--            <input type="number" name="minimum_alert_quantity"-->
                                    <!--                class="form-control form-control-sm mb-2"-->
                                    <!--                placeholder="Minimum Alert Quantity" value="">-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</div>-->

                                    
                                    {{-- <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Profit Percent</label>
                                                <input type="number" name="profit_percent" class="form-control form-control-sm mb-2"
                                                    placeholder="Profit Percent" value="">
                                            </div>
                                        </div>
                                    </div> --}}
                                    {{-- <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Wholesale Price</label>
                                                <input type="number" name="wholesale_price" class="form-control form-control-sm mb-2"
                                                    placeholder="Wholesale Price" value="">
                                            </div>
                                        </div>
                                    </div> --}}
                                   
                                    {{-- <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Credit Sales Price</label>
                                                <input type="number" name="credit_sales_price" class="form-control form-control-sm mb-2"
                                                    placeholder="Credit Sales Price" value="">
                                            </div>
                                        </div>
                                    </div> --}}

                                    <div class="col-12 col-md-6 d-none">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Is Taxable</label>
                                                <select class="form-select form-select-sm" data-control="select2"
                                                    name="is_taxable">
                                                    <option value="">--Select Is Taxable--</option>
                                                    <option value="1" selected>Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 d-none">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Tax Rate</label>
                                                <input type="number" name="tax_rate"
                                                    class="form-control form-control-sm mb-2" placeholder="Tax Rate"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>

                                    <!--<div class="col-12 col-md-6">-->
                                    <!--    <div class="card-body pt-0 pb-2">-->
                                    <!--        <div class="product fv-row fv-plugins-icon-container">-->
                                    <!--            <label class=" form-label">Description</label>-->
                                    <!--            <input type="text" name="product_description"-->
                                    <!--                class="form-control form-control-sm mb-2"-->
                                    <!--                placeholder="Description" value="">-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <label class="required form-label">Product Status</label>
                                            <select class="form-select form-select-sm" data-control="select2"
                                                name="status" required>
                                                <option value="">--Select Status--</option>
                                                <option value="1" selected>Active</option>
                                                <option value="0">Disable</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Remarks</label>
                                                <input type="text" name="product_remarks" class="form-control form-control-sm mb-2"
                                                    placeholder="Remarks" value="">
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-12 col-md-3">
                                        <div class="card-body py-3">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input w-30px h-20px" type="checkbox"
                                                        value="1" name="is_purchaseable" checked />
                                                    <span class="form-check-label text-muted fs-6">is Purchaseable
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 d-none">
                                        <div class="card-body py-3">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input w-30px h-20px" type="checkbox"
                                                        value="1" name="is_consumable" />
                                                    <span class="form-check-label text-muted fs-6">is Consumable
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 d-none">
                                        <div class="card-body py-3">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input w-30px h-20px" type="checkbox"
                                                        value="1" name="is_produceable" />
                                                    <span class="form-check-label text-muted fs-6">is Produceable
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body py-3">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input w-30px h-20px" type="checkbox"
                                                        value="1" name="is_saleable" checked />
                                                    <span class="form-check-label text-muted fs-6">is Saleable </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 d-none">
                                        <div class="card-body py-3">
                                            <div class="product fv-row fv-plugins-icon-container">
                                                <label
                                                    class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input w-30px h-20px" type="checkbox"
                                                        value="1" name="is_serviceable" />
                                                    <span class="form-check-label text-muted fs-6">is Serviceable
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::General options-->

                            <div class="d-flex justify-content-end my-5">
                                <!--begin::Button-->
                                <a href="{{ route('products.index') }}" id="kt_ecommerce_add_product_cancel"
                                    class="btn btn-sm btn-primary me-5">Cancel</a>
                                <!--end::Button-->
                                <!--begin::Button-->
                                <button type="submit" id="kt_ecommerce_add_category_submit"
                                    class="btn btn-sm btn-success">
                                    <span class="indicator-label">Save</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <!--end::Button-->
                            </div>
                        </div>
                        <!--end::Main column-->
                    </form>
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
    </div>


    {{-- =========================================================================================================================== --}}
    {{-- =========================================================================================================================== --}}




    <!--begin:: New Add Fragrance Modal - Create App-->
    <div class="modal fade" id="add_fragrance" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add New Fragrance</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('product_fragrance.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_fragrance_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Fragrance Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="fragrance_name"
                                required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_fragrance_submit" class="btn btn-sm btn-primary">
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
    <!--end::Fragrance Modal - Create App-->


    <!--begin:: New Add Type Modal - Create App-->
    <div class="modal fade" id="add_type" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add New Type</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('product_type.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_type_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Type Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="type_name" required>
                        </div>

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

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
    <!--end::Type Modal - Create App-->


    <!--begin:: New Add category Modal - Create App-->
    <div class="modal fade" id="add_category" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Category</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">


                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('categories_store.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_category_form" enctype="multipart/form-data">

                        @csrf
                        <!--begin::Input group-->

                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Category Code</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="category_code"
                                value="{{ $newCode }}" required>
                        </div>

                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Category Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="category_name" required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>



                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_category_submit"
                                class="btn btn-sm btn-primary new_card_submit">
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
    <!--end::category Modal - Create App-->


    <!--begin:: New Add Sub Category  Modal - Create App-->
    <div class="modal fade" id="add_sub_category" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Sub Category</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('sub_category.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_sub_category_form" enctype="multipart/form-data">
                        @csrf
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Parent Category</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="category_id_2" required>
                                <option selected disabled>Select Parent Category</option>
                                @foreach ($allCategories as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Sub Category Code</span>
                            </label>

                            <input type="text" name="sub_category_code" class="form-control form-control-sm"
                                placeholder="Sub Category Code" value="" readonly>
                        </div>

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Sub Category Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="sub_category_name"
                                required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_sub_category_submit" class="btn btn-sm btn-primary">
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
    <!--end::Sub Category Modal - Create App-->


    <!--begin:: New Add Brand Modal - Create App-->
    <div class="modal fade" id="add_brand" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Brand</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('brands.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_brand_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Brand Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="brand_name" required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>


                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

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
    <!--end::Brand Modal - Create App-->

    <!--begin:: New Add Color Modal - Create App-->
    <div class="modal fade" id="add_color" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Color</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('colors.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_color_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Color Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="color_name" required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>


                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_color_submit" class="btn btn-sm btn-primary">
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
    <!--end::Color Modal - Create App-->

    <!--begin:: New Add Size Modal - Create App-->
    <div class="modal fade" id="add_size" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Size</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">


                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('sizes.store') }}" enctype="multipart/form-data"> --}}

                    <form id="add_size_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Size Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="size_name" required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>


                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_size_submit" class="btn btn-sm btn-primary">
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
    <!--end::Size Modal - Create App-->

    <!--begin:: New Add Unit Modal - Create App-->
    <div class="modal fade" id="add_unit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Unit</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">

                    {{-- <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('units.store') }}" enctype="multipart/form-data"> --}}


                    <form id="add_unit_form" enctype="multipart/form-data">

                        @csrf

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Unit Name</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="unit_name" required>
                            <input type="text" class="form-control form-control-sm" name="sumite_type"
                                value="1" hidden>
                        </div>
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">Unit Value</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="unit_value" required>
                        </div>


                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span>Status</span>
                            </label>
                            <select class="form-select form-select-sm" data-control="select2" name="status">
                                <option value="">--Select Status--</option>
                                <option value="1" selected>Active</option>
                                <option value="0">Disable</option>
                            </select>
                        </div>

                        <div class="text-center pt-5">
                            <a href="{{ route('products.create') }}" id="new_card_cancel"
                                class="btn btn-sm btn-success me-5">Cancel</a>

                            <button type="submit" id="new_unit_submit" class="btn btn-sm btn-primary">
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
    document.getElementById("productAddForm").addEventListener("keydown", function(event) {
        // Check if the pressed key is Enter
        if (event.key === "Enter") {
            // Prevent default form submission
            event.preventDefault();
        }
    });
    // SweetAlert2 Confarm message after form on click ========= 
    // $('.new_card_submit').addEventListener('click', function(event) {
    //     ConfarmMsg("new_card_form", "Are You sure.. Want to Save?", "save", event)
    // });

    // document.getElementById("kt_modal_new_card_submit_store").addEventListener('click', function(event) {
    //     ConfarmMsg("kt_modal_new_card_form", "Are You sure.. Want to Save?", "save", event)
    // });
    // document.getElementById("kt_modal_new_card_submit").addEventListener('click', function(event) {
    //     ConfarmMsg("kt_modal_edit_card_form_product_type", "Are You sure.. Want to Update?", "Update", event)
    // });
</script>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}



{{-- Product Code Generate Start --}}

<script type="text/javascript">
        let fetchedProductCode = '';
    let fetchedCategoryCode = '';
    let fetchedSubCategoryCode = '';

    function updateProductCodeField() {
        if (fetchedProductCode && fetchedCategoryCode && fetchedSubCategoryCode) {
            document.getElementById('product_code').value =
                `${fetchedCategoryCode}${fetchedSubCategoryCode}${fetchedProductCode}`;
        }
    }

    function fetchProductCodeIfReady() {
        const categoryId = $('#category_id').val();
        const subCategoryId = $('#sub_category_id').val();

        if (categoryId && subCategoryId) {
            fetch(`{{ url('/product/products/create/next-product-code') }}/${categoryId}/${subCategoryId}`)
                .then(response => response.json())
                .then(data => {
                    fetchedProductCode = data.product_code;
                    updateProductCodeField();
                })
                .catch(err => {
                    console.error("Failed to fetch product code:", err);
                });
        }
    }

    $(document).ready(function() {
        // Category dropdown change
        $('#category_id').on('change', function() {
            const categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: '{{ url('/product/products/create/get-product-categories') }}/' +
                        categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        fetchedCategoryCode = res.category_code.padStart(3,
                            '0'); // Format as 3 digits
                        fetchProductCodeIfReady();
                    },
                    error: function() {
                        alert('Failed to fetch product category code.');
                    }
                });
            }
        });

        // Sub-category dropdown change
        $('#sub_category_id').on('change', function() {
            const subCategoryId = $(this).val();
            if (subCategoryId) {
                $.ajax({
                    url: '{{ url('/product/products/create/get-product-sub-categories') }}/' +
                        subCategoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        fetchedSubCategoryCode = res.sub_category_code.padStart(2,
                            '0'); // Format as 2 digits
                        fetchProductCodeIfReady();
                    },
                    error: function() {
                        alert('Failed to fetch product sub-category code.');
                    }
                });
            }
        });


    });
</script>

{{-- Product Code Generate End --}}



{{-- Unit Add And Dropdown Reload Start --}}

<script>
    $(document).ready(function() {

        $('#add_unit_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('units.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_unit_submit').prop('disabled', true).find('.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_unit').modal('hide');
                    $('#add_unit_form')[0].reset();
                    toastr.success(
                        'Unit created successfully!');

                    // Reload fragrance dropdown
                    refreshUnitsDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_unit_submit').prop('disabled', false).find('.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshUnitsDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-units') }}",
                type: 'GET',
                success: function(data) {
                    let $unitSelect = $('#unit_id');

                    $('#unit_id').empty().append('<option disabled>Select Product Unit</option>');

                    $.each(data, function(id, name) {
                        $('#unit_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $sizeSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product unit.');
                }
            });
        }


    });
</script>

{{-- Unit Add And Dropdown Reload End --}}


{{-- Size Add And Dropdown Reload Start --}}

<script>


    
    $(document).ready(function() {

        $('#add_size_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('sizes.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_size_submit').prop('disabled', true).find('.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_size').modal('hide');
                    $('#add_size_form')[0].reset();
                    toastr.success(
                        'Size created successfully!');

                    // Reload fragrance dropdown
                    refreshSizesDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_size_submit').prop('disabled', false).find('.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshSizesDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-sizes') }}",
                type: 'GET',
                success: function(data) {
                    let $sizeSelect = $('#size_id');

                    $('#size_id').empty().append('<option disabled>Select Product Size</option>');

                    $.each(data, function(id, name) {
                        $('#size_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $sizeSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product size.');
                }
            });
        }


    });
</script>

{{-- Size Add And Dropdown Reload End --}}


{{-- Color Add And Dropdown Reload Start --}}

<script>
    $(document).ready(function() {

        $('#add_color_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('colors.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_color_submit').prop('disabled', true).find('.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_color').modal('hide');
                    $('#add_color_form')[0].reset();
                    toastr.success(
                        'Color created successfully!');

                    // Reload fragrance dropdown
                    refreshColorsDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_color_submit').prop('disabled', false).find('.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshColorsDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-colors') }}",
                type: 'GET',
                success: function(data) {
                    let $colorSelect = $('#color_id');

                    $('#color_id').empty().append('<option disabled>Select Product Color</option>');

                    $.each(data, function(id, name) {
                        $('#color_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $colorSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product color.');
                }
            });
        }


    });
</script>

{{-- Color Add And Dropdown Reload End --}}


{{-- Fragrance Add And Dropdown Reload Start --}}

<script>
    $(document).ready(function() {

        $('#add_fragrance_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('product_fragrance.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_fragrance_submit').prop('disabled', true).find(
                            '.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_fragrance').modal('hide');
                    $('#add_fragrance_form')[0].reset();
                    toastr.success(
                        'Fragrance created successfully!');

                    // Reload fragrance dropdown
                    refreshFragrancesDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_fragrance_submit').prop('disabled', false).find(
                            '.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshFragrancesDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-fragrances') }}",
                type: 'GET',
                success: function(data) {
                    let $fragranceSelect = $('#fragrance_id');

                    $('#fragrance_id').empty().append(
                        '<option disabled>Select Product Fragrance</option>');

                    $.each(data, function(id, name) {
                        $('#fragrance_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $fragranceSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product fragrance.');
                }
            });
        }


    });
</script>

{{-- Fragrance Add And Dropdown Reload End --}}


{{-- Brand Add And Dropdown Reload Start --}}

<script>
    $(document).ready(function() {

        $('#add_brand_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('brands.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_card_submit').prop('disabled', true).find('.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_brand').modal('hide');
                    $('#add_brand_form')[0].reset();
                    toastr.success(
                        'Brand created successfully!');

                    // Reload brand dropdown
                    refreshBrandsDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_card_submit').prop('disabled', false).find('.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshBrandsDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-brands') }}",
                type: 'GET',
                success: function(data) {
                    let $brandSelect = $('#brand_id');
                    $('#brand_id').empty().append('<option disabled>Select Product Brand</option>');

                    $.each(data, function(id, name) {
                        $('#brand_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            // $('#brand_id').val(selectedId).trigger('change.select2');
                            $brandSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product brands.');
                }
            });
        }


    });
</script>

{{-- Brand Add And Dropdown Reload End --}}


{{-- Type Add Start --}}

<script>
    $(document).ready(function() {

        $('#add_type_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('product_type_from_product') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_card_submit').prop('disabled', true).find('.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_type').modal('hide');
                    $('#add_type_form')[0].reset();
                    toastr.success(
                        'Type created successfully!');

                    // Reload type dropdown
                    refreshTypesDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_card_submit').prop('disabled', false).find('.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshTypesDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-types') }}",
                type: 'GET',
                success: function(data) {
                    let $typeSelect = $('#type_id');
                    $typeSelect.empty().append('<option disabled>Select Product type</option>');

                    $.each(data, function(id, name) {
                        $typeSelect.append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        // Wait for DOM update before setting value
                        setTimeout(() => {
                            $typeSelect.val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product types.');
                }
            });
        }



    });
</script>

{{-- Type Add End --}}


{{-- category Start --}}

<script>
    $(document).ready(function() {

        $('#add_category_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('categories_store.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_category_submit').prop('disabled', true).find(
                            '.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_category').modal('hide');
                    $('#add_category_form')[0].reset();
                    toastr.success(
                        'Category created successfully!');

                    // Reload brand dropdown
                    // refreshCategoryDropdown();
                    refreshCategoryDropdown(response.id);

                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_category_submit').prop('disabled', false).find(
                            '.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshCategoryDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-category') }}",
                type: 'GET',
                success: function(data) {
                    $('#category_id').empty().append(
                        '<option disabled>Select Product category</option>');

                    $.each(data, function(id, name) {
                        $('#category_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $('#category_id').val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product category.');
                }
            });
        }


    });
</script>

{{-- category End --}}


{{-- Sub category Start --}}

<script>
    $(document).ready(function() {

        $('#add_sub_category_form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('sub_category.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#new_sub_category_submit').prop('disabled', true).find(
                            '.indicator-label')
                        .text('Submitting...');
                },
                success: function(response) {
                    $('#add_sub_category').modal('hide');
                    $('#add_sub_category_form')[0].reset();
                    toastr.success(
                        'Sub Category created successfully!');

                    // Reload brand dropdown
                    // refreshCategoryDropdown();
                    refreshSubCategoryDropdown(response.id);


                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = Object.values(errors).flat().join('<br>');
                        toastr.error(errorMsg);
                    } else {
                        toastr.error('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#new_sub_category_submit').prop('disabled', false).find(
                            '.indicator-label')
                        .text('Submit');
                }
            });
        });

        function refreshSubCategoryDropdown(selectedId = null) {
            $.ajax({
                url: "{{ url('/product/ajax/product-sub-category') }}",
                type: 'GET',
                success: function(data) {
                    $('#sub_category_id').empty().append(
                        '<option disabled>Select Product Sub category</option>');

                    $.each(data, function(id, name) {
                        $('#sub_category_id').append('<option value="' + id + '">' + name +
                            '</option>');
                    });

                    if (selectedId) {
                        setTimeout(() => {
                            $('#sub_category_id').val(selectedId).trigger('change.select2');
                        }, 100);
                    }
                },
                error: function() {
                    toastr.error('Failed to reload product category.');
                }
            });
        }


    });
</script>

{{-- Sub category End --}}


{{-- Category Dropdown Reload Start --}}

{{-- Category Dropdown Reload Start --}}
<script>
    function reloadCategoryDropdown(callback = null) {
        $.ajax({
            url: "{{ url('/product/ajax/product-category') }}",
            type: "GET",
            success: function(categories) {
                let $dropdown = $('select[name="category_id_2"]');
                $dropdown.empty();
                $dropdown.append('<option selected disabled>Select Parent Category</option>');

                $.each(categories, function(key, value) {
                    $dropdown.append('<option value="' + key + '">' + value + '</option>');
                });

                // ✅ Select2 destroy করে আবার initialize করুন
                if ($dropdown.hasClass('select2-hidden-accessible')) {
                    $dropdown.select2('destroy');
                }

                $dropdown.select2({
                    dropdownParent: $('#add_sub_category'), // ✅ এটাই মূল সমাধান
                    placeholder: 'Select Parent Category',
                    allowClear: true,
                    width: '100%'
                });

                if (typeof callback === "function") callback();
            },
            error: function() {
                alert('Failed to load categories.');
            }
        });
    }

    // Modal খোলার সময় dropdown load করুন
    $('#add_sub_category').on('shown.bs.modal', function() {
        reloadCategoryDropdown();
    });

    // Dropdown change এ subcategory code fetch করুন
    $(document).on('change', 'select[name="category_id_2"]', function() {
        let categoryId = $(this).val();

        if (categoryId) {
            $.ajax({
                url: "{{ route('subcategories.generateCode') }}",
                type: "GET",
                data: { category_id: categoryId },
                success: function(data) {
                    $('input[name="sub_category_code"]').val(data.code);
                }
            });
        }
    });
</script>
{{-- Category Dropdown Reload End --}}

{{-- Category Dropdown Reload End --}}
<script>
$(document).ready(function () {

    $('#category_id').on('change', function () {

        let categoryId = $(this).val();

        $('#sub_category_id').html(
            '<option value="">Loading...</option>'
        );

        if(categoryId == '')
        {
            $('#sub_category_id').html(
                '<option value="">Select Sub Category</option>'
            );

            return;
        }

        $.ajax({
            url: "{{ route('product.subcategory.ajax', '') }}/" + categoryId,
            type: "GET",
            dataType: "json",

            success: function (response) {

                let option =
                    '<option value="">Select Sub Category</option>';

                $.each(response, function(index, row){

                    option +=
                        '<option value="'+row.id+'">'+
                        row.sub_category_name+
                        '</option>';

                });

                $('#sub_category_id').html(option);

                $('#sub_category_id').trigger('change');
            },

            error: function () {

                $('#sub_category_id').html(
                    '<option value="">Select Sub Category</option>'
                );

                alert('Sub Category Load Failed');
            }
        });

    });

});
</script>