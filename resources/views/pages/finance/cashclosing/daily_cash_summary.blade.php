@php
            $currentDate = now()->toDateString();
            // $coustomerCount = \App\Models\Customer::where('status', 1)->get()->count();
            // $supplierCount = \App\Models\Supplier::where('status', 1)->get()->count();
            $coustomerCount = \App\Models\FinanceAccount::where('account_status', 1)
                ->where('account_group_code', '100020001')
                ->get()
                ->count();
            $supplierCount = \App\Models\FinanceAccount::where('account_status', 1)
                ->where('account_group_code', '400010001')
                ->get()
                ->count();
            $employeeCount = \App\Models\Employee::where('status', 1)->get()->count();
            $productCount = \App\Models\Product::where('status', 1)->count();

            // $totalSalesCount = \App\Models\Stock::sum('stock_out_total_amount');
            $todaySalesCount = \App\Models\Stock::whereDate('stock_date', $currentDate)->sum('stock_out_total_amount');

            $total_stock_out_amount = DB::table('stocks')
                ->where('invoice_no', 'like', 'INV%')
                ->sum('stock_out_total_amount');

            $today_stock_out_amount = DB::table('stocks')
                ->whereDate('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'INV%')
                ->sum('stock_out_total_amount');
            $today_out_amount = DB::table('stocks')
                ->whereDate('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'INV%')
                ->sum('stock_out_total_amount');

            $today_invoice_discount = DB::table('stocks')
                ->whereDate('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'INV%')
                ->whereRaw('id = (
                    SELECT MIN(s2.id)
                    FROM stocks s2
                    WHERE s2.invoice_no = stocks.invoice_no
                )')
                ->sum('inv_discount');

                $today_stock_out_amount = $today_out_amount - $today_invoice_discount;

             //dd($today_stock_out_amount);

            $currentMonthSalesCount = \App\Models\Stock::whereYear('stock_date', now()->year)
                ->whereMonth('stock_date', now()->month)
                ->sum('stock_out_total_amount');

            // $salesData = \App\Models\Stock::selectRaw('DAY(stock_date) as day, SUM(stock_out_total_amount) as total')
            //     ->whereYear('stock_date', now()->year)
            //     ->whereMonth('stock_date', now()->month)
            //     ->groupBy('day')
            //     ->orderBy('day')
            //     ->get();
            //     $days = $salesData->pluck('day');
            //     $totals = $salesData->pluck('total');

            $salesData = \App\Models\Stock::selectRaw(
                'MONTH(stock_date) as month, SUM(stock_out_total_amount) as total',
            )
                ->whereYear('stock_date', now()->year)
                ->where('invoice_no', 'LIKE', 'INV%')
                ->groupBy(DB::raw('MONTH(stock_date)'))
                ->orderBy('month')
                ->get();

            // dd($salesData);

            $months = $salesData->pluck('month');
            $totals = $salesData->pluck('total');

            // $totalPurchaseCount = \App\Models\Stock::sum('stock_in_total_amount');

            $total_stock_in_amount = DB::table('stocks')
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->sum('stock_in_total_amount');

            // dd($total_stock_in_amount);

            $pur_vat_amount = DB::table('stocks')
                ->select('invoice_no', 'vat_amount')
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->groupBy('invoice_no', 'vat_amount')
                ->get();

            $total_pur_vat = 0;

            foreach ($pur_vat_amount as $value) {
                $total_pur_vat += $value->vat_amount;
            }

            // $todayPurchaseCount = \App\Models\Stock::whereDate('stock_date', $currentDate)->sum(
            //     'stock_in_total_amount',
            // );

            $today_stock_in_amount = DB::table('stocks')
                ->where('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'PUR%')
                ->sum('stock_in_total_amount');

 $today_pur_invoice_discount = DB::table('stocks')
                ->whereDate('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'PUR%')
                ->whereRaw('id = (
                    SELECT MIN(s2.id)
                    FROM stocks s2
                    WHERE s2.invoice_no = stocks.invoice_no
                )')
                ->sum('inv_discount');
$today_stock_in_amount = $today_stock_in_amount - $today_pur_invoice_discount;

            $today_pur_vat_amount = DB::table('stocks')
                ->select('invoice_no', 'vat_amount')
                ->where('stock_date', $currentDate)
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->groupBy('invoice_no', 'vat_amount')
                ->get();

            $today_pur_vat = 0;

            foreach ($today_pur_vat_amount as $value) {
                $today_pur_vat += $value->vat_amount;
            }

            // dd($today_pur_vat);

            $orderCount = \App\Models\Order::count();
            $orderPendingCount = \App\Models\Order::where('status', 0)->count();
            $orderApprovedCount = \App\Models\Order::where('status', 1)->count();
            $orderList = \App\Models\Order::leftJoin(
                'finance_accounts',
                'finance_accounts.id',
                '=',
                'orders.customer_id',
            )
                ->select('orders.*', 'finance_accounts.account_name')
                ->orderby('id', 'desc')
                ->limit(5)
                ->get();

            $orderData = \App\Models\Order::selectRaw(
                'DAY(orders.order_date) as day, SUM(order_details.stock_out_total_amount) as total',
            )
                ->join('order_details', 'orders.id', '=', 'order_details.order_id') // Adjust the join condition as needed
                ->whereYear('orders.order_date', now()->year) // Specify the table name
                ->whereMonth('orders.order_date', now()->month) // Specify the table name
                ->groupBy('day')
                ->orderBy('day')
                ->get();
            $orderDays = $orderData->pluck('day');
            $orderTotals = $orderData->pluck('total');

            $today = \Carbon\Carbon::today()->toDateString();
            $todayReceivedAmount = DB::table('finance_transactions')
                ->where('type', 'CR')
                ->where('balance_type', 'Cr')
                ->whereDate('voucher_date', $today)
                ->sum('amount');

            $todayPaymentAmount = DB::table('finance_transactions')
                ->where('type', 'CP')
                ->where('balance_type', 'Dr')
                ->whereDate('voucher_date', $today)
                ->sum('amount');

        @endphp

<x-default-layout>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap');

    .dcs-wrap {
        --paper: #F7F3EA;
        --paper-edge: #ECE5D4;
        --ink: #16342A;
        --ink-soft: #3E5347;
        --brass: #A8823C;
        --brass-dark: #8A6A2E;
        --red: #9B4A3F;
        --hairline: #D4CBB4;
        background: #E9E3D2;
        padding: 40px 16px;
        display: flex;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        color: var(--ink);
    }

    .dcs-sheet {
        width: 100%;
        max-width: 880px;
        background: var(--paper);
        background-image:
            repeating-linear-gradient(transparent, transparent 34px, rgba(22,52,42,0.035) 35px);
        position: relative;
        box-shadow: 0 1px 2px rgba(22,52,42,0.08), 0 20px 50px -25px rgba(22,52,42,0.45);
        border: 1px solid var(--paper-edge);
    }

    /* Perforated top edge */
    .dcs-perf {
        display: flex;
        overflow: hidden;
        height: 10px;
        background: var(--paper);
    }
    .dcs-perf span {
        flex: 0 0 16px;
        height: 16px;
        border-radius: 50%;
        background: #E9E3D2;
        margin-top: -8px;
        margin-right: 6px;
    }

    .dcs-inner { padding: 40px 48px 48px; }

    /* Filter bar */
    .dcs-filter {
        display: flex;
        align-items: flex-end;
        gap: 14px;
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 1px dashed var(--hairline);
        flex-wrap: wrap;
    }
    .dcs-filter label {
        display: block;
        font-size: 11px;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ink-soft);
        margin-bottom: 6px;
        font-weight: 600;
    }
    .dcs-filter input[type="date"] {
        font-family: 'Roboto Mono', monospace;
        font-size: 14px;
        padding: 9px 12px;
        border: 1px solid var(--hairline);
        background: #fff;
        color: var(--ink);
        border-radius: 3px;
    }
    .dcs-filter button {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: .02em;
        background: var(--ink);
        color: var(--paper);
        border: none;
        padding: 10px 20px;
        border-radius: 3px;
        cursor: pointer;
        transition: background .15s ease;
    }
    .dcs-filter button:hover { background: var(--brass-dark); }
    .dcs-print-btn {
        margin-left: auto;
        background: transparent !important;
        color: var(--ink) !important;
        border: 1px solid var(--ink) !important;
    }
    .dcs-print-btn:hover { background: var(--ink) !important; color: var(--paper) !important; }

    /* Header */
    .dcs-head { text-align: center; margin-bottom: 34px; }
    .dcs-eyebrow {
        font-size: 11px;
        letter-spacing: .22em;
        text-transform: uppercase;
        color: var(--brass-dark);
        font-weight: 600;
        margin-bottom: 6px;
    }
    .dcs-title {
        font-family: 'Fraunces', serif;
        font-weight: 700;
        font-size: 34px;
        letter-spacing: -.01em;
        margin: 0;
    }
    .dcs-date {
        font-family: 'Roboto Mono', monospace;
        font-size: 13px;
        color: var(--ink-soft);
        margin-top: 8px;
    }
    .dcs-title-rule {
        width: 64px;
        height: 3px;
        background: var(--brass);
        margin: 14px auto 0;
        border-radius: 2px;
    }

    /* Stat row */
    .dcs-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1px;
        background: var(--hairline);
        border: 1px solid var(--hairline);
        margin-bottom: 32px;
    }
    .dcs-stat-col { background: var(--paper); padding: 16px 22px; }
    .dcs-stat-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 6px 0;
    }
    .dcs-stat-label {
        font-size: 13px;
        color: var(--ink-soft);
        font-weight: 500;
    }
    .dcs-stat-value {
        font-family: 'Roboto Mono', monospace;
        font-size: 15px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    /* Two-column ledger */
    .dcs-ledger {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-bottom: 8px;
    }
    .dcs-col-title {
        font-family: 'Fraunces', serif;
        font-weight: 600;
        font-style: italic;
        font-size: 17px;
        text-align: center;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--ink);
        margin-bottom: 4px;
    }
    .dcs-col.out .dcs-col-title { border-bottom-color: var(--red); }

    .dcs-line {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 9px 2px;
        border-bottom: 1px dotted var(--hairline);
        font-size: 13.5px;
    }
    .dcs-line-label { color: var(--ink-soft); }
    .dcs-line-value {
        font-family: 'Roboto Mono', monospace;
        font-variant-numeric: tabular-nums;
        font-weight: 500;
    }
    .dcs-col-total {
        display: flex;
        justify-content: space-between;
        padding: 14px 2px 4px;
        margin-top: 4px;
        border-top: 2px solid var(--ink);
        font-weight: 700;
    }
    .dcs-col.out .dcs-col-total { border-top-color: var(--red); }
    .dcs-col-total .dcs-line-value { font-size: 16px; }

    /* Summary + closing block */
    .dcs-summary {
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px dashed var(--hairline);
    }
    .dcs-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 8px 4px;
        font-size: 14px;
    }
    .dcs-summary-row .dcs-line-label { font-weight: 500; color: var(--ink); }
    .dcs-summary-row .dcs-line-value { font-size: 16px; font-weight: 600; }
    .dcs-neg { color: var(--red); }
    .dcs-pos { color: var(--ink); }

    /* Cash in hand — stamped */
    .dcs-final {
        margin-top: 22px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--ink);
        color: var(--paper);
        padding: 22px 30px;
        border-radius: 4px;
        overflow: visible;
    }
    .dcs-final-label {
        font-family: 'Fraunces', serif;
        font-size: 18px;
        font-style: italic;
        letter-spacing: .01em;
    }
    .dcs-final-value {
        font-family: 'Roboto Mono', monospace;
        font-size: 28px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #F0DFB4;
    }
    .dcs-stamp {
        position: absolute;
        right: 26px;
        top: -22px;
        width: 74px;
        height: 74px;
        border-radius: 50%;
        border: 2.5px solid var(--brass);
        outline: 1.5px solid var(--brass);
        outline-offset: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        transform: rotate(-11deg);
        background: rgba(168,130,60,0.08);
        backdrop-filter: blur(1px);
    }
    .dcs-stamp span {
        font-family: 'Fraunces', serif;
        font-weight: 700;
        font-size: 10px;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--brass);
        text-align: center;
        line-height: 1.3;
    }

    .dcs-footer-note {
        text-align: center;
        font-size: 11px;
        color: var(--ink-soft);
        margin-top: 28px;
        font-style: italic;
        font-family: 'Fraunces', serif;
    }

    @media print {
        .dcs-wrap { background: #fff; padding: 0; }
        .dcs-sheet { box-shadow: none; border: none; max-width: 100%; }
        .dcs-filter { display: none; }
    }

    @media (max-width: 620px) {
        .dcs-inner { padding: 28px 20px 32px; }
        .dcs-stats, .dcs-ledger { grid-template-columns: 1fr; }
        .dcs-title { font-size: 26px; }
        .dcs-final { flex-direction: column; align-items: flex-start; gap: 10px; }
        .dcs-stamp { position: static; transform: rotate(-6deg); margin-top: 10px; align-self: flex-end; }
    }
</style>

<div class="dcs-wrap">
    <div class="dcs-sheet">
        <div class="dcs-perf">
            @for ($i = 0; $i < 60; $i++) <span></span> @endfor
        </div>

        <div class="dcs-inner">

            {{-- Filter bar --}}
            <form method="GET" action="{{ route('cash.summary.report') }}" class="dcs-filter">
                <div>
                    <label>Report Date</label>
                    <input type="date" name="date" value="{{ $reportDate }}" max="{{ \Carbon\Carbon::now()->toDateString() }}">
                </div>
                <button type="submit">View Report</button>
                <a href="{{ route('cash.summary.report.pdf', ['date' => $reportDate]) }}"
   target="_blank" class="dcs-print-btn" style="text-decoration:none; display:inline-flex; align-items:center;">
    Print
</a>
            </form>

            {{-- Header --}}
            <div class="dcs-head">
                <div class="dcs-eyebrow">Ledger &middot; Cash Book</div>
                <h1 class="dcs-title">Daily Cash Summary</h1>
                <div class="dcs-date">{{ \Carbon\Carbon::parse($reportDate)->format('l, d F Y') }}</div>
                <div class="dcs-title-rule"></div>
            </div>

            {{-- Top stats --}}
            <div class="dcs-stats">
                <div class="dcs-stat-col">
                    <div class="dcs-stat-row">
                        <span class="dcs-stat-label">Today Sales</span>
                        <span class="dcs-stat-value">{{ number_format($today_stock_out_amount, 2) }}</span>
                    </div>
                    <div class="dcs-stat-row">
                        <span class="dcs-stat-label">Sales Due</span>
                        <span class="dcs-stat-value">{{ number_format( $today_stock_out_amount - ($BankReceived + $mobileReceived + $salePaymentCash), 2) }}</span>
                    </div>
                </div>
                <div class="dcs-stat-col">
                    <div class="dcs-stat-row">
                        <span class="dcs-stat-label">Today Purchase</span>
                        <span class="dcs-stat-value">{{ number_format($todayPurchase, 2) }}</span>
                    </div>
                    <div class="dcs-stat-row">
                        <span class="dcs-stat-label">Purchase Due</span>
                        <span class="dcs-stat-value">{{ number_format($purchaseDue, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Cash In / Cash Out --}}
            <div class="dcs-ledger">
                <div class="dcs-col in">
                    <div class="dcs-col-title">Cash In</div>
                    
                        <div class="dcs-line">
                            <span class="dcs-line-label">Cash Sales Received</span>
                            <span class="dcs-line-value">{{$salePaymentCash}}</span>
                        </div>
                         <div class="dcs-line">
                            <span class="dcs-line-label">Mobile Banking Sales Received</span>
                            <span class="dcs-line-value">{{$mobileReceived}}</span>
                        </div>
                         <div class="dcs-line">
                            <span class="dcs-line-label">Bank Sales Received</span>
                            <span class="dcs-line-value">{{$BankReceived}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Collection/Received</span>
                            <span class="dcs-line-value">{{$todaycollection}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Others Income</span>
                            <span class="dcs-line-value">{{$otherIncome}}</span>
                        </div>
                        
                        <div class="dcs-line">
                            <span class="dcs-line-label">Pur Return Amount</span>
                            <span class="dcs-line-value">{{$todayPurchasereturn}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Receive From Employee</span>
                            <span class="dcs-line-value">{{$receiveFromEmployee}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Mobile Banking/Bank Withdraw</span>
                            <span class="dcs-line-value">{{$bankwithdrow}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label"></span>
                            <span class="dcs-line-value"></span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label"></span>
                            <span class="dcs-line-value"></span>
                        </div>
                        <!-- <div class="dcs-line">
                            <span class="dcs-line-label">Mobile Banking</span>
                            <span class="dcs-line-value">{{$receiveFrommobilebanking}}</span>
                        </div> -->
                  
                    <div class="dcs-col-total">
                        <span>Total</span>
                        <span class="dcs-line-value">{{$cashintotal}}</span>
                    </div>
                </div>

                <div class="dcs-col out">
                    <div class="dcs-col-title">Cash Out</div>
                 
                        <div class="dcs-line">
                            <span class="dcs-line-label">Purchase Cash Payment</span>
                            <span class="dcs-line-value">{{ $PurchasePaymentcash }}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Purchase Mobile Banking Payment</span>
                            <span class="dcs-line-value">{{ $mobilePayment }}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Purchase Bank Payment</span>
                            <span class="dcs-line-value">{{ $BankPayment }}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Due Payment</span>
                            <span class="dcs-line-value">{{ $todayPayment }}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Expense</span>
                            <span class="dcs-line-value">{{ $otherExpense}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Salary OR Bonus</span>
                            <span class="dcs-line-value">0.00</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Mobile Banking/Bank Deposit</span>
                            <span class="dcs-line-value">{{ $BankDeposit}}</span>
                        </div>
                        
           
                        <div class="dcs-line">
                            <span class="dcs-line-label">Sales Return Amount</span>
                            <span class="dcs-line-value">{{ $todaySalesreturn}}</span>
                        </div>
                        <div class="dcs-line">
                            <span class="dcs-line-label">Employee Advance</span>
                            <span class="dcs-line-value">{{ $PaymenttoEmployee}}</span>
                        </div>
                    <div class="dcs-col-total">
                        <span>Total</span>
                        <span class="dcs-line-value">{{$totalout}}</span>
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="dcs-summary">
                <div class="dcs-summary-row">
                    <span class="dcs-line-label">Today's Summary</span>
                    <span class="dcs-line-value {{ $todaysSummary < 0 ? 'dcs-neg' : 'dcs-pos' }}">
                        {{ $todaysSummary < 0 ? '-' : '' }}{{ number_format(abs($todaysSummary), 2) }}
                    </span>
                </div>
                <div class="dcs-summary-row">
                    <span class="dcs-line-label">Closing Amount ({{ \Carbon\Carbon::parse($previousClosingDate)->format('Y-m-d') }})</span>
                    <span class="dcs-line-value">{{ number_format($previousClosingAmount, 2) }}</span>
                </div>
            </div>

            {{-- Cash in hand — stamped --}}
            <div class="dcs-final">
                <span class="dcs-final-label">Cash In Hand</span>
                <span class="dcs-final-value">{{ number_format($cashInHand, 2) }}</span>
                <div class="dcs-stamp"><span>Verified<br>Balance</span></div>
            </div>

            {{-- Mismatch: kon kon tarikhe pending (na-close) transaction royeche --}}
            @if($mismatchDates->count() > 0)
                <div style="margin-top: 20px; padding: 16px; background: rgba(155,74,63,0.06); border: 1px solid var(--red); border-radius: 4px;">
                    <div style="color: var(--red); font-weight: 600; margin-bottom: 10px;">
                        ⚠ ⚠ Closing mismatch: some transactions are still pending or not closed :
                    </div>
                    <table style="width: 100%; font-size: 13px; font-family: 'Roboto Mono', monospace;">
                        <thead>
                            <tr style="text-align: left; border-bottom: 1px solid var(--hairline);">
                                <th style="padding: 4px;">Date</th>
                                <th style="padding: 4px;">Pending Txn</th>
                                <th style="padding: 4px;">Difference Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mismatchDates as $m)
                                <tr style="border-bottom: 1px dotted var(--hairline);">
                                    <td style="padding: 6px 4px;">{{ \Carbon\Carbon::parse($m->transaction_date)->format('d-m-Y') }}</td>
                                    <td style="padding: 6px 4px;">{{ $m->pending_count }}</td>
                                    <td style="padding: 6px 4px; color: var(--red); font-weight: 600;">
                                        {{ $m->difference_amount > 0 ? '' : '' }}{{ number_format($m->difference_amount, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="dcs-footer-note">— end of day ledger —</div>
        </div>
    </div>
</div>
</x-default-layout>