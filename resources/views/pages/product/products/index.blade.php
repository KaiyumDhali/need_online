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

    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Add Product</h1>
                <!--end::Title-->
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
            <!--begin::Products-->
            <div class="card card-flush">

                <!--begin::Card header-->
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                                class="form-control form-control-solid ps-14 p-2"
                                style="width: 250px; min-width: 250px; max-width: 600px; transition: width 0.2s ease;"
                                placeholder="Search Report" autocomplete="off" />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--end::Card title-->

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <!--begin::Filter-->
                        <div class="w-150px">
                            <select name="status" id="statusSelect" class="form-select p-2 form-select-solid"
                                data-control="select2" data-hide-search="true" data-placeholder="Status">
                                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>
                                    Status</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active
                                </option>
                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Disabled
                                </option>
                            </select>
                        </div>
                        <!--end::Filter-->

                        @can('create product')
                            <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">Add
                                Product</a>
                        @endcan
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <div id="productsTableWrapper">
                        @include('pages.product.products._table')
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->

    {{-- Barcode QRCode Print --}}
    <div class="modal fade" id="productPrintQuantity" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Barcode QRCode Print Quantity</h2>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <form class="add-product__form" id="productPrintQuantityForm" action="" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal__body">
                            <div class="modal__container">
                                <div class="row">
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label form-label--sm">Product Serial</label>
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="product_serial" value=""
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label form-label--sm">Print Quantity</label>
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="quantity" value=""
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <div class="modal__container">
                                <div class="modal__footer-buttons">
                                    <div class="modal__footer-button"></div>
                                    <div class="modal__footer-button d-flex">
                                        <input type="hidden" name="print_type" id="printType" value="1">
                                        <button type="submit" class="button button--primary button--block"
                                            onclick="setPrintType(1)">
                                            <span class="button__text">Barcode & QR</span>
                                        </button>
                                        <button type="submit" class="button button--primary button--block mx-3"
                                            onclick="setPrintType(2)">
                                            <span class="button__text">Barcode</span>
                                        </button>
                                        <button type="submit" class="button button--primary button--block"
                                            onclick="setPrintType(3)">
                                            <span class="button__text">QR</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Barcode QRCode Print --}}

</x-default-layout>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const statusSelect = document.getElementById('statusSelect');
        const tableWrapper = document.getElementById('productsTableWrapper');
        let searchTimer;

        function loadProducts(url = null) {
            const params = new URLSearchParams();
            if (searchInput.value) params.append('search', searchInput.value);
            if (statusSelect.value && statusSelect.value !== 'all') params.append('status', statusSelect.value);

            const baseUrl = url ? url.split('?')[0] : "{{ route('products.index') }}";
            const existingParams = url ? new URLSearchParams(url.split('?')[1] || '') : new URLSearchParams();
            const page = existingParams.get('page');
            if (page) params.append('page', page);

            const finalUrl = baseUrl + '?' + params.toString();

            fetch(finalUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.text())
                .then(html => {
                    tableWrapper.innerHTML = html;
                    attachPaginationEvents();
                    window.history.pushState({}, '', finalUrl);
                })
                .catch(err => console.error('Load error:', err));
        }

        // Search input - width auto-grow + debounce diye AJAX load
        searchInput.addEventListener('input', function () {
            const newWidth = Math.min(600, Math.max(250, this.value.length * 9 + 100));
            this.style.width = newWidth + 'px';

            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                loadProducts();
            }, 500);
        });

        // Enter chaplei jeno form submit na hoy (page reload atkano)
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimer);
                loadProducts();
            }
        });

        // Status filter change
        statusSelect.addEventListener('change', function () {
            loadProducts();
        });

        // Pagination links AJAX diye handle kora
        function attachPaginationEvents() {
            tableWrapper.querySelectorAll('.pagination a').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    loadProducts(this.href);
                });
            });
        }

        attachPaginationEvents();

        // Page load howar somoy search value thakle width set kora
        if (searchInput.value.length > 0) {
            const newWidth = Math.min(600, Math.max(250, searchInput.value.length * 9 + 100));
            searchInput.style.width = newWidth + 'px';
        }
    });
</script>