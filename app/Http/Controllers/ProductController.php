<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use App\Models\Unit;
use App\Models\Power;
use App\Models\ProductCategory;
use App\Models\SubCategory;
use App\Models\Packingtype;
use App\Models\Soltcomposition;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use App\Imports\ProductImport;
use App\Exports\ProductTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $allProducts = Product::orderBy('name')->get();
        $query = Product::query();

        /*
        |--------------------------------------------------------------------------
        | DEFAULT: TODAY DATA
        |--------------------------------------------------------------------------
        | Agar user koi date / filter pass nahi kare,
        | to by default aaj ka data dikhana hai
        */
        if (
            !$request->filled('from_date') &&
            !$request->filled('to_date') &&
            !$request->filled('product_id') &&
            !$request->filled('company_id') &&
            !$request->filled('salt_composition_id') &&
            !$request->filled('category_id')
        ) {
            $query->whereDate('created_at', Carbon::today());
        }

        /*
        |--------------------------------------------------------------------------
        | DATE FILTER
        |--------------------------------------------------------------------------
        */
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        /*
        |--------------------------------------------------------------------------
        | OTHER FILTERS
        |--------------------------------------------------------------------------
        */
        if ($request->filled('product_id')) {
            $query->where('id', $request->product_id);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('salt_composition_id')) {
            $query->where('salt_composition_id', $request->salt_composition_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        /*
        |--------------------------------------------------------------------------
        | FINAL RESULT
        |--------------------------------------------------------------------------
        */
        $products = $query->orderBy('id', 'desc')->get();

        // 🔹 Dropdown data
        $product_categories = ProductCategory::orderBy('id', 'desc')->where('is_active', 1)->get();
        $sub_categories     = SubCategory::orderBy('id', 'desc')->where('is_active', 1)->get();
        $companies          = Company::orderBy('id', 'desc')->where('is_active', 1)->get();
        // return $companies;die;
        $packingtypes       = Packingtype::orderBy('id', 'desc')->where('is_active', 1)->get();
        $units              = Unit::orderBy('id', 'desc')->where('is_active', 1)->get();
        $soltcompositions   = Soltcomposition::orderBy('id', 'desc')->where('is_active', 1)->get();
        $powers             = Power::orderBy('id', 'desc')->where('is_active', 1)->get();

        return view(
            'products.index',
            compact(
                'allProducts',
                'products',
                'product_categories',
                'sub_categories',
                'companies',
                'packingtypes',
                'units',
                'soltcompositions',
                'powers'
            )
        );
    }
    // public function index(Request $request)
    // {
    //     $products = Product::orderBy('id', 'desc')->get();
    //     $product_categories = ProductCategory::orderBy('id', 'desc')->get();
    //     $sub_categories = SubCategory::orderBy('id', 'desc')->get();
    //     $companies = Company::orderBy('id', 'desc')->get();
    //     $packingtypes = Packingtype::orderBy('id', 'desc')->get();
    //     $units = Unit::orderBy('id', 'desc')->get();
    //     $soltcompositions = Soltcomposition::orderBy('id', 'desc')->get();
    //     $powers = Power::orderBy('id', 'desc')->get();
    //     return view('products.index', compact('products', 'product_categories', 'sub_categories', 'companies', 'packingtypes', 'units', 'soltcompositions', 'powers'));
    // }


    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:4096',
        ]);

        Excel::import(new ProductImport, $request->file('excel_file'));

        return redirect()
            ->route('product.index')
            ->with('success', 'Products imported successfully!');
    }

    public function template()
    {
        return Excel::download(
            new ProductTemplateExport,
            'product_import_template.xlsx'
        );
    }


    public function show($id)
    {
        $product = Product::with([
            'category',
            'images',
            'activeVendorProducts.vendor.user',
            'activeVendorProducts' => function ($query) {
                $query->available()->orderBy('selling_price')->take(10);
            }
        ])->findOrFail($id);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        }

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $product_categories = ProductCategory::orderBy('id', 'desc')->where('is_active', 1)->get();
        $sub_categories = SubCategory::orderBy('id', 'desc')->where('is_active', 1)->get();
        $companies = Company::orderBy('id', 'desc')->where('is_active', 1)->get();
        $units = Unit::orderBy('id', 'desc')->where('is_active', 1)->get();
        $soltcompositions = Soltcomposition::orderBy('id', 'desc')->where('is_active', 1)->get();
        $powers = Power::orderBy('id', 'desc')->where('is_active', 1)->get();

        return view('products.addproduct', compact('product_categories', 'sub_categories', 'companies', 'units', 'soltcompositions', 'powers'));
    }

    public function store(Request $request)
    {
        // return $request->all();die;
        $request->validate([
            'name'       => 'required|string|max:100',
            'generic_name'      => 'required|string|max:100',
            // 'code'       => 'required|string|max:50|unique:product_categories,code',
            // 'image*'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        try {
            $product = Product::create($request->except('images'));

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $name = time() . '_' . rand(100, 999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('uploads/products/'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'images' => $name
                    ]);
                }
            }
            return redirect()->route('products.index')->with('success', 'Product Inserted Successfully!!');
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->route('products.index')->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        $products = Product::orderBy('id', 'desc')->get();
        $product_categories = ProductCategory::orderBy('id', 'desc')->get();
        $sub_categories = SubCategory::orderBy('id', 'desc')->get();
        $companies = Company::orderBy('id', 'desc')->get();
        $packingtypes = Packingtype::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $soltcompositions = Soltcomposition::orderBy('id', 'desc')->get();
        $powers = Power::orderBy('id', 'desc')->get();
        // $edit = Product::where('id', $id)->first();
        $edit = Product::with('images')->findOrFail($id);
        // return $edit;die;
        return view('products.addproduct', compact('edit', 'products', 'product_categories', 'sub_categories', 'companies', 'packingtypes', 'units', 'soltcompositions', 'powers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'generic_name'  => 'required|string|max:100',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            // 🔹 Product with images
            $product = Product::with('images')->findOrFail($id);
            // 🔹 Update product fields
            $product->update($request->except('images'));

            // 🔥 If new images uploaded → delete old images
            if ($request->hasFile('images')) {

                // 1️⃣ Delete old images (DB + Folder)
                foreach ($product->images as $oldImage) {
                    $path = public_path('uploads/products/' . $oldImage->images);
                    if (File::exists($path)) {
                        File::delete($path);
                    }
                    $oldImage->delete();
                }

                // 2️⃣ Upload & save new images
                foreach ($request->file('images') as $image) {
                    $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('uploads/products'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'images'      => $name,
                    ]);
                }
            }

            return redirect()
                ->route('products.index')
                ->with('success', 'Product Updated Successfully!!');
        } catch (\Throwable $th) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            // 🔹 Product with images
            $product = Product::with('images')->findOrFail($id);

            // 🔥 Delete all images (folder + DB)
            foreach ($product->images as $img) {
                $path = public_path('uploads/products/' . $img->images);
                if (File::exists($path)) {
                    File::delete($path);
                }
                $img->delete();
            }

            // 🔥 Delete product
            $product->delete();

            return redirect()
                ->route('products.index')
                ->with('success', 'Product deleted successfully!');
        } catch (\Throwable $th) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function view($id)
    {
        $product = Product::with('images')->findOrFail($id);
        return view('products.view-modal', compact('product'));
    }

    public function deleteImage(Request $request)
    {
        $image = ProductImage::findOrFail($request->id);

        $filePath = public_path('uploads/products/' . $image->images);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

    public function getSubcategory(Request $request)
    {
        $sub_categories = SubCategory::where('category_id', $request->category_id)
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get(['id', 'name']);

        return response()->json($sub_categories);
    }




    public function toggleStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => $request->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Product status updated'
        ]);
    }

    public function export(Request $request)
    {
        $query = Product::with(['category']);

        // Apply filters
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=products_' . date('Y-m-d') . '.csv',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            // Headers
            fputcsv($file, [
                'ID',
                'Name',
                'Generic Name',
                'Brand Name',
                'Category',
                'Dosage Form',
                'HSN Code',
                'GST %',
                'Prescription Required',
                'Status',
                'Created At'
            ]);

            // Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->generic_name,
                    $product->brand_name,
                    $product->category->name ?? '',
                    $product->dosage_form,
                    $product->hsn_code,
                    $product->gst_percentage,
                    $product->is_prescription_required ? 'Yes' : 'No',
                    $product->is_active ? 'Active' : 'Inactive',
                    $product->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function duplicate(Product $product)
    {
        try {
            $newProduct = $product->replicate();
            $newProduct->name = $product->name . ' (Copy)';
            $newProduct->save();

            // Duplicate images if needed
            foreach ($product->images as $image) {
                $newImage = $image->replicate();
                $newImage->product_id = $newProduct->id;
                $newImage->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Product duplicated successfully',
                'data' => $newProduct
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error duplicating product'
            ], 500);
        }
    }

    public function images(Product $product)
    {
        return response()->json([
            'success' => true,
            'images' => $product->images
        ]);
    }

    // public function activityLog(Product $product)
    // {
    //     // Assuming you have an activity log model
    //     $logs = ActivityLog::where('product_id', $product->id)
    //         ->orderBy('created_at', 'desc')
    //         ->limit(20)
    //         ->get();

    //     return response()->json([
    //         'success' => true,
    //         'logs' => $logs
    //     ]);
    // }


    public function getSubCategories($category_id)
    {
        $subCategories = SubCategory::where('category_id', $category_id)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        return response()->json($subCategories);
    }
}
