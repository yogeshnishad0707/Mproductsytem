<?php

namespace App\Http\Controllers;

use App\Models\Packingtype;
use Illuminate\Http\Request;
use App\Imports\PackingTypeImport;
use App\Exports\PackingTypeTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class PackingtypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packingtypes = Packingtype::orderBy('id', 'desc')->get();
        return view('packing_type.index', compact('packingtypes'));
    }

  
  public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    Excel::import(new PackingTypeImport, $request->file('excel_file'));

    return redirect()
        ->route('packingtype.index')
        ->with('success', 'Packing types imported successfully!');
}

  
  public function template()
{
    return Excel::download(
        new PackingTypeTemplateExport,
        'packing_type_import_template.xlsx'
    );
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
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $data = $request->except('_token', '_method', 'image');
            // 📸 Image Upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $imageName = time() . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('packing_type/'), $imageName);
                $data['image'] = $imageName;
            }
            Packingtype::create($data);
            return redirect()
                ->back()
                ->with('success', 'Packing Type Inserted Sucessfully!');
        } catch (\Exception $ex) {
            // return $ex;
            return redirect()
                ->back()
                ->with('error', 'Warning! The value you entered have Error!.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Packingtype $packingtype)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Packingtype $packingtype)
    {
        $edit = Packingtype::where('id', $packingtype->id)->first();
        $packingtypes = Packingtype::orderBy('id', 'desc')->get();
        return view('packing_type.index', compact('packingtypes', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Packingtype $packingtype)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $image1 =  Packingtype::where('id',$packingtype->id)->pluck('image')->first();
        if(!empty($request['image'])){
            if(file_exists(public_path('packing_type/'.$image1))){
                unlink(public_path('packing_type/'.$image1));
            }
            $file = $request->file('image');
            $image2 = time().rand(1000,9999).'.'.$file->extension();
            $file->move(public_path('packing_type/'),$image2);
        }else{
            $image2 = $image1;
        }
        try {
            Packingtype::where('id',$packingtype->id)->update(array_merge($request->except('_token','_method'),['image'=>$image2]));
            return redirect()->route('packingtype.index')->with('update', 'Packing Type Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('packingtype.index')->with('error', 'Packing Type Not Updated!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Packingtype $packingtype)
    {
        try {
            if (!empty($packingtype->image)) {
                $imagePath = public_path('packing_type/' . $packingtype->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $packingtype->delete();
            return redirect()
                ->route('packingtype.index')
                ->with('delete', 'Packing Type Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('packingtype.index')
                ->with('error', 'Packing Type Not Deleted!!');
        }
    }
}
