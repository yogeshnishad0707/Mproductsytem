<?php

namespace App\Http\Controllers;

use App\Models\Mcity;
use Illuminate\Http\Request;

class McityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mcities = Mcity::orderBy('id', 'desc')->get();
        return view('mcity', compact('mcities'));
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
        try {
            Mcity::create($request->all());
            return redirect()->back()->with('success', ' City Inserted Sucessfully!');
        } catch (\Exception $ex) {
            return $ex;
            return redirect()->back()->with('error', 'Warning! The value you entered have Error!.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Mcity $mcity)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mcity $mcity)
    {
        $edit = Mcity::where('id', $mcity->cityid)->first();
        $mcities = Mcity::orderBy('id', 'desc')->get();
        return view('mcity', compact('mcities', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mcity $mcity)
    {
        try {
            Mcity::where('cityid', $mcity->id)->update($request->except('_token', '_method'));
            // return view('unit_master',compact('munits'))->with('update','Unit Updated Sucessfully!');
            return redirect()->route('mcity.index')->with('update', ' City Updated Sucessfully!');
        } catch (\Exception $ex) {
            // return $ex;
            return redirect()->back()->with('error', ' City Is Not Updated!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mcity $mcity)
    {
        try {
            $mcity->delete();
            return redirect()->back()->with('delete', ' City Details Deleted Successfully!');
        } catch (\Exception $ex) {
            return redirect()->back()->with('error', ' City Details Is Not Deleted!');
        }
    }
}
