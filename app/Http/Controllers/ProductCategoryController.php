<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Imports\ProductCategoryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductCategoryTemplateExport;


class ProductCategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index()
    {
        $categories = ProductCategory::orderBy('id', 'desc')->get();
        return view('categories.index', compact('categories'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        Excel::import(new ProductCategoryImport, $request->file('excel_file'));

        return redirect()
            ->route('category.index')
            ->with('success', 'Product categories imported successfully!');
    }

    public function template()
    {
        return Excel::download(
            new ProductCategoryTemplateExport,
            'product_category_import_template.xlsx'
        );
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'code'       => 'unique:product_categories,code|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'  => 'boolean',
        ]);

        $exists = ProductCategory::where('code', $request->code)->exists();
        if ($exists) {
            return redirect()
                ->back()
                ->with('error', 'Category code already exists!')
                ->withInput();
        }

        try {
            $data = $request->except('_token', '_method', 'image');

            // 📸 Image Upload
            if ($request->hasFile('image')) {

                $file = $request->file('image');
                $imageName = time() . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('product/category'), $imageName);
                $data['image'] = $imageName;
            }

            ProductCategory::create($data);

            return redirect()
                ->back()
                ->with('success', 'Category Created Successfully!');
        } catch (\Exception $ex) {

            return $ex;

            return redirect()
                ->back()
                ->with('error', 'Category Not Created!')
                ->withInput();
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $edit = ProductCategory::where('id', $id)->first();
        $categories = ProductCategory::orderBy('id', 'desc')->get();
        return view('categories.index', compact('categories', 'edit'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'code'       => 'nullable|unique:product_categories,code|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);

        // $exists = ProductCategory::where('code', $request->code)->exists();
        if (!empty($request->code)) {

            $exists = ProductCategory::where('code', $request->code)
                ->where('id', '!=', $id) // current record ignore
                ->exists();

            if ($exists) {
                return redirect()
                    ->back()
                    ->with('error', 'Category code already exists!')
                    ->withInput();
            }
        }


        $image1 =  ProductCategory::where('id', $id)->pluck('image')->first();
        if (!empty($request['image'])) {
            if (file_exists(public_path('product/category/' . $image1))) {
                unlink(public_path('product/category/' . $image1));
            }
            $file = $request->file('image');
            $image2 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('product/category/'), $image2);
        } else {
            $image2 = $image1;
        }
        try {
            ProductCategory::where('id', $id)->update(array_merge($request->except('_token', '_method'), ['image' => $image2]));
            return redirect()->route('category.index')->with('update', 'Category Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('category.index')->with('error', 'Category Not Updated!!');
        }
    }

    /**
     * Remove the specified category
     */
    // public function destroy($id)
    // {
    //     $image1 =  ProductCategory::where('id', $id)->pluck('image')->first();
    //     if (file_exists(public_path('product/category/' . $image1))) {
    //         unlink(public_path('product/category/' . $image1));
    //     }
    //     try {
    //         ProductCategory::where('id', $id)->delete();
    //         return redirect()->route('category.index')->with('delete', 'Category Deleted Successfully!!');
    //     } catch (\Exception $ex) {
    //         return $ex;
    //         die;
    //         return redirect()->route('category.index')->with('error', 'Category Not Deleted!!');
    //     }
    // }
    public function destroy($id)
    {
        try {
            $category = ProductCategory::findOrFail($id);

            if (!empty($category->image)) {
                $imagePath = public_path('product/category/' . $category->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $category->delete();

            return redirect()
                ->route('category.index')
                ->with('delete', 'Category Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Category Not Deleted!!');
        }
    }


    /**
     * Fetch categories data retrieval for datatables
     */
}
