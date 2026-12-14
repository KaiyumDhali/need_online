<x-default-layout>
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title">New Product Requisition</h3>
        </div>

        <div class="card-body pt-0">

            <form action="{{ route('product_requisition.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-4">

                    <!-- Requisition No -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Requisition No</label>
                        <input type="text" name="requisition_no" class="form-control form-control-sm"
                            value="{{ $newReqNo }}" required>
                        @error('requisition_no')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Requisition For -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Requisition For</label>
                        <select class="form-control form-control-sm" name="requisition_for">
                            <option selected disabled>-- Select an Employee --</option>
                            @foreach ($employees as $id => $name)
                                <option value="{{ $name }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <table class="table table-bordered table-sm align-middle" id="requisition-grid">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 25%">Item Name</th>
                            <th style="width: 30%">Description</th>
                            <th style="width: 10%">Qty</th>
                            <th style="width: 10%">Unit</th>
                            <th style="width: 15%">Required Date</th>
                            <th style="width: 10%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="requisition-rows">
                        <tr>
                            <td><input type="text" name="items[0][item_name]" class="form-control form-control-sm"
                                    required></td>
                            <td><input type="text" name="items[0][description]" class="form-control form-control-sm">
                            </td>
                            <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm"
                                    value="1" required></td>
                            <td><input type="text" name="items[0][unit]" class="form-control form-control-sm"
                                    value="pcs" required></td>
                            <td><input type="date" name="items[0][required_date]"
                                    class="form-control form-control-sm"></td>
                            <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                        </tr>
                    </tbody>
                </table>

                <div class="mb-3">
                    <button type="button" class="btn btn-light btn-sm" id="add-row">+ Add Item</button>
                </div>

                <div class="text-end">
                    <a href="{{ route('product_requisition.index') }}" class="btn btn-light btn-sm me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm">Submit Requisition</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let rowIdx = 1;
        document.getElementById('add-row').addEventListener('click', function() {
            const tableBody = document.getElementById('requisition-rows');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" name="items[${rowIdx}][item_name]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="items[${rowIdx}][description]" class="form-control form-control-sm"></td>
                <td><input type="number" name="items[${rowIdx}][quantity]" class="form-control form-control-sm" value="1" required></td>
                <td><input type="text" name="items[${rowIdx}][unit]" class="form-control form-control-sm" value="pcs" required></td>
                <td><input type="date" name="items[${rowIdx}][required_date]" class="form-control form-control-sm"></td>
                <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
            `;
            tableBody.appendChild(newRow);
            rowIdx++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
            }
        });
    </script>
</x-default-layout>
