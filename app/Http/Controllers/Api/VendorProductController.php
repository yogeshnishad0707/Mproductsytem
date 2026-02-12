<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\VendorProduct;

class VendorProductController extends Controller
{

  public function assignProducts(Request $request)
{
    $request->validate([
        'vendor_id' => 'required|exists:vendors,id',
        'company_ids' => 'nullable|array',
        'category_ids' => 'nullable|array',
        'sub_category_ids' => 'nullable|array',
    ]);

    $vendorId = $request->vendor_id;

    $query = Product::query();

    /*
    |--------------------------------------------------------------------------
    | Filter by Company
    |--------------------------------------------------------------------------
    */
    if ($request->filled('company_ids')) {
        $query->whereIn('company_id', $request->company_ids);
    }

    /*
    |--------------------------------------------------------------------------
    | Filter by Category (auto include subcategories)
    |--------------------------------------------------------------------------
    */
    if ($request->filled('category_ids')) {
        $query->whereIn('category_id', $request->category_ids);
    }

    /*
    |--------------------------------------------------------------------------
    | Filter by SubCategory
    |--------------------------------------------------------------------------
    */
    if ($request->filled('sub_category_ids')) {
        $query->whereIn('sub_category_id', $request->sub_category_ids);
    }

    $products = $query->get();

    $insertData = [];

    foreach ($products as $product) {

        // Avoid duplicate entry
        $exists = VendorProduct::where('vendor_id', $vendorId)
            ->where('product_id', $product->id)
            ->exists();

        if (!$exists) {
            $insertData[] = [
                'vendor_id' => $vendorId,
                'product_id' => $product->id,
                'packing_type' => null,
                'pack_size' => null,
                'units_per_pack' => null,
                'mrp' => 0,
                'selling_price' => 0,
                'batch_number' => null,
                'manufacturing_date' => null,
                'expiry_date' => null,
                'stock_quantity' => 0,
                'min_order_quantity' => 1,
                'max_order_quantity' => 100,
                'is_available' => false,
                'is_verified' => false,
                'discount_percentage' => 0,
                'special_notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }

    if (!empty($insertData)) {
        VendorProduct::insert($insertData);
    }

    return response()->json([
        'status' => true,
        'message' => 'Products assigned successfully',
        'total_added' => count($insertData)
    ]);
}


}
