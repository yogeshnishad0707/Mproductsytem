<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\Vendor;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Reports dashboard
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Sales Report
     */
    public function sales()
    {
        // Example summary data (replace with real sales logic later)
        $data = [
            'total_buyers' => Buyer::count(),
            'active_buyers' => Buyer::where('is_verified', 1)->count(),
            'blocked_buyers' => Buyer::where('is_verified', 0)->count(),
        ];

        return view('reports.sales', compact('data'));
    }

    /**
     * Purchase Report
     */
    public function purchase()
    {
        $data = [
            'total_vendors' => Vendor::count(),
            'active_vendors' => Vendor::where('is_verified', 1)->count(),
            'blocked_vendors' => Vendor::where('is_verified', 0)->count(),
        ];

        return view('reports.purchase', compact('data'));
    }

    /**
     * Stock Report
     */
    public function stock()
    {
        $data = [
            'total_products' => Product::count(),
        ];

        return view('reports.stock', compact('data'));
    }
}
