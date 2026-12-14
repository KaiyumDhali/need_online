<?php

namespace App\Http\Controllers\Product;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read category|write category|create category', ['only' => ['index', 'show']]);
        $this->middleware('permission:create category', ['only' => ['create', 'store']]);
        $this->middleware('permission:write category', ['only' => ['edit', 'update', 'destroy']]);
    }


    public function index()
    {
        $categories = ProductCategory::orderby('id', 'desc')->get();
        return view('pages.product.category.index', compact('categories'));
    }


    // public function create()
    // {
    //     return view('pages.product.category._category-add');
    // }

    public function create()
    {
        // Get the latest category code
        $latestCode = ProductCategory::orderBy('category_code', 'desc')->value('category_code');

        if ($latestCode) {
            $nextCatNumber = $latestCode + 1;
        } else {
            $nextCatNumber = 1;
        }

        // Format to 3-digit code
        $newCatCode = str_pad($nextCatNumber, 3, '0', STR_PAD_LEFT);

        return view('pages.product.category._category-add', compact('newCatCode'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'category_code' => 'required|string|unique:product_categories,category_code',
            'category_name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        // $request->validate([
        //     'category_code' => 'required|string|max:3',
        // ], [
        //     'category_code.max' => 'Category code must not be more than 3 characters.',
        // ]);

        $input = $request->all();
        $type = $input['sumite_type'] ?? 0;
        $category = ProductCategory::create($input);

        // $category = ProductCategory::create([
        //         'category_code' => $request->category_code,
        //     'category_name' => $request->category_name,
        //     'status' => $request->status,
        // ]);

        // $category = new ProductCategory();
        // $category->category_code = $request->category_code;
        // $category->category_name = $request->category_name;
        // $category->status = $request->status;
        // $category->save();



        if ($type == 1) {
            // return redirect()->back()->with([
            //     'message' => 'Successfully created d!',
            //     'alert-type' => 'success'
            //     // 'id' => $category->id,
            //     // 'name' => $category->category_name,
            // ]);

        return response()->json(['id' => $category->id]);

        }
        if ($type == 0) {
            return redirect()->route('categories.index')->with([
                'message' => 'successfully created !',
                'alert-type' => 'success'
            ]);
        }
    }


    public function show(ProductCategory $category)
    {
        // return view('admin.categories.show', compact('category'));
    }


    public function edit($id)
    {
        $category = ProductCategory::find($id);
        return view('pages.product.category._category-update', compact('category'));
    }


    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'category_name' => 'required',
        // ]);

        $category = ProductCategory::find($id);
        $category->category_name = $request->category_name;
        $category->category_code = $request->category_code;
        $category->status = $request->status;
        $category->update();

        return redirect()->route('categories.index')->with([
            'message' => 'successfully updated !',
            'alert-type' => 'info'
        ]);
    }


    public function destroy($id)
    {
        $category = ProductCategory::find($id);
        $category->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }
}
