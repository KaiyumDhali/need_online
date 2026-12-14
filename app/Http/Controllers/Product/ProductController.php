<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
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
use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;
use Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;




class ProductController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:read product|write product|create product', ['only' => ['index', 'show']]);
        $this->middleware('permission:create product', ['only' => ['create', 'store']]);
        $this->middleware('permission:write product', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:barcode print', ['only' => ['barcode_pdf']]);
    }

public function barcode_pdf($id)
{
    $productBarcode = Product::with('size')
        ->where('id', $id)
        ->select(
            'id',
            'product_code',
            'product_name',
            'sales_price',
            'size_id'
        )
        ->first();

    $companySetting = CompanySetting::where('status', 1)
        ->latest()
        ->first();

    $company_name = $companySetting->company_name ?? '';

    $pdf = PDF::loadView(
        'pages.pdf.product_barcode_pdf',
        compact('productBarcode', 'company_name')
    );

    $pdf->setPaper([0, 0, 108, 72]);

    return $pdf->stream('barcode.pdf');
}


   public function index(Request $request)
{
    $search = $request->search;
    $status = $request->status;

    $products = Product::leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
        ->leftJoin('product_types', 'product_types.id', '=', 'products.type_id')
        ->leftJoin('product_categories', 'product_categories.id', '=', 'products.category_id')
        ->leftJoin('product_sub_categories', 'product_sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('product_brands', 'product_brands.id', '=', 'products.brand_id')
        ->leftJoin('product_colors', 'product_colors.id', '=', 'products.color_id')
        ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.size_id')
        ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
        ->select(
            'products.*',
            'suppliers.supplier_name',
            'product_types.type_name',
            'product_categories.category_name',
            'product_sub_categories.sub_category_name',
            'product_brands.brand_name',
            'product_colors.color_name',
            'product_sizes.size_name',
            'product_units.unit_name'
        )
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('products.product_name', 'like', "%{$search}%")
                    ->orWhere('products.product_code', 'like', "%{$search}%")
                    ->orWhere('product_categories.category_name', 'like', "%{$search}%")
                    ->orWhere('product_brands.brand_name', 'like', "%{$search}%");
            });
        })
        ->when($status !== null && $status !== 'all', function ($query) use ($status) {
            $query->where('products.status', $status);
        })
        ->orderby('products.id', 'desc')
        ->paginate(20)
        ->withQueryString();

    // Stock balance only for the 20 products on this page (was: SUM over the whole stocks table for every product).
    $stockTotals = DB::table('stocks')
        ->whereIn('product_id', $products->pluck('id'))
        ->selectRaw('product_id, SUM(stock_in_quantity) AS total_in, SUM(stock_out_quantity) AS total_out')
        ->groupBy('product_id')
        ->get()
        ->keyBy('product_id');
    $products->getCollection()->transform(function ($p) use ($stockTotals) {
        $t = $stockTotals->get($p->id);
        $p->current_stock = ($t->total_in ?? 0) - ($t->total_out ?? 0);
        return $p;
    });

    if ($request->ajax()) {
        return view('pages.product.products._table', compact('products'))->render();
    }

    return view('pages.product.products.index', compact('products'));
} 

    public function create()
    {
        $allSuppliers = Supplier::pluck('supplier_name', 'id')->all();
        $allProductTypes = ProductType::pluck('type_name', 'id')->all();

        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        // $allCategories = ProductCategory::select('id', 'category_name', 'category_code')->get();
        // $allCategories = ProductCategory::all()->pluck('id', 'category_name', 'category_code');
        // $allCategories = ProductCategory::all()->mapWithKeys(function ($item) {
        //     return [
        //         $item->id => $item->category_name . ' (' . $item->category_code . ')',
        //     ];
        // })->toArray();


        $allSubCategories = ProductSubCategory::pluck('sub_category_name', 'id')->all();
        $allProductFragrances = ProductFragrance::pluck('fragrance_name', 'id')->all();
        $allBrands = ProductBrand::pluck('brand_name', 'id')->all();
        $allColors = ProductColor::pluck('color_name', 'id')->all();
        $allSizes = ProductSize::pluck('size_name', 'id')->all();
        $allUnits = ProductUnit::pluck('unit_name', 'id')->all();


        // Get the latest category code
        $latestCode = ProductCategory::orderBy('category_code', 'desc')->value('category_code');
        if ($latestCode) {
            $nextNumber = (int) $latestCode + 1;
        } else {
            $nextNumber = 1;
        }
        // Format to 3-digit code
        $newCode = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // dd($allCategories);

        return view('pages.product.products._product-add', compact('newCode', 'allSuppliers', 'allProductTypes', 'allProductFragrances', 'allCategories', 'allSubCategories', 'allBrands', 'allColors', 'allSizes', 'allUnits'));
    }


    public function store(Request $request)
    {

        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'product_name' => 'required|unique:products,product_name',
            'unit_id' => 'required',
        ]);

        // $request->validator([
        //     'product_name' => 'required|string|max:255',
        //     'unit_id' => 'required',
        // ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $input = $request->all();

        // dd($input);
        if ($request->hasfile('product_image1')) {
            $image = $request->file('product_image1');
            $name = date('d-m-Y-H-i-s') . '_' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image1'] = $image_path;
        }
        if ($request->hasfile('product_image2')) {
            $image = $request->file('product_image2');
            $name = date('d-m-Y-H-i-s') . '-' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image2'] = $image_path;
        }

        $input['pack_size'] = empty($input['pack_size']) ? 0 : $input['pack_size'];
        $input['is_purchaseable'] = empty($input['is_purchaseable']) ? 0 : $input['is_purchaseable'];
        $input['is_saleable'] = empty($input['is_saleable']) ? 0 : $input['is_saleable'];
        $input['is_produceable'] = empty($input['is_produceable']) ? 0 : $input['is_produceable'];
        $input['is_consumable'] = empty($input['is_consumable']) ? 0 : $input['is_consumable'];
        //  $input['status'] = empty($input['status']) ? 1 : $input['status'];

        Product::create($input);
        return redirect()->route('products.index')->with([
            'message' => 'Product has been create successfully !',
            'alert-type' => 'success'
        ]);
    }


    public function show($id)
    {
        $product = Product::leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
            ->leftJoin('product_types', 'product_types.id', '=', 'products.type_id')
            ->leftJoin('product_fragrances', 'product_fragrances.id', '=', 'products.fragrance_id')
            ->leftJoin('product_categories', 'product_categories.id', '=', 'products.category_id')
            ->leftJoin('product_sub_categories', 'product_sub_categories.id', '=', 'products.sub_category_id')
            ->leftJoin('product_brands', 'product_brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.size_id')
            ->leftJoin('product_units', 'product_units.id', '=', 'products.unit_id')
            ->select('products.*', 'suppliers.supplier_name', 'product_types.type_name', 'product_fragrances.fragrance_name', 'product_categories.category_name', 'product_sub_categories.sub_category_name', 'product_brands.brand_name', 'product_colors.color_name', 'product_sizes.size_name', 'product_units.unit_name')
            ->orderby('id', 'desc')->find($id);

        // dd($product);

        return view('pages.product.products._product-show', compact('product'));
    }


    public function edit(Product $product)
    {
        $allSuppliers = Supplier::pluck('supplier_name', 'id')->all();
        $allProductTypes = ProductType::pluck('type_name', 'id')->all();
        $allCategories = ProductCategory::pluck('category_name', 'id')->all();
        $allSubCategories = ProductSubCategory::pluck('sub_category_name', 'id')->all();
        $allProductFragrances = ProductFragrance::pluck('fragrance_name', 'id')->all();
        $allBrands = ProductBrand::pluck('brand_name', 'id')->all();
        $allColors = ProductColor::pluck('color_name', 'id')->all();
        $allSizes = ProductSize::pluck('size_name', 'id')->all();
        $allUnits = ProductUnit::pluck('unit_name', 'id')->all();
        $latestCode = ProductCategory::orderBy('category_code', 'desc')->value('category_code');
        if ($latestCode) {
            $nextNumber = (int) $latestCode + 1;
        } else {
            $nextNumber = 1;
        }
        // Format to 3-digit code
        $newCode = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return view('pages.product.products._product-update', compact('newCode','product', 'allSuppliers', 'allProductTypes', 'allProductFragrances', 'allCategories', 'allSubCategories', 'allBrands', 'allColors', 'allSizes', 'allUnits'));
    }


    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|unique:products,product_name,' . $product->id,
            'unit_id' => 'required',
        ]);

        // $request->validator([
        //     'product_name' => 'required|string|max:255',
        //     'unit_id' => 'required',
        // ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $input = $request->all();
        // dd($input);

        if ($request->hasfile('product_image1')) {
            $image = $request->file('product_image1');
            $name = date('d-m-Y-H-i-s') . '_' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image1'] = $image_path;
        }
        if ($request->hasfile('product_image2')) {
            $image = $request->file('product_image2');
            $name = date('d-m-Y-H-i-s') . '-' . $image->getClientOriginalName();
            $image_path = $image->storeAs('public/images/products', $name);
            $input['product_image2'] = $image_path;
        }
        $input['pack_size'] = empty($input['pack_size']) ? 0 : $input['pack_size'];
        $input['is_purchaseable'] = empty($input['is_purchaseable']) ? 0 : $input['is_purchaseable'];
        $input['is_saleable'] = empty($input['is_saleable']) ? 0 : $input['is_saleable'];
        $input['is_produceable'] = empty($input['is_produceable']) ? 0 : $input['is_produceable'];
        $input['is_consumable'] = empty($input['is_consumable']) ? 0 : $input['is_consumable'];
        $input['is_serviceable'] = empty($input['is_serviceable']) ? 0 : $input['is_serviceable'];
        //  $input['order'] = empty($input['order']) ? 1 : $input['order'];
        //  $input['status'] = empty($input['status']) ? 1 : $input['status'];
        //  dd($input);

        $product->update($input);

        return redirect()->route('products.index')->with([
            'message' => 'Product has been updated successfully!',
            'alert-type' => 'success'
        ]);
    }

    // imageDestroy 1
    public function imageDestroy1($id)
    {
        $product = Product::find($id);
        if ($product->product_image1 != Null) {
            Storage::delete($product->product_image1);
            $product->product_image1 = Null;
            $product->save();
        }
        return redirect()->route('admin.products.edit', $product->id)->with([
            'message' => 'product image1 storage successfully deleted. !',
            'alert-type' => 'danger'
        ]);
    }
    // imageDestroy 2
    public function imageDestroy2($id)
    {
        $product = Product::find($id);
        if ($product->product_image2 != Null) {
            Storage::delete($product->product_image2);
            $product->product_image2 = Null;
            $product->save();
        }
        return redirect()->route('admin.products.edit', $product->id)->with([
            'message' => 'product image2 storage successfully deleted. !',
            'alert-type' => 'danger'
        ]);
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }

    // table select destroy
    public function massDestroy()
    {
        Product::whereIn('id', request('ids'))->delete();
        return response()->noContent();
    }

    // public function getCategoryCode($id)
    // {
    //     $category = DB::table('product_categories')->where('id', $id)->first();

    //     if ($category) {
    //         return response()->json(['category_code' => $category->category_code]);
    //     } else {
    //         return response()->json(['error' => 'Category not found'], 404);
    //     }
    // }

    // public function getCategoryCode($id)
    // {
    //     $category = DB::table('product_categories')->where('id', $id)->first();

    //     if ($category) {
    //         return response()->json(['category_code' => $category->category_code]);
    //     } else {
    //         return response()->json(['error' => 'Category not found'], 404);
    //     }
    // }

    public function getCategoryCode($id)
    {
        // $data = ProductCategory::where('id', $id)->get();
        $categoryCode = ProductCategory::where('id', $id)->value('category_code');

        return response()->json(['category_code' => $categoryCode]);

        // return response()->json($categoryCode);
    }

    public function getSubCategoryCode($id)
    {
        $subCategoryCode = ProductSubCategory::where('id', $id)->value('sub_category_code');
        return response()->json(['sub_category_code' => $subCategoryCode]);
    }



