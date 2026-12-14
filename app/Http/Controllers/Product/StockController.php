<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Warehouse;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\SupplierLedger;
use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductBrand;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\ProductType;
use App\Models\ProductUnit;
use App\Models\FinanceAccount;
use Illuminate\Http\Request;
use App\Models\FinanceTransaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use Validator;
use Auth;


class StockController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read stock report|write stock report|create stock report', ['only' => ['index', 'show']]);
        $this->middleware('permission:create stock report', ['only' => ['create', 'store']]);
        $this->middleware('permission:write stock report', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:read stock report', ['only' => ['stock']]);

        $this->middleware('permission:read finish product receive', ['only' => ['receiveInvoiceReport', 'receiveInvoiceDateSearch']]);
        $this->middleware('permission:create finish product receive', ['only' => ['finishProductReceive', 'finishProductReceiveStore']]);
        $this->middleware('permission:write finish product receive', ['only' => ['receiveInvoiceDetails', 'receiveInvoiceDetailsPdf', 'receiveInvoiceEdit', 'receiveInvoiceUpdate']]);
    }

    // Product Details
    public function warehouseWiseProductDetails($id, $warehouseId)
    {
        // Fetch the product details with present stock calculation
        $productDetails = DB::table('products as p')
            ->join('product_units as pu', 'pu.id', '=', 'p.unit_id')
            ->select(
                'p.id as product_id',
                'p.product_name',
                'p.product_code',
                'p.purchase_price',
                'p.sales_price',
                'p.pack_size',
                'pu.unit_name',
                DB::raw("
                (
                    SELECT 
                        COALESCE(SUM(s.stock_in_quantity), 0) - COALESCE(SUM(s.stock_out_quantity), 0)
                    FROM stocks as s
                    WHERE s.product_id = p.id AND s.warehouse_id = $warehouseId
                ) as present_stock
            ")
            )
            ->where('p.id', $id)
            ->first();
        return response()->json($productDetails);
    }
    // Product Details
    public function productDetails($id)
    {
        $productDetails = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
            ->with('unit')
            ->withSum('productStock', 'stock_in_quantity') // "product_stock_sum_stock_in_quantity"
            ->withSum('productStock', 'stock_out_quantity') // "product_stock_sum_stock_out_quantity"
            ->where('id', $id)
            ->get();
        return response()->json($productDetails);
    }
    
    // Product Details 2
    public function productDetails_2($product_code)
    {
        $productDetails_2 = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
            ->with('unit')
            ->withSum('productStock', 'stock_in_quantity') 
            ->withSum('productStock', 'stock_out_quantity')
            ->where('product_code', $product_code)
            ->first();
        return response()->json($productDetails_2);
    }

    // Product stock
    public function stock()
    {
        // $stocks = Stock::with(['product','product.category', 'product.subCategory'])->groupBy('product_id')
        //         ->selectRaw('SUM(stock_in_quantity) as stock_in_quantity , product_id')
        //         ->selectRaw('SUM(stock_out_quantity) as stock_out_quantity , product_id')
        //         ->get();
        $stocks = Stock::with(['product', 'product.category', 'product.subCategory'])->groupBy('product_id')
            ->selectRaw('SUM(stock_in_quantity) - SUM(stock_out_quantity) as total_quantity, product_id')
            ->get();
        // $stocks = Stock::with(['product','product.category', 'product.subCategory'])
        // ->withSum('productStock','stock_in_quantity')
        // ->withSum('productStock','stock_out_quantity')
        //         ->get();
        // dd($stocks);
        // $stocks = Stock::with(['product','product.category', 'product.subCategory'])->groupBy('product_id')
        // ->selectRaw('SUM(stock_in_quantity) as total_quantity , product_id')->whereHas('product', function($q){
        //     $q->where('status','=',1);
        // })->get();
        // dd($stocks);
        return view('pages.product.stock.stocks', compact('stocks'));
    }
    public function stock_pdf()
    {

        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_logo_one'] = $companySetting->company_logo_one;

        $stocks = Stock::with(['product', 'product.category', 'product.subCategory'])->groupBy('product_id')
            ->selectRaw('SUM(stock_in_quantity) - SUM(stock_out_quantity) as total_quantity, product_id')
            ->get();

        // return view('pages.product.stock.stocks', compact('stocks'));

        $pdf = PDF::loadView('pages.pdf.stock_report_pdf', array('stocks' => $stocks, 'data' => $data));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream(Carbon::now() . '-stocks_report.pdf');
    }

    // stock_report_material_wise
    public function stockReportMaterialWise()
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('status', 1)->get();
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        return view('pages.product.stock.stock_report_material_wise', compact('products', 'warehouses', 'startDate', 'endDate'));
    }
    public function stockReportMaterialWiseSearch($startDate, $endDate, $warehouseId, $productId, $pdf)
    {
        // $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?)", array($startDate, $endDate));
        $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));
        if ($pdf == "list") {
            return response()->json($stockReportMaterialWise);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.stock_report_material_wise_pdf', array('stockReportMaterialWise' => $stockReportMaterialWise, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-stock_report_material_wise_pdf.pdf');
        }
    }

    // stockReportFinishGoodWise
    // public function stockReportFinishGoodWise()
    // {
    //     $warehouses = Warehouse::where('status', 1)->get();
    //     $products = Product::where('status', 1)->get();
    //     $startDate = Carbon::now()->format('d-m-Y');
    //     $endDate = Carbon::now()->format('d-m-Y');
    //     return view('pages.product.stock.stock_report_finish_good_wise', compact('warehouses', 'products', 'startDate', 'endDate'));
    // }
    // public function stockReportFinishGoodWiseSearch($startDate, $endDate, $warehouseId, $productId, $pdf)
    // {
    //     // $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGood(?, ?, ?)", array($startDate, $endDate, $warehouseId));
    //     $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));
    //     if ($pdf == "list") {
    //         return response()->json($stockReportFinishGoodWise);
    //     }
    //     if ($pdf == "pdfurl") {
    //         $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
    //         $data['company_name'] = $companySetting->company_name;
    //         $data['company_address'] = $companySetting->company_address;
    //         $data['company_mobile'] = $companySetting->company_mobile;
    //         $data['company_logo_one'] = $companySetting->company_logo_one;
    //         $data['start_date'] = $startDate;
    //         $data['end_date'] = $endDate;
    //         $pdf = PDF::loadView('pages.pdf.stock_report_finish_good_wise_pdf', array('stockReportFinishGoodWise' => $stockReportFinishGoodWise, 'data' => $data));
    //         // $pdf->setPaper('A4', 'landscape');
    //         return $pdf->stream(Carbon::now() . '-stock_report_finish_good_wise_pdf.pdf');
    //     }
    // }
    
    
