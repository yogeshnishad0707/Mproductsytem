<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use App\Imports\UnitImport;
use App\Exports\UnitTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = Unit::orderBy('id', 'desc')->get();
        return view('unit.index', compact('units'));
    }
  
  public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    Excel::import(new UnitImport, $request->file('excel_file'));

    return redirect()
        ->route('unit.index')
        ->with('success', 'Units imported successfully!');
}

  public function template()
{
    return Excel::download(
        new UnitTemplateExport,
        'unit_import_template.xlsx'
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
                $file->move(public_path('unit/'), $imageName);
                $data['image'] = $imageName;
            }
            Unit::create($data);
            return redirect()
                ->back()
                ->with('success', 'Unit Inserted Sucessfully!');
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
    public function show(Unit $unit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Unit $unit)
    {
        $edit = Unit::where('id', $unit->id)->first();
        $units = Unit::orderBy('id', 'desc')->get();
        return view('unit.index', compact('units', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $image1 =  Unit::where('id',$unit->id)->pluck('image')->first();
        if(!empty($request['image'])){
            if(file_exists(public_path('unit/'.$image1))){
                unlink(public_path('unit/'.$image1));
            }
            $file = $request->file('image');
            $image2 = time().rand(1000,9999).'.'.$file->extension();
            $file->move(public_path('unit/'),$image2);
        }else{
            $image2 = $image1;
        }
        try {
            Unit::where('id',$unit->id)->update(array_merge($request->except('_token','_method'),['image'=>$image2]));
            return redirect()->route('unit.index')->with('update', 'Unit Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('unit.index')->with('error', 'Unit Not Updated!!');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unit $unit)
    {
        try {
            if (!empty($unit->image)) {
                $imagePath = public_path('unit/' . $unit->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $unit->delete();
            return redirect()
                ->route('unit.index')
                ->with('delete', 'Unit Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('unit.index')
                ->with('error', 'Unit Not Deleted!!');
        }
    }
}
