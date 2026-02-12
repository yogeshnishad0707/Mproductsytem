<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\BuyerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BuyerController extends Controller
{
    public function index()
    {
        $buyers = Buyer::latest()->get();
      
        return view('buyers.index', compact('buyers'));
    }
  
  
   public function toggleStatus(Buyer $buyer)
    {
        $buyer->update([
            'is_verified' => !$buyer->is_verified
        ]);

        return redirect()
            ->route('buyers.index')
            ->with('success', 'Buyer status updated successfully.');
    }

    public function show($id)
    {
        $buyer = Buyer::with([
            'user',
            'addresses',
            'departments.address',
            'orders' => function ($query) {
                $query->latest()->limit(10);
            }
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $buyer
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id|unique:buyers,user_id',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|in:hospital,clinic,medical_store,pharmacy_chain,individual_pharmacy,diagnostic_center',
            'contact_person' => 'required|string|max:255',
            'gst_number' => 'nullable|string|max:20',
            'license_number' => 'nullable|string|max:100',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $buyer = Buyer::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Buyer created successfully',
            'data' => $buyer->load('user')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $buyer = Buyer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'business_name' => 'sometimes|required|string|max:255',
            'contact_person' => 'sometimes|required|string|max:255',
            'gst_number' => 'nullable|string|max:20',
            'credit_limit' => 'nullable|numeric|min:0',
            'is_verified' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $buyer->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Buyer updated successfully',
            'data' => $buyer->fresh()
        ]);
    }

    public function destroy($id)
    {
        $buyer = Buyer::findOrFail($id);
        $buyer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buyer deleted successfully'
        ]);
    }

    public function verify(Request $request, $id)
    {
        $buyer = Buyer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'verified_by' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $buyer->update([
            'is_verified' => true,
            'verified_by' => $request->verified_by,
            'verification_date' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buyer verified successfully',
            'data' => $buyer->fresh()
        ]);
    }

    public function getBuyerByUser(Request $request)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $buyer = Buyer::with(['addresses', 'departments.address'])->find($user->buyer->id);

        return response()->json([
            'success' => true,
            'data' => $buyer
        ]);
    }

    public function updateBuyerProfile(Request $request)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $buyer = $user->buyer;

        $validator = Validator::make($request->all(), [
            'business_name' => 'sometimes|required|string|max:255',
            'contact_person' => 'sometimes|required|string|max:255',
            'designation' => 'nullable|string|max:100',
            'gst_number' => 'nullable|string|max:20',
            'license_number' => 'nullable|string|max:100',
            'profile_image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $buyer->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Buyer profile updated successfully',
            'data' => $buyer->fresh()->load('addresses')
        ]);
    }

    public function getBuyerStats(Request $request)
    {
        $user = $request->user();

        if (!$user->buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Buyer profile not found'
            ], 404);
        }

        $buyer = $user->buyer;

        $stats = [
            'total_orders' => $buyer->orders()->count(),
            'pending_orders' => $buyer->orders()->where('order_status', 'pending')->count(),
            'completed_orders' => $buyer->orders()->where('order_status', 'delivered')->count(),
            'total_spent' => $buyer->orders()->where('payment_status', 'paid')->sum('final_amount'),
            'credit_available' => $buyer->credit_limit - $buyer->credit_used,
            'address_count' => $buyer->addresses()->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
