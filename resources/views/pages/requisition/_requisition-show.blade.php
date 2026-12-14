<x-default-layout>
    <div class="card card-flush">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h1 class="page-heading text-dark fw-bold fs-3 my-0">
                Product Requisition Details
            </h1>
            <a href="{{ route('product_requisition_pdf', ['requisitionNo' => $requisition->requisition_no]) }}" id="downloadPdf" name="downloadPdf" type="button"
                class="btn btn-sm btn-primary d-flex align-items-center gap-2 mt-3 mt-md-0" target="_blank">
                <i class="fas fa-file-pdf"></i> PDF Download
            </a>
        </div>


        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <strong>Requisition No:</strong> {{ $requisition->requisition_no }}
                </div>
                <div class="col-md-4">
                    <strong>Requisition For:</strong> {{ $requisition->requisition_for }}
                </div>
                <div class="col-md-4">
                    <strong>Submited By:</strong> {{ $requisition->submitedBy->name ?? 'N/A' }}
                </div>
                <div class="col-md-4 mt-2">
                    <strong>Requested Date:</strong> {{ $requisition->created_at->format('Y-m-d') }}
                </div>
                <div class="col-md-4 mt-2">
                    <strong>Status:</strong> {{ $requisition->status ?? 'N/A' }}
                </div>
            </div>

            <h5 class="mb-3">Requested Items</h5>
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Required Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->unit }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->required_date)->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 text-end">
                <a href="{{ route('product_requisition.index') }}" class="btn btn-sm btn-primary">Back</a>
            </div>
        </div>
    </div>
</x-default-layout>