//      public function stockReportFinishGoodWise()
// {
//     $warehouses = Warehouse::where('status', 1)->get();
//     $products = Product::where('status', 1)->get();
//     $productTypes = ProductType::where('status', 1)->get();
//     $startDate = Carbon::now()->format('d-m-Y');
//     $endDate = Carbon::now()->format('d-m-Y');
//     return view('pages.product.stock.stock_report_finish_good_wise', compact('warehouses', 'products', 'productTypes', 'startDate', 'endDate'));
// }



public function stockReportFinishGoodWise()
{
    $warehouses    = Warehouse::where('status', 1)->get();
    $products      = Product::where('status', 1)->get();
    $productTypes  = ProductType::where('status', 1)->get();
    $categories    = \App\Models\ProductCategory::where('status', 1)->get();
    $subCategories = \App\Models\ProductSubCategory::where('status', 1)->get();
    $startDate = Carbon::now()->format('d-m-Y');
    $endDate = Carbon::now()->format('d-m-Y');
    return view('pages.product.stock.stock_report_finish_good_wise', compact(
        'warehouses', 'products', 'productTypes', 'categories', 'subCategories', 'startDate', 'endDate'
    ));
}
// public function stockReportFinishGoodWiseSearch($startDate, $endDate, $warehouseId, $productId, $typeId, $pdf)
// {
//     $stockReportFinishGoodWise = DB::connection()->select(
//         "CALL sp_StockReportFinishGoodWise(?, ?, ?, ?, ?)",
//         array($startDate, $endDate, $warehouseId, $productId, $typeId)
//     );

//     if ($pdf == "list") {
//         return response()->json($stockReportFinishGoodWise);
//     }
//     if ($pdf == "pdfurl") {
//         $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
//         $data['company_name'] = $companySetting->company_name;
//         $data['company_address'] = $companySetting->company_address;
//         $data['company_mobile'] = $companySetting->company_mobile;
//         $data['company_logo_one'] = $companySetting->company_logo_one;
//         $data['start_date'] = $startDate;
//         $data['end_date'] = $endDate;
//         $pdf = PDF::loadView('pages.pdf.stock_report_finish_good_wise_pdf', array('stockReportFinishGoodWise' => $stockReportFinishGoodWise, 'data' => $data));
//         return $pdf->stream(Carbon::now() . '-stock_report_finish_good_wise_pdf.pdf');
//     }
// }

