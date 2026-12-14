<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\CustomerType;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Validator;
use Carbon\Carbon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ProductService;
use App\Models\ProductServiceDetail;

use Illuminate\Support\Facades\View;
use App\Models\FinanceAccount;
use App\Models\FinanceTransaction;

use NumberFormatter;
use Rmunate\Utilities\SpellNumber;
use Illuminate\Support\Facades\Storage;

use Illuminate\Pagination\LengthAwarePaginator;

class SalesController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read sales|write sales|create sales', ['only' => ['index', 'show']]);
        $this->middleware('permission:create sales', ['only' => ['create', 'store']]);
        $this->middleware('permission:write sales', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:read sales report', ['only' => ['sales_report', 'salesDateSearch', 'salesSearch']]);
        $this->middleware('permission:read item wise profit', ['only' => ['salesProfitItemWise']]);
        $this->middleware('permission:read invoice wise profit', ['only' => ['salesProfitInvoiceWise']]);
    }


public function searchProducts(Request $request)
{
    $term = $request->get('q');

    $products = Product::where('is_saleable', 1)
        ->where('status', 1)
        ->where(function ($q) use ($term) {
            $q->where('product_name', 'like', "%{$term}%")
              ->orWhere('product_code', 'like', "%{$term}%");
        })
        ->select('id', 'product_name', 'product_code')
        ->limit(20)
        ->get()
        ->map(fn($p) => [
            'id' => $p->id,
            'text' => "Name: {$p->product_name} (Code: {$p->product_code})"
        ]);

    return response()->json(['results' => $products]);
}


    // purchaseInvoiceReturn
    public function salesInvoiceReturn($invoiceNo)
    {
        $stocks = Stock::with(['product', 'unit'])->where('invoice_no', $invoiceNo)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        return view('pages.product.stock.sales_invoice_return', compact('invoiceNo', 'stocks', 'customerAccounts'));
    }

    public function salesInvoiceReturnStore(Request $request, $invoiceNo)
    {
        //  dd($request->all());
        $validator = Validator::make($request->all(), [
            'table_product_id' => 'required',
            'voucher_date' => 'required',
            'customer_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $salesDate = $request->input('voucher_date');
        $netTotalAmount = $request->input('netTotalAmount');
        $returnNetTotalAmount = $request->input('returnNetTotalAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
        // customer id and name
        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        // get invoice no
        $getSalesNumber = $invoiceNo;
        $salesNumber = str_replace('INV', 'RTS', $getSalesNumber);

        DB::beginTransaction();
        try {
            // get voucher_no
            $voucher = DB::table('invoiceno')->first('voucher_no');
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            $salesProductData = [];
            
            // foreach ($request->get('table_product_id') as $key => $productId) {
            //     $stockOut = new Stock();

            //     $stockQuantity = $request->input('table_product_quantity')[$key];
            //     $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
            //     $stockPrice = $request->input('table_product_price')[$key];
            //     $stockDiscount = $request->input('table_product_discount')[$key];
            //     $stockTotal = $request->input('table_product_cart_amount')[$key];
            //     $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];

            //     $product = Product::find($productId);
            //     $productName = $product ? $product->product_name : 'Unknown Product';

            //     if ($stockReturnQuantity > 0) {
            //         // $stockOut->warehouse_id = $request->input('warehouse_id');
            //         // $stockOut->delivery_challan_no = $deliveryChallanNumber;
            //         $stockOut->stock_date = $salesDate;
            //         $stockOut->stock_type = 'In';
            //         $stockOut->invoice_no = $salesNumber; // invoice no
            //         $stockOut->product_id = $productId;
            //         $stockOut->customer_id = $customerId;
            //         $stockOut->stock_out_quantity = 0;
            //         $stockOut->stock_in_quantity = $stockReturnQuantity;
            //         $stockOut->stock_in_unit_price = $stockPrice;
            //         $stockOut->stock_in_discount = $stockDiscount;
            //         $stockOut->stock_in_total_amount = $stockReturnTotal;
            //         $stockOut->done_by = $done_by;
            //         $stockOut->status = 1;
            //         $stockOut->remarks = $remarks;
            //         $stockOut->save();
            //         $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
            //     }
            // }


            foreach ($request->get('table_product_id') as $key => $productId) {
    $stockOut = new Stock();

    $stockQuantity = $request->input('table_product_quantity')[$key];
    $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
    $stockPrice = $request->input('table_product_price')[$key];
    $stockDiscount = $request->input('table_product_discount')[$key];
    $stockTotal = $request->input('table_product_cart_amount')[$key];
    $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];

    $product = Product::find($productId);
    $productName = $product ? $product->product_name : 'Unknown Product';

    $invoiceSuffix = substr($invoiceNo, 3);

    // ✅ আসল sale invoice থেকে warehouse_id বের করা
    $originalWarehouseId = Stock::where('invoice_no', $invoiceNo)
        ->where('product_id', $productId)
        ->where('stock_type', 'Out')
        ->value('warehouse_id');

    $alreadyReturned = Stock::where('product_id', $productId)
        ->where('stock_type', 'In')
        ->where(function ($query) use ($invoiceNo, $invoiceSuffix) {
            $query->where('invoice_no', 'like', 'RTS' . $invoiceSuffix . '%')
                  ->orWhere('invoice_no', $invoiceNo);
        })
        ->sum('stock_in_quantity');

    $soldQty = Stock::where('invoice_no', $invoiceNo)
        ->where('product_id', $productId)
        ->sum('stock_out_quantity');

    $maxReturnable = $soldQty - $alreadyReturned;

    if ($stockReturnQuantity > $maxReturnable) {
        DB::rollBack();
        return back()->withErrors([
            'error' => "You're trying to return $stockReturnQuantity for '$productName', 
                        but only $maxReturnable is returnable (already returned: $alreadyReturned of $soldQty)."
        ])->withInput();
    }

    if ($stockReturnQuantity > 0) {
        $stockOut->warehouse_id = $originalWarehouseId; // ✅ এখানে সেট করা হলো
         $stockOut->stock_date = \Carbon\Carbon::parse($salesDate)->setTimeFrom(now());
        $stockOut->stock_type = 'In';
        $stockOut->invoice_no = $salesNumber;
        $stockOut->product_id = $productId;
        $stockOut->customer_id = $customerId;
        $stockOut->stock_out_quantity = 0;
        $stockOut->stock_in_quantity = $stockReturnQuantity;
        $stockOut->stock_in_unit_price = $stockPrice;
        $stockOut->stock_in_discount = $stockDiscount;
        $stockOut->stock_in_total_amount = $stockReturnTotal;
        $stockOut->done_by = $done_by;
        $stockOut->status = 1;
        $stockOut->remarks = $remarks;
        $stockOut->save();

        $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
    }
}
            
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice No:' . $salesNumber . ', ' . $salesProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo, // $crVoucherNo
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add sales return history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales Return History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber
        ]);
    }

    public function salesInvoiceReturnList()
    {
        
        return view('pages.product.stock.sales_return_invoice_wise');
    }

    public function salesInvoiceReturnListSearch($startDate, $endDate, $pdf)
    {
        $inv = 'RTS';
        $query = Stock::selectRaw('stocks.invoice_no, stocks.customer_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_in_discount) as total_discount, SUM(stocks.stock_in_total_amount) as total_amount')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001'); // Account Payable code 100020001 use customer
            })
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereBetween('stocks.stock_date', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()]);
        }

        if ($pdf == "list") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'DESC')
                ->get();
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_return_report_pdf', array('dateWisePurchaseSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-purchase_date_invoice_wise_report_pdf.pdf');
        }
    }

    public function salesReturnInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        //  dd($stocks);
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->whereNull('payment_type')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();
        return view('pages.product.stock.sales_return_invoice_details', compact('stocks'));
    }

    public function purchaseReturnInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoices)->get();
        // dd($stocks);
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.sales_return_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-sales_return_invoice.pdf');
    }



    public function index()
    {

        // $product_code='FG 30';

        // $productDetails_2 = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
        // ->with('unit')
        // ->withSum('productStock', 'stock_in_quantity') 
        // ->withSum('productStock', 'stock_out_quantity')
        // ->where('product_code', $product_code)
        // ->first();

        // dd($productDetails_2);

        $warehouses = Warehouse::where('status', 1)->get();
        $products = collect(); // not used by the page (product search is ajax)
        $units = collect();      // not used by the page
        $customers = collect();  // not used by the page
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        $selectedcustomer = $customerAccounts->first();
        return view('pages.product.stock._stock-out', compact('selectedcustomer','products', 'warehouses', 'units', 'customers', 'customerAccounts', 'toAccounts', 'customerTypes'));
    }

    // customerDetails ----------------------------------------------
    public function customerDetails($id)
    {
        // Aggregate only this account's rows (was: GROUP BY over the whole finance_transactions table).
        $account = DB::table('finance_accounts')->where('id', $id)->first();
        if (!$account) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $totals = DB::table('finance_transactions')
            ->where('to_acc_name', $account->account_name)
            ->selectRaw('SUM(CASE WHEN balance_type = "Dr" THEN amount ELSE 0 END) AS total_debits,
                         SUM(CASE WHEN balance_type = "Cr" THEN amount ELSE 0 END) AS total_credits')
            ->first();

        // Same behaviour as before: the old INNER JOIN returned 404 when the account had no transactions.
        if (!$totals || ($totals->total_debits === null && $totals->total_credits === null)) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $account->total_debits  = $totals->total_debits;
        $account->total_credits = $totals->total_credits;
        $account->net_balance   = $totals->total_credits - $totals->total_debits;

        return response()->json($account);
    }

    // Sales Store ----------------------------------------------
    public function store(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'voucher_date' => 'required',
            'customer_id' => 'required',
            'givenAmount' => 'required',
            'table_product_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $inv_discount = $request->input('invoice_discount');
        $invoice_discount_actual = $request->input('invoice_discount_actual');
        // dd($invoice_discount);
        $salesDate = $request->input('voucher_date');
        $salesDate = $salesDate . ' ' . now()->format('H:i:s');
       $netTotalAmount = (float) $request->input('grand_total');
        $givenAmount    = (float) $request->input('givenAmount');

       
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
         
        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        $payAccountId = $request->input('receive_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        //$payment_type = $request->input('payment_type');
        $payment_type = $payAccGroupName;

        //payment info
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        DB::beginTransaction();
        try {
            // get voucher_no
            $voucher = DB::table('invoiceno')->first('voucher_no');
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            // get sales_no
            $salesNo = DB::table('invoiceno')->first('sales_no');
            $getSalesNo = $salesNo->sales_no;
            $salesNumber = 'INV' . str_pad($getSalesNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'sales_no' => $getSalesNo + 1,
            ]);

            // get delivery_challan_no
            $deliveryChallanNo = DB::table('invoiceno')->first('delivery_challan_no');
            $getDeliveryChallanNo = $deliveryChallanNo->delivery_challan_no;
            $deliveryChallanNumber = 'CHA' . str_pad($getDeliveryChallanNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'delivery_challan_no' => $getDeliveryChallanNo + 1,
            ]);

            $salesProductData = [];
            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockOut = new Stock();
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $warehouse_id = $request->input('table_warehouse_id')[$key];
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                // Only update the sales_price for the specific product if it's different

                // if ($product && $stockPrice != $product->sales_price) {
                //     DB::table('products')
                //         ->where('id', $product->id) // Target the specific product by ID
                //         ->update(['sales_price' => $stockPrice]);
                // }

                // $stockOut->warehouse_id = $request->input('warehouse_id');
                $stockOut->warehouse_id = $warehouse_id;
                $stockOut->stock_date = $salesDate;
                $stockOut->inv_discount = $inv_discount;
                $stockOut->invoice_discount_actual = $invoice_discount_actual;
                $stockOut->stock_type = 'Out';
                $stockOut->delivery_challan_no = $deliveryChallanNumber;
                $stockOut->invoice_no = $salesNumber;
                $stockOut->customer_id = $customerId;
                $stockOut->product_id = $request->input('table_product_id')[$key];
                $stockOut->purchase_price = $request->input('table_purchase_price')[$key];
                $stockOut->stock_in_quantity = 0;
                $stockOut->stock_out_quantity = $stockQuantity;
                $stockOut->stock_out_unit_price = $stockPrice;
                $stockOut->stock_out_discount = $stockDiscount;
                $stockOut->stock_out_total_amount = $stockTotal;
                $stockOut->status = 1;
                $stockOut->received_amount = $givenAmount;
                $stockOut->remarks = $remarks;
                $stockOut->done_by = $done_by;
                $stockOut->save();
                $salesProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal\n";
            }
             if ($givenAmount > $netTotalAmount) {
            $givenAmount = $netTotalAmount;
            }
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice:' . $salesNumber . ', ' . $salesProductData_string;
            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            if ($givenAmount > 0) {
                $formatAmount = formatCurrency($givenAmount);

                if ($payAccGroupName == 'Bank Account') {
                    if ($cheque_type == 'Cheque') {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
                    } else {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
                    }
                } else if ($payAccGroupName == 'Mobile Bank') {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
                } else {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK $remarks\n";
                }

                $narration = implode("\n", $narration);
                echo $narration;

                $financeTransaction3 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $customerId,
                    'to_acc_name' => $payAccName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                $financeTransaction4 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $payAccountId,
                    'to_acc_name' => $customerName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
            DB::commit();
        }  catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber,
            // 'delivery_challan' => $deliveryChallanNumber,
        ]);
    }

    // Sales Challan Report ----------------------------------------------
    public function salesChallanReport(Request $request)
    {
        return view('pages.product.stock.sales_report_challan_wise');
    }
    public function salesChallanDateSearch($startDate, $endDate, $pdf)
    {
        $query = Stock::selectRaw('stocks.delivery_challan_no, stocks.invoice_no, stocks.customer_id, fa.account_name, fa.account_address, fa.account_mobile, MIN(stocks.stock_date) as stock_date')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001');
            });
        if ($startDate && $endDate) {
            $query->whereBetween('stocks.stock_date', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()]);
        }
        $salesInvoices = $query->groupBy('stocks.delivery_challan_no', 'stocks.invoice_no', 'stocks.customer_id', 'fa.account_name', 'fa.account_address', 'fa.account_mobile')
            ->orderBy('stocks.id', 'DESC')
            ->get();

        if ($pdf == "list") {
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_challan_wise_report_pdf', array('dateWiseSalesSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }
    public function salesChallanDetails($challanNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();
        // $customer_ids = $stocks->pluck('customer_id')->unique();
        // $acid = $customer_ids->first();
        return view('pages.product.stock.sales_report_challan_details', compact('stocks'));
    }
    public function salesChallanDetailsPdf($challanNo)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

    }
    public function salesGatepassDetailsPdf($challanNo)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_gatepass_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

    }

    // Sales Invoice Report ----------------------------------------------
    public function salesInvoiceReport(Request $request)
    {
        return view('pages.product.stock.sales_report_invoice_wise');
    }

    // $startDate, $endDate, $pdf
    public function salesInvoiceDateSearch($startDate, $endDate, $pdf)
    {
        $inv = 'INV';
        $query = Stock::selectRaw('
        stocks.invoice_no,
        stocks.customer_id,
        fa.account_name,
        MIN(stocks.stock_date) as stock_date,
        MAX(stocks.invoice_discount_actual) as invoice_discount_actual,
        SUM(stocks.stock_out_discount) as total_discount,
        SUM(stocks.stock_out_total_amount) as total_amount
    ')
    ->join('finance_accounts as fa', function ($join) {
        $join->on('stocks.customer_id', '=', 'fa.id')
            ->where('fa.account_group_code', '=', '100020001');
    })
    ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');
        // if ($startDate != 0 && $endDate != 0) {
        //     $query->whereBetween('stocks.stock_date', [$startDate, $endDate]);
        // }
        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereBetween('stocks.stock_date', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()]);
        }

        if ($pdf == "list") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'DESC')
                ->get();
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'DESC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_report_pdf', array('dateWiseSalesSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-sales_date_invoice_wise_report_pdf.pdf');
        }
    }
    public function salesInvoiceEdit($invoiceNo)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::lite()->where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();

        $stocks = Stock::with(['product', 'unit', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        if ($stocks->isEmpty()) {
        return redirect()->route('sales.index')->with([
            'message' => 'Invoice not found or has no items. It may have been deleted.',
            'alert-type' => 'error',
        ]);
    }

        $customerFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->select('voucher_no', 'delivery_challan_no', 'voucher_date')->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->where('balance_type', 'Cr')->select('amount', 'to_acc_name')->first();

        return view('pages.product.stock.sales_invoice_edit', compact('warehouses', 'invoiceNo', 'products', 'units', 'customerAccounts', 'toAccounts', 'customerTypes', 'stocks', 'customerPayment', 'customerFinance'));
    }
    public function salesInvoiceUpdate(Request $request, $invoiceNo)
    {
        // dd($invoiceNo);
        //  dd($request->all());

        $validator = Validator::make($request->all(), [
            'voucher_date' => 'required',
            'customer_id' => 'required',
            'givenAmount' => 'required',
            'table_product_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // get sales_no
        $salesNumber = $invoiceNo;
        // get voucher_no
        $voucherNo = $request->input('voucher_no');
        // get created_at
        $createdAt = $request->input('created_at');
        // get delivery_challan_no
        $deliveryChallanNumber = $request->input('delivery_challan_no');
        $inv_discount = $request->input('invoice_discount');
        $invoice_discount_actual = $request->input('invoice_discount_actual');
        $salesDate = $request->input('voucher_date');
        $salesDate = $salesDate . ' ' . now()->format('H:i:s');
        $netTotalAmount = $request->input('netTotalAmount');
        $givenAmount = $request->input('givenAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        $payAccountId = $request->input('receive_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');
        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        $payment_type = $payAccGroupName;
        //payment info
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

       DB::beginTransaction();
try {
    // পুরনো রেকর্ড ডিলিট
    Stock::where('invoice_no', $invoiceNo)->delete();
    FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

    // Discount ফিল্ড sanitize করুন — empty string হলে 0 বসান
    $inv_discount = is_numeric($inv_discount) ? $inv_discount : 0;
    $invoice_discount_actual = is_numeric($invoice_discount_actual) ? $invoice_discount_actual : 0;

    $salesProductData = [];
    foreach ($request->get('table_product_id') as $key => $productId) {
    $stockOut = new Stock();
    $warehouseId = $request->input('table_warehouse_id')[$key];
    $stockQuantity = $request->input('table_product_quantity')[$key];
    $stockPrice = $request->input('table_product_price')[$key];
    $stockDiscount = $request->input('table_product_discount')[$key];
    $stockTotal = $request->input('table_product_cart_amount')[$key];

    // NEW: purchase price read করা
    $stockPurchasePrice = $request->input('table_purchase_price')[$key] ?? 0;

    $product = Product::find($productId);
    $productName = $product ? $product->product_name : 'Unknown Product';

    $stockOut->warehouse_id = $warehouseId;
    $stockOut->stock_date = $salesDate;
    $stockOut->stock_type = 'Out';
    $stockOut->delivery_challan_no = $deliveryChallanNumber;
    $stockOut->invoice_no = $salesNumber;
    $stockOut->product_id = $productId;
    $stockOut->customer_id = $customerId;
    $stockOut->stock_in_quantity = 0;
    $stockOut->stock_out_quantity = $stockQuantity;
    $stockOut->stock_out_unit_price = $stockPrice;
    $stockOut->purchase_price = $stockPurchasePrice;   // NEW: column name আপনার Stock টেবিলে যা আছে সেটা বসান
    $stockOut->stock_out_discount = $stockDiscount;
    $stockOut->stock_out_total_amount = $stockTotal;
    $stockOut->status = 1;
    $stockOut->received_amount = $givenAmount;
    $stockOut->remarks = $remarks;
    $stockOut->inv_discount = $inv_discount;
    $stockOut->invoice_discount_actual = $invoice_discount_actual;
    $stockOut->done_by = $done_by;
    $stockOut->created_at = $createdAt;
    $stockOut->save();

    $salesProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal\n";
}

    $salesProductData_string = implode("\n", $salesProductData);
    $salesNarration = 'Invoice:' . $salesNumber . ', ' . $salesProductData_string;

    if ($givenAmount > $netTotalAmount) {
        $givenAmount = $netTotalAmount;
    }

                    
            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            if ($givenAmount > 0) {
                $formatAmount = formatCurrency($givenAmount);

                // $narration[] = "Invoice:$purchaseNumber, $payAccName Payment To: $supplierName, Payment Amount:$formatAmount TK\n";
                // $payment_type = $payAccGroupName;
                // $narration = implode("\n", $narration);
                // echo $narration;

                if ($payAccGroupName == 'Bank Account') {
                    if ($cheque_type == 'Cheque') {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
                    } else {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
                    }
                } else if ($payAccGroupName == 'Mobile Bank') {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
                } else {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK $remarks\n";
                }

                $narration = implode("\n", $narration);
                echo $narration;

                $financeTransaction3 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $customerId,
                    'to_acc_name' => $payAccName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                $financeTransaction4 = FinanceTransaction::create([
                    'company_code' => '01',
                    'delivery_challan_no' => $deliveryChallanNumber,
                    'invoice_no' => $salesNumber,
                    'voucher_no' => $voucherNo,
                    'voucher_date' => $salesDate,
                    'acid' => $payAccountId,
                    'to_acc_name' => $customerName,
                    'type' => 'SV',
                    'amount' => $givenAmount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber,
            // 'delivery_challan' => $deliveryChallanNumber,
        ]);
    }
    public function salesInvoiceDetails($invoiceNo)
    {
   
    //   dd($invoiceNo, $stockDate);  
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        
        // $customer_ids = $stocks->pluck('customer_id')->unique();
        // $acid = $customer_ids->first();
        $product_service_detail_id = $stocks[0]->product_service_detail_id;
        // dd($product_service_detail_id);
        $productServiceDetail = ProductServiceDetail::select('product_service_details.id as product_service_detail_id', 'product_service_details.service_number', 'product_services.id as product_services_id', 'product_services.product_id', 'product_services.service_location', 'products.product_name')
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)->first();

        // dd($productServiceDetail);
        $acid = $stocks[0]->customer_id;
        $ac_id = $acid;
        $start_date = $request->start_date ?? Carbon::now()->format('Y-m-d');
        $end_date = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date);
        $end_date22 = Carbon::parse($start_date)->subDay();
     // Fetch General Ledger Data
            $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2, $end_date2
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance = [];

            foreach ($general_ledger as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance[] = $entry;
            }

// dd($general_ledger);
            $general_ledgerpre = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2,$end_date22
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance2 = [];

            foreach ($general_ledgerpre as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance2[] = $entry;
            }
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();

        return view('pages.product.stock.sales_report_invoice_details', compact('stocks', 'customerPayment', 'paymentNarration', 'productServiceDetail','ledger_with_balance','ledger_with_balance2'));
    }
    
    public function salesInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;
        $done_by = Auth::user()->name;
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoices)->get();
        $product_service_detail_id = $stocks[0]->product_service_detail_id;
        $productServiceDetail = ProductServiceDetail::select('product_service_details.id as product_service_detail_id', 'product_service_details.service_number', 'product_services.id as product_services_id', 'product_services.product_id', 'product_services.service_location', 'products.product_name')
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)->first();

        // dd($productServiceDetail);
        $acid = $stocks[0]->customer_id;
        $ac_id = $acid;
        // $start_date =$stockDate;
        // $end_date = $stockDate;
        $start_date = $request->start_date ?? Carbon::now()->format('Y-m-d');
        $end_date = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date);
        $end_date22 = Carbon::parse($start_date)->subDay();
     // Fetch General Ledger Data
            $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
                $ac_id, $start_date, $end_date, $start_date2, $end_date2
            ]);

            // Initialize running balance
            $running_balance = 0;
            $ledger_with_balance = [];

            foreach ($general_ledger as $entry) {
                $amount = (float) $entry->amount;

                if ($entry->balance_type === 'Cr') {
                    $running_balance += $amount; // Add credit
                } elseif ($entry->balance_type === 'Dr') {
                    $running_balance -= $amount; // Subtract debit
                }

                // Append running balance to each entry
                $entry->running_balance = $running_balance;
                $ledger_with_balance[] = $entry;
            }
       
        $customerPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();
        $pdf = PDF::loadView('pages.pdf.sales_report_invoice_wise_pdf_pos', array('done_by'=>$done_by,'ledger_with_balance'=>$ledger_with_balance,'productServiceDetail' => $productServiceDetail, 'stocks' => $stocks, 'invoices' => $invoices, 'customerPayment' => $customerPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));
        

        // return view('pages.pdf.sales_report_invoice_wise_pdf', array('productServiceDetail' => $productServiceDetail, 'stocks' => $stocks, 'invoices' => $invoices, 'customerPayment' => $customerPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));

         $pdf->setPaper([0, 0, 226.77, 1000], 'portrait');
        return $pdf->stream(Carbon::now() . '-pos_invoice.pdf');


    }


    // Sales Customer Report ----------------------------------------------
    public function salesReportCustomerWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $acNames = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->orderBy('id', 'desc')->pluck('account_name', 'id')->all();
        return view('pages.product.stock.sales_report_customer_wise', compact('acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportCustomerWiseSearch($startDate, $endDate, $acNameID, $pdf)
    {
        $query = "
            SELECT 
            ft.invoice_no as invoice_no,
            ft.voucher_no as voucher_no,
            ft.voucher_date as voucher_date,
            ft.transaction_date as transaction_date,
            fa.account_name as account_name,
            fa.account_mobile as account_mobile,
            fa.account_address as account_address,
            ft.narration as narration,
            ft.type as type,
            ft.balance_type as balance_type,
            ft.amount as amount
            FROM `finance_transactions` as ft 
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='100020001'
            WHERE ft.type='SV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWiseSalesSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_report_customer_wise_pdf', array('dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }

    // Sales Customer Report ----------------------------------------------
    public function salesReportItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $acNames = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->orderBy('id', 'desc')->pluck('account_name', 'id')->all();
        return view('pages.product.stock.sales_report_item_wise', compact('products', 'acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportItemWiseSearch($startDate, $endDate, $products, $acNameID, $pdf)
    {
        $query = "
            SELECT 
            ft.invoice_no as invoice_no,
            ft.voucher_no as voucher_no,
            ft.voucher_date as voucher_date,
            ft.transaction_date as transaction_date,
            fa.account_name as account_name,
            fa.account_mobile as account_mobile,
            fa.account_address as account_address,
            ft.narration as narration,
            ft.type as type,
            ft.balance_type as balance_type,
            ft.amount as amount
            FROM `finance_transactions` as ft 
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='100020001'
            WHERE ft.type='SV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWiseSalesSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_report_customer_wise_pdf', array('dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }


    // Sales Item Wise Profit Report ----------------------------------------------
    public function salesProfitItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_item_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    
    
    public function salesProfitItemWiseSearch($startDate, $endDate, $productID, $pdf)
    {
        $SalesProfitItemWise = DB::connection()->select("CALL sp_SalesProfitItemWise(?, ?, ?)", array($startDate, $endDate, $productID));

        if ($pdf === "list") {
            return response()->json($SalesProfitItemWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_item_wise_pdf', ['salesProfitItemWise' => $SalesProfitItemWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }

    // Sales Invoice Wise Profit Report ----------------------------------------------
    public function salesProfitInvoiceWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_invoice_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    public function salesProfitInvoiceWiseSearch($startDate, $endDate, $pdf)
    {
        $SalesProfitInvoiceWise = DB::connection()->select("CALL sp_SalesProfitInvoiceWise(?, ?)", array($startDate, $endDate));

        if ($pdf === "list") {
            return response()->json($SalesProfitInvoiceWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_invoice_wise_pdf', ['SalesProfitInvoiceWise' => $SalesProfitInvoiceWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }


    public function salesProfitInvoiceWiseDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();

        return view('pages.product.stock.sales_profit_invoice_wise_details', compact('stocks', 'customerPayment', 'paymentNarration'));
    }



     public function salesDetailsReport(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $product_type_id = $request->product_type_id;

    // NEW: page load e request e date na thakle ajker date default hobe
    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT 
                    product_id, 
                    ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) as ap
        '), 'ap.product_id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                    AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) as ft
        '), 'ft.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    // Apply filters
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }

    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }

    // CHANGED: ekhon eta shobsomoy true hobe, karon upore default set kora hoyeche
    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }

    $sales = $query->select(
        's.stock_date as date',
        's.invoice_no',
        DB::raw("COALESCE(c.customer_name, 'Unknown Customer') as customer_name"),
        DB::raw("COALESCE(p.product_name, CONCAT('[Deleted Product #', s.product_id, ']')) as product_name"),
        's.stock_out_quantity as quantity',
        's.purchase_price',
        's.stock_out_discount',
        's.invoice_discount_actual',
        's.stock_out_unit_price as unit_price',
        DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount'),
        DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
        // CHANGED: row profit ekhon product discount bad diye hisheb hocche
        DB::raw('ROUND(((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount) - (s.purchase_price * s.stock_out_quantity), 2) as profit')
    )
    ->orderBy('s.stock_date', 'DESC')
    ->get();

    $customers      = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products       = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();
    $product_types  = DB::table('product_types')->select('id', 'type_name')->get();

    return view('pages.product.stock.sales_details', compact(
        'sales', 'products', 'customers', 'customer_id',
        'from_date', 'to_date', 'customer_types', 'product_types'
    ));
}


   public function salesDetailsPdf(Request $request)
{
    $customer_id       = $request->customer_id;
    $product_id        = $request->product_id;
    $customer_type_id  = $request->type_id;
    $product_type_id   = $request->product_type_id;

    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();

    $query = DB::table('stocks as s')
        ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')   // CHANGED: join -> leftJoin
        ->leftJoin('products as p', 'p.id', '=', 's.product_id')        // CHANGED: join -> leftJoin
        ->leftJoin(DB::raw('
            (
                SELECT 
                    product_id, 
                    ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) as ap
        '), 'ap.product_id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                    AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) as ft
        '), 'ft.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }

    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }

    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw("COALESCE(c.customer_name, 'Unknown Customer') as customer_name"),
            DB::raw("COALESCE(p.product_name, CONCAT('[Deleted Product #', s.product_id, ']')) as product_name"),
            's.stock_out_quantity as quantity',
            's.purchase_price',
            's.stock_out_discount',
            's.invoice_discount_actual',
            's.stock_out_unit_price as unit_price',
            // CHANGED: product discount ekhon bad hoye ashche
            DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            // CHANGED: profit o product discount bad diye hisheb hocche
            DB::raw('ROUND(((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount) - (s.purchase_price * s.stock_out_quantity), 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

    $pdf = PDF::loadView('pages.pdf.sales_details_pdf', compact('sales', 'from_date', 'to_date'))
                ->setPaper('a4', 'landscape');

    return $pdf->stream('sales-details.pdf');
}


    
    
    
    
   public function salesSummaryReport(Request $request)
{
    $customer_id       = $request->customer_id;
    $customer_type_id  = $request->type_id;
    $product_id        = $request->product_id;
    $product_type_id   = $request->product_type_id;
    $category_id       = $request->category_id;
    $sub_category_id   = $request->sub_category_id;
 
    // Page load e request e date na thakle ajker date default hobe
    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();
 
    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);
 
    // ---- Filters ----
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }
 
    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }
 
    if ($product_id) {
        $query->where('p.id', $product_id);
    }
 
    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }
 
    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }
 
    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }
 
    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }
 
    // NOTE: no paid_amount / profit / invoice_discount here on purpose.
    $sales = $query->select(
    's.stock_date as date',
    's.product_id',
    DB::raw("COALESCE(p.product_name, CONCAT('[Deleted Product #', s.product_id, ']')) as product_name"),
    's.stock_out_quantity as quantity',
    's.stock_out_unit_price as unit_price',
    's.stock_out_discount',
    DB::raw('COALESCE(p.purchase_price, 0) as purchase_price'),   // <-- notun
    DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount')
)
    ->orderBy('s.stock_date', 'DESC')
    ->get();
 
    $customers      = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products       = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();
    $product_types  = DB::table('product_types')->select('id', 'type_name')->get();
 
    // Adjust table/column names below if yours differ.
    $categories     = DB::table('product_categories')->select('id', 'category_name')->get();
    $sub_categories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
 
    return view('pages.product.stock.sales_summary', compact(
        'sales', 'products', 'customers', 'customer_id',
        'from_date', 'to_date', 'customer_types', 'product_types',
        'categories', 'sub_categories'
    ));
}



public function salesSummaryReportPdf(Request $request)
{
    $customer_id       = $request->customer_id;
    $customer_type_id  = $request->type_id;
    $product_id        = $request->product_id;
    $product_type_id   = $request->product_type_id;
    $category_id       = $request->category_id;
    $sub_category_id   = $request->sub_category_id;
 
    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();
 
    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);
 
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }
 
    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }
 
    if ($product_id) {
        $query->where('p.id', $product_id);
    }
 
    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }
 
    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }
 
    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }
 
    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }
