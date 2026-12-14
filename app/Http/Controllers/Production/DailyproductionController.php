<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\DamageProduct;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\ProductType;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductBrand;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\DailyProduction;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;
use Validator;
use App\Models\CustomerType;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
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
use Illuminate\Pagination\LengthAwarePaginator;


class DailyProductionController extends Controller
{


    public function dailyProductionView(Request $request)
    {
        $products = Product::lite()->where('status', 1)->where('type_id', 1)->get();
        $startDate = $request->start_date ?? Carbon::now()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->format('Y-m-d');
        $today = now()->toDateString();
        // Fetch and group production data filtered by date range
        $dailyProductions = DB::table('daily_productions as dp')
            ->join('products as p', 'dp.product_id', '=', 'p.id')
            ->leftJoin('product_units as u', 'p.unit_id', '=', 'u.id') // Join with units table
            ->select(
                'dp.id',
                'dp.product_id',
                'dp.production_quantity',
                'dp.done_by',
                'dp.created_at',
                'dp.daily_production_no',
                'dp.production_date',
                'p.product_name as product_name',
                'dp.latest_production_quantity',
                'dp.factory_cost',
                'u.unit_name as unit_name'
            )
            ->where('dp.production_date', $today)
            ->orderBy('dp.id', 'ASC')
            ->get();
        // dd($dailyProductions);


        // ->groupBy('daily_production_no');

        // If AJAX request, return JSON response
        if ($request->ajax()) {
            return response()->json($dailyProductions);
        }
        return view('pages.production.daily_production.daily_production', compact('products', 'startDate', 'endDate', 'dailyProductions'));
    }


    public function dailyProductionListSearch($startDate, $endDate, $productId, $pdf)
    {

        $dailyProductionDateWise = DB::connection()->select("CALL sp_DailyProductionDateWise(?, ?, ?)", array($startDate, $endDate, $productId));

        if ($pdf == "list") {
            return response()->json($dailyProductionDateWise);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['factory_address'] = $companySetting->factory_address;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.daily_production_report_date_wise_pdf', array('dailyProductionDateWise' => $dailyProductionDateWise, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }




    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'production_date' => 'required',
            'table_product_id' => 'required|array',
            'table_product_quantity' => 'required|array',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Get daily_production_no
        $dailyProductionNo = DB::table('invoiceno')->first('daily_production_no');
        $getDailyProductionNo = $dailyProductionNo->daily_production_no;
        $dailyProductionNo1 = 'DPN' . str_pad($getDailyProductionNo, 6, '0', STR_PAD_LEFT);

        DB::table('invoiceno')->update([
            'daily_production_no' => $getDailyProductionNo + 1,
        ]);

        foreach ($request->get('table_product_id') as $key => $product_id) {
            $newProductionQuantity = $request->input('table_product_quantity')[$key];

            // Insert the new production record (without calculating latest_production_quantity yet)
            $dailyProduction = new DailyProduction();
            $dailyProduction->production_date = $request->input('production_date');
            $dailyProduction->daily_production_no = $dailyProductionNo1;
            $dailyProduction->product_id = $product_id;
            $dailyProduction->production_quantity = $newProductionQuantity;
            $dailyProduction->factory_cost = $request->input('table_sales_price')[$key];
            $dailyProduction->latest_production_quantity = 0;  // Temporarily set to 0
            $dailyProduction->remarks = $request->input('remarks');
            $dailyProduction->status = 1;
            $dailyProduction->is_edited = 0;
            $dailyProduction->done_by = Auth::user()->name;
            $dailyProduction->save();
        }

        // After all insertions, recalculate running totals for all affected products
        $this->recalculateRunningTotals($request->get('table_product_id'));

        return redirect()->route('daily_production_entry')->with([
            'message' => 'Production Data Added Successfully!',
            'alert-type' => 'success'
        ]);
    }

    private function recalculateRunningTotals($productIds)
    {
        $productIds = array_unique($productIds); // Just in case same product added multiple times

        foreach ($productIds as $productId) {
            $runningTotal = 0;

            // Fetch all production data for this product ordered by date and ID
            $productions = DailyProduction::where('product_id', $productId)
                ->orderBy('production_date')
                ->orderBy('id')
                ->get();

            foreach ($productions as $production) {
                $runningTotal += $production->production_quantity;
                $production->latest_production_quantity = $runningTotal;
                $production->save();
            }
        }
    }
}
