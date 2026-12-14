<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }
        .table > :not(caption) > * > * {
            padding: 0.3rem !important;
        }
        .dataTables_filter {
            float: right;
            margin-bottom: 10px;
        }
        .dataTables_buttons {
            float: left;
        }
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            padding: 5px 12px;
            font-size: 1rem;
        }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Income and Expense Detail Report</h4>
               
                         <a href="{{ route('report.income-expense-detail.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a> 
                    </div>
                </div>

                <div class="card-body p-5">
                    <form method="GET" action="{{ route('report.income-expense-detail') }}" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-2 align-self-end d-grid">
                            <button class="btn btn-primary">Filter</button>
                        </div>
                    </form>

                    {{-- Income Table --}}
                    <h5 class="fw-bold mt-4">Income</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher No</th>
                                    <th>Account</th>
                                    <th>Details</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incomes as $row)
                                <tr>
                                    <td>{{ $row->transaction_date }}</td>
                                    <td>{{ $row->voucher_no }}</td>
                                    <td>{{ $row->account_name }}</td>
                                    <td>{{ $row->narration }}</td>
                                    <td class="text-end">{{ number_format($row->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Expense Table --}}
                    <h5 class="fw-bold mt-4">Expense</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher No</th>
                                    <th>Account</th>
                                    <th>Details</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenses as $row)
                                <tr>
                                    <td>{{ $row->transaction_date }}</td>
                                    <td>{{ $row->voucher_no }}</td>
                                    <td>{{ $row->account_name }}</td>
                                    <td>{{ $row->narration }}</td>
                                    <td class="text-end">{{ number_format($row->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Summary Table --}}
                    <h5 class="fw-bold mt-4">Summary</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-end">
                            <tr>
                                <th>Total Sales</th>
                                <td>{{ number_format($totalSales, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total Purchase</th>
                                <td>{{ number_format($totalPurchase, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total Income</th>
                                <td>{{ number_format($totalIncome, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total Expense</th>
                                <td>{{ number_format($totalExpense, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total Profit</th>
                                <td class="fw-bold">{{ number_format($profit, 2) }}</td>
                            </tr>
                        </table>
                    </div>

                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div>
    </div>
</x-default-layout>
