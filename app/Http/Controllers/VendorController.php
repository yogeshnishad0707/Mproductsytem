<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->get();
      
     
        return view('venders.index', compact('vendors'));
    }
  
  
  public function toggleStatus(Vendor $vendor)
    {
        $vendor->update([
            'is_verified' => !$vendor->is_verified
        ]);

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor status updated successfully.');
    }
  
  
    public function show($id)
    {
        $vendor = Vendor::with([
            'user',
            'addresses',
            'integration',
            'bankDetails',
            'operationalAreas',
            'vendorProducts.product.category'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $vendor
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id|unique:vendors,user_id',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|in:distributor,wholesaler,manufacturer,super_stockist,importer',
            'contact_person' => 'required|string|max:255',
            'gst_number' => 'required|string|unique:vendors|max:20',
            'company_registration_number' => 'nullable|string|max:100',
            'drug_license_number' => 'nullable|string|max:100',
            'logo_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendor = Vendor::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vendor created successfully',
            'data' => $vendor->load('user')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'business_name' => 'sometimes|required|string|max:255',
            'contact_person' => 'sometimes|required|string|max:255',
            'gst_number' => 'sometimes|required|string|unique:vendors,gst_number,' . $vendor->id . '|max:20',
            'drug_license_number' => 'nullable|string|max:100',
            'logo_url' => 'nullable|url',
            'is_preferred_vendor' => 'boolean',
            'vendor_category' => 'in:premium,verified,new',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendor->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vendor updated successfully',
            'data' => $vendor->fresh()
        ]);
    }

    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vendor deleted successfully'
        ]);
    }

    public function verify(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'verified_by' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendor->update([
            'is_verified' => true,
            'vendor_category' => 'verified',
            'verified_by' => $request->verified_by,
            'verification_date' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vendor verified successfully',
            'data' => $vendor->fresh()
        ]);
    }

    public function markAsPreferred(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'is_preferred_vendor' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vendor marked as preferred',
            'data' => $vendor->fresh()
        ]);
    }

    public function getVendorStats(Request $request, $id = null)
    {
        if ($id) {
            $vendor = Vendor::findOrFail($id);
        } else {
            $user = $request->user();
            $vendor = $user->vendor;

            if (!$vendor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vendor profile not found'
                ], 404);
            }
        }

        $stats = [
            'total_products' => $vendor->vendorProducts()->count(),
            'available_products' => $vendor->vendorProducts()->available()->count(),
            'total_orders' => $vendor->orders()->count(),
            'pending_orders' => $vendor->orders()->where('order_status', 'pending')->count(),
            'completed_orders' => $vendor->orders()->where('order_status', 'delivered')->count(),
            'total_sales' => $vendor->orders()->where('payment_status', 'paid')->sum('final_amount'),
            'average_rating' => $vendor->vendor_rating,
            'address_count' => $vendor->addresses()->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function getVendorProducts(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $query = $vendor->vendorProducts()->with('product.category');

        // Filter by availability
        if ($request->has('available')) {
            $query->available();
        }

        // Filter by expiring soon
        if ($request->has('expiring_soon')) {
            $query->expiringSoon();
        }

        // Search by product name
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 20);
        $products = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    // User-specific vendor profile
    public function getVendorProfile(Request $request)
    {
        $user = $request->user();

        if (!$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor profile not found'
            ], 404);
        }

        $vendor = Vendor::with([
            'addresses',
            'integration',
            'bankDetails',
            'operationalAreas'
        ])->find($user->vendor->id);

        return response()->json([
            'success' => true,
            'data' => $vendor
        ]);
    }

    public function updateVendorProfile(Request $request)
    {
        $user = $request->user();

        if (!$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor profile not found'
            ], 404);
        }

        $vendor = $user->vendor;

        $validator = Validator::make($request->all(), [
            'business_name' => 'sometimes|required|string|max:255',
            'contact_person' => 'sometimes|required|string|max:255',
            'designation' => 'nullable|string|max:100',
            'gst_number' => 'sometimes|required|string|unique:vendors,gst_number,' . $vendor->id . '|max:20',
            'company_registration_number' => 'nullable|string|max:100',
            'drug_license_number' => 'nullable|string|max:100',
            'logo_url' => 'nullable|url',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendor->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vendor profile updated successfully',
            'data' => $vendor->fresh()->load(['addresses', 'integration'])
        ]);
    }
}