public function stockReportFinishGoodWiseSearch($startDate, $endDate, $warehouseId, $productId, $typeId, $categoryId, $subCategoryId, $pdf)
{
    $date1 = \Carbon\Carbon::parse($startDate)->format('Y-m-d');
    $date2 = \Carbon\Carbon::parse($endDate)->format('Y-m-d');

    $selectedWarehouseName = 'All Warehouse';
    if ($warehouseId != 0) {
        $warehouse = \App\Models\Warehouse::find($warehouseId);
        $selectedWarehouseName = $warehouse ? $warehouse->name : 'All Warehouse';
    }

    $sql = "
SELECT
    products.id,
    products.product_name,
    products.unit_id,
    product_types.type_name AS type_name,
    product_units.unit_name AS unit_name,
    product_categories.category_name AS category_name,
    product_sub_categories.sub_category_name AS sub_category_name,
    CASE
        WHEN ? = 0 THEN IFNULL(w.warehouse_name, 'All Warehouse')
        ELSE ?
    END AS warehouse_name,
    products.purchase_price AS purchase_price,
    products.sales_price AS sale_price,
    IFNULL(pre.qty, 0) AS PreQty,
    IFNULL(cur_in.qty, 0) AS InQty,
    IFNULL(pre.qty, 0) + IFNULL(cur_in.qty, 0) AS TotQty,
    IFNULL(cur_out.qty, 0) AS OutQty
FROM
    products
LEFT JOIN product_units ON product_units.id = products.unit_id
LEFT JOIN product_types ON product_types.id = products.type_id
LEFT JOIN product_categories ON product_categories.id = products.category_id
LEFT JOIN product_sub_categories ON product_sub_categories.id = products.sub_category_id

LEFT JOIN (
    SELECT DISTINCT stocks.product_id, stocks.warehouse_id, warehouses.name AS warehouse_name
    FROM stocks
    INNER JOIN warehouses ON warehouses.id = stocks.warehouse_id
    WHERE (? = 0 OR stocks.warehouse_id = ?)
) w ON w.product_id = products.id
    AND (? = 0 OR w.warehouse_id = ?)

LEFT JOIN (
    SELECT product_id, warehouse_id,
           ROUND(SUM(stock_in_quantity) - SUM(stock_out_quantity), 2) AS qty
    FROM stocks
    WHERE DATE(stock_date) < ?
    GROUP BY product_id, warehouse_id
) pre ON pre.product_id = products.id AND pre.warehouse_id = w.warehouse_id

LEFT JOIN (
    SELECT product_id, warehouse_id,
           ROUND(SUM(stock_in_quantity), 2) AS qty
    FROM stocks
    WHERE DATE(stock_date) BETWEEN ? AND ?
    GROUP BY product_id, warehouse_id
) cur_in ON cur_in.product_id = products.id AND cur_in.warehouse_id = w.warehouse_id

LEFT JOIN (
    SELECT product_id, warehouse_id,
           ROUND(SUM(stock_out_quantity), 2) AS qty
    FROM stocks
    WHERE DATE(stock_date) BETWEEN ? AND ?
    GROUP BY product_id, warehouse_id
) cur_out ON cur_out.product_id = products.id AND cur_out.warehouse_id = w.warehouse_id

WHERE
    products.status = 1
    AND (? = 0 OR products.id = ?)
    AND (? = 0 OR products.type_id = ?)
    AND (? = 0 OR products.category_id = ?)
    AND (? = 0 OR products.sub_category_id = ?)
ORDER BY
    products.id
";

$stockReportFinishGoodWise = DB::select($sql, [
    $warehouseId, $selectedWarehouseName,
    $warehouseId, $warehouseId,
    $warehouseId, $warehouseId,
    $date1,
    $date1, $date2,
    $date1, $date2,
    $productId, $productId,
    $typeId, $typeId,
    $categoryId, $categoryId,
    $subCategoryId, $subCategoryId,
]);

    if ($pdf == "list") {
        return response()->json($stockReportFinishGoodWise);
    }

   if ($pdf == "pdfurl") {
    $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    ini_set('memory_limit', '256M');
    set_time_limit(180);

    $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Needs App');
    $pdf->SetAuthor($companySetting->company_name ?? '');
    $pdf->SetTitle('Date Wise Stock Report');
    $pdf->SetMargins(8, 10, 8);
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();
    $pdf->SetDrawColor(225, 225, 225);

    // ---- Company Header ----
     if (!empty($companySetting->company_logo_two)) {
        $logoPath = public_path(\Storage::url($companySetting->company_logo_two));
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 8, 8, 22, 0, '', '', '', false, 300, '', false, false, 0);
        }
    }
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 8, $companySetting->company_name ?? '', 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, $companySetting->company_address ?? '', 0, 1, 'C');
    $pdf->Cell(0, 5, $companySetting->company_mobile ?? '', 0, 1, 'C');
    $pdf->Ln(2);

    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 7, 'Date Wise Stock Report', 0, 1, 'C');

    $pdf->SetFont('helvetica', '', 9);
    if ($startDate == $endDate) {
        $rangeText = \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y');
    } else {
        $rangeText = 'From ' . \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y')
            . ' to ' . \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y');
    }
    $pdf->Cell(0, 6, $rangeText, 0, 1, 'C');
    $pdf->Ln(3);

    // ---- Table columns ----
    $headers   = ['SL', 'P.ID', 'Warehouse', 'Product Name', 'Category', 'Sub Category', 'Product Type', 'Unit', 'Prev Qty', 'In Qty', 'Total Qty', 'Out Qty', 'BAL QTY', 'Purchase Price', 'Total Value'];
    $colWidths = [8,    12,     26,           38,             20,         20,             18,             12,     16,         14,       16,          14,        14,        20,               22];
    $aligns    = ['C', 'C', 'C', 'L', 'C', 'C', 'C', 'C', 'R', 'R', 'R', 'R', 'R', 'R', 'R'];

    $drawHeader = function () use ($pdf, $headers, $colWidths) {
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetFillColor(230, 230, 230);
        foreach ($headers as $i => $h) {
            $pdf->Cell($colWidths[$i], 7, $h, 1, 0, 'C', true);
        }
        $pdf->Ln();
        $pdf->SetFont('helvetica', '', 8);
    };

    $calcRowHeight = function ($pdf, $values, $colWidths, $lineHeight = 4) {
        $maxLines = 1;
        foreach ($values as $i => $val) {
            $lines = $pdf->getNumLines((string) $val, $colWidths[$i]);
            $maxLines = max($maxLines, $lines);
        }
        return $maxLines * $lineHeight;
    };

    $drawRow = function ($values) use ($pdf, $colWidths, $aligns, $calcRowHeight) {
        $rowHeight = $calcRowHeight($pdf, $values, $colWidths);
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        foreach ($values as $i => $val) {
            $pdf->MultiCell(
                $colWidths[$i], $rowHeight, $val, 1, $aligns[$i],
                false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M'
            );
            $x += $colWidths[$i];
        }
        $pdf->Ln($rowHeight);
    };

    $drawHeader();

    $sl = 1;
    $totalStockValue = 0;
    $totalBalQty = 0;
    $totalPurchasePrice = 0;

    foreach ($stockReportFinishGoodWise as $row) {
        if ($pdf->GetY() > 180) {
            $pdf->AddPage();
            $pdf->SetDrawColor(225, 225, 225);
            $drawHeader();
        }

        $balQty = $row->TotQty - $row->OutQty;
        $totalValue = $balQty * $row->purchase_price;
        $totalStockValue += $totalValue;
        $totalBalQty += $balQty;
        $totalPurchasePrice += ($row->purchase_price ?? 0);

        $values = [
            $sl++,
            $row->id,
            $row->warehouse_name ?? 'All Warehouse',
            $row->product_name,
            $row->category_name ?? '',
            $row->sub_category_name ?? '',
            $row->type_name,
            $row->unit_name,
            number_format($row->PreQty, 2),
            number_format($row->InQty, 2),
            number_format($row->TotQty, 2),
            number_format($row->OutQty, 2),
            number_format($balQty, 2),
            number_format($row->purchase_price ?? 0, 2),
            number_format($totalValue, 2),
        ];

        $drawRow($values);
    }

    // ---- Total row ----
    $pdf->SetFont('helvetica', 'B', 8);
    $labelWidth = array_sum(array_slice($colWidths, 0, 12)); // SL theke Out Qty porjonto merge
    $pdf->Cell($labelWidth, 7, 'Total:', 1, 0, 'R');
    $pdf->Cell($colWidths[12], 7, number_format($totalBalQty, 2), 1, 0, 'R');
    $pdf->Cell($colWidths[13], 7, number_format($totalPurchasePrice, 2), 1, 0, 'R');
    $pdf->Cell($colWidths[14], 7, number_format($totalStockValue, 2), 1, 0, 'R');
    $pdf->Ln();

    return response($pdf->Output('date_wise_stock_report.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="date_wise_stock_report.pdf"');
}
}


