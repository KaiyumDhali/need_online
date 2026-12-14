<x-default-layout>
<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--single {
        height: 31px !important;
        border: 1px solid #dbdfe9;
        border-radius: 0.475rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 29px !important;
        padding-left: 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px !important;
    }
</style>
<h3>Stock Report</h3>

<div class="card shadow-sm mb-5">
    <div class="card-body">

        <form method="GET" action="{{ route('stock.report') }}">

            <div class="row g-4 align-items-end">

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control form-control-sm"
                           value="{{ request('from_date', $fromDate ?? now()->toDateString()) }}">
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control form-control-sm"
                           value="{{ request('to_date', $toDate ?? now()->toDateString()) }}">
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">Category</label>

                    <select name="category_id"
                            id="categoryDropdown"
                            class="form-select form-select-sm"
                            data-control="select2">

                        <option value="">All Categories</option>

                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">Sub Category</label>

                    <select name="sub_category_id"
                            id="subCategoryDropdown"
                            class="form-select form-select-sm"
                            data-control="select2">

                        <option value="">All Sub Categories</option>

                        @foreach($subCategories as $sub)
                            <option value="{{ $sub->id }}"
                                {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                {{ $sub->sub_category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">Brand</label>

                    <select name="brand_id"
                            id="brandDropdown"
                            class="form-select form-select-sm"
                            data-control="select2">

                        <option value="">All Brands</option>

                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->brand_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">Product</label>

                    <select id="productDropdown"
                            name="product_id"
                            class="form-select form-select-sm"
                            style="width:100%">
                        <option value="">All Products</option>
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold">Show Per Page</label>

                    <select name="per_page"
                            class="form-select form-select-sm"
                            onchange="this.form.submit()">

                        @foreach([25, 50, 100, 200, 500, 1000] as $size)
                            <option value="{{ $size }}"
                                {{ request('per_page', 100) == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach

                        <option value="all"
                            {{ request('per_page') == 'all' ? 'selected' : '' }}>
                            All
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 justify-content-end">

                        <a href="{{ route('stock.report') }}"
                           class="btn btn-sm btn-light-danger">
                            Reset
                        </a>

                        <button type="submit"
                                class="btn btn-sm btn-primary">
                            <i class="fa fa-search me-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('stock.report.pdf', request()->all()) }}"
                           target="_blank"
                           class="btn btn-sm btn-success">

                            <i class="fa fa-file-pdf me-1"></i>
                            Download PDF
                        </a>

                    </div>
                </div>

            </div>

        </form>

    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-secondary">
        <tr>
            <th>SL</th>
            <th>Product</th>
            <th>Category</th>
            <th>Sub Category</th>
            <th>Brand</th>
            <th>Previous Stock</th>
            <th>Purchase</th>
            <th>Purchase Return</th>
            <th>Sale</th>
            <th>Sales Return</th>
            
            <!-- <th>New Product Replace delivery</th> -->
            <!-- <th>Current Supplier Replace Received</th> -->
            <th>Current Stock</th>
        </tr>
    </thead>
    <tbody>
@foreach($report as $key => $row)
<tr>
    <td>
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $key + 1 + ($products->currentPage()-1)*$products->perPage() }}
        @else
            {{ $key + 1 }}
        @endif
    </td>
    <td>{{ $row['product_name'] }}</td>
    <td>{{ $row['category'] }}</td>
    <td>{{ $row['sub_category'] }}</td>
    <td>{{ $row['brand'] }}</td>
    <td>{{ $row['previous_stock'] }}</td>
    <td>{{ $row['currentpurchase'] }}</td>
    <td>{{ $row['PurReturn'] }}</td>
    <td>{{ $row['total_sale'] }}</td>
    <td>{{ $row['total_return'] }}</td>
    <!-- <td>{{ $row['client_replace'] ?? 0 }}</td> -->
    <!-- <td>{{ $row['supplier_replace'] ?? 0 }}</td> -->
    <td><strong>{{ $row['current_stock'] }}</strong></td>
</tr>
@endforeach
</tbody>
</table>

{{-- Pagination links --}}
@if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="mt-3 mb-10">
        {{ $products->appends(request()->all())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endif
<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const category = document.querySelector('select[name="category_id"]');
    const subCategory = document.querySelector('select[name="sub_category_id"]');
    const brand = document.querySelector('select[name="brand_id"]');

    $('#productDropdown').select2({
        placeholder: 'Select product',
        allowClear: true,
        ajax: {
            url: '{{ route("stock.products.filter") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    search: params.term || '',   // typed text
                    category_id: category.value,
                    sub_category_id: subCategory.value,
                    brand_id: brand.value
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(product) {
                        return {
                            id: product.id,
                            text: product.product_name
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 1
    });

    // On category/subcategory/brand change → clear selection
    function filterProducts() {
        $('#productDropdown').val(null).trigger('change');
    }

    category.addEventListener('change', filterProducts);
    subCategory.addEventListener('change', filterProducts);
    brand.addEventListener('change', filterProducts);
});
</script>

</x-default-layout>