$sales = $query->select(
    's.stock_date as date',
    's.product_id',
    DB::raw("COALESCE(p.product_name, CONCAT('[Deleted Product #', s.product_id, ']')) as product_name"),
    's.stock_out_quantity as quantity',
    's.stock_out_unit_price as unit_price',
    's.stock_out_discount',
    DB::raw('COALESCE(p.purchase_price, 0) as purchase_price'),   // <-- notun
    DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount')
)
->orderBy('s.stock_date', 'DESC')
->get();
 
    // Human-readable filter labels for the PDF header block
    $filterLabels = [];
 
    if ($customer_type_id) {
        $ct = DB::table('customer_types')->where('id', $customer_type_id)->value('type_name');
        $filterLabels[] = "Customer Type: {$ct}";
    }
    if ($customer_id) {
        $cn = DB::table('customers')->where('ac_id', $customer_id)->value('customer_name');
        $filterLabels[] = "Customer: {$cn}";
    }
    if ($product_type_id) {
        $pt = DB::table('product_types')->where('id', $product_type_id)->value('type_name');
        $filterLabels[] = "Product Type: {$pt}";
    }
    if ($category_id) {
        $cat = DB::table('categories')->where('id', $category_id)->value('category_name');
        $filterLabels[] = "Category: {$cat}";
    }
    if ($sub_category_id) {
        $sub = DB::table('sub_categories')->where('id', $sub_category_id)->value('sub_category_name');
        $filterLabels[] = "Sub Category: {$sub}";
    }
    if ($product_id) {
        $pn = DB::table('products')->where('id', $product_id)->value('product_name');
        $filterLabels[] = "Product: {$pn}";
    }
 
    $pdf = Pdf::loadView('pages.pdf.sales_summary_pdf', compact(
        'sales', 'from_date', 'to_date', 'filterLabels'
    ))->setPaper('a4', 'portrait');
 
    // Use ->stream(...) instead of ->download(...) if you want it to open
    // in-browser (matches target="_blank" on the button) rather than force-download.
    return $pdf->stream('sale-summary-report-' . $from_date . '-to-' . $to_date . '.pdf');
}


