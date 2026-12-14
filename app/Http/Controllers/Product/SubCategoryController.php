<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read sub category|write sub category|create sub category', ['only' => ['index', 'show']]);
        $this->middleware('permission:create sub category', ['only' => ['create', 'store']]);
        $this->middleware('permission:write sub category', ['only' => ['edit', 'update', 'destroy']]);
    }

    public function index()
    {

        $sub_categories = ProductSubCategory::join('product_categories', 'product_categories.id', '=', 'product_sub_categories.category_id')
            ->select('product_sub_categories.*', 'product_categories.category_name')
            ->orderby('id', 'desc')->get();

        // $sub_categories = ProductSubCategory::orderby('id', 'desc')->get();
        return view('pages.product.sub_category.index', compact('sub_categories'));
    }

    public function create()
    {
        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        return view('pages.product.sub_category._sub_category-add', compact('allCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sub_category_name' => 'required|string|max:255',
        ]);

        $input = $request->all();
        $type = $input['sumite_type'] ?? 0;

        // Normalize category ID from modal (category_id_2) to standard field
        $input['category_id'] = $input['category_id_2'] ?? $input['category_id'] ?? null;

        // Clean up unused field
        unset($input['category_id_2']);

        $sub_category = ProductSubCategory::create($input);

        if ($type == 1) {

            return response()->json(['id' => $sub_category->id]);
        }
        if ($type == 0) {
            return redirect()->route('sub_category.index')->with([
                'message' => 'successfully create !',
                'alert-type' => 'success'
            ]);
        }
    }

    public function show(ProductSubCategory $subCategory)
    {
        //
    }

    public function edit(ProductSubCategory $subCategory)
    {
        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        return view('pages.product.sub_category._sub_category-update', compact('subCategory', 'allCategories'));
    }

    public function update(Request $request, ProductSubCategory $subCategory)
    {
        $request->validate([
            'sub_category_name' => 'required|string|max:255',
        ]);

        $subCategory->category_id = $request->category_id;
        $subCategory->sub_category_name = $request->sub_category_name;
        $subCategory->sub_category_code = $request->sub_category_code;
        $subCategory->status = $request->status;
        $subCategory->update();

        return redirect()->route('sub_category.index')->with([
            'message' => 'successfully update !',
            'alert-type' => 'info'
        ]);
    }


    public function destroy(ProductSubCategory $subCategory)
    {
        $subCategory->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }

    // table select destroy
    public function massDestroy()
    {
        ProductSubCategory::whereIn('id', request('ids'))->delete();
        return response()->noContent();
    }

    public function generateCode(Request $request)
    {
        $categoryId = $request->input('category_id');

        $lastCode = ProductSubCategory::where('category_id', $categoryId)
            ->orderBy('sub_category_code', 'desc')
            ->value('sub_category_code');

        $nextNumber = $lastCode ? (int) $lastCode + 1 : 1;
        $newCode = str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return response()->json(['code' => $newCode]);
    }
}
