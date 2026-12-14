<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #16342A;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .pdf-title-block {
            text-align: center;
            margin: 18px 0 14px;
        }
        .pdf-eyebrow {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #8A6A2E;
            font-weight: bold;
        }
        .pdf-title {
            font-size: 22px;
            font-weight: bold;
            margin: 4px 0;
        }
        .pdf-date {
            font-size: 11px;
            color: #3E5347;
        }
        .pdf-rule {
            width: 60px;
            height: 2px;
            background: #A8823C;
            margin: 8px auto 0;
        }

        table.stats {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.stats td {
            border: 1px solid #D4CBB4;
            padding: 8px 12px;
            width: 25%;
            font-size: 11px;
        }
        table.stats td.label { color: #3E5347; }
        table.stats td.value { font-weight: bold; text-align: right; }

        table.ledger {
            width: 100%;
            border-collapse: collapse;
        }
        table.ledger td {
            vertical-align: top;
            width: 50%;
            padding: 0 10px;
        }
        table.ledger table {
            width: 100%;
            border-collapse: collapse;
        }
        .col-title {
            font-size: 13px;
            font-weight: bold;
            font-style: italic;
            text-align: center;
            padding-bottom: 6px;
            border-bottom: 2px solid #16342A;
            margin-bottom: 4px;
        }
        .col-title.out { border-bottom-color: #9B4A3F; }
        table.line-table td {
            padding: 5px 2px;
            border-bottom: 1px dotted #D4CBB4;
            font-size: 11px;
        }
        table.line-table td.val { text-align: right; font-weight: 500; }
        .total-row td {
            border-top: 2px solid #16342A;
            border-bottom: none;
            font-weight: bold;
            padding-top: 8px;
            font-size: 12px;
        }
        .total-row.out td { border-top-color: #9B4A3F; }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #D4CBB4;
        }
        .summary-table td {
            padding: 6px 4px;
            font-size: 12px;
        }
        .summary-table td.val { text-align: right; font-weight: bold; }
        .neg { color: #9B4A3F; }

        .final-box {
            margin-top: 14px;
            background: #16342A;
            color: #F7F3EA;
            padding: 14px 18px;
            border-radius: 3px;
        }
        .final-box table { width: 100%; }
        .final-label { font-size: 14px; font-style: italic; }
        .final-value { font-size: 20px; font-weight: bold; text-align: right; color: #F0DFB4; }

        .mismatch-box {
            margin-top: 16px;
            padding: 10px 14px;
            border: 1px solid #9B4A3F;
            background: #FBF2F0;
        }
        .mismatch-box .heading { color: #9B4A3F; font-weight: bold; font-size: 11px; margin-bottom: 6px; }
        table.mismatch-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        table.mismatch-table th { text-align: left; border-bottom: 1px solid #D4CBB4; padding: 3px; }
        table.mismatch-table td { padding: 4px 3px; border-bottom: 1px dotted #D4CBB4; }
        table.mismatch-table td.diff { color: #9B4A3F; font-weight: bold; }

        .footer-note {
            text-align: center;
            font-size: 9px;
            color: #3E5347;
            font-style: italic;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    @include('pages.pdf.partials.header_pdf')

    <div class="pdf-title-block">
        <div class="pdf-eyebrow">Ledger &middot; Cash Book</div>
        <div class="pdf-title">Daily Cash Summary</div>
        <div class="pdf-date">{{ \Carbon\Carbon::parse($reportDate)->format('l, d F Y') }}</div>
        <div class="pdf-rule"></div>
    </div>

    <table class="stats">
        <tr>
            <td class="label">Today Sales</td>
            <td class="value">{{ number_format($todaySales, 2) }}</td>
            <td class="label">Today Purchase</td>
            <td class="value">{{ number_format($todayPurchase, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Sales Due</td>
            <td class="value">{{ number_format($salesDue, 2) }}</td>
            <td class="label">Purchase Due</td>
            <td class="value">{{ number_format($purchaseDue, 2) }}</td>
        </tr>
    </table>

    <table class="ledger">
    <tr>
        <td>
            <div class="col-title">Cash In</div>
            <table class="line-table">
                <tr><td>Cash Sales Received</td><td class="val">{{ number_format($salePaymentCash, 2) }}</td></tr>
                <tr><td>Mobile Banking Sales Received</td><td class="val">{{ number_format($mobileReceived, 2) }}</td></tr>
                <tr><td>Bank Sales Received</td><td class="val">{{ number_format($BankReceived, 2) }}</td></tr>
                <tr><td>Collection/Received</td><td class="val">{{ number_format($todaycollection, 2) }}</td></tr>
                <tr><td>Others Income</td><td class="val">{{ number_format($otherIncome, 2) }}</td></tr>
                <tr><td>Mobile Banking/Bank Withdraw</td><td class="val">{{ number_format($bankwithdrow, 2) }}</td></tr>
                <tr><td>Pur Return Amount</td><td class="val">{{ number_format($todayPurchasereturn, 2) }}</td></tr>
                <tr><td>Receive From Employee</td><td class="val">{{ number_format($receiveFromEmployee, 2) }}</td></tr>
                <!-- <tr><td>Mobile Banking</td><td class="val">{{ number_format($receiveFrommobilebanking, 2) }}</td></tr> -->
                <tr class="total-row"><td>Total</td><td class="val">{{ number_format($cashintotal, 2) }}</td></tr>
            </table>
        </td>
        <td>
            <div class="col-title out">Cash Out</div>
            <table class="line-table">
                <tr><td>Purchase Cash Payment</td><td class="val">{{ number_format($PurchasePaymentcash, 2) }}</td></tr>
                <tr><td>Purchase Mobile Banking Payment</td><td class="val">{{ number_format($mobilePayment, 2) }}</td></tr>
                <tr><td>Purchase Bank Payment</td><td class="val">{{ number_format($BankPayment, 2) }}</td></tr>
                <tr><td>Due Payment</td><td class="val">{{ number_format($todayPayment, 2) }}</td></tr>
                <tr><td>Expense</td><td class="val">{{ number_format($otherExpense, 2) }}</td></tr>
                <tr><td>Salary OR Bonus</td><td class="val">0.00</td></tr>
                <tr><td>Mobile Banking/Bank Deposit</td><td class="val">{{ number_format($BankDeposit, 2) }}</td></tr>
                <tr><td>Sales Return Amount</td><td class="val">{{ number_format($todaySalesreturn, 2) }}</td></tr>
                <tr><td>Employee Advance</td><td class="val">{{ number_format($PaymenttoEmployee, 2) }}</td></tr>
                <tr class="total-row out"><td>Total</td><td class="val">{{ number_format($totalout, 2) }}</td></tr>
            </table>
        </td>
    </tr>
</table>

    <table class="summary-table">
        <tr>
            <td>Today's Summary</td>
            <td class="val {{ $todaysSummary < 0 ? 'neg' : '' }}">
                {{ $todaysSummary < 0 ? '-' : '' }}{{ number_format(abs($todaysSummary), 2) }}
            </td>
        </tr>
        <tr>
            <td>Closing Amount ({{ \Carbon\Carbon::parse($previousClosingDate)->format('Y-m-d') }})</td>
            <td class="val">{{ number_format($previousClosingAmount, 2) }}</td>
        </tr>
    </table>

    <div class="final-box">
        <table>
            <tr>
                <td class="final-label">Cash In Hand</td>
                <td class="final-value">{{ number_format($cashInHand, 2) }}</td>
            </tr>
        </table>
    </div>

    @if($mismatchDates->count() > 0)
        <div class="mismatch-box">
            <div class="heading">There are closing mismatches on these dates, as some transactions remain unclosed.:</div>
            <table class="mismatch-table">
                <thead>
                    <tr><th>Date</th><th>Pending Txn</th><th>Difference Amount</th></tr>
                </thead>
                <tbody>
                    @foreach($mismatchDates as $m)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($m->transaction_date)->format('d-m-Y') }}</td>
                            <td>{{ $m->pending_count }}</td>
                            <td class="diff">{{ $m->difference_amount > 0 ? '+' : '' }}{{ number_format($m->difference_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="footer-note">— end of day ledger —</div>
@include('pages.pdf.partials.footer_pdf')
</body>
</html>