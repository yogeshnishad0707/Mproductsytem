<?php

namespace App\Http\Controllers;

use App\Models\Pcategory;
use Illuminate\Http\Request;
use App\Exports\ProductCategoryTemplateExport;

class PcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pcategories =Pcategory::orderBy('id','desc')->get();
        return view('p_category',compact('pcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
  
  public function template()
{
    return Excel::download(
        new ProductCategoryTemplateExport,
        'product_category_import_template.xlsx'
    );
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


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name'=>'required',
            'status'=>'required',
            // 'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('_token', '_method');
        if ($request->hasFile('category_image')) {
            $file = $request->file('category_image');
            $image1 = time().rand(1000, 9999).'.'.$file->extension();
            $file->move(public_path('ProCategory_Img/'), $image1);
            $data['category_image'] = $image1;
        }
        try {
            Pcategory::create($data);
            return redirect()->back()->with('success','Product category inserted sucessfully!');
        } catch (\Exception $ex) {
            // return $ex;
            return redirect()->back()->with('error','Warning! The value you entered have Error!.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pcategory $pcategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pcategory $pcategory)
    {
        $edit=Pcategory::where('id',$pcategory->id)->first();
        $pcategories =Pcategory::orderBy('id','desc')->get();
        return view('p_category',compact('pcategories','edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pcategory $pcategory)
    {
        $request->validate([
            'category_name'=>'required',
            'status'=>'required',
            // 'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image1 =  Pcategory::where('id',$pcategory->id)->pluck('category_image')->first();
        if(!empty($request['category_image'])){
            if(file_exists(public_path('ProCategory_Img/'.$image1))){
                unlink(public_path('ProCategory_Img/'.$image1));
            }
            $file = $request->file('category_image');
            $image2 = time().rand(1000,9999).'.'.$file->extension();
            $file->move(public_path('ProCategory_Img/'),$image2);
        }else{
            $image2 = $image1;
        }
        try {
            Pcategory::where('id',$pcategory->id)->update(array_merge($request->except('_token','_method'),['category_image'=>$image2]));
            return redirect()->route('pcategory.index')->with('update','Product category updated sucessfully!');
        } catch (\Exception $ex) {
            //return $ex;
            return redirect()->route('pcategory.index')->with('error','Product category is not updated!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pcategory $pcategory)
    {
        $image1 =  Pcategory::where('id',$pcategory->id)->pluck('category_image')->first();
        if(file_exists(public_path('ProCategory_Img/'.$image1))){
            unlink(public_path('ProCategory_Img/'.$image1));
        }
        try {
            Pcategory::where('id',$pcategory->id)->delete();
            return redirect()->route('pcategory.index')->with('delete', 'Product category deleted sucessfully!');
        } catch (\Exception $ex) {
            //return $ex;
            return redirect()->route('pcategory.index')->with('error', 'Product category is not deleted!');
        }
    }
}