public function stockReportSimple($warehouseId = 0, $productId = 0, $typeId = 0, $categoryId = 0, $subCategoryId = 0, $pdf = 'list')
{
    $selectedWarehouseName = 'All Warehouse';
    if ($warehouseId != 0) {
        $warehouse = \App\Models\Warehouse::find($warehouseId);
        $selectedWarehouseName = $warehouse ? $warehouse->name : 'All Warehouse';
    }

    $sql = "
        SELECT
            p.id AS product_id,
            p.product_name,
            pu.unit_name,
            pt.type_name,
            pc.category_name,
            psc.sub_category_name,
            CASE
                WHEN ? = 0 THEN IFNULL(w.name, 'No Warehouse')
                ELSE ?
            END AS warehouse_name,
            IFNULL(ROUND(SUM(s.stock_in_quantity) - SUM(s.stock_out_quantity), 2), 0) AS qty,
            IFNULL(p.purchase_price, 0) AS purchase_price,
            IFNULL(p.sales_price, 0) AS sale_price,
            IFNULL(ROUND((SUM(s.stock_in_quantity) - SUM(s.stock_out_quantity)) * IFNULL(p.purchase_price, 0), 2), 0) AS total_stock_value,
            IFNULL(ROUND((SUM(s.stock_in_quantity) - SUM(s.stock_out_quantity)) * IFNULL(p.sales_price, 0), 2), 0) AS tentative_sale_value
        FROM products p
        LEFT JOIN product_units pu ON pu.id = p.unit_id
        LEFT JOIN product_types pt ON pt.id = p.type_id
        LEFT JOIN product_categories pc ON pc.id = p.category_id
        LEFT JOIN product_sub_categories psc ON psc.id = p.sub_category_id
        LEFT JOIN stocks s ON s.product_id = p.id AND (? = 0 OR s.warehouse_id = ?)
        LEFT JOIN warehouses w ON w.id = s.warehouse_id
        WHERE p.status = 1
            AND (? = 0 OR p.id = ?)
            AND (? = 0 OR p.type_id = ?)
            AND (? = 0 OR p.category_id = ?)
            AND (? = 0 OR p.sub_category_id = ?)
        GROUP BY p.id, p.product_name, pu.unit_name, pt.type_name, pc.category_name, psc.sub_category_name, w.name, p.purchase_price, p.sales_price
        ORDER BY p.id
    ";

    $stockReportSimple = DB::select($sql, [
        $warehouseId, $selectedWarehouseName,
        $warehouseId, $warehouseId,
        $productId, $productId,
        $typeId, $typeId,
        $categoryId, $categoryId,
        $subCategoryId, $subCategoryId,
    ]);

    if ($pdf == "list") {
        return response()->json($stockReportSimple);
    }

   if ($pdf == "pdfurl") {
    $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    ini_set('memory_limit', '256M');
    set_time_limit(180);

    $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Needs App');
    $pdf->SetAuthor($companySetting->company_name ?? '');
    $pdf->SetTitle('Stock Report');
    $pdf->SetMargins(8, 10, 8);
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();
    $pdf->SetDrawColor(225, 225, 225);

    // ---- Logo ----
    if (!empty($companySetting->company_logo_two)) {
        $logoPath = public_path(\Storage::url($companySetting->company_logo_two));
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 8, 8, 22, 0, '', '', '', false, 300, '', false, false, 0);
        }
    }

    // ---- Company Header ----
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 8, $companySetting->company_name ?? '', 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, $companySetting->company_address ?? '', 0, 1, 'C');
    $pdf->Cell(0, 5, $companySetting->company_mobile ?? '', 0, 1, 'C');
    $pdf->Ln(2);

    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 7, 'Stock Report', 0, 1, 'C');

    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 6, 'Generated: ' . Carbon::now()->format('d F Y, h:i A'), 0, 1, 'C');
    $pdf->Ln(3);

    // ---- Table columns ----
    // Total = 281mm (landscape A4 usable width: 297 - 8 - 8 margins)
    $headers   = ['SL', 'P.ID', 'Warehouse', 'Product Type', 'Category', 'Sub Category', 'Product Name', 'Unit', 'Qty', 'Purchase Price', 'Sale Price', 'Total Stock Value', 'Tentative Sale Value'];
$colWidths = [10,   14,     26,           20,             20,         20,             40,              12,     16,    24,               22,           28,                  29];
$aligns    = ['C', 'C', 'C', 'C', 'C', 'C', 'L', 'C', 'R', 'R', 'R', 'R', 'R'];

    $calcRowHeight = function ($pdf, $values, $colWidths, $lineHeight = 4) {
        $maxLines = 1;
        foreach ($values as $i => $val) {
            $lines = $pdf->getNumLines((string) $val, $colWidths[$i]);
            $maxLines = max($maxLines, $lines);
        }
        return $maxLines * $lineHeight;
    };

    $drawRow = function ($values, $bold = false, $fill = false) use ($pdf, $colWidths, $aligns, $calcRowHeight) {
        $pdf->SetFont('helvetica', $bold ? 'B' : '', 8);
        $rowHeight = $calcRowHeight($pdf, $values, $colWidths);
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        foreach ($values as $i => $val) {
            $pdf->MultiCell(
                $colWidths[$i], $rowHeight, $val, 1, $aligns[$i],
                $fill, 0, $x, $y, true, 0, false, true, $rowHeight, 'M'
            );
            $x += $colWidths[$i];
        }
        $pdf->Ln($rowHeight);
    };

    // Header ekhon MultiCell diye draw hocche, tai lomba text 2 line-e wrap hobe
    $drawHeader = function () use ($pdf, $headers, $drawRow) {
        $pdf->SetFillColor(230, 230, 230);
        $drawRow($headers, true, true);
    };

    $drawHeader();
    $pdf->SetFont('helvetica', '', 8);

    $sl = 1;
    $totalQty = 0;
    $totalStockValue = 0;
    $totalSaleValue = 0;

    foreach ($stockReportSimple as $row) {
        if ($pdf->GetY() > 180) {
            $pdf->AddPage();
            $pdf->SetDrawColor(225, 225, 225);
            $drawHeader();
            $pdf->SetFont('helvetica', '', 8);
        }

        $totalQty += $row->qty;
        $totalStockValue += $row->total_stock_value;
        $totalSaleValue += $row->tentative_sale_value;

        $values = [
            $sl++,
            $row->product_id,
            $row->warehouse_name,
            $row->type_name,
            $row->category_name ?? '',
            $row->sub_category_name ?? '',
            $row->product_name,
            $row->unit_name,
            number_format($row->qty, 2),
            number_format($row->purchase_price, 2),
            number_format($row->sale_price, 2),
            number_format($row->total_stock_value, 2),
            number_format($row->tentative_sale_value, 2),
        ];

        $drawRow($values);
    }

    // ---- Total row ----
    $labelWidth = array_sum(array_slice($colWidths, 0, 8)); // SL theke Unit porjonto merge
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->Cell($labelWidth, 7, 'Total:', 1, 0, 'R');
    $pdf->Cell($colWidths[8], 7, number_format($totalQty, 2), 1, 0, 'R');
    $pdf->Cell($colWidths[9], 7, '', 1, 0, 'R');
    $pdf->Cell($colWidths[10], 7, '', 1, 0, 'R');
    $pdf->Cell($colWidths[11], 7, number_format($totalStockValue, 2), 1, 0, 'R');
    $pdf->Cell($colWidths[12], 7, number_format($totalSaleValue, 2), 1, 0, 'R');
    $pdf->Ln();

    return response($pdf->Output(Carbon::now() . '-stock_report_simple_pdf.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="stock_report_simple_pdf.pdf"');
}
}


