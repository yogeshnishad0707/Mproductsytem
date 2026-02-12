<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /**
     * Display system settings page
     */
    public function index()
    {
        return view('admin.system-settings');
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'admin_email' => 'nullable|email',
            'currency' => 'required|string|max:10',
        ]);

        // Example: store in .env or settings table later
        // For now just simulate success

        return redirect()
            ->back()
            ->with('success', 'Settings updated successfully.');
    }
}