public function productTypeSummaryReport(Request $request)
{
    $customer_id       = $request->customer_id;
    $customer_type_id  = $request->type_id;
    $product_id        = $request->product_id;
    $product_type_id   = $request->product_type_id;
    $category_id       = $request->category_id;
    $sub_category_id   = $request->sub_category_id;
 
    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();
 
    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->leftJoin('product_types as pt', 'pt.id', '=', 'p.type_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);
 
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }
 
    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }
 
    if ($product_id) {
        $query->where('p.id', $product_id);
    }
 
    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }
 
    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }
 
    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }
 
    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }
 
    $sales = $query->select(
        's.stock_date as date',
        'p.type_id as product_type_id',
        DB::raw("COALESCE(pt.type_name, 'Uncategorized') as product_type_name"),
        's.stock_out_quantity as quantity',
        's.stock_out_discount',
        DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount')
    )
    ->orderBy('s.stock_date', 'DESC')
    ->get();
 
    $customers      = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products       = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();
    $product_types  = DB::table('product_types')->select('id', 'type_name')->get();
    $categories     = DB::table('product_categories')->select('id', 'category_name')->get();
    $sub_categories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
 
    return view('pages.product.stock.product_type_summary', compact(
        'sales', 'products', 'customers', 'customer_id',
        'from_date', 'to_date', 'customer_types', 'product_types',
        'categories', 'sub_categories'
    ));
}

