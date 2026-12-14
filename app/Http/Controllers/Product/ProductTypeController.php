<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;

use App\Models\ProductType;
use Illuminate\Http\Request;
use validator;

class ProductTypeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:read product type|write product type|create product type', ['only' => ['index', 'show']]);
        $this->middleware('permission:create product type', ['only' => ['create', 'store']]);
        $this->middleware('permission:write product type', ['only' => ['edit', 'update', 'destroy']]);
    }

    public function index()
    {
        $productTypes = ProductType::all();
        return view('pages.product.product_type.index', compact('productTypes'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {

        $request->validate([
            'type_name' => 'required|string|max:255',
        ]);

        $input = $request->all();
        $type = ProductType::create($input);

        return redirect()->back()->with([
            'message' => 'Successfully created!',
            'alert-type' => 'success',
            'id' => $type->id,
            'name' => $type->type_name,
        ]);

        // return redirect()->route('product_type.index')->with([
        //     'message' => 'successfully create !',
        //     'alert-type' => 'success'
        // ]);
    }

    public function store_from_product(Request $request)
    {

        $request->validate([
            'type_name' => 'required|unique:product_types,type_name',
        ]);

        $type = ProductType::create([
            'type_name' => $request->type_name,
            'status' => $request->status,
        ]);

        return response()->json(['id' => $type->id]);


        // return redirect()->route('product_type.index')->with([
        //     'message' => 'successfully create !',
        //     'alert-type' => 'success'
        // ]);
    }


    public function show(ProductType $productType)
    {
        //
    }


    public function edit(ProductType $productType)
    {
        //
    }


    public function update(Request $request, ProductType $productType)
    {

        // dd($this->$request->data);

        $request->validate([
            'type_name' => 'required|string|max:255',
        ]);

        $productType->type_name = $request->type_name;
        $productType->status = $request->status;
        $productType->update();

        
        return redirect()->route('product_type.index')->with([
            'message' => 'successfully update !',
            'alert-type' => 'info'
        ]);
    }


    public function destroy(ProductType $productType)
    {
        $productType->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }
}
