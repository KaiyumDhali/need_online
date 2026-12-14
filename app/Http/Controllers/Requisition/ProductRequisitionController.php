<?php

namespace App\Http\Controllers\Requisition;

use App\Http\Controllers\Controller;
use App\Models\ProductRequisition;
use Illuminate\Http\Request;
use App\Models\CompanySetting;
use App\Models\Supplier;
use App\Models\ProductType;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductBrand;
use App\Models\ProductFragrance;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ProductRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Auth;


class ProductRequisitionController extends Controller
{


    public function index()
    {

        $requisitions = ProductRequisition::orderBy('requisition_no', 'desc')->get()->groupBy('requisition_no');
        return view('pages.requisition.index', compact('requisitions'));
    }


    public function create()
    {

        $employees = Employee::where('status', 1)->pluck('employee_name', 'id')->toArray();


        // dd($employees);

        $latestCode = ProductRequisition::orderBy('requisition_no', 'desc')->value('requisition_no');

        if ($latestCode) {
            $nextReqNumber = intval(preg_replace('/[^0-9]/', '', $latestCode)) + 1;
        } else {
            $nextReqNumber = 1;
        }
        $newReqNo = 'REQE' . str_pad($nextReqNumber, 6, '0', STR_PAD_LEFT);

        return view('pages.requisition._requisition-add', compact('newReqNo', 'employees'));
    }


    public function store(Request $request)
    {

        // dd($request->all());

        $request->validate([
            'requisition_no' => 'required|string|max:255',
            'requisition_for' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
            'items.*.required_date' => 'nullable|date',
        ]);

        foreach ($request->items as $item) {
            ProductRequisition::create([
                'requisition_no' => $request->requisition_no,
                'requisition_for' => $request->requisition_for,
                'submited_by' => Auth::user()->id,
                'item_name' => $item['item_name'],
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'required_date' => $item['required_date'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('product_requisition.index')->with('success', 'Product requisitions submitted.');
    }


    public function show($id)
    {

        $requisition = ProductRequisition::findOrFail($id);
        $items = ProductRequisition::where('requisition_no', $requisition->requisition_no)->get();
        return view('pages.requisition._requisition-show', compact('requisition', 'items'));
    }

    public function productRequisitionPdf($reqNo)
    {
        // $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?)", array($startDate, $endDate));
        // $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));
        // if ($pdf == "list") {
        //     return response()->json($stockReportMaterialWise);
        // }

        // $productRequisition = ProductRequisition::findOrFail($reqNo);
        $productRequisition = ProductRequisition::where('requisition_no', $reqNo)->get();

        // dd($productRequisition);

        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_mobile'] = $companySetting->company_mobile;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        // $data['start_date'] = $startDate;
        // $data['end_date'] = $endDate;
        $pdf = PDF::loadView('pages.pdf.product_requisition_pdf', array('productRequisition' => $productRequisition, 'data' => $data));
        // $pdf->setPaper('A4', 'landscape');
        return $pdf->stream(Carbon::now() . '-product_requisition_pdf.pdf');
    }


    public function edit($requisition_no)
    {
        $items = ProductRequisition::where('requisition_no', $requisition_no)->get();

        if ($items->isEmpty()) {
            abort(404);
        }

        $requisition = $items->first();
        return view('pages.requisition._requisition-update', compact('requisition', 'items'));
    }


    public function update(Request $request, $requisition_no)
    {
        // Delete marked items
        if ($request->has('deleted_ids')) {
            ProductRequisition::whereIn('id', $request->deleted_ids)->delete();
        }

        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                // Update existing item
                ProductRequisition::where('id', $item['id'])->update([
                    'item_name'     => $item['item_name'],
                    'description'   => $item['description'],
                    'quantity'      => $item['quantity'],
                    'unit'          => $item['unit'],
                    'required_date' => $item['required_date'],
                    'submited_by'    =>  Auth::user()->id,
                ]);
            } else {
                // Create new item
                ProductRequisition::create([
                    'requisition_no'  => $request->requisition_no,
                    'requisition_for' => $request->requisition_for,
                    'submited_by'    =>  Auth::user()->id,
                    'item_name'       => $item['item_name'],
                    'description'     => $item['description'],
                    'quantity'        => $item['quantity'],
                    'unit'            => $item['unit'],
                    'required_date'   => $item['required_date'],
                ]);
            }
        }

        return redirect()->route('product_requisition.index')->with('success', 'Requisition items updated successfully.');
    }

    public function requisitionApproved($requisition_no)
    {
        // Get all requisitions with the same requisition_no
        $requisitions = ProductRequisition::where('requisition_no', $requisition_no)->get();

        if ($requisitions->isEmpty()) {
            return redirect()->back()->with([
                'message' => 'No requisitions found for approval.',
                'alert-type' => 'error'
            ]);
        }

        // Approve each requisition
        foreach ($requisitions as $requisition) {
            $requisition->status = 'Approved';
            $requisition->approved_by = Auth::id();
            $requisition->save();
        }

        return redirect()->route('product_requisition.index')->with([
            'message' => 'All requisitions approved successfully!',
            'alert-type' => 'success'
        ]);
    }



    public function destroy(ProductRequisition $productRequisition)
    {
        //
    }
}