public function stockReportSimpleView()
{
    $warehouses    = Warehouse::where('status', 1)->get();
    $products      = Product::where('status', 1)->get();
    $productTypes  = ProductType::where('status', 1)->get();
    $categories    = \App\Models\ProductCategory::where('status', 1)->get();
    $subCategories = \App\Models\ProductSubCategory::where('status', 1)->get();

    return view('pages.product.stock.stock_report_simple', compact(
        'warehouses', 'products', 'productTypes', 'categories', 'subCategories'
    ));
}

    // stockReportFinishGoodWise
    public function stockReportItemWise()
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();

        return view('pages.product.stock.stock_report_item_wise', compact('products', 'startDate', 'endDate'));
    }
    public function stockReportItemWiseSearch($startDate, $endDate, $productID, $pdf)
    {
        $stockReportItemWise = DB::connection()->select("CALL sp_StockReportItemWise(?, ?, ?)", array($startDate, $endDate, $productID));

        if ($pdf == "list") {
            return response()->json($stockReportItemWise);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.stock_report_item_wise_pdf', array('stockReportItemWise' => $stockReportItemWise, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-stock_report_item_wise_pdf.pdf');
        }
    }

    public function rawMaterialConsume()
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('type_id', 2)->where('status', 1)->get();

        return view('pages.production.raw_material_consume.raw_material_consume', compact('warehouses', 'products'));
    }


    public function rawMaterialConsumeStore(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'stock_date' => 'required',
            'warehouse_id' => 'required',
            'table_product_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $stock_date = $request->input('stock_date');
        $warehouse_id = $request->input('warehouse_id');
        $supplierInvoiceNo = $request->input('supplier_invoice_no');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        DB::beginTransaction();
        try {

            // get transferInvoice
            $consumeNo = DB::table('invoiceno')->first('consume_product_no');
            $getConsumeNo = $consumeNo->consume_product_no;
            $consumeInvoice = 'RMC' . str_pad($getConsumeNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'consume_product_no' => $getConsumeNo + 1,
            ]);


            foreach ($request->get('table_product_id') as $key => $productId) {
                $consumeQuantity = $request->input('table_product_quantity')[$key];
                // $consumePrice = $request->input('table_product_price')[$key];
                $consumePurchasePrice = $request->input('table_purchase_price')[$key];
                $consumeDiscount = 0;
                $consumeTotal = $request->input('table_product_cart_amount')[$key];

                $product = Product::find($productId);

                $productName = $product ? $product->product_name : 'Unknown Product';

                // Only update the sales_price for the specific product if it's different

                // if ($product && $consumePurchasePrice != $product->purchase_price) {
                //     DB::table('products')
                //         ->where('id', $product->id) // Target the specific product by ID
                //         ->update(['purchase_price' => $consumePurchasePrice]);
                // }

                $consumeProductOut = new Stock();
                $consumeProductOut->warehouse_id = $warehouse_id;
                $consumeProductOut->stock_date = $stock_date;
                $consumeProductOut->stock_type = 'Out';
                $consumeProductOut->invoice_no = $consumeInvoice;
                $consumeProductOut->product_id = $productId;
                $consumeProductOut->supplier_invoice_no = $supplierInvoiceNo;
                $consumeProductOut->purchase_price = $consumePurchasePrice;

                $consumeProductOut->stock_in_quantity = 0;
                $consumeProductOut->stock_in_unit_price = 0;
                $consumeProductOut->stock_in_discount = 0;
                $consumeProductOut->stock_in_total_amount = 0;

                $consumeProductOut->stock_out_quantity = $consumeQuantity;
                // $consumeProductOut->stock_out_unit_price = $consumePrice;
                $consumeProductOut->stock_out_discount = $consumeDiscount;
                $consumeProductOut->stock_out_total_amount = $consumeTotal;

                $consumeProductOut->remarks = $remarks;
                $consumeProductOut->status = 0;
                $consumeProductOut->done_by = $done_by;

                // dd($consumeProductOut);

                $consumeProductOut->save();
            }



            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add consume product history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Consume Product History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $consumeInvoice,
            // 'delivery_challan' => $deliveryChallanNumber,
        ]);
    }

    public function rawMaterialInvoiceReport()
    {
        return view('pages.production.raw_material_consume.raw_material_report_invoice_wise');
    }

    public function rawMaterialInvoiceDateSearch($startDate, $endDate, $pdf)
    {
        $inv = 'RMC';

        $query = Stock::selectRaw('stocks.invoice_no, MIN(stocks.stock_date) as stock_date, SUM(stocks.purchase_price * stocks.stock_out_quantity) as total_amount, MIN(stocks.supplier_invoice_no) as production_no')
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $consumeInvoices = $query->groupBy('stocks.invoice_no')
                ->orderBy('stocks.invoice_no', 'ASC')
                ->get();
            return response()->json($consumeInvoices);
        }


        if ($pdf == "pdfurl") {
            $consumeInvoices = $query->groupBy('stocks.invoice_no')
                ->orderBy('stocks.invoice_no', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.consume_date_invoice_wise_report_pdf', array('dateWiseReceiveSearch' => $consumeInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-consume_date_invoice_wise_report_pdf.pdf');
        }
    }

    public function consumeInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        return view('pages.production.raw_material_consume.raw_material_report_invoice_details', compact('stocks', 'supplierPayment', 'paymentNarration'));
    }

    public function consumeInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoices)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.consume_report_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'supplierPayment' => $supplierPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-consume_report_invoice_wise_pdf.pdf');
    }

    public function consumeInvoiceEdit($invoiceNo)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_purchaseable', 1)->where('type_id', 2)->where('status', 1)->get();
        $units = ProductUnit::get();
        // $suppliers = Supplier::where('status', 1)->get();
        $supplierAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '400010001')->get();
        $fromAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $stocks = Stock::with(['product', 'unit', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplierFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->select('voucher_no', 'voucher_date')->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->select('to_acc_name', 'amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->select('to_acc_name', 'amount')->first();

        // dd($stocks);
        // dd($supplierAccounts);
        return view('pages.production.raw_material_consume.raw_material_invoice_edit', compact('invoiceNo', 'warehouses', 'stocks', 'products', 'units', 'supplierAccounts', 'fromAccounts', 'supplierPayment', 'supplierFinance'));
    }

    public function consumeInvoiceUpdate(Request $request, $invoiceNo)
    {
        // dd($invoiceNo);
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'stock_date' => 'required|date',
            'warehouse_id' => 'required|array',
            'table_product_id' => 'required|array',
            'table_product_id.*' => 'integer|exists:products,id',
            'table_product_quantity' => 'required|array',
            'table_product_quantity.*' => 'numeric|min:0',
            'table_product_price' => 'required|array',
            'table_product_price.*' => 'numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }


        $stock_date = $request->input('stock_date');
        // $warehouse_id = $request->input('warehouse_id');
        $supplierInvoiceNo = $request->input('supplier_invoice_no');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
        $createdAt = $request->input('created_at');

        $invNo = $invoiceNo;


        DB::beginTransaction();
        try {
            // Delete multiple rows from the stocks table where invoice_no matches
            Stock::where('invoice_no', $invoiceNo)->delete();

            // Delete multiple rows from the finance_transactions table where invoice_no matches
            // FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

            DB::commit(); // Commit the transaction if all deletions succeed
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if any error occurs
            // Log the error if needed or handle exceptions (optional)
        }
        DB::beginTransaction();
        try {

            if ($request->has('table_product_id') && is_array($request->input('table_product_id')) && count($request->input('table_product_id')) > 0) {
                foreach ($request->input('table_product_id') as $key => $table_product_id) {
                    if (!isset($request->input('table_product_id')[$key]) || !isset($request->input('warehouse_id')[$key])) {
                        continue; // Skip this iteration if keys are missing
                    }

                    $consumeOut = new Stock();
                    $product_id = $request->input('table_product_id')[$key];
                    $warehouseId = $request->input('warehouse_id')[$key];
                    $consumeQuantity = $request->input('table_product_quantity')[$key] ?? 0;
                    $consumePrice = $request->input('table_product_price')[$key] ?? 0;
                    $consumeDiscount = $request->input('table_product_discount')[$key] ?? 0;
                    $consumeTotal = $request->input('table_product_cart_amount')[$key] ?? 0;

                    $product = Product::find($product_id);
                    if ($product && $consumePrice != $product->purchase_price) {
                        DB::table('products')->where('id', $product->id)->update(['purchase_price' => $consumePrice]);
                    }

                    $consumeOut->warehouse_id = $warehouseId;
                    $consumeOut->stock_date = $stock_date;
                    $consumeOut->stock_type = 'Out';
                    $consumeOut->invoice_no = $invNo;
                    $consumeOut->product_id = $product_id;
                    $consumeOut->supplier_invoice_no = $supplierInvoiceNo;
                    $consumeOut->stock_out_quantity = $consumeQuantity;
                    $consumeOut->purchase_price = $consumePrice;
                    $consumeOut->stock_out_discount = $consumeDiscount;
                    $consumeOut->stock_out_total_amount = $consumeTotal;
                    $consumeOut->status = 1;
                    $consumeOut->remarks = $remarks;
                    $consumeOut->done_by = $done_by;
                    $consumeOut->created_at = $createdAt;

                    $consumeOut->save();
                }
            } else {
                return back()->withErrors(['message' => 'No consume product provided.']);
            }



            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not Update consume product history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Consume Product History Updated Successfully!',
            'alert-type' => 'success',
            // 'invoice' => $invoiceNo
        ]);
    }


    public function finishProductReceive()
    {
        $warehouses = Warehouse::where('status', 1)->get();

        // dd($warehouses);

        $products = Product::where('type_id', 1)->where('status', 1)->get();

        return view('pages.production.finish_product_receive.finish_product_receive', compact('warehouses', 'products'));
    }

    


    public function finishProductReceiveStore(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'stock_date' => 'required',
            // 'warehouse_id' => 'required',
            'table_product_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $stock_date = $request->input('stock_date');
        // $warehouse_id = $request->input('warehouse_id');
        $supplierInvoiceNo = $request->input('supplier_invoice_no');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        DB::beginTransaction();
        try {

            // get transferInvoice
            $receiveNo = DB::table('invoiceno')->first('finish_product_no');
            $getReceiveNo = $receiveNo->finish_product_no;
            $receiveInvoice = 'FPR' . str_pad($getReceiveNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'finish_product_no' => $getReceiveNo + 1,
            ]);

            // get delivery_challan_no
            // $deliveryChallanNo = DB::table('invoiceno')->first('delivery_challan_no');
            // $getDeliveryChallanNo = $deliveryChallanNo->delivery_challan_no;
            // $deliveryChallanNumber = 'CHA' . str_pad($getDeliveryChallanNo, 6, '0', STR_PAD_LEFT);
            // DB::table('invoiceno')->update([
            //     'delivery_challan_no' => $getDeliveryChallanNo + 1,
            // ]);

            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockPurchasePrice = $request->input('table_purchase_price')[$key];
                $stockDiscount = 0;
                $stockTotal = $request->input('table_product_cart_amount')[$key];

                $warehouse_id = $request->input('table_warehouse_id')[$key];

                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                // Only update the sales_price for the specific product if it's different
                if ($product && $stockPrice != $product->sales_price) {
                    DB::table('products')
                        ->where('id', $product->id) // Target the specific product by ID
                        ->update(['sales_price' => $stockPrice]);
                }
                $finishProductIn = new Stock();
                $finishProductIn->warehouse_id = $warehouse_id;
                $finishProductIn->stock_date = $stock_date;
                $finishProductIn->stock_type = 'In';
                $finishProductIn->invoice_no = $receiveInvoice;
                $finishProductIn->product_id = $productId;
                $finishProductIn->supplier_invoice_no = $supplierInvoiceNo;
                $finishProductIn->purchase_price = $stockPurchasePrice;
                $finishProductIn->stock_in_quantity = $stockQuantity;
                $finishProductIn->stock_in_unit_price = $stockPrice;
                $finishProductIn->stock_in_discount = $stockDiscount;
                $finishProductIn->stock_in_total_amount = $stockTotal;
                $finishProductIn->stock_out_quantity = 0;
                $finishProductIn->remarks = $remarks;
                $finishProductIn->status = 0;
                $finishProductIn->done_by = $done_by;
                $finishProductIn->save();
            }



            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add finish product receive history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Finish Product Receive History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $receiveInvoice,
            // 'delivery_challan' => $deliveryChallanNumber,
        ]);
    }


    public function receiveInvoiceReport()
    {
        return view('pages.production.finish_product_receive.receive_report_invoice_wise');
    }

    public function receiveInvoiceDateSearch($startDate, $endDate, $pdf)
    {
        $inv = 'FPR';

        // $query = Stock::selectRaw('stocks.invoice_no, stocks.supplier_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_in_discount) as total_discount, MIN(stocks.vat_amount) as vat_amount, MIN(stocks.inv_discount) as inv_discount, SUM(stocks.stock_in_total_amount) as total_amount')
        //     ->join('finance_accounts as fa', function ($join) {
        //         $join->on('stocks.supplier_id', '=', 'fa.id')
        //             ->where('fa.account_group_code', '=', '400010001'); // Account Payable code 400010001 use supplier
        //     })
        //     ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        $query = Stock::selectRaw('stocks.invoice_no, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_in_total_amount) as total_amount, MIN(stocks.supplier_invoice_no) as production_no')
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $receiveInvoices = $query->groupBy('stocks.invoice_no')
                ->orderBy('stocks.invoice_no', 'ASC')
                ->get();
            return response()->json($receiveInvoices);
        }


        if ($pdf == "pdfurl") {
            $receiveInvoices = $query->groupBy('stocks.invoice_no')
                ->orderBy('stocks.invoice_no', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.receive_date_invoice_wise_report_pdf', array('dateWiseReceiveSearch' => $receiveInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-receive_date_invoice_wise_report_pdf.pdf');
        }
    }


    public function receiveInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        return view('pages.production.finish_product_receive.receive_report_invoice_details', compact('stocks', 'supplierPayment', 'paymentNarration'));
    }

    public function receiveInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoices)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.receive_report_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'supplierPayment' => $supplierPayment, 'paymentNarration' => $paymentNarration, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-purchase_report.pdf');
    }


    public function receiveInvoiceEdit($invoiceNo)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('type_id', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        // $suppliers = Supplier::where('status', 1)->get();
        $supplierAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '400010001')->get();
        $fromAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $stocks = Stock::with(['product', 'unit', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplierFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->select('voucher_no', 'voucher_date')->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->select('to_acc_name', 'amount')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->whereNotNull('payment_type')->where('payment_type', '!=', '')->select('to_acc_name', 'amount')->first();

        // dd($stocks);
        // dd($supplierAccounts);
        return view('pages.production.finish_product_receive.receive_invoice_edit', compact('invoiceNo', 'warehouses', 'stocks', 'products', 'units', 'supplierAccounts', 'fromAccounts', 'supplierPayment', 'supplierFinance'));
    }

    public function receiveInvoiceUpdate(Request $request, $invoiceNo)
    {
        // dd($invoiceNo);
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'stock_date' => 'required',
            // 'warehouse_id' => 'required',
            'table_product_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }


        $stock_date = $request->input('stock_date');
        // $warehouse_id = $request->input('warehouse_id');
        $supplierInvoiceNo = $request->input('supplier_invoice_no');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
        $createdAt = $request->input('created_at');

        $purchaseNumber = $invoiceNo;

        DB::beginTransaction();
        try {
            // Delete multiple rows from the stocks table where invoice_no matches
            Stock::where('invoice_no', $invoiceNo)->delete();

            // Delete multiple rows from the finance_transactions table where invoice_no matches
            // FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

            DB::commit(); // Commit the transaction if all deletions succeed
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if any error occurs
            // Log the error if needed or handle exceptions (optional)
        }

        try {
            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockIn = new Stock();
                $warehouse_id = $request->input('table_warehouse_id')[$key];
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                // $stockTotal = ($stockQuantity * $stockPrice) - $stockDiscount;
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                // $warehouse_id = $request->input('table_warehouse_id');

                // Only update the purchase_price for the specific product if it's different
                if ($product && $stockPrice != $product->purchase_price) {
                    DB::table('products')
                        ->where('id', $product->id) // Target the specific product by ID
                        ->update(['purchase_price' => $stockPrice]);
                }

                $stockIn->warehouse_id = $warehouse_id;
                $stockIn->stock_date = $stock_date;
                $stockIn->stock_type = 'In';
                $stockIn->invoice_no = $invoiceNo;
                $stockIn->product_id = $request->input('table_product_id')[$key];
                // $stockIn->supplier_id = $supplierId;
                $stockIn->supplier_invoice_no = $supplierInvoiceNo;
                $stockIn->stock_in_quantity = $stockQuantity;
                $stockIn->stock_out_quantity = 0;
                $stockIn->stock_in_unit_price = $stockPrice;
                $stockIn->stock_in_discount = 0;
                $stockIn->stock_in_total_amount = $stockTotal;
                $stockIn->status = 1;
                $stockIn->remarks = $remarks;
                $stockIn->done_by = $done_by;
                $stockIn->created_at = $createdAt;
                $stockIn->save();
            }


            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add purchase history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Purchase History Added Successfully!',
            'alert-type' => 'success',
            // 'invoice' => $invoiceNo
        ]);
    }

    public function receiveInvoiceSingleRowDestroy($id)
    {

        // $stock = Stock::find($id);
        // $invoice_no = $stock->invoice_no;
        // $financeTransaction = FinanceTransaction::where('invoice_no', $invoice_no)->first();
        // dd($financeTransaction);
        // if ($stock) {
        //     $stock->delete();
        //     return back()->with([
        //         'message' => 'Successfully deleted!',
        //         'alert-type' => 'success'
        //     ]);
        // }

    }



    // public function warehouseWiseFinishProductList($warehouseId)
    // {
    //     $stockType = 'in';
    //     $products = DB::table('stocks as s')
    //         ->join('products as p', 'p.id', '=', 's.product_id')
    //         ->select('s.product_id', 'p.product_name', 'p.product_code')
    //         ->where('s.warehouse_id', $warehouseId)
    //         ->where('s.stock_type', $stockType)
    //         ->where('p.type_id',1)
    //         ->groupBy('s.product_id', 'p.product_name', 'p.product_code') 
    //         ->get();

    //     return response()->json($products);
    // }



