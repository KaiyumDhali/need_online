<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Income & Expense Detail Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
    <style>
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>
</head>

<body style="font-size:12px;">
    {{-- Header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center mb-3">
        <h5 class="pdf_title">Income & Expense Detail Report</h5>
        @if ($fromDate == $toDate)
            <p>{{ \Carbon\Carbon::parse($fromDate)->translatedFormat('d F Y') }}</p>
        @else
            <p>From {{ \Carbon\Carbon::parse($fromDate)->translatedFormat('d F Y') }} to {{ \Carbon\Carbon::parse($toDate)->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <h6>Income</h6>
    <table class="table table-bordered table-striped table-sm">
        <thead class="text-center report-header">
            <tr>
                <th>Date</th>
                <th>Voucher No</th>
                <th>Account</th>
                <th>Details</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php $calcTotalIncome = 0; @endphp
            @forelse ($incomes as $income)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($income->transaction_date)->format('Y-m-d') }}</td>
                    <td>{{ $income->voucher_no }}</td>
                    <td>{{ $income->account_name }}</td>
                    <td>{{ $income->narration }}</td>
                    <td class="text-end">{{ number_format($income->amount, 2) }}</td>
                </tr>
                @php $calcTotalIncome += $income->amount; @endphp
            @empty
                <tr><td colspan="5" class="text-center">No income records found.</td></tr>
            @endforelse
            <tr>
                <td colspan="4" class="text-right font-weight-bold">Total Income</td>
                <td class="text-end font-weight-bold">{{ number_format($calcTotalIncome, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h6>Expense</h6>
    <table class="table table-bordered table-striped table-sm">
        <thead class="text-center report-header">
            <tr>
                <th>Date</th>
                <th>Voucher No</th>
                <th>Account</th>
                <th>Details</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php $calcTotalExpense = 0; @endphp
            @forelse ($expenses as $expense)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($expense->transaction_date)->format('Y-m-d') }}</td>
                    <td>{{ $expense->voucher_no }}</td>
                    <td>{{ $expense->account_name }}</td>
                    <td>{{ $expense->narration }}</td>
                    <td class="text-end">{{ number_format($expense->amount, 2) }}</td>
                </tr>
                @php $calcTotalExpense += $expense->amount; @endphp
            @empty
                <tr><td colspan="5" class="text-center">No expense records found.</td></tr>
            @endforelse
            <tr>
                <td colspan="4" class="text-right font-weight-bold">Total Expense</td>
                <td class="text-end font-weight-bold">{{ number_format($calcTotalExpense, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h6>Summary</h6>
    <table class="table table-bordered table-sm text-right">
        <tbody>
           
            <tr>
                <th class="text-right">Total Sales</th>
                <td>{{ number_format($totalSales, 2) }}</td>
            </tr>
            <tr>
                <th class="text-right">Total Purchase</th>
                <td>{{ number_format($totalPurchase, 2) }}</td>
            </tr>
             <tr>
                <th class="text-right">Total Income</th>
                <td>{{ number_format($calcTotalIncome, 2) }}</td>
            </tr>
            <tr>
                <th class="text-right">Total Expense</th>
                <td>{{ number_format($calcTotalExpense, 2) }}</td>
            </tr>
            <tr>
                <th class="text-right">Gross Profit (Sales - COGS)</th>
                <td>{{ number_format($grossProfit, 2) }}</td>
            </tr>
            <tr>
                <th class="text-right">Net Profit (Gross Profit + Income - Expense)</th>
                <td><strong>{{ number_format($profit, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- Footer --}}
    @include('pages.pdf.partials.footer_pdf')

</body>

</html>
