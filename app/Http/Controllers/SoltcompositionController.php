<?php

namespace App\Http\Controllers;

use App\Models\Soltcomposition;
use Illuminate\Http\Request;
use App\Imports\SoltcompositionImport;
use App\Exports\SoltcompositionTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class SoltcompositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $soltcompositions = Soltcomposition::orderBy('id', 'desc')->get();
        return view('solt_composition.index', compact('soltcompositions'));
    }

  
  public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    Excel::import(new SoltcompositionImport, $request->file('excel_file'));

    return redirect()
        ->route('soltcomposition.index')
        ->with('success', 'Salt compositions imported successfully!');
}

  
  public function template()
{
    return Excel::download(
        new SoltcompositionTemplateExport,
        'soltcomposition_import_template.xlsx'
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
                $file->move(public_path('solt-composition/'), $imageName);
                $data['image'] = $imageName;
            }
            Soltcomposition::create($data);
            return redirect()
                ->back()
                ->with('success', 'Solt-Composition Inserted Sucessfully!');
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
    public function show(Soltcomposition $soltcomposition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Soltcomposition $soltcomposition)
    {
        $edit = Soltcomposition::where('id', $soltcomposition->id)->first();
        $soltcompositions = Soltcomposition::orderBy('id', 'desc')->get();
        return view('solt_composition.index', compact('soltcompositions', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Soltcomposition $soltcomposition)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $image1 =  Soltcomposition::where('id', $soltcomposition->id)->pluck('image')->first();
        if (!empty($request['image'])) {
            if (file_exists(public_path('solt-composition/' . $image1))) {
                unlink(public_path('solt-composition/' . $image1));
            }
            $file = $request->file('image');
            $image2 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('solt-composition/'), $image2);
        } else {
            $image2 = $image1;
        }
        try {
            Soltcomposition::where('id', $soltcomposition->id)->update(array_merge($request->except('_token', '_method'), ['image' => $image2]));
            return redirect()->route('soltcomposition.index')->with('update', 'Solt-Composition Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('soltcomposition.index')->with('error', 'Solt-Composition Not Updated!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Soltcomposition $soltcomposition)
    {

        try {
            if (!empty($soltcomposition->image)) {
                $imagePath = public_path('solt-composition/' . $soltcomposition->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $soltcomposition->delete();
            return redirect()
                ->route('soltcomposition.index')
                ->with('delete', 'Solt-Composition Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('soltcomposition.index')
                ->with('error', 'Solt-Composition Not Deleted!!');
        }
    }
}
