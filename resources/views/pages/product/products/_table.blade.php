<!--begin::Table-->
<table class="table table-bordered align-middle table-row-dashed fs-6 gy-5">
    <!--begin::Table head-->
    <thead class="bg-gray-200">
        <tr class="text-start fw-bold fs-7 text-uppercase gs-0 ">
            <th style="width: 20px">ID</th>
            <th class="min-w-100px">Product Name</th>
            <th style="width: 60px">Status</th>
            <th class="w-100px">Code</th>
            <th style="width: 50px">Unit</th>
            <th class="min-w-100px">Product Type</th>
            <th class="min-w-100px">Category</th>
            <th style="width: 110px">Purchase Price</th>
            <th style="width: 110px">Sales Price</th>
            <th style="width: 110px">Current Stock</th>
            <th class="text-center" style="width: 300px">Actions</th>
        </tr>
    </thead>
    <!--end::Table head-->
    <!--begin::Table body-->
    <tbody class="fw-semibold text-gray-600">
        @forelse ($products as $product)
            <tr>
                <td>
                    <a>{{ $product->id }}</a>
                </td>
                <td>
                    <a class="text-dark text-hover-primary">{{ $product->product_name }}</a>
                </td>
                <td>
                    <div class="badge badge-light-{{ $product->status == 1 ? 'success' : 'info' }}">
                        {{ $product->status == 1 ? 'Active' : 'Disabled' }}</div>
                </td>
                <td>
                    @if (!is_null($product) && !is_null($product->product_code))
                        <span class="">
                            <span class="">{{ $product->product_code }}</span>
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C128', 1.5, 30, 'black') !!}
                        </span>
                    @endif
                </td>
                <td>{{ $product->unit_name }}</td>
                <td>{{ $product->type_name }}</td>
                <td>{{ $product->category_name }}</td>
                <td>{{ $product->purchase_price }}</td>
                <td>{{ $product->sales_price }}</td>
                <td>{{ $product->current_stock }}</td>

                <td class="text-end">
                    <div class="d-flex flex-row-reverse">
                        @can('barcode print')
                            <a class="btn btn-sm btn-primary py-2 mx-1" target="_blank"
                                href="{{ route('barcode_pdf', $product->id) }}" class="menu-link px-3">Barcode
                                Print</a>
                        @endcan
                        @can('read product')
                            <a class="btn btn-sm btn-info py-2 mx-1" href="{{ route('products.show', $product->id) }}"
                                class="menu-link px-3">View</a>
                        @endcan
                        @can('write product')
                            <a class="btn btn-sm btn-success py-2 mx-1"
                                href="{{ route('products.edit', $product->id) }}" class="menu-link px-3">Edit</a>
                        @endcan
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11" class="text-center py-10">No products found.</td>
            </tr>
        @endforelse
    </tbody>
    <!--end::Table body-->
</table>
<!--end::Table-->

<!--begin::Pagination-->
<div class="d-flex justify-content-between align-items-center mt-5">
    <div class="text-muted">
        Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }}
        of {{ $products->total() }} entries
    </div>
    <div>
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
<!--end::Pagination-->