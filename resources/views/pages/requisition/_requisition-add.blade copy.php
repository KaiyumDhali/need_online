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
                        <input type="text" name="requisition_for" class="form-control form-control-sm"
                            value="{{ old('requisition_for') }}" required>
                        @error('requisition_for')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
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


    <!-- ✅ jQuery and Typeahead.js loaded FIRST -->
<!-- jQuery (must come first) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Typeahead.js full bundle (not core-only) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

    <!-- ✅ Pass product names to JavaScript -->
    <script>
        const productNames = @json($productNames);
    </script>

    <!-- ✅ Typeahead & Dynamic Row Initialization -->
<script>
    let rowIdx = 1;

    function initTypeahead() {
        $('input[name^="items"][name$="[item_name]"]').each(function () {
            const $input = $(this);

            if ($input.data('ttTypeahead')) {
                $input.typeahead('destroy');
            }

            const productList = new Bloodhound({
                datumTokenizer: Bloodhound.tokenizers.whitespace,
                queryTokenizer: Bloodhound.tokenizers.whitespace,
                local: productNames
            });

            $input.typeahead({
                hint: true,
                highlight: true,
                minLength: 1
            }, {
                name: 'products',
                source: productList
            });
        });
    }

    $(document).ready(function () {
        initTypeahead();

        $('#add-row').on('click', function () {
            const newRow = $(`
                <tr>
                    <td><input type="text" name="items[${rowIdx}][item_name]" class="form-control form-control-sm" required></td>
                    <td><input type="text" name="items[${rowIdx}][description]" class="form-control form-control-sm"></td>
                    <td><input type="number" name="items[${rowIdx}][quantity]" class="form-control form-control-sm" value="1" required></td>
                    <td><input type="text" name="items[${rowIdx}][unit]" class="form-control form-control-sm" value="pcs" required></td>
                    <td><input type="date" name="items[${rowIdx}][required_date]" class="form-control form-control-sm"></td>
                    <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                </tr>
            `);
            $('#requisition-rows').append(newRow);
            rowIdx++;
            setTimeout(initTypeahead, 50); // wait for DOM update
        });

        $(document).on('click', '.remove-row', function () {
            $(this).closest('tr').remove();
        });
    });
</script>




</x-default-layout>
