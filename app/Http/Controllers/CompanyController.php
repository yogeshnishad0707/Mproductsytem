<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Imports\CompanyImport;
use Maatwebsite\Excel\Facades\Excel;


class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::orderBy('id', 'desc')->get();
        return view('company.index', compact('companies'));
    }


    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        Excel::import(new CompanyImport, $request->file('excel_file'));

        return redirect()
            ->route('company.index')
            ->with('success', 'Companies imported successfully!');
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
                $file->move(public_path('company/'), $imageName);
                $data['image'] = $imageName;
            }
            Company::create($data);
            return redirect()
                ->back()
                ->with('success', 'Company Inserted Sucessfully!');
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
    public function show(Company $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        $edit = Company::where('id', $company->id)->first();
        $companies = Company::orderBy('id', 'desc')->get();
        return view('company.index', compact('companies', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $image1 =  Company::where('id', $company->id)->pluck('image')->first();
        if (!empty($request['image'])) {
            if (file_exists(public_path('company/' . $image1))) {
                unlink(public_path('company/' . $image1));
            }
            $file = $request->file('image');
            $image2 = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->move(public_path('company/'), $image2);
        } else {
            $image2 = $image1;
        }
        try {
            Company::where('id', $company->id)->update(array_merge($request->except('_token', '_method'), ['image' => $image2]));
            return redirect()->route('company.index')->with('update', 'Company Updated Successfully!!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->route('company.index')->with('error', 'Company Not Updated!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        try {

            if (!empty($company->image)) {
                $imagePath = public_path('company/' . $company->image);

                if (file_exists($imagePath) && is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $company->delete();

            return redirect()
                ->route('company.index')
                ->with('delete', 'Company Deleted Successfully!!');
        } catch (\Exception $ex) {
            return redirect()
                ->route('company.index')
                ->with('error', 'Company Not Deleted!!');
        }
    }
}
