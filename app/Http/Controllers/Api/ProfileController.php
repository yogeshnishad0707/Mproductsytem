<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vendor;
use App\Models\Buyer;
use App\Models\User;

class ProfileController extends Controller
{
    public function updateBuyer(Request $request)
    {
        $user = Auth::user();

        if ($user->type !== 'buyer') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $data = $request->validate([
            'business_name'      => 'required|string',
            'business_type'      => 'nullable|string',
            'contact_person'     => 'nullable|string',
            'gst_number'         => 'nullable|string',
            'buyer_category'     => 'nullable|string',
            'average_monthly_purchase' => 'nullable|numeric',
        ]);

        $buyer = Buyer::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return response()->json([
            'success' => true,
            'message' => 'Buyer profile updated',
            'data'    => $buyer
        ]);
    }
    public function updateVendor(Request $request)
    {
        $user = Auth::user();

        if ($user->type !== 'vendor') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $data = $request->validate([
            'business_name'        => 'required|string',
            'business_type'        => 'nullable|string',
            'gst_number'           => 'nullable|string',
            'vendor_category'      => 'nullable|string',
            'average_monthly_sales' => 'nullable|numeric',
        ]);

        $vendor = Vendor::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return response()->json([
            'success' => true,
            'message' => 'Vendor profile updated',
            'data'    => $vendor
        ]);
    }
}
