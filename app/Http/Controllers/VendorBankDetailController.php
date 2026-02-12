<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorBankDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VendorBankDetailController extends Controller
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
                    'message' => 'Unauthorized to view these bank details'
                ], 403);
            }
            
            $query = $vendor->bankDetails();
        } elseif ($user->isVendor()) {
            $query = $user->vendor->bankDetails();
        } else {
            $query = VendorBankDetail::query();
        }

        $query->with('vendor.user');

        // Filter by verification status
        if ($request->has('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        // Filter by primary account
        if ($request->has('is_primary')) {
            $query->where('is_primary', $request->is_primary);
        }

        $bankDetails = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $bankDetails
        ]);
    }

    public function show($id)
    {
        $bankDetail = VendorBankDetail::with('vendor.user')->findOrFail($id);
        
        // Check permissions
        $user = request()->user();
        if ($user->isVendor() && $bankDetail->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this bank detail'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $bankDetail
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isVendor() || !$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Only vendors can add bank details'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50|unique:vendor_bank_details,account_number',
            'account_holder_name' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'account_type' => 'required|in:current,savings',
            'is_primary' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // If setting as primary, unset other primary accounts
        if ($request->boolean('is_primary')) {
            VendorBankDetail::where('vendor_id', $user->vendor->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $data = $request->all();
        $data['vendor_id'] = $user->vendor->id;

        $bankDetail = VendorBankDetail::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Bank detail added successfully',
            'data' => $bankDetail->load('vendor')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $bankDetail = VendorBankDetail::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $bankDetail->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this bank detail'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'bank_name' => 'sometimes|required|string|max:255',
            'account_number' => 'sometimes|required|string|max:50|unique:vendor_bank_details,account_number,' . $bankDetail->id,
            'account_holder_name' => 'sometimes|required|string|max:255',
            'ifsc_code' => 'sometimes|required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'account_type' => 'sometimes|required|in:current,savings',
            'is_primary' => 'boolean',
            'is_verified' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // If setting as primary, unset other primary accounts
        if ($request->has('is_primary') && $request->boolean('is_primary')) {
            VendorBankDetail::where('vendor_id', $bankDetail->vendor_id)
                ->where('id', '!=', $bankDetail->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $bankDetail->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Bank detail updated successfully',
            'data' => $bankDetail->fresh()
        ]);
    }

    public function destroy($id)
    {
        $bankDetail = VendorBankDetail::findOrFail($id);
        $user = request()->user();

        // Check ownership
        if ($user->isVendor() && $bankDetail->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this bank detail'
            ], 403);
        }

        // Check if this is the primary account
        if ($bankDetail->is_primary) {
            // Find another account to make primary
            $otherAccount = VendorBankDetail::where('vendor_id', $bankDetail->vendor_id)
                ->where('id', '!=', $bankDetail->id)
                ->where('is_verified', true)
                ->first();
                
            if ($otherAccount) {
                $otherAccount->update(['is_primary' => true]);
            }
        }

        $bankDetail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bank detail deleted successfully'
        ]);
    }

    public function verifyBankDetail(Request $request, $id)
    {
        $bankDetail = VendorBankDetail::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'is_verified' => 'required|boolean',
            'verified_by' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $bankDetail->update([
            'is_verified' => $request->is_verified
        ]);

        // If verifying and there's no primary account, make this primary
        if ($request->is_verified && !$bankDetail->vendor->primaryBankDetail) {
            $bankDetail->update(['is_primary' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bank detail verification status updated',
            'data' => $bankDetail->fresh()
        ]);
    }

    public function setPrimaryAccount(Request $request, $id)
    {
        $bankDetail = VendorBankDetail::findOrFail($id);
        $user = $request->user();

        // Check ownership
        if ($user->isVendor() && $bankDetail->vendor_id !== $user->vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this bank detail'
            ], 403);
        }

        // Check if account is verified
        if (!$bankDetail->is_verified) {
            return response()->json([
                'success' => false,
                'message' => 'Only verified accounts can be set as primary'
            ], 400);
        }

        // Unset other primary accounts
        VendorBankDetail::where('vendor_id', $bankDetail->vendor_id)
            ->where('id', '!=', $bankDetail->id)
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        $bankDetail->update(['is_primary' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Account set as primary successfully',
            'data' => $bankDetail->fresh()
        ]);
    }

    public function getPrimaryAccount(Request $request, $vendorId = null)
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

        $primaryAccount = $vendor->primaryBankDetail;

        if (!$primaryAccount) {
            return response()->json([
                'success' => false,
                'message' => 'No primary bank account found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $primaryAccount
        ]);
    }

    public function validateIFSC(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ifsc_code' => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // In production, you would validate IFSC with an external API
        // For now, just validate format
        $ifsc = $request->ifsc_code;
        $isValid = preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc);

        return response()->json([
            'success' => true,
            'data' => [
                'ifsc_code' => $ifsc,
                'is_valid_format' => $isValid,
                'message' => $isValid ? 'IFSC code format is valid' : 'Invalid IFSC code format'
            ]
        ]);
    }

    public function bulkVerification(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admins can perform bulk verification'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'bank_detail_ids' => 'required|array',
            'bank_detail_ids.*' => 'exists:vendor_bank_details,id',
            'is_verified' => 'required|boolean',
            'verified_by' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = VendorBankDetail::whereIn('id', $request->bank_detail_ids)
            ->update(['is_verified' => $request->is_verified]);

        return response()->json([
            'success' => true,
            'message' => "Updated verification status for {$updatedCount} bank accounts",
            'updated_count' => $updatedCount
        ]);
    }
}