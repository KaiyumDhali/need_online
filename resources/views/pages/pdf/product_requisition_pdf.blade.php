{{-- @php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
@endphp --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Finish Good Wise Stock Report</title>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>

        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}

    </style>

</head>

<body style="font-size:10px">
    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')
   
    <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <strong>Requisition No:</strong> {{ $productRequisition[0]->requisition_no }}
                </div>
                <div class="col-md-4">
                    <strong>Requisition For:</strong> {{ $productRequisition[0]->requisition_for }}
                </div>
                <div class="col-md-4">
                    <strong>Submited By:</strong> {{ $productRequisition[0]->submitedBy->name ?? 'N/A' }}
                </div>
                <div class="col-md-4">
                    <strong>Requested Date:</strong> {{ $productRequisition[0]->created_at->format('Y-m-d') }}
                </div>
                <div class="col-md-4">
                    <strong>Status:</strong> {{ $productRequisition[0]->status ?? 'N/A' }}
                </div>
            </div>

            <h6 class="mb-3">Requested Items</h6>
            <table class="table table-bordered table-striped table-sm table-hover">
                <thead class="text-center text-uppercase text-center report-header">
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
                    @foreach ($productRequisition as $index => $item)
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


        </div>

    {{-- include footer --}}
    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