public function stockReport(Request $request)
{
    $fromDate = $request->from_date ?? now()->toDateString();
    $toDate = $request->to_date ?? now()->toDateString();

    $categoryId = $request->category_id;
    $subCategoryId = $request->sub_category_id;
    $brandId = $request->brand_id;
    $productId = $request->product_id;
    $perPage = $request->per_page ?? 100;

    $categories = ProductCategory::where('status', 1)->get();
    $subCategories = ProductSubCategory::where('status', 1)->get();
    $brands = ProductBrand::where('status', 1)->get();

    $query = Product::with(['category', 'subCategory', 'brand'])
        ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
        ->when($subCategoryId, fn($q) => $q->where('sub_category_id', $subCategoryId))
        ->when($brandId, fn($q) => $q->where('brand_id', $brandId))
        ->when($productId, fn($q) => $q->where('id', $productId))
        ->where('status', 1)
        ->orderBy('product_name');

    if ($perPage == 'all') {
        $products = $query->get();
    } else {
        $products = $query->paginate($perPage)->withQueryString();
    }

    $report = collect();

    foreach ($products as $product) {

        // Opening Stock (from_date এর আগের দিন পর্যন্ত)
        $previousIn = Stock::where('product_id', $product->id)
            ->whereDate('stock_date', '<', $fromDate)
            ->sum('stock_in_quantity');

        $previousOut = Stock::where('product_id', $product->id)
            ->whereDate('stock_date', '<', $fromDate)
            ->sum('stock_out_quantity');

        $previousStock = $previousIn - $previousOut;

        // Date Range Purchase
        $currentPurchase = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('stock_type', 'In')
            ->whereNull('invoice_type')
            ->where('invoice_no', 'like', 'PUR%')
            ->where('status', 1)
            ->sum('stock_in_quantity');

        // Date Range Sales
        $totalSale = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('invoice_no', 'like', 'INV%')
            ->sum('stock_out_quantity');

        // Sales Return
        $totalReturn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('invoice_no', 'like', 'RTS%')
            ->sum('stock_in_quantity');

        // Purchase Return
        $purReturn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('invoice_no', 'like', 'RTP%')
            ->sum('stock_out_quantity');

        // Total In within range
        $rangeIn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('stock_type', 'In')
            ->sum('stock_in_quantity');

        // Total Out within range
        $rangeOut = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [$fromDate, $toDate])
            ->where('stock_type', 'Out')
            ->sum('stock_out_quantity');

        $currentStock = $previousStock + $rangeIn - $rangeOut;

        $report->push([
            'product_name'   => $product->product_name,
            'category'       => $product->category->category_name ?? '',
            'sub_category'   => $product->subCategory->sub_category_name ?? '',
            'brand'           => $product->brand->brand_name ?? '',
            'previous_stock' => $previousStock,
            'currentpurchase'=> $currentPurchase,
            'total_sale'     => $totalSale,
            'total_return'   => $totalReturn,
            'PurReturn'      => $purReturn,
            'current_stock'  => $currentStock,
        ]);
    }

    return view('pages.product.stock.stock_report', compact(
        'report',
        'fromDate',
        'toDate',
        'categories',
        'subCategories',
        'brands',
        'products',
        'perPage'
    ));
}


