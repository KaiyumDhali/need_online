<?php

namespace App\Http\Controllers\Requisition;

use App\Http\Controllers\Controller;
use App\Models\ProductRequisition;
use Illuminate\Http\Request;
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

        // $products = Product::where('status', 1)->get()->toArray();
        // $productNames = array_column($products, 'product_name');

        $productNames = Product::where('status', 1)->pluck('product_name')->toArray();


        // dd($productNames);

        $latestCode = ProductRequisition::orderBy('requisition_no', 'desc')->value('requisition_no');

        if ($latestCode) {
            $nextReqNumber = intval(preg_replace('/[^0-9]/', '', $latestCode)) + 1;
        } else {
            $nextReqNumber = 1;
        }
        $newReqNo = 'REQE' . str_pad($nextReqNumber, 6, '0', STR_PAD_LEFT);

        return view('pages.requisition._requisition-add', compact('newReqNo', 'productNames'));
    }


    public function store(Request $request)
    {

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
                'requested_by' => Auth::user()->id,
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
                ]);
            } else {
                // Create new item
                ProductRequisition::create([
                    'requisition_no'  => $request->requisition_no,
                    'requisition_for' => $request->requisition_for,
                    'requested_by'    =>  Auth::user()->id,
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


    public function destroy(ProductRequisition $productRequisition)
    {
        //
    }
}
