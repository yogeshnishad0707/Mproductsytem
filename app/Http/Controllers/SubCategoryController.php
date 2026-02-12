<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Imports\SubCategoryImport;
use App\Exports\SubCategoryTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index()
    {
        $sub_categories = SubCategory::orderBy('id', 'desc')->get();
        $categories = ProductCategory::orderBy('id', 'desc')->get();
        return view('sub-category.index', compact('sub_categories', 'categories'));
    }

  
  public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    Excel::import(new SubCategoryImport, $request->file('excel_file'));

    return redirect()
        ->route('subcategory.index')
        ->with('success', 'Sub categories imported successfully!');
}

  public function template()
{
    return Excel::download(
        new SubCategoryTemplateExport,
        'sub_category_import_template.xlsx'
    );
}

  
    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'category_id' => 'required|exists:product_categories,id',
            'code'       => 'unique:sub_categories,code|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            // 'sort_order' => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);

        $exists = SubCategory::where('code', $request->code)->exists();
        if ($exists) {
            return redirect()
                ->back()
                ->with('error', 'Sub-Category code already exists!')
                ->withInput();
        }

        try {
            $data = $request->except('_token', '_method', 'image');

            // 📸 Image Upload
            if ($request->hasFile('image')) {

                $file = $request->file('image');
                $imageName = time() . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('product/sub-category'), $imageName);
                $data['image'] = $imageName;
            }

            SubCategory::create($data);

            return redirect()
                ->back()
                ->with('success', 'Sub-Category Created Successfully!');
        } catch (\Exception $ex) {

            return $ex;

            return redirect()
                ->back()
                ->with('error', 'Sub-Category Not Created!')
                ->withInput();
        }
    }



    /**
     * Show edit form
     */
    public function edit($id)
    {
        $edit = SubCategory::where('id', $id)->first();
        $categories = ProductCategory::orderBy('id', 'desc')->get();
        $sub_categories = SubCategory::orderBy('id', 'desc')->get();
        return view('sub-category.index', compact('sub_categories', 'edit', 'categories'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'code'       => 'nullable|unique:sub_categories,code|max:50',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);
        if (!empty($request->code)) {
            $exists = SubCategory::where('code', $request->code)
                ->where('id', '!=', $id) // 🔥 current record ignore
                ->exists();
            if ($exists) {
                return redirect()
                    ->back()
                    ->with('error', 'Sub-Category code already exists!')
                    ->withInput();
            }
        }
        $image1 =  SubCategory::where('id', $id)->pluck('image')->first();
        if (!empty($request['image'])) {
            if (file_exists(public_path('product/sub-category/' . $image1))) {
                unlink(public_path('product/sub-category/' . $image1));
            }
            $file = $request->file('image');
            $image2 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('product/sub-category/'), $image2);
        } else {
            $image2 = $image1;
        }
        try {
            SubCategory::where('id', $id)->update(array_merge($request->except('_token', '_method'), ['image' => $image2]));
            return redirect()->route('subcategory.index')->with('update', 'Sub-Category Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('subcategory.index')->with('error', 'Sub-Category Not Updated!!');
        }
    }

    /**
     * Remove the specified category
     */
    public function destroy($id)
    {
        try {
                $category = SubCategory::findOrFail($id);
                if (!empty($category->image)) {
                    $imagePath = public_path('product/sub-category/' . $category->image);

                    if (file_exists($imagePath) && is_file($imagePath)) {
                        unlink($imagePath);
                    }
                }
                $category->delete();
                return redirect()
                    ->route('subcategory.index')
                    ->with('delete', 'Sub-Category Deleted Successfully!!');
            } catch (\Exception $ex) {
                return redirect()
                    ->route('subcategory.index')
                    ->with('error', 'Sub-Category Not Deleted!!');
            }
    }
}