public function stockReportPdf(Request $request)
{
    $companySetting = CompanySetting::where('status', 1)
        ->latest()
        ->first();

    $data = [
        'company_name'     => $companySetting->company_name ?? '',
        'company_address'  => $companySetting->company_address ?? '',
        'company_logo_one' => $companySetting->company_logo_two ?? '',
        'company_mobile'   => $companySetting->company_mobile ?? '',
    ];

    $fromDate = $request->from_date ?? now()->toDateString();
    $toDate   = $request->to_date ?? now()->toDateString();

    $categoryId = $request->category_id;
    $subCategoryId = $request->sub_category_id;
    $brandId = $request->brand_id;
    $productId = $request->product_id;

    $products = Product::with(['category', 'subCategory', 'brand'])
        ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
        ->when($subCategoryId, fn($q) => $q->where('sub_category_id', $subCategoryId))
        ->when($brandId, fn($q) => $q->where('brand_id', $brandId))
        ->when($productId, fn($q) => $q->where('id', $productId))
        ->where('status', 1)
        ->orderBy('product_name')
        ->get();

    $report = collect();

    foreach ($products as $product) {

        // Opening Stock
        $previousIn = Stock::where('product_id', $product->id)
            ->whereDate('stock_date', '<', $fromDate)
            ->sum('stock_in_quantity');

        $previousOut = Stock::where('product_id', $product->id)
            ->whereDate('stock_date', '<', $fromDate)
            ->sum('stock_out_quantity');

        $previousStock = $previousIn - $previousOut;

        // Purchase
        $currentPurchase = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('stock_type', 'In')
            ->whereNull('invoice_type')
            ->where('invoice_no', 'like', 'PUR%')
            ->where('status', 1)
            ->sum('stock_in_quantity');

        // Purchase Return
        $purchaseReturn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('invoice_no', 'like', 'RTP%')
            ->sum('stock_out_quantity');

        // Sales
        $totalSale = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('invoice_no', 'like', 'INV%')
            ->sum('stock_out_quantity');

        // Sales Return
        $totalReturn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('invoice_no', 'like', 'RTS%')
            ->sum('stock_in_quantity');

        // Total In
        $rangeIn = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('stock_type', 'In')
            ->sum('stock_in_quantity');

        // Total Out
        $rangeOut = Stock::where('product_id', $product->id)
            ->whereBetween('stock_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ])
            ->where('stock_type', 'Out')
            ->sum('stock_out_quantity');

        $currentStock = $previousStock + $rangeIn - $rangeOut;

        $report->push([
            'product_name'     => $product->product_name,
            'category'         => $product->category->category_name ?? '',
            'sub_category'     => $product->subCategory->sub_category_name ?? '',
            'brand'            => $product->brand->brand_name ?? '',
            'previous_stock'   => $previousStock,
            'currentpurchase'  => $currentPurchase,
            'PurReturn'        => $purchaseReturn,
            'total_sale'       => $totalSale,
            'total_return'     => $totalReturn,
            'current_stock'    => $currentStock,
        ]);
    }

    $pdf = PDF::loadView('pages.pdf.all_stock_report_pdf', [
        'report'    => $report,
        'fromDate'  => $fromDate,
        'toDate'    => $toDate,
        'data'      => $data,
    ]);

    $pdf->setPaper('A4', 'potrait');

    return $pdf->stream(
        'stock_report_' . $fromDate . '_to_' . $toDate . '.pdf'
    );
}
public function getProductsByFilter(Request $request)
{
    $categoryId = $request->category_id;
    $subCategoryId = $request->sub_category_id;
    $brandId = $request->brand_id;
    $search = $request->search;

    $products = Product::query()
        ->where('status',1)
        ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
        ->when($subCategoryId, fn($q) => $q->where('sub_category_id', $subCategoryId))
        ->when($brandId, fn($q) => $q->where('brand_id', $brandId))
        ->when($search, fn($q) => $q->where('product_name','like', "%{$search}%"))
        ->orderBy('product_name')
        ->get();

    return response()->json($products->map(function($p) {
        return [
            'id' => $p->id,
            'product_name' => $p->product_name
        ];
    }));
}
}
