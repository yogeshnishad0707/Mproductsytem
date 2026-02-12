<?php

namespace App\Http\Controllers;

use App\Models\Power;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\AssignOp\Pow;
use App\Imports\PowerImport;
use App\Exports\PowerTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class PowerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $powers = Power::orderBy('id', 'desc')->get();
        return view('power.index', compact('powers'));
    }

  
  public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    Excel::import(new PowerImport, $request->file('excel_file'));

    return redirect()
        ->route('power.index')
        ->with('success', 'Power records imported successfully!');
}

  
  public function template()
{
    return Excel::download(
        new PowerTemplateExport,
        'power_import_template.xlsx'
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
                $file->move(public_path('power/'), $imageName);
                $data['image'] = $imageName;
            }
            Power::create($data);
            return redirect()
                ->back()
                ->with('success', 'Power Inserted Sucessfully!');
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
    public function show(Power $power)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Power $power)
    {
        $edit = Power::where('id', $power->id)->first();
        $powers = Power::orderBy('id', 'desc')->get();
        return view('power.index', compact('powers', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Power $power)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $image1 =  Power::where('id',$power->id)->pluck('image')->first();
        if(!empty($request['image'])){
            if(file_exists(public_path('power/'.$image1))){
                unlink(public_path('power/'.$image1));
            }
            $file = $request->file('image');
            $image2 = time().rand(1000,9999).'.'.$file->extension();
            $file->move(public_path('power/'),$image2);
        }else{
            $image2 = $image1;
        }
        try {
            Power::where('id',$power->id)->update(array_merge($request->except('_token','_method'),['image'=>$image2]));
            return redirect()->route('power.index')->with('update', 'Power Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('power.index')->with('error', 'Power Not Updated!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Power $power)
    {
        try {
            if (!empty($power->image)) {
                $imagePath = public_path('power/' . $power->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $power->delete();
            return redirect()
                ->route('power.index')
                ->with('delete', 'Power Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('power.index')
                ->with('error', 'Power Not Deleted!!');
        }

    }
}