public function productTypeSummaryReportPdf(Request $request)
{
    $customer_id       = $request->customer_id;
    $customer_type_id  = $request->type_id;
    $product_id        = $request->product_id;
    $product_type_id   = $request->product_type_id;
    $category_id       = $request->category_id;
    $sub_category_id   = $request->sub_category_id;
 
    $from_date = $request->from_date ?? now()->toDateString();
    $to_date   = $request->to_date ?? now()->toDateString();
 
    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->leftJoin('product_types as pt', 'pt.id', '=', 'p.type_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);
 
    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }
 
    if ($customer_type_id) {
        $query->where('c.customer_type', $customer_type_id);
    }
 
    if ($product_id) {
        $query->where('p.id', $product_id);
    }
 
    if ($product_type_id) {
        $query->where('p.type_id', $product_type_id);
    }
 
    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }
 
    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }
 
    if ($from_date && $to_date) {
        $query->where('s.stock_date', '>=', \Carbon\Carbon::parse($from_date)->startOfDay())
              ->where('s.stock_date', '<=', \Carbon\Carbon::parse($to_date)->endOfDay());
    }
 
    $sales = $query->select(
        's.stock_date as date',
        'p.type_id as product_type_id',
        DB::raw("COALESCE(pt.type_name, 'Uncategorized') as product_type_name"),
        's.stock_out_quantity as quantity',
        's.stock_out_discount',
        DB::raw('ROUND((s.stock_out_quantity * s.stock_out_unit_price) - s.stock_out_discount, 2) as total_amount')
    )
    ->orderBy('s.stock_date', 'DESC')
    ->get();
 
    // Human-readable filter labels for the PDF header block
    $filterLabels = [];
 
    if ($customer_type_id) {
        $ct = DB::table('customer_types')->where('id', $customer_type_id)->value('type_name');
        $filterLabels[] = "Customer Type: {$ct}";
    }
    if ($customer_id) {
        $cn = DB::table('customers')->where('ac_id', $customer_id)->value('customer_name');
        $filterLabels[] = "Customer: {$cn}";
    }
    if ($product_type_id) {
        $pt = DB::table('product_types')->where('id', $product_type_id)->value('type_name');
        $filterLabels[] = "Product Type: {$pt}";
    }
    if ($category_id) {
        $cat = DB::table('categories')->where('id', $category_id)->value('category_name');
        $filterLabels[] = "Category: {$cat}";
    }
    if ($sub_category_id) {
        $sub = DB::table('sub_categories')->where('id', $sub_category_id)->value('sub_category_name');
        $filterLabels[] = "Sub Category: {$sub}";
    }
    if ($product_id) {
        $pn = DB::table('products')->where('id', $product_id)->value('product_name');
        $filterLabels[] = "Product: {$pn}";
    }
 
    $pdf = Pdf::loadView('pages.pdf.product_type_summary_pdf', compact(
        'sales', 'from_date', 'to_date', 'filterLabels'
    ))->setPaper('a4', 'portrait');
 
    return $pdf->stream('product-type-summary-report-' . $from_date . '-to-' . $to_date . '.pdf');
}


    public function customerItemProfitReport(Request $request)
    {
        $customer_id = $request->customer_id;
        $product_id = $request->product_id;
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        $query = DB::table('stocks as s')
            ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
            ->join('products as p', 'p.id', '=', 's.product_id')
            ->where('s.invoice_no', 'LIKE', 'INV%')
            ->where('s.stock_out_quantity', '>', 0);

        if ($customer_id) {
            $query->where('s.customer_id', $customer_id);
        }

        if ($product_id) {
            $query->where('s.product_id', $product_id);
        }

        if ($from_date && $to_date) {
            $query->whereBetween('s.stock_date', [$from_date, $to_date]);
        }

        $report = $query->select(
                's.customer_id',
                'c.customer_name',
                's.product_id',
                'p.product_name',
                DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
                DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_purchase_price'),
                DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
                DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_sales_price'),
                DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
                DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
            )
            ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
            ->orderBy('c.customer_name')
            ->get();
    $customers = DB::table('customers')->select('ac_id', 'customer_name')->get();
        $products = DB::table('products')->select('id','product_name')->get();
        return view('pages.product.stock.customer_item_profit_report', compact(
            'customers','products','report', 'from_date', 'to_date', 'customer_id', 'product_id'
        ));
    }


    public function customerItemProfitReportPdf(Request $request)
    {
        $customer_id = $request->customer_id;
        $product_id = $request->product_id;
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        $query = DB::table('stocks as s')
            ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
            ->join('products as p', 'p.id', '=', 's.product_id')
            ->where('s.invoice_no', 'LIKE', 'INV%')
            ->where('s.stock_out_quantity', '>', 0);

        if ($customer_id) {
            $query->where('s.customer_id', $customer_id);
        }

        if ($product_id) {
            $query->where('s.product_id', $product_id);
        }

        if ($from_date && $to_date) {
            $query->whereBetween('s.stock_date', [$from_date, $to_date]);
        }

        $report = $query->select(
                's.customer_id',
                'c.customer_name',
                's.product_id',
                'p.product_name',
                DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
                DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_purchase_price'),
                DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
                DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_sales_price'),
                DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
                DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
            )
            ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
            ->orderBy('c.customer_name')
            ->get();

        $pdf = PDF::loadView('pages.pdf.customer_item_profit_report_pdf', compact('report', 'from_date', 'to_date'))
                ->setPaper('a4');

        return $pdf->stream('customer-item-profit-report.pdf');
    }
    }
