<x-default-layout>
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title">Edit Product Requisition Items</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('product_requisition.update', $requisition->requisition_no) }}" method="POST">
                @csrf
                @method('PUT')


                <div class="row mb-4">
                    <div class="col-md-4"><strong>Requisition No:</strong> {{ $requisition->requisition_no }}</div>
                    <div class="col-md-4"><strong>Requisition For:</strong> {{ $requisition->requisition_for }}
                    </div>
                    <div class="col-md-4"><strong>Submited By:</strong>
                        {{ $requisition->submitedBy->name ?? 'N/A' }}</div>
                </div>

                <input type="hidden" name="requisition_no" value="{{ $requisition->requisition_no }}">
                <input type="hidden" name="requisition_for" value="{{ $requisition->requisition_for }}">
                <input type="hidden" name="requested_by" value="{{ $requisition->requested_by }}">


                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Item Name</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Required Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="item-rows">
                        @foreach ($items as $index => $item)
                            <tr>
                                <td class="row-index">{{ $index + 1 }}</td>
                                <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                <td><input type="text" name="items[{{ $index }}][item_name]"
                                        value="{{ $item->item_name }}" class="form-control form-control-sm" required>
                                </td>
                                <td><input type="text" name="items[{{ $index }}][description]"
                                        value="{{ $item->description }}" class="form-control form-control-sm"></td>
                                <td><input type="number" name="items[{{ $index }}][quantity]"
                                        value="{{ $item->quantity }}" class="form-control form-control-sm" required>
                                </td>
                                <td><input type="text" name="items[{{ $index }}][unit]"
                                        value="{{ $item->unit }}" class="form-control form-control-sm" required></td>
                                <td><input type="date" name="items[{{ $index }}][required_date]"
                                        value="{{ $item->required_date }}" class="form-control form-control-sm"></td>
                                <td><button type="button" class="btn btn-sm btn-danger remove-item">🗑</button></td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <div class="mb-2">
                    <button type="button" class="btn btn-light btn-sm" id="add-item-row">+ Add New Item</button>
                </div>


                {{-- <div class="text-end mt-3">
                    <a href="{{ route('product_requisition.index') }}" class="btn btn-light btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm">Update Items</button>
                </div>

            </form>

            <div class="text-end mt-3">
                <form action="{{ route('requisitionApproved', $requisition->requisition_no) }}" method="POST"
                    class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-bg-warning btn-sm">Approve</button>
                </form>
            </div> --}}




                <div class="text-end mt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('product_requisition.index') }}" class="btn btn-light btn-sm">Cancel</a>

                    <button type="submit" class="btn btn-primary btn-sm">Update Items</button>
            </form>

            <form action="{{ route('requisitionApproved', $requisition->requisition_no) }}" method="POST"
                class="d-inline">
                @csrf
                <button type="submit" class="btn btn-bg-warning btn-sm"
                    {{ ($requisition->status ?? '') === 'Approved' ? 'disabled' : '' }}>
                    {{ ($requisition->status ?? '') === 'Approved' ? 'Approved' : 'Approve' }}
                </button>
            </form>

        </div>




    </div>
    </div>
</x-default-layout>

<script>
    let newIndex = {{ count($items) }};

    document.getElementById('add-item-row').addEventListener('click', function() {
        const tbody = document.getElementById('item-rows');
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="row-index"></td>
            <td><input type="text" name="items[${newIndex}][item_name]" class="form-control form-control-sm" required></td>
            <td><input type="text" name="items[${newIndex}][description]" class="form-control form-control-sm"></td>
            <td><input type="number" name="items[${newIndex}][quantity]" value="1" class="form-control form-control-sm" required></td>
            <td><input type="text" name="items[${newIndex}][unit]" value="pcs" class="form-control form-control-sm" required></td>
            <td><input type="date" name="items[${newIndex}][required_date]" class="form-control form-control-sm"></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-item">🗑</button></td>
        `;

        tbody.appendChild(newRow);
        updateRowIndices();
        newIndex++;
    });

    function updateRowIndices() {
        const rows = document.querySelectorAll('#item-rows tr');
        rows.forEach((row, i) => {
            const indexCell = row.querySelector('.row-index');
            if (indexCell) {
                indexCell.textContent = i + 1;
            }
        });
    }

    // Call it once in case DOM needs cleanup
    updateRowIndices();


    // Handle remove item row
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            const row = e.target.closest('tr');
            // If the row contains an existing item ID, mark it for deletion
            const hiddenIdInput = row.querySelector('input[name^="items"][name$="[id]"]');
            if (hiddenIdInput) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `deleted_ids[]`;
                input.value = hiddenIdInput.value;
                document.querySelector('form').appendChild(input);
            }

            row.remove();
            updateRowIndices();
        }
    });
</script>
