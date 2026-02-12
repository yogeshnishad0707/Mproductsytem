<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\BuyerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BuyerAddressController extends Controller
{
    public function index(Request $request, $buyerId = null)
    {
        if ($buyerId) {
            $buyer = Buyer::findOrFail($buyerId);
            $query = $buyer->addresses();
        } else {
            $query = BuyerAddress::query();
        }

        // Filter by address type
        if ($request->has('address_type')) {
            $query->where('address_type', $request->address_type);
        }

        // Filter by city
        if ($request->has('city')) {
            $query->where('city', 'like', "%{$request->city}%");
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
        $address = BuyerAddress::with('buyer.user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $address
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'buyer_id' => 'required|exists:buyers,id',
            'address_type' => 'required|in:registered,billing,shipping,branch,warehouse',
            'address_label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:20',
            'is_default_shipping' => 'boolean',
            'is_default_billing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $address = BuyerAddress::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully',
            'data' => $address->load('buyer')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $address = BuyerAddress::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'address_label' => 'nullable|string|max:100',
            'address_line1' => 'sometimes|required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'sometimes|required|string|max:100',
            'pincode' => 'sometimes|required|string|max:10',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:20',
            'is_default_shipping' => 'boolean',
            'is_default_billing' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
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
        $address = BuyerAddress::findOrFail($id);

        // Check if this is the only default address
        if ($address->is_default_shipping) {
            $otherShippingAddress = BuyerAddress::where('buyer_id', $address->buyer_id)
                ->where('id', '!=', $address->id)
                ->where('is_active', true)
                ->first();

            if ($otherShippingAddress) {
                $otherShippingAddress->update(['is_default_shipping' => true]);
            }
        }

        if ($address->is_default_billing) {
            $otherBillingAddress = BuyerAddress::where('buyer_id', $address->buyer_id)
                ->where('id', '!=', $address->id)
                ->where('is_active', true)
                ->first();

            if ($otherBillingAddress) {
                $otherBillingAddress->update(['is_default_billing' => true]);
            }
        }

        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }

    // User-specific address management
    public function getUserAddresses(Request $request)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $buyer = $user->buyer;
        $addresses = $buyer->addresses()->active()->get();

        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }

    public function addUserAddress(Request $request)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'address_type' => 'required|in:shipping,billing,branch',
            'address_label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:20',
            'is_default_shipping' => 'boolean',
            'is_default_billing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['buyer_id'] = $user->buyer->id;

        $address = BuyerAddress::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Address added successfully',
            'data' => $address
        ], 201);
    }

    public function setDefaultAddress(Request $request, $id)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $address = BuyerAddress::where('buyer_id', $user->buyer->id)
            ->where('id', $id)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:shipping,billing'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->type === 'shipping') {
            BuyerAddress::where('buyer_id', $user->buyer->id)
                ->where('is_default_shipping', true)
                ->update(['is_default_shipping' => false]);

            $address->update(['is_default_shipping' => true]);
        } else {
            BuyerAddress::where('buyer_id', $user->buyer->id)
                ->where('is_default_billing', true)
                ->update(['is_default_billing' => false]);

            $address->update(['is_default_billing' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Default address updated successfully',
            'data' => $address->fresh()
        ]);
    }
}
