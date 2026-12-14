<?php

namespace App\Http\Controllers\Payroll;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Income;
use Illuminate\Http\Request;
use Auth;
use PDF;
class IncomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'income_head' => 'required',
            // 'title' => 'required|max:100',
            'amount' => 'required',
        ]);

        $created_by = Auth::user()->name;
        $employee_id = $request->input('employee_id');
        $income = new Income();

        $type = $request->input('type');
        if($type == 2){
            $income->percentage = $request->input('percentage');
        }else{
            $income->percentage = 0.00;
        }
        $income->employee_id = $employee_id;
        $income->income_head = $request->input('income_head');
        // $income->title = $request->input('title');
        $income->amount = $request->input('amount');
        $income->type = $type;
        $income->created_by = $created_by;
        // dd($income);
        $income->save();

        return redirect()->route('set_salaries.set_salaries_create', $employee_id )->with([
            'message' => 'successfully created !',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Income $income)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Income $income)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Income $income)
    {
        $request->validate([
            'income_head' => 'required',
            // 'title' => 'required|max:100',
            'amount' => 'required',
        ]);

        $created_by = Auth::user()->name;
        $employee_id = $request->input('employee_id');
        $type = $request->input('type');
        if($type == 2){
            $income->percentage = $request->input('percentage');
        }else{
            $income->percentage = 0.00;
        }
        $income->employee_id = $employee_id;
        $income->income_head = $request->input('income_head');
        // $income->title = $request->input('title');
        $income->type = $type;
        $income->amount = $request->input('amount');
        $income->created_by = $created_by;
        // dd($income);
        $income->update();

        return redirect()->route('set_salaries.set_salaries_create', $employee_id )->with([
            'message' => 'successfully update !',
            'alert-type' => 'info'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Income $income)
    {
        //
    }


    
public function incomeExpenseDetailReport(Request $request)
{
    $today = now()->toDateString();
    $fromDate = $request->input('from_date', $today);
    $toDate = $request->input('to_date', $today);

    // Get finance transactions (first row per voucher only)
    $rawTransactions = DB::table('finance_transactions as ft')
        ->join('finance_accounts as fa', 'fa.id', '=', 'ft.acid')
        ->join('finance_groups as fg', 'fg.id', '=', 'fa.financegroup_id')
        ->select(
            'ft.voucher_no',
            'ft.transaction_date',
            'ft.narration',
            'ft.amount',
            'fa.account_name',
            'fg.group_name',
            'fg.group_code'
        )
        ->where('ft.status', 0)
        ->where('ft.transaction_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('ft.transaction_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->orderBy('ft.voucher_no')
        ->orderBy('ft.id')
        ->get();

    $transactions = $rawTransactions->unique('voucher_no')->values();
    $incomes = $transactions->where('group_code', 3);
    $expenses = $transactions->where('group_code', 2);

    $totalIncome = $incomes->sum('amount');
    $totalExpense = $expenses->sum('amount');

    // Get sales data
    $sales = DB::table('stocks')
        ->where('invoice_no', 'like', 'INV%')
        ->where('status', 1)
        ->where('stock_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->get();

    $totalSales = $sales->sum('stock_out_total_amount');

    // Latest purchase price per product
    $latestPurchases = DB::table('stocks')
        ->select('product_id', 'stock_in_unit_price')
        ->where('invoice_no', 'like', 'PUR%')
        ->where('status', 1)
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->orderByDesc('stock_date')
        ->orderByDesc('id')
        ->get()
        ->unique('product_id')
        ->pluck('stock_in_unit_price', 'product_id');

    // Calculate Cost of Goods Sold (COGS)
    $totalCOGS = 0;
    foreach ($sales as $sale) {
        $unitPrice = $latestPurchases[$sale->product_id] ?? 0;
        $totalCOGS += $unitPrice * $sale->stock_out_quantity;
    }

    // For reference: Purchase Amount
    $totalPurchase = DB::table('stocks')
        ->where('invoice_no', 'like', 'PUR%')
        ->where('status', 1)
        ->where('stock_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->sum('stock_in_total_amount');

    // Gross Profit = Sales - COGS
    $grossProfit = $totalSales - $totalCOGS;

    // ✅ Net Profit = (Sales - COGS) + Income - Expense
    $profit = $grossProfit + $totalIncome - $totalExpense;

    return view('pages.product.stock.income_expense_report', compact(
        'incomes',
        'expenses',
        'totalIncome',
        'totalExpense',
        'totalSales',
        'totalPurchase',
        'grossProfit',
        'profit',
        'fromDate',
        'toDate'
    ));
}



public function incomeExpenseDetailReportPdf(Request $request)
{
    $today = now()->toDateString();
    $fromDate = $request->input('from_date', $today);
    $toDate = $request->input('to_date', $today);

    // Same logic as above (could be refactored into a private method)
    $rawTransactions = DB::table('finance_transactions as ft')
        ->join('finance_accounts as fa', 'fa.id', '=', 'ft.acid')
        ->join('finance_groups as fg', 'fg.id', '=', 'fa.financegroup_id')
        ->select(
            'ft.voucher_no',
            'ft.transaction_date',
            'ft.narration',
            'ft.amount',
            'fa.account_name',
            'fg.group_name',
            'fg.group_code'
        )
        ->where('ft.status', 0)
        ->where('ft.transaction_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('ft.transaction_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->orderBy('ft.voucher_no')
        ->orderBy('ft.id')
        ->get();

    $transactions = $rawTransactions->unique('voucher_no')->values();
    $incomes = $transactions->where('group_code', 3);
    $expenses = $transactions->where('group_code', 2);

    $totalIncome = $incomes->sum('amount');
    $totalExpense = $expenses->sum('amount');

    $sales = DB::table('stocks')
        ->where('invoice_no', 'like', 'INV%')
        ->where('status', 1)
        ->where('stock_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->get();

    $totalSales = $sales->sum('stock_out_total_amount');

    $latestPurchases = DB::table('stocks')
        ->select('product_id', 'stock_in_unit_price')
        ->where('invoice_no', 'like', 'PUR%')
        ->where('status', 1)
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->orderByDesc('stock_date')
        ->orderByDesc('id')
        ->get()
        ->unique('product_id')
        ->pluck('stock_in_unit_price', 'product_id');

    $totalCOGS = 0;
    foreach ($sales as $sale) {
        $unitPrice = $latestPurchases[$sale->product_id] ?? 0;
        $totalCOGS += $unitPrice * $sale->stock_out_quantity;
    }

    $totalPurchase = DB::table('stocks')
        ->where('invoice_no', 'like', 'PUR%')
        ->where('status', 1)
        ->where('stock_date', '>=', \Carbon\Carbon::parse($fromDate)->startOfDay())
        ->where('stock_date', '<=', \Carbon\Carbon::parse($toDate)->endOfDay())
        ->sum('stock_in_total_amount');

    $grossProfit = $totalSales - $totalCOGS;
    $profit = $grossProfit + $totalIncome - $totalExpense;

    $pdf = PDF::loadView('pages.pdf.income_expense_pdf', compact(
        'incomes',
        'expenses',
        'totalIncome',
        'totalExpense',
        'totalSales',
        'totalPurchase',
        'grossProfit',
        'profit',
        'fromDate',
        'toDate'
    ))->setPaper('a4');

    return $pdf->stream('IncomeExpenseDetailReport_' . $fromDate . '_to_' . $toDate . '.pdf');
}

}
