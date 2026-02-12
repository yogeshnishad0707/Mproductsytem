<?php

namespace App\Http\Controllers;

use App\Models\Psubcategory;
use App\Models\Pcategory;
use Illuminate\Http\Request;

class PsubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $psubcategories = Psubcategory::orderBy('id', 'desc')->get();
        $pcategories = Pcategory::orderBy('id', 'desc')->get();
        return view('p_subcategory', compact('psubcategories', 'pcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request;
        // die;
        $request->validate([
            'category_name' => 'required',
            'cate_id' => 'required',
            'status' => 'required',
            // 'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('_token', '_method');
        if ($request->hasFile('category_image')) {
            $file = $request->file('category_image');
            $image1 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('ProSubCategory_Img/'), $image1);
            $data['category_image'] = $image1;
        }
        try {
            Psubcategory::create($data);
            return redirect()->back()->with('success', 'Product sub-category inserted sucessfully!');
        } catch (\Exception $ex) {
            // return $ex;
            // die;
            return redirect()->back()->with('error', 'Warning! The value you entered have Error!.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Psubcategory $psubcategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Psubcategory $psubcategory)
    {
        $edit = Psubcategory::where('id', $psubcategory->id)->first();
        $psubcategories = Psubcategory::orderBy('id', 'desc')->get();
        $pcategories = Pcategory::orderBy('id', 'desc')->get();
        return view('p_subcategory', compact('psubcategories', 'pcategories', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Psubcategory $psubcategory)
    {
        $request->validate([
            'category_name' => 'required',
            'cate_id' => 'required',
            'status' => 'required',
            // 'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image1 =  Psubcategory::where('id', $psubcategory->id)->pluck('category_image')->first();
        if (!empty($request['category_image'])) {
            if (file_exists(public_path('ProSubCategory_Img/' . $image1))) {
                unlink(public_path('ProSubCategory_Img/' . $image1));
            }
            $file = $request->file('category_image');
            $image2 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('ProSubCategory_Img/'), $image2);
        } else {
            $image2 = $image1;
        }
        try {
            Psubcategory::where('id', $psubcategory->id)->update(array_merge($request->except('_token', '_method'), ['category_image' => $image2]));
            return redirect()->route('psubcategory.index')->with('update', 'Product sub category updated sucessfully!');
        } catch (\Exception $ex) {
            //return $ex;
            return redirect()->route('psubcategory.index')->with('error', 'Product sub category is not updated!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Psubcategory $psubcategory)
    {
        $image1 =  Psubcategory::where('id', $psubcategory->id)->pluck('category_image')->first();
        if (file_exists(public_path('ProSubCategory_Img/' . $image1))) {
            unlink(public_path('ProSubCategory_Img/' . $image1));
        }
        try {
            Psubcategory::where('id', $psubcategory->id)->delete();
            return redirect()->route('psubcategory.index')->with('delete', 'Product sub-category deleted sucessfully!');
        } catch (\Exception $ex) {
            //return $ex;
            return redirect()->route('psubcategory.index')->with('error', 'Product sub-category is not deleted!');
        }
    }
}
