<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VendorAddressController extends Controller
{
    public function index(Request $request, $vendorId = null)
    {
        $user = $request->user();
        
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
            
            // Check permissions
            if ($user->isVendor() && $vendor->id !== $user->vendor->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view these addresses'
                ], 403);
            }
            
            $query = $vendor->addresses();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->addresses();
        } else {
            $query = VendorAddress::query();
        }

        // Filter by address type
        if ($request->has('address_type')) {
            $query->where('address_type', $request->address_type);
        }

        // Filter by city
        if ($request->has('city')) {
            $query->where('city', 'like', "%{$request->city}%");
        }

        // Filter by primary address
        if ($request->has('is_primary')) {
            $query->where('is_primary', $request->is_primary);
        }

        $perPage = $request->get('per_page', 15);
        $addresses = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }

    public function show($id)
    {
        $address = VendorAddress::with('vendor.user')->findOrFail($id);
        
        // Check permissions
        $user = request()->user();
        if ($user->isVendor() && $address->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this address'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $address
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can add addresses'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'address_type' => 'required|in:registered,office,warehouse,dispatch',
            'address_label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:20',
            'is_primary' => 'boolean',
            'warehouse_capacity_sqft' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // If setting as primary, unset other primary addresses of same type
        if ($request->boolean('is_primary')) {
            VendorAddress::where('vendor_id', $user->vendor->id)
                ->where('address_type', $request->address_type)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $data = $request->all();
        $data['vendor_id'] = $user->vendor->id;

        $address = VendorAddress::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Address added successfully',
            'data' => $address->load('vendor')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $address = VendorAddress::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $address->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this address'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'address_label' => 'nullable|string|max:100',
            'address_line1' => 'sometimes|required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'sometimes|required|string|max:100',
            'pincode' => 'sometimes|required|string|max:10',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:20',
            'is_primary' => 'boolean',
            'is_active' => 'boolean',
            'warehouse_capacity_sqft' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // If setting as primary, unset other primary addresses of same type
        if ($request->has('is_primary') && $request->boolean('is_primary')) {
            VendorAddress::where('vendor_id', $address->vendor_id)
                ->where('address_type', $address->address_type)
                ->where('id', '!=', $address->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $address->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => $address->fresh()
        ]);
    }

    public function destroy($id)
    {
        $address = VendorAddress::findOrFail($id);
        $user = request()->user();

        // Check ownership
        if ($user->isVendor() && $address->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this address'
            ], 403);
        }

        // Check if this is a primary address
        if ($address->is_primary) {
            // Find another address to make primary
            $otherAddress = VendorAddress::where('vendor_id', $address->vendor_id)
                ->where('id', '!=', $address->id)
                ->where('address_type', $address->address_type)
                ->where('is_active', true)
                ->first();
                
            if ($otherAddress) {
                $otherAddress->update(['is_primary' => true]);
            }
        }

        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }

    public function setPrimary(Request $request, $id)
    {
        $address = VendorAddress::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $address->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this address'
            ], 403);
        }

        // Unset other primary addresses of same type
        VendorAddress::where('vendor_id', $address->vendor_id)
            ->where('address_type', $address->address_type)
            ->where('id', '!=', $address->id)
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        $address->update(['is_primary' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Address set as primary successfully',
            'data' => $address->fresh()
        ]);
    }

    public function getWarehouseAddresses(Request $request)
    {
        $user = $request->user();
        
        if ($user->isVendor()) {
            $query = $user->vendor->addresses()->warehouse();
        } else {
            $query = VendorAddress::where('address_type', 'warehouse');
        }

        $warehouses = $query->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $warehouses
        ]);
    }

    public function getPrimaryAddress(Request $request, $vendorId = null)
    {
        if ($vendorId) {
            $vendor = Vendor::findOrFail($vendorId);
        } elseif ($request->user()->isVendor()) {
            $vendor = $request->user()->vendor;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Vendor not specified'
            ], 400);
        }

        $primaryAddress = $vendor->addresses()
            ->where('is_primary', true)
            ->where('is_active', true)
            ->first();

        if (!$primaryAddress) {
            return response()->json([
                'success' => false,
                'message' => 'No primary address found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $primaryAddress
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can perform bulk updates'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'addresses' => 'required|array',
            'addresses.*.id' => 'required|exists:vendor_addresses,id',
            'addresses.*.is_active' => 'nullable|boolean',
            'addresses.*.warehouse_capacity_sqft' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = 0;

        foreach ($request->addresses as $addressData) {
            $address = VendorAddress::find($addressData['id']);

            // Check ownership
            if ($address->vendor_id !== $user->vendor->id) {
                continue;
            }

            $updateData = [];
            
            if (isset($addressData['is_active'])) {
                $updateData['is_active'] = $addressData['is_active'];
            }
            
            if (isset($addressData['warehouse_capacity_sqft'])) {
                $updateData['warehouse_capacity_sqft'] = $addressData['warehouse_capacity_sqft'];
            }

            if (!empty($updateData)) {
                $address->update($updateData);
                $updatedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Updated {$updatedCount} addresses successfully",
            'updated_count' => $updatedCount
        ]);
    }
}