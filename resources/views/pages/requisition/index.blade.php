<x-default-layout>
    <style>
        .table>:not(caption)>*>* {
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
    </style>

    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Product Requisitions</h1>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">


                    {{-- <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <!-- Search Icon SVG -->
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <input type="text" class="form-control form-control-solid w-250px ps-14 p-2"
                                placeholder="Search requisition..." />
                        </div>
                    </div> --}}

                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        {{-- <div class="w-150px">
                            <select class="form-select p-2 form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="Status">
                                <option value="all">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="fulfilled">Fulfilled</option>
                            </select>
                        </div> --}}

                        @can('create requisition')
                            <a href="{{ route('product_requisition.create') }}" class="btn btn-sm btn-primary">
                                New Requisition
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="card-body pt-0">
                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-5" id="requisition_table">
                        <thead class="bg-gray-200">
                            <tr class="text-center text-uppercase fw-bold fs-7 gs-0">
                                <th class="text-center">ID</th>
                                <th class="text-center">Requisition No</th>
                                <th class="text-center">Requested Date</th>
                                <th class="text-center">Requisition For</th>
                                <th class="text-center">Submited By</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>

                        </thead>
                        <tbody class="fw-semibold text-gray-600">
                            @php $i = 1; @endphp
                            @foreach ($requisitions as $reqNo => $group)
                                @php
                                    $first = $group->first();
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $i++ }}</td>
                                    <td class="text-center">{{ $reqNo }}</td>
                                    <td class="text-center">{{ $first->created_at->format('Y-m-d') }}</td>
                                    <td class="text-center">{{ $first->requisition_for ?? 'N/A' }}</td>
                                    <td class="text-center">{{ $first->submitedBy->name ?? 'N/A' }}</td>
                                    <td class="text-center"><span
                                            class="{{ ($first->status ?? '') === 'Approved' ? 'text-success' : 'text-danger' }}">
                                            {{ $first->status ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-center">

                                        <form action="{{ route('requisitionApproved', $reqNo) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-sm btn btn-bg-warning py-2 mx-1"
                                                {{ ($first->status ?? '') === 'Approved' ? 'disabled' : '' }}>
                                                Approve
                                            </button>
                                        </form>


                                        <a href="{{ route('product_requisition.show', $first->id) }}"
                                            class="btn btn-sm btn-info py-2 mx-1">View</a>
                                        {{-- @can('update Product Requisition') --}}
                                        <a href="{{ route('product_requisition.edit', $reqNo) }}"
                                            class="btn btn-sm btn-success py-2 mx-1">Edit</a>
                                        {{-- @endcan --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</x-default-layout>


<script type="text/javascript">
    var name = 'NRB Telecom Ltd.';
    name += `\n Requisition Report`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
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
                    extend: 'pdf',
                    text: 'PDF',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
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
        }
    };

    var table = $('#requisition_table').DataTable(dataTableOptions);
</script>