public function getNextProductCode($catID, $subCatID)
{
    $lastCode = DB::table('products')
        ->where('category_id', $catID)
        ->where('sub_category_id', $subCatID)
        ->max(DB::raw('CAST(RIGHT(product_code,4) AS UNSIGNED)'));

    $nextCode = str_pad(($lastCode ?? 0) + 1, 4, '0', STR_PAD_LEFT);

    return response()->json([
        'product_code' => $nextCode
    ]);
}

    
    public function getColors()
    {
        $colors = ProductColor::orderBy('color_name', 'asc')->pluck('color_name', 'id')->all();
        return response()->json($colors);
    }


    public function getSizes()
    {
        $sizes = ProductSize::orderBy('size_name', 'asc')->pluck('size_name', 'id')->all();
        return response()->json($sizes);
    }


    public function getUnits()
    {
        $units = ProductUnit::orderBy('unit_name', 'asc')->pluck('unit_name', 'id')->all();
        return response()->json($units);
    }










    public function getFragrances()
    {
        $fragrances = ProductFragrance::orderBy('fragrance_name', 'asc')->pluck('fragrance_name', 'id')->all();
        return response()->json($fragrances);
    }

    public function getBrands()
    {
        $brands = ProductBrand::orderBy('brand_name', 'asc')->pluck('brand_name', 'id')->all();
        return response()->json($brands);
    }

    public function getTypes()
    {
        $types = ProductType::orderBy('type_name', 'asc')->pluck('type_name', 'id')->all();
        return response()->json($types);
    }

    public function getCategory()
    {
        $category = ProductCategory::orderBy('category_name', 'asc')->pluck('category_name', 'id')->all();
        return response()->json($category);
    }

    // public function getSubCategory()
    // {
    //     $sub_category = ProductSubCategory::orderBy('sub_category_name', 'asc')->pluck('sub_category_name', 'id')->all();
    //     return response()->json($sub_category);
    // }

    public function getSubCategory($categoryId)
{
    $subCategories = ProductSubCategory::where('category_id', $categoryId)
        ->select('id', 'sub_category_name')
        ->orderBy('sub_category_name')
        ->get();

    return response()->json($subCategories);
}
}